<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Comptes routes
    Route::resource('comptes', CompteController::class);
    
    // Transactions routes
    Route::resource('transactions', TransactionController::class);
    
    // Factures routes
    Route::resource('factures', FactureController::class);
    
    // Devis routes
    Route::resource('devis', DevisController::class);
    
    // Paiements routes
    Route::resource('paiements', PaiementController::class);
    
    // Notifications routes
    Route::resource('notifications', NotificationController::class);
    Route::post('notifications/{notification}/marquer-lu', [NotificationController::class, 'marquerLu'])->name('notifications.marquer-lu');
});

require __DIR__.'/auth.php';
