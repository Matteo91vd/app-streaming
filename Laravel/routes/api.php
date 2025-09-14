<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController\RecoveryFilmController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ApiController\PlayerFilmController;
use App\Http\Controllers\ApiController\PremiumSubscribeController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\ApiController\AdminFilmController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // --------- RECOVERY ALL FILMS FOR START APP
    Route::get('films', [RecoveryFilmController::class, 'index']); // recupero tutti i film da db
    // --------- AUTH USER ---------
    Route::post('auth/register', [AuthController::class, 'register']); // registrazione utente
    Route::post('auth/login', [AuthController::class, 'login']); // login utente
    Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum'); // logout utente
    // --------- PLAYER ALL FILMS ---------
    Route::get('play-free/{slug}', [PlayerFilmController::class, 'playFilmFree']); // riproduzione film free
    Route::get('play-premium/{slug}', [PlayerFilmController::class, 'playFilmPremium'])->middleware('auth:sanctum'); // riproduzione film premium
    // --------- PAYMENT PREMIUM SUBSCRIBE ---------
    Route::post('payment-premium-step-1', [PremiumSubscribeController::class, 'processPremiumPayment'])->middleware('auth:sanctum'); // pagamento abbonamento premium -- step 1
    Route::post('payment-premium-step-2', [PremiumSubscribeController::class, 'completePremiumPayment'])->middleware('auth:sanctum'); // pagamento abbonamento premium -- step 2
    // --------- ADMIN PANEL CONTROL ---------
    Route::post('admin/login', [AdminAuthController::class, 'loginAdmin']); // login admin
    Route::post('admin/logout', [AdminAuthController::class, 'logoutAdmin'])->middleware('auth:sanctum'); // logout admin
    Route::get('all-films', [AdminFilmController::class, 'index'])->middleware('auth:sanctum', 'admin.auth'); // recupero lista tutti i film
    Route::get('film/{id}', [AdminFilmController::class, 'show'])->middleware('auth:sanctum', 'admin.auth'); // recupero singolo film
    Route::post('add-film', [AdminFilmController::class, 'store'])->middleware('auth:sanctum', 'admin.auth'); // aggiunge film al db
    Route::put('films/{id}', [AdminFilmController::class, 'update'])->middleware('auth:sanctum', 'admin.auth'); // modifica film
    Route::delete('delete-film/{id}', [AdminFilmController::class, 'destroy'])->middleware('auth:sanctum', 'admin.auth'); // elimina film
});


