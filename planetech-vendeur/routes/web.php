<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendeur\ActivationController;
use App\Http\Controllers\Vendeur\ProductController;
use App\Http\Controllers\Vendeur\MessageController;

Route::redirect('/', '/vendeur/activation');

// Plus de formulaire ici : la connexion se fait sur le site
Route::get('/vendeur/connexion', fn () => redirect()->away('http://127.0.0.1:8000/connexion'))
    ->name('vendeur.connexion');

Route::prefix('vendeur')->name('vendeur.')->group(function () {

    // Pages qui ont besoin du vendeur connecté
    Route::middleware('auth')->group(function () {
        Route::get('/activation', [ActivationController::class, 'show'])->name('activation');
        Route::post('/activation', [ActivationController::class, 'store'])->name('activation.store');
        Route::get('/avis', [\App\Http\Controllers\Vendeur\AvisController::class, 'index'])->name('avis');
        Route::post('/avis/{avis}/reponse', [\App\Http\Controllers\Vendeur\AvisController::class, 'repondre'])->name('avis.repondre');
        Route::get('/profil', [\App\Http\Controllers\Vendeur\ProfilController::class, 'show'])->name('profil');
        Route::post('/profil', [\App\Http\Controllers\Vendeur\ProfilController::class, 'update'])->name('profil.update');
        Route::get('/logistique', [\App\Http\Controllers\Vendeur\LogistiqueController::class, 'show'])->name('logistique');
        Route::post('/logistique', [\App\Http\Controllers\Vendeur\LogistiqueController::class, 'update'])->name('logistique.update');

        // Devis & messages (DB partagée avec planetech-market-site)
        Route::get('/devis', [MessageController::class, 'index'])->name('devis');
        Route::get('/devis/{conversation}/messages', [MessageController::class, 'messages'])->name('devis.messages');
        Route::post('/devis/messages', [MessageController::class, 'store'])->name('devis.messages.store');
    });

    Route::view('/dashboard', 'vendeur.dashboard')->name('dashboard');
    Route::get('/catalogue', [ProductController::class, 'index'])->name('catalogue');
    Route::get('/produit-edit', [ProductController::class, 'create'])->name('produit-edit');
    Route::post('/produits', [ProductController::class, 'store'])->name('produits.store');
    Route::get('/produits/{product}/modifier', [ProductController::class, 'edit'])->name('produits.edit');
    Route::put('/produits/{product}', [ProductController::class, 'update'])->name('produits.update');
    Route::get('/commandes', [\App\Http\Controllers\Vendeur\CommandeController::class, 'index'])->name('commandes');
    Route::get('/commande-detail/{commande?}', [\App\Http\Controllers\Vendeur\CommandeController::class, 'show'])->name('commande-detail');
    Route::post('/commandes/{commande}/statut', [\App\Http\Controllers\Vendeur\CommandeController::class, 'avancer'])->name('commande.avancer');
    Route::view('/portefeuille', 'vendeur.portefeuille')->name('portefeuille');
    Route::view('/litiges', 'vendeur.litiges')->name('litiges');
});