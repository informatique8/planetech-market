<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendeur\ActivationController;
use App\Http\Controllers\Vendeur\AuthController;
use App\Http\Controllers\Vendeur\ProductController;

Route::redirect('/', '/vendeur/connexion');

Route::prefix('vendeur')->name('vendeur.')->group(function () {
    Route::view('/dashboard', 'vendeur.dashboard')->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/activation', [ActivationController::class, 'show'])->name('activation');
        Route::post('/activation', [ActivationController::class, 'store'])->name('activation.store');
    });

    Route::get('/catalogue', [ProductController::class, 'index'])->name('catalogue');
    Route::get('/produit-edit', [ProductController::class, 'create'])->name('produit-edit');
    Route::post('/produits', [ProductController::class, 'store'])->name('produits.store');
    Route::get('/produits/{product}/modifier', [ProductController::class, 'edit'])->name('produits.edit');
    Route::put('/produits/{product}', [ProductController::class, 'update'])->name('produits.update');
    Route::view('/commandes', 'vendeur.commandes')->name('commandes');
    Route::view('/commande-detail', 'vendeur.commande-detail')->name('commande-detail');
    Route::view('/devis', 'vendeur.devis')->name('devis');
    Route::view('/logistique', 'vendeur.logistique')->name('logistique');
    Route::view('/portefeuille', 'vendeur.portefeuille')->name('portefeuille');
    Route::view('/litiges', 'vendeur.litiges')->name('litiges');
    Route::view('/avis', 'vendeur.avis')->name('avis');
    Route::view('/profil', 'vendeur.profil')->name('profil');
});

Route::view('/vendeur/connexion', 'vendeur.connexion')->name('vendeur.connexion');
Route::post('/vendeur/connexion', [AuthController::class, 'connecter'])
    ->middleware('throttle:5,1');