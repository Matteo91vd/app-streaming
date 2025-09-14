<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionExpiry
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     // recupero user
    //     $user = $request->user();

    //     // verifica user
    //     if (!$user) {
    //         return response()->json([
    //            'success' => false,
    //            'message' => 'Effetuare Login per proseguire',
    //            'error_code' => 'AUTHENTICATION_REQUIRED'
    //         ], 401);
    //     }

    //     // verifica se abbonamento è scaduto
    //     if ($user->subscription_expires_at && $user->subscription_expires_at->isPast()){
    //         $user->update([
    //             'subscription_type' => 'free',
    //             'subscription_expires_at' => null
    //         ]);
    //     }
    //     return $next($request);
    // }
}


                            //         ----- NOTA ----
                            // questo middleware era stato creato
                            // per verificare lo stato dell'abbonamento premium
                            // funzione spostata poi nel model dello user e richiamata
                            // nel controller del login
