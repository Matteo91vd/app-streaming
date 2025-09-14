<?php

namespace App\Http\Controllers\ApiController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Http\Controllers\PayPal\PayPalController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PremiumSubscribeController extends Controller
{
    protected $paypalController;

    public function __construct(PayPalController $paypalController) {
        $this->paypalController = $paypalController;
    }

     /**
     * STEP 1: Inizia il processo di abbonamento premium
     * Crea ordine PayPal e redirect utente per approvazione
     */
    public function processPremiumPayment (Request $request) {
        // recupero utente della sessione
        $user = $request->user();

        // gestione in caso di nessun login
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Effetuare Login per proseguire',
                'error_code' => 'AUTHENTICATION_REQUIRED'
            ], 401);
        }

        // validazione dati da frontend
        $request->validate([
            'subscription_duration' => 'required|in:1 month,3 month,12 month',
            'amount' => 'required|in:14.99 EUR,39.99 EUR,129.99 EUR',
            // transaction_id e payment_completed_at li fornisce paypal o il provider che elabora il pagamento
        ]);

        // verifica coerenza durata abbonamento/prezzo
        $validCombinations = [
            '1 month' => '14.99 EUR',
            '3 month' => '39.99 EUR',
            '12 month' => '129.99 EUR'
        ];

        if ($validCombinations[$request->subscription_duration] !== $request->amount) {
            return response()->json([
               'success' => false,
               'message' => 'Errore nella scelta dell\'abbonamento',
               'error_code' => 'INVALID_PRICE_DURATION'
            ], 400);
        }

        // gestione pagamento su paypal
        try {
            // Prepara i dati per PayPal - converte stringa dell'importo in numero decimale rimuovendo ' EUR'
            $amountNumeric = floatval(str_replace(' EUR', '', $request->amount));
            // Crea ordine PayPal PRIMA di salvare nel database
            $paypalRequest = new Request([
                'amount' => $amountNumeric,
                'currency' => 'EUR',
                'description' => 'Abbonamento Premium StreamingApp - ' . $request->subscription_duration,
                'user_id' => $user->id,
                'subscription_type' => $request->subscription_duration
            ]);

            // === CHIAMATA AL PAYPAL CONTROLLER === creazione ordine
            $paypalResponse = $this->paypalController->createOrder($paypalRequest);
            // === ELABORAZIONE RISPOSTA PAYPAL ===
            $paypalData = $paypalResponse->getData(true);  // getData() metodo builtin di laravel per convertire risposta json in array associativo (converte in oggetto se con argomento false o senza argomento)

            // gestione in caso di risposta negativa di paypal - prima logging errore
            if (!$paypalData['success']) {
                Log::error('PayPal Order Creation Failed', [
                    'user_id' => $user->id,
                    'amount' => $amountNumeric,
                    'error' => $paypalData['error'] ?? 'Unknown error'
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Errore nella creazione del pagamento PayPal',
                    'error_code' => 'PAYPAL_ORDER_FAILED'
                ], 500);
            }

            // Salva ordine PENDING nel database per tracking
            $payment = Payment::create([
                'subscription_duration' => $request->subscription_duration,
                'amount' => $request->amount,
                'user_id' => $user->id,
                'paypal_order_id' => $paypalData['order_id'],
                'status' => 'PENDING',
                'subscription_starts_at' => null, // Sarà impostato dopo il pagamento
                'subscription_ends_at' => null,
                'payment_completed_at' => null,
                'created_at' => now()
            ]);

            // logging info pagamento inizializzato
            Log::info('Premium Subscription Payment Initiated', [
                'user_id' => $user->id,
                'payment_id' => $payment->id,
                'paypal_order_id' => $paypalData['order_id'],
                'amount' => $amountNumeric,
                'duration' => $request->subscription_duration
            ]);

            // Responso finale e URL PayPal per redirect frontend
            return response()->json([
                'success' => true,
                'message' => 'Ordine PayPal creato. Reindirizzamento in corso...',
                'data' => [
                    'approval_url' => $paypalData['approval_url'],
                    'order_id' => $paypalData['order_id'],
                    'payment_id' => $payment->id,
                    'amount' => $request->amount,
                    'subscription_duration' => $request->subscription_duration
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Premium Subscription Error - Step 1', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Errore durante il processamento del pagamento',
                'error_code' => 'PAYMENT_PROCESSING_ERROR'
            ], 500);

        }
    }

    /**
     * STEP 2: Completa l'abbonamento dopo approvazione PayPal
     * Cattura il pagamento e attiva l'abbonamento premium
     */
    public function completePremiumPayment(Request $request) {
        // Recupero utente della sessione
        $user = $request->user();

        // controllo utente
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Effettuare Login per proseguire',
                'error_code' => 'AUTHENTICATION_REQUIRED'
            ], 401);
        }

        // Validazione parametri da PayPal
        $request->validate([
            'order_id' => 'required|string',
            'payer_id' => 'nullable|string'
        ]);

        // estrai order_id dalla richiesta -- ricorda input() estrae i dati dal body della richiesta
        $orderId = $request->input('order_id');

        try {
            // Trova il pagamento in pending nel database
            $payment = Payment::where('paypal_order_id', $orderId)->where('user_id', $user->id)->where('status', 'PENDING')->first();

            // gestione in caso di pagamento non trovato su db
            if (!$payment) {
                // logging registrazione eventuale errore
                Log::warning('Payment not found for completion', [
                    'user_id' => $user->id,
                    'order_id' => $orderId
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Pagamento non trovato o già processato',
                    'error_code' => 'PAYMENT_NOT_FOUND'
                ], 404);
            }

            // Cattura il pagamento tramite PayPal
            $captureRequest = new Request([
                'order_id' => $orderId,
                'payer_id' => $request->input('payer_id')
            ]);

            // === CHIAMATA AL PAYPAL CONTROLLER === cattura ordine
            $captureResponse = $this->paypalController->capturePayment($captureRequest);
            // === ELABORAZIONE RISPOSTA PAYPAL ===
            $captureData = $captureResponse->getData(true);

            // gestione risposta paypal negativa
            if (!$captureData['success']) {
                // logging errore
                Log::error('PayPal Payment Capture Failed', [
                    'user_id' => $user->id,
                    'payment_id' => $payment->id,
                    'order_id' => $orderId,
                    'error' => $captureData['error'] ?? 'Unknown error'
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Errore nella conferma del pagamento PayPal',
                    'error_code' => 'PAYPAL_CAPTURE_FAILED'
                ], 500);
            }

            // Usa transazione database per atomicità
            DB::beginTransaction();     // evita aggiornamenti incompleti nel db

            try {
                // Aggiorna il pagamento con i dati PayPal
                $payment->update([
                    'transaction_id' => $captureData['transaction_id'],
                    'status' => 'COMPLETED',
                    'payment_completed_at' => now(),
                    'subscription_starts_at' => now(),
                    'paypal_payer_email' => $captureData['payer']['email'] ?? null,
                    'paypal_fees' => $captureData['fees']['value'] ?? null,
                    'paypal_net_amount' => $captureData['net_amount']['value'] ?? null
                ]);

                // Aggiorna abbonamento premium utente
                $updateResult = $payment->subscribePremiumUpdate($user);

                if (!$updateResult) {
                    throw new \Exception('Failed to update user premium subscription');
                }

                DB::commit(); // salva tutti gli aggiornamenti nel db

                // logging completamento pagamento
                Log::info('Premium Subscription Completed Successfully', [
                    'user_id' => $user->id,
                    'payment_id' => $payment->id,
                    'transaction_id' => $captureData['transaction_id'],
                    'amount' => $payment->amount,
                    'duration' => $payment->subscription_duration
                ]);

                // Refresh user data
                $user->refresh();

                return response()->json([
                    'success' => true,
                    'message' => 'Abbonamento premium attivato con successo!',
                    'data' => [
                        'transaction_id' => $captureData['transaction_id'],
                        'payment_amount' => $payment->amount,
                        'subscription_duration' => $payment->subscription_duration,
                        'subscription_starts_at' => $payment->subscription_starts_at,
                        'subscription_ends_at' => $payment->subscription_ends_at,
                        'user_email' => $user->email,
                        'premium_status' => $user->isPremiumActive()
                    ]
                ], 200);

            } catch (\Exception $e) {
                DB::rollBack(); // non aggiorna nessun dato nel db e riporta tutto come era prima
                throw $e;
            }

        } catch (\Exception $e) {
            // logging errore server
            Log::error('Premium Subscription Error - Step 2', [
                'user_id' => $user->id,
                'order_id' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Errore durante il completamento dell\'abbonamento',
                'error_code' => 'SUBSCRIPTION_COMPLETION_ERROR'
            ], 500);
        }
    }

}
