<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_duration',
        'amount',
        'user_id',
        'transaction_id',
        'subscription_starts_at',
        'subscription_ends_at',
        'payment_completed_at',

        // campi paypal
        // 'payments',
        'paypal_order_id',
        'status',
        'paypal_payer_email',
        'paypal_fees',
        'paypal_net_amount'

    ];

    protected $casts = [
        'subscription_starts_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'payment_completed_at' => 'datetime',
        'paypal_fees' => 'decimal:2',
        'paypal_net_amount' => 'decimal:2',

    ];

    protected $hidden = [
        'transaction_id'
    ];

    /**
     * METODI PER CONTROLLER
     */

    // calcola quanti mesi di abbonamento sono stati pagati
    public function subscribeMonth () : int
    {
        return match($this->subscription_duration) {
            '1 month' => 1,
            '3 month' => 3,
            '12 month' => 12,
            default => 0
        };
    }

    // aggiorna abbonamento premium user v2
    public function subscribePremiumUpdate ($user) {
        $months = $this->subscribeMonth(); // quanti mesi di abbonamento da aggiungere

        // controllo se user è già premium oppure no
        if ($user->subscription_type === 'free') {
            return $user->update([
                'subscription_type' => 'premium',
                'subscription_expires_at' => now()->addMonths($months)
            ]);
        }
        else {
            // utente già premium estende la data di scadenza
            $currentExpiration = $user->subscription_expires_at;

            $newSubscriptionExpiration = ($currentExpiration && $currentExpiration->isFuture() ?
                $currentExpiration->addMonths($months) : now()->addMonths($months));

            return $user->update([
                 'subscription_expires_at' => $newSubscriptionExpiration
            ]);
        }

    }
}



//                          ---------- NOTA ----------

// funzione per aggiornare durata abbonamento premium v1 più lunga e verbosa scritta pre refactoring
// public function subscribePremiumUpdate ($user) {

//         if ($this->subscription_duration === '1 month') {
//             // controlla se l'utente è già premium ed eventualmente cambia la proprietà ed aggiorna la durata dell'abbonamento
//             if ($user->subscription_type === 'free') {
//                 return $user->update([
//                     'subscription_type' => 'premium',
//                     'subscription_expires_at' => now()->addMonth(1)
//                 ]);
//             }
//             else {
//                 // utente già premium estende la data di scadenza
//                 $currentExpiration = $user->subscription_expires_at;

//                 $newSubscriptionExpiration = ($currentExpiration && $currentExpiration->isFuture() ?
//                     $currentExpiration->addMonth(1) : now()->addMonth(1));

//                 return $user->update([
//                      'subscription_expires_at' => $newSubscriptionExpiration
//                 ]);
//             }
//         }
//         else if ($this->subscription_duration === '3 month') {
//             // controlla se l'utente è già premium ed eventualmente cambia la proprietà ed aggiorna la durata dell'abbonamento
//             if ($user->subscription_type === 'free') {
//                 return $user->update([
//                     'subscription_type' => 'premium',
//                     'subscription_expires_at' => now()->addMonth(3)
//                 ]);
//             }
//             else {
//                 // utente già premium estende la data di scadenza
//                 $currentExpiration = $user->subscription_expires_at;

//                 $newSubscriptionExpiration = ($currentExpiration && $currentExpiration->isFuture() ?
//                     $currentExpiration->addMonth(3) : now()->addMonth(3));

//                 return $user->update([
//                      'subscription_expires_at' => $newSubscriptionExpiration
//                 ]);
//             }
//         }
//         else if ($this->subscription_duration === '12 month') {
//             // controlla se l'utente è già premium ed eventualmente cambia la proprietà ed aggiorna la durata dell'abbonamento
//             if ($user->subscription_type === 'free') {
//                 return $user->update([
//                     'subscription_type' => 'premium',
//                     'subscription_expires_at' => now()->addMonth(12)
//                 ]);
//             }
//             else {
//                 // utente già premium estende la data di scadenza
//                 $currentExpiration = $user->subscription_expires_at;

//                 $newSubscriptionExpiration = ($currentExpiration && $currentExpiration->isFuture() ?
//                     $currentExpiration->addMonth(12) : now()->addMonth(12));

//                 return $user->update([
//                      'subscription_expires_at' => $newSubscriptionExpiration
//                 ]);
//             }
//         }
//     }
