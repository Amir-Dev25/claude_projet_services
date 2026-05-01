<?php

use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Services à Domicile
|--------------------------------------------------------------------------
|
| Préfixe automatique : /api/...
| Toutes les réponses sont en JSON.
|
*/

// ── Routes publiques (sans authentification) ──────────────────────────────────
Route::get('/services',        [ServiceController::class, 'index']);
Route::get('/services/search', [ServiceController::class, 'search']);
Route::get('/services/{service}', [ServiceController::class, 'show']);


// ── Routes protégées (avec authentification Sanctum / Passport) ───────────────
// Décommentez le middleware quand vous avez configuré l'authentification :
// Route::middleware('auth:sanctum')->group(function () {

    // ── Dashboard ─────────────────────────────────────────────────────────────
    Route::get('/dashboard',                  [DashboardController::class, 'index']);
    Route::get('/dashboard/gerant/{gerantId}',[DashboardController::class, 'gerant']);

    // ── Services (CRUD complet) ───────────────────────────────────────────────
    Route::post('/services',            [ServiceController::class, 'store']);
    Route::put('/services/{service}',   [ServiceController::class, 'update']);
    Route::delete('/services/{service}',[ServiceController::class, 'destroy']);

    // ── Commandes ─────────────────────────────────────────────────────────────
    Route::get('/commandes',                         [CommandeController::class, 'index']);
    Route::post('/commandes',                        [CommandeController::class, 'store']);
    Route::get('/commandes/{commande}',              [CommandeController::class, 'show']);
    Route::delete('/commandes/{commande}',           [CommandeController::class, 'destroy']);

    // Actions spéciales sur une commande
    Route::put('/commandes/{commande}/assigner', [CommandeController::class, 'assignerEmployee']);
    Route::put('/commandes/{commande}/statut',   [CommandeController::class, 'updateStatut']);

// }); // fin du middleware auth:sanctum
