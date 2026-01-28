<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TontineController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaiementController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/tontines', [TontineController::class, 'index']);
    Route::get('/tontines/{id}', [TontineController::class, 'show']);
    Route::get('/tontines/{id}/membres', [TontineController::class, 'membres']);
    Route::get('/tontines/{id}/paiements', [TontineController::class, 'paiements']);
    Route::post('/paiements', [PaiementController::class, 'store']);
     Route::get(
        '/tontines/{id}/paiements/statut',
        [TontineController::class, 'statutPaiements']
    );
     Route::get(
        '/tontines/{id}/paiements/total',
        [TontineController::class, 'totalEncaisse']
    );
    Route::get(
        '/tontines/{id}/stats/membres',
        [TontineController::class, 'statsParMembre']
    );
   Route::get(
    '/tontines/{id}/historique-paiements',
    [PaiementController::class, 'index']
);
});
