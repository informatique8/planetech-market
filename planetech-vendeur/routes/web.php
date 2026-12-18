<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/vendeur/connexion');

Route::prefix('vendeur')->name('vendeur.')->group(function () {
    Route::view('/connexion', 'vendeur.connexion')->name('connexion');
    Route::view('/dashboard', 'vendeur.dashboard')->name('dashboard');
    Route::view('/activation', 'vendeur.activation')->name('activation');
    Route::view('/catalogue', 'vendeur.catalogue')->name('catalogue');
    Route::view('/produit-edit', 'vendeur.produit-edit')->name('produit-edit');
    Route::view('/commandes', 'vendeur.commandes')->name('commandes');
    Route::view('/commande-detail', 'vendeur.commande-detail')->name('commande-detail');
    Route::view('/devis', 'vendeur.devis')->name('devis');
    Route::view('/logistique', 'vendeur.logistique')->name('logistique');
    Route::view('/portefeuille', 'vendeur.portefeuille')->name('portefeuille');
    Route::view('/litiges', 'vendeur.litiges')->name('litiges');
    Route::view('/avis', 'vendeur.avis')->name('avis');
    Route::view('/profil', 'vendeur.profil')->name('profil');
});
