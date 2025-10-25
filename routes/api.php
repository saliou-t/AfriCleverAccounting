<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CompteController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\FactureController;
use App\Http\Controllers\Api\DevisController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\RapportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes protégées par authentification
Route::middleware('auth:sanctum')->group(function () {
    
    // Routes pour les comptes
    Route::apiResource('comptes', CompteController::class);
    
    // Routes pour les transactions
    Route::apiResource('transactions', TransactionController::class);
    
    // Routes pour les factures
    Route::apiResource('factures', FactureController::class);
    
    // Routes pour les devis
    Route::apiResource('devis', DevisController::class);
    
    // Routes pour les paiements
    Route::apiResource('paiements', PaiementController::class);
    
    // Routes pour les notifications
    Route::apiResource('notifications', NotificationController::class);
    Route::post('notifications/{id}/marquer-lu', [NotificationController::class, 'marquerLu']);
    
    // Routes pour les rapports
    Route::apiResource('rapports', RapportController::class);
    Route::get('rapports/generer/{type}', [RapportController::class, 'generer']);
    
    // Route pour le tableau de bord
    Route::get('dashboard', function (Request $request) {
        $user = $request->user();
        
        $comptes = $user->comptes()->where('actif', true)->get();
        $totalSolde = $comptes->sum('solde');
        
        $transactionsRecentes = $user->transactions()
            ->with('compte')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        $facturesEnAttente = $user->factures()
            ->where('statut', 'envoyee')
            ->count();
            
        $devisEnAttente = $user->devis()
            ->where('statut', 'envoye')
            ->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_solde' => $totalSolde,
                'nombre_comptes' => $comptes->count(),
                'transactions_recentes' => $transactionsRecentes,
                'factures_en_attente' => $facturesEnAttente,
                'devis_en_attente' => $devisEnAttente
            ]
        ]);
    });
});
