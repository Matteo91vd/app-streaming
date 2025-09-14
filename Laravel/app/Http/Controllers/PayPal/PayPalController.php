<?php

namespace App\Http\Controllers\PayPal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PaypalServerSdk\Models\OrderRequest;
use PaypalServerSdk\Models\PurchaseUnitRequest;
use PaypalServerSdk\Models\AmountWithBreakdown;
use PaypalServerSdk\Models\ApplicationContext;
use PaypalServerSdk\Models\CheckoutPaymentIntent;
use PaypalServerSdk\Models\OrdersCreateInput;
use PaypalServerSdk\Models\OrdersCaptureInput;
use PaypalServerSdk\ApiException;

class PayPalController extends Controller
{
    protected $paypalClient;

    public function __construct()
    {
        $this->paypalClient = app('paypal.client');
    }

    /**
     * Crea un ordine PayPal per abbonamento premium
     */
    public function createOrder(Request $request)
    {
        // Validazione input
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:999999.99',
            'currency' => 'nullable|string|in:EUR,USD,GBP',
            'description' => 'nullable|string|max:255',
            'user_id' => 'nullable|integer',
            'subscription_type' => 'nullable|string'
        ]);

        try {
            // Parametri per l'ordine
            $amount = number_format($validated['amount'], 2, '.', '');
            $currency = $validated['currency'] ?? 'EUR';
            $description = $validated['description'] ?? 'Abbonamento Premium';

            // Costruisci l'ordine PayPal
            $orderRequest = new OrderRequest([
                'intent' => CheckoutPaymentIntent::CAPTURE,
                'purchase_units' => [
                    new PurchaseUnitRequest([
                        'amount' => new AmountWithBreakdown([
                            'currency_code' => $currency,
                            'value' => $amount
                        ]),
                        'description' => $description,
                        'custom_id' => $validated['user_id'] ?? null,
                        'invoice_id' => 'SUB_' . time() . '_' . ($validated['user_id'] ?? 'guest')
                    ])
                ],
                'application_context' => new ApplicationContext([
                    'return_url' => url('/paypal/success'),
                    'cancel_url' => url('/paypal/cancel'),
                    'brand_name' => config('app.name', 'StreamingApp'),
                    'landing_page' => 'BILLING',
                    'user_action' => 'PAY_NOW',
                    'locale' => 'it_IT'
                ])
            ]);

            // Crea l'ordine tramite SDK
            $input = new OrdersCreateInput();
            $input->body = $orderRequest;

            $response = $this->paypalClient->getOrdersController()->ordersCreate($input);
            $order = $response->getResult();

            // Log per debugging
            Log::info('PayPal Order Created', [
                'order_id' => $order->id,
                'amount' => $amount,
                'currency' => $currency,
                'user_id' => $validated['user_id'] ?? null
            ]);

            // Estrai URL di approvazione
            $approvalUrl = $this->getApprovalUrl($order);

            if (!$approvalUrl) {
                throw new \Exception('URL di approvazione non trovato nella risposta PayPal');
            }

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'approval_url' => $approvalUrl,
                'status' => $order->status,
                'amount' => $amount,
                'currency' => $currency,
                'message' => 'Ordine PayPal creato con successo'
            ]);

        } catch (ApiException $e) {
            Log::error('PayPal API Error - Create Order', [
                'message' => $e->getMessage(),
                'response_code' => $e->getResponseCode(),
                'amount' => $validated['amount'] ?? null
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Errore nella creazione dell\'ordine PayPal',
                'message' => 'Si è verificato un problema tecnico. Riprova più tardi.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);

        } catch (\Exception $e) {
            Log::error('PayPal General Error - Create Order', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Errore interno del server',
                'message' => 'Errore imprevisto. Contatta il supporto se il problema persiste.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Cattura il pagamento dopo l'approvazione dell'utente
     */
    public function capturePayment(Request $request)
    {
        // Validazione input
        $validated = $request->validate([
            'order_id' => 'required|string',
            'payer_id' => 'nullable|string'
        ]);

        try {
            $orderId = $validated['order_id'];

            // Cattura il pagamento tramite SDK
            $input = new OrdersCaptureInput();
            $input->id = $orderId;

            $response = $this->paypalClient->getOrdersController()->ordersCapture($input);
            $order = $response->getResult();

            // Verifica che ci sia almeno un capture
            if (empty($order->purchase_units[0]->payments->captures)) {
                throw new \Exception('Nessun pagamento catturato trovato nell\'ordine');
            }

            $capture = $order->purchase_units[0]->payments->captures[0];
            $purchaseUnit = $order->purchase_units[0];

            // Estrai informazioni del pagatore
            $payer = [
                'email' => $order->payer->email_address ?? null,
                'name' => ($order->payer->name->given_name ?? '') . ' ' . ($order->payer->name->surname ?? ''),
                'payer_id' => $order->payer->payer_id ?? null,
                'country_code' => $order->payer->address->country_code ?? null
            ];

            // Informazioni del pagamento
            $paymentInfo = [
                'order_id' => $orderId,
                'capture_id' => $capture->id,
                'transaction_id' => $capture->id, // Alias per compatibilità
                'status' => $order->status,
                'capture_status' => $capture->status,
                'amount' => [
                    'value' => $capture->amount->value,
                    'currency' => $capture->amount->currency_code
                ],
                'fees' => [
                    'value' => $capture->seller_receivable_breakdown->paypal_fee->value ?? '0.00',
                    'currency' => $capture->seller_receivable_breakdown->paypal_fee->currency_code ?? 'EUR'
                ],
                'net_amount' => [
                    'value' => $capture->seller_receivable_breakdown->net_amount->value ?? $capture->amount->value,
                    'currency' => $capture->seller_receivable_breakdown->net_amount->currency_code ?? $capture->amount->currency_code
                ],
                'custom_id' => $purchaseUnit->custom_id ?? null,
                'invoice_id' => $purchaseUnit->invoice_id ?? null,
                'create_time' => $capture->create_time ?? null,
                'update_time' => $capture->update_time ?? null
            ];

            // Log successo
            Log::info('PayPal Payment Captured Successfully', [
                'order_id' => $orderId,
                'capture_id' => $capture->id,
                'amount' => $paymentInfo['amount'],
                'payer_email' => $payer['email'],
                'custom_id' => $paymentInfo['custom_id']
            ]);

            return response()->json([
                'success' => true,
                'order_id' => $orderId,
                'capture_id' => $capture->id,
                'transaction_id' => $capture->id,
                'status' => $order->status,
                'payment_status' => $capture->status,
                'amount' => $paymentInfo['amount'],
                'fees' => $paymentInfo['fees'],
                'net_amount' => $paymentInfo['net_amount'],
                'payer' => $payer,
                'payment_info' => $paymentInfo,
                'message' => 'Pagamento completato con successo'
            ]);

        } catch (ApiException $e) {
            Log::error('PayPal API Error - Capture Payment', [
                'order_id' => $validated['order_id'] ?? null,
                'message' => $e->getMessage(),
                'response_code' => $e->getResponseCode()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Errore nella cattura del pagamento PayPal',
                'message' => 'Il pagamento non può essere completato. Verifica con PayPal.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);

        } catch (\Exception $e) {
            Log::error('PayPal General Error - Capture Payment', [
                'order_id' => $validated['order_id'] ?? null,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Errore interno del server',
                'message' => 'Errore imprevisto nella cattura del pagamento.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Verifica lo stato di un ordine PayPal
     */
    public function getOrderStatus(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|string'
        ]);

        try {
            $input = new \PaypalServerSdk\Models\OrdersGetInput();
            $input->id = $validated['order_id'];

            $response = $this->paypalClient->getOrdersController()->ordersGet($input);
            $order = $response->getResult();

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'status' => $order->status,
                'data' => $order
            ]);

        } catch (ApiException $e) {
            Log::error('PayPal API Error - Get Order Status', [
                'order_id' => $validated['order_id'],
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Errore nel recupero stato ordine',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Estrae l'URL di approvazione dalla risposta PayPal
     */
    private function getApprovalUrl($order): ?string
    {
        if (!isset($order->links) || !is_array($order->links)) {
            return null;
        }

        foreach ($order->links as $link) {
            if (isset($link->rel) && $link->rel === 'approve' && isset($link->href)) {
                return $link->href;
            }
        }

        return null;
    }

    /**
     * Metodo helper per validare importi
     */
    private function validateAmount(float $amount): bool
    {
        return $amount >= 0.01 && $amount <= 999999.99;
    }

    /**
     * Metodo helper per formattare valute supportate
     */
    private function getSupportedCurrencies(): array
    {
        return ['EUR', 'USD', 'GBP', 'CAD', 'AUD', 'JPY'];
    }
}
