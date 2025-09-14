<?php

namespace App\Http\Controllers\ApiController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Film;

class PlayerFilmController extends Controller
{
    /**
     * Avvia la riproduzione di un film free o premium
     */
    public function playFilmPremium(Request $request, string $slug) {
        // recupero slug da endpoint frontend -- ricorda laravel lo estrae automaticamente

        // trova film su db
        $film = Film::where('slug', $slug)->first();

        // verifica film
        if (!$film) {
            return response()->json([
                'success' => false,
                'message' => 'Film non trovato'
            ], 404);
        }

        // controllo utente
        $user = $request->user();

        // gestione in caso di nessun login
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Effettua il login o registrati per vedere questo film',
                'error_code' => 'AUTHENTICATION_REQUIRED',
                'data' => $film
            ], 401);
        }

        if ($user->isPremium()) {
            return response()->json([
                'success' => true,
                'message' => 'Riproduzione film premium',
                'data' => $film
            ], 200);
        }

        else {
            return response()->json([
              'success' => false,
              'message' => 'Abbonamento premium richiesto per vedere questo film',
              'error_code' => 'PREMIUM_REQUIRED',
              'data' => $film
            ], 403);
        }
    }


    public function playFilmFree (Request $request, string $slug) {
        // recupero slug da endpoint frontend -- ricorda laravel lo estrae automaticamente

        $film = Film::where('slug', $slug)->first();

        // controllo film recuperato
        if (!$film) {
            return response()->json([
                'success' => false,
                'message' => 'Film non trovato'
            ], 404);
        }

        // verifica aggiuntiva che film sia gratuito
        if ($film->isFree()) {
            // responso finale se tutto ok
            return response()->json([
                'success' => true,
                'message' => 'Riproduzione film gratuito',
                'data' => $film
            ], 200);
        }
        else {
            return response()->json([
                'success' => false,
                'message' => 'Film non gratuito',
                'error_code' => 'NOT_FREE_CONTENT',
                'data' => $film
            ], 403);
        }
    }
}
