<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class CleanupOrphanPayment implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     * -- cerca pagamenti orfani (non completati) creati da almeno 24h e li aggiorni in status FAILED --
     */
    public function handle(): void
    {
        // tempo di creazione pagamento almeno 24 ore -- per evitare race condition
        $cutOfTime = now()->subHours(24);

        // trova pagamenti in pending creati da almeno 24 ore
        $orphanPayments = Payment::where('status', 'PENDING')->where('created_at', '<', $cutOfTime)->get();

        // controllo se sono stati trovati pagamenti orfani
        if ($orphanPayments->isEmpty()) {
            Log::info('No orphan payments found (older than 24h)');
            return;
        }

        // logging pagamenti orfani trovati
        Log::info('Found ' . $orphanPayments->count() . ' orphan payments to cleanup');

        $processed = 0; // contatore pagamenti processati

        foreach($orphanPayments as $payment) {
            try {
                // aggiornamento a status failed e incremento contatore
                $payment->update(['status' => 'FAILED']);
                $processed++;

                // logging dati pagamento pulito
                Log::info('Info of orphan payment cleanup', [
                    'payment_id' => $payment->id,
                    'paypal_order_id' => $payment->paypal_order_id,
                    'user_id' => $payment->user_id,
                    'paypal_payer_email' => $payment->paypal_payer_email,
                    'amount' => $payment->amount,
                    'created_at' => $payment->created_at
                ]);

            } catch (\Exception $e) {
                Log::error('Failed to clean status', [
                    'payment_id' => $payment->id,
                    'paypal_order_id' => $payment->paypal_order_id,
                    'user_id' => $payment->user_id,
                    'paypal_payer_email' => $payment->paypal_payer_email,
                    'amount' => $payment->amount,
                    'created_at' => $payment->created_at,
                    'error' => $e->getMessage()
                ]);
            }
        }
        // logging finale
        Log::info('Orphan payments cleanup completed', [
            'total' => $orphanPayments->count(),
            'processed' => $processed
        ]);
    }
}
