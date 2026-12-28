<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
<<<<<<< HEAD
=======
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\CatalogueAttributeController;
>>>>>>> bbdd863 (feat: mise à jour planetech-market-site)

// ---------- Pages simples ----------
Route::view('/', 'index')->name('accueil');
Route::view('/connexion', 'connexion')->name('connexion');
Route::view('/inscription', 'inscription')->name('inscription');
Route::view('/panier', 'panier')->name('panier');
Route::view('/boutiques', 'boutiques')->name('boutiques');

Route::post('/connexion', [LoginController::class, 'login'])
    ->name('connexion.login');
Route::post('/inscription', [RegisterController::class, 'register'])
<<<<<<< HEAD
    ->name('inscription.register');    
    Route::post('/deconnexion', [LoginController::class, 'logout'])
=======
    ->name('inscription.register');
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->name('social.callback');
Route::post('/deconnexion', [LoginController::class, 'logout'])
>>>>>>> bbdd863 (feat: mise à jour planetech-market-site)
    ->name('deconnexion');

// ---------- Espace vendeur ----------
Route::view('/vendeur-dashboard', 'vendeur-dashboard')->name('vendeur.dashboard');
Route::view('/vendeur-dashboard-actif', 'vendeur-dashboard-actif')->name('vendeur.dashboard.actif');

// ---------- Boutiques : /boutique-v1 ... /boutique-v6 ----------
Route::get('/boutique-v{n}', function ($n) {
    return view("boutique-v$n");
})->where('n', '[1-6]');

// ---------- Chat : /chat-v1 ... /chat-v6 ----------
Route::get('/chat-v{n}', function ($n) {
    return view("chat-v$n");
})->where('n', '[1-6]');

<<<<<<< HEAD
// ---------- Catégories : /catalogue-c0 ... /catalogue-c5 ----------
Route::get('/catalogue-c{c}', [CategoryController::class, 'index'])
    ->where('c', '[0-5]');

// ---------- Sous-catégories : /catalogue-c0-s0 ... /catalogue-c5-s5 ----------
Route::get('/catalogue-c{c}-s{s}', [CategoryController::class, 'subcategory'])
    ->where(['c' => '[0-5]', 's' => '[0-5]']);

// ---------- Produits : /produit-1 ... /produit-50 ----------
=======
// ---------- Catalogue & filtrage multi-critères ----------
Route::get('/catalogue', [CategoryController::class, 'index'])
    ->name('catalogue');

Route::get('/catalogue/{categorySlug}/{attributeSlug}', [CatalogueAttributeController::class, 'show'])
    ->name('catalogue.attribute');

Route::get('/catalogue/{slug}', [CategoryController::class, 'index'])
    ->name('catalogue.categorie');

// ---------- Produits : /produit-{id} ----------
>>>>>>> bbdd863 (feat: mise à jour planetech-market-site)
Route::get('/produit-{id}', function ($id) {
    $produit = \App\Models\Product::findOrFail($id);
    return view('produit', ['produit' => $produit]);
})->where('id', '[0-9]+');