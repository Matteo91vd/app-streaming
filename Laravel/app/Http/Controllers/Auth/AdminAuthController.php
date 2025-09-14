<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    // login
    public function loginAdmin (Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        // verifica admin esistente e password corretta
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenziali di accesso incorrette']
            ]);
        }

        // verifica che admin sia attivo
        if (!$admin->is_active) {
            return response()->json([
               'success' => false,
               'message' => 'Admin non abilitato',
               'error_code' => 'ADMIN_DISABLED'
            ], 403);
        }

        // eliminazione eventuale token
        $admin->tokens()->delete();

        // aggiornamento ultimo accesso e reset tentativi
        $admin->update([
            'last_login_at' => now(),
            'failed_login_attempts' => 0
        ]);

        // creazione nuovo token
        $token = $admin->createToken('admin_auth_token')->plainTextToken;

        // responso finale
        return response()->json([
            'success' => true,
            'message' => 'Accesso admin effettuato correttamente',
            'data' => [
                'admin' => $admin->fresh(),
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 200);
    }

    // logout
    public function logoutAdmin (Request $request) {
        // revoca token
        $request->user()->currentAccessToken()->delete();

        return response()->json([
           'success' => true,
           'message' => 'Logout effettuato correttamente'
        ], 200);
    }
}
