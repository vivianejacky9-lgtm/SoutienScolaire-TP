<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RepetiteurController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées par Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // F1 : Profil répétiteur
    Route::post('/profil-repetiteur', [RepetiteurController::class, 'upsertProfil']);

    // F2 : Recherche géolocalisée
    Route::get('/repetiteurs/recherche', [RepetiteurController::class, 'recherche']);

    // F3 : Séances
    Route::get('/seances', [SeanceController::class, 'index']);
    Route::post('/seances', [SeanceController::class, 'store']);
    Route::patch('/seances/{seance}/statut', [SeanceController::class, 'updateStatut']);
});