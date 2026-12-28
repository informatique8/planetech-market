<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SocialAuthController;

// ---------- Pages simples ----------
Route::view('/', 'index')->name('accueil');
Route::view('/connexion', 'connexion')->name('connexion');

Route::post('/connexion', [LoginController::class, 'login'])
    ->name('connexion.login');
Route::post('/inscription', [RegisterController::class, 'register'])
    ->name('inscription.register');  
    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->name('social.redirect');

Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->name('social.callback');  
    Route::post('/deconnexion', [LoginController::class, 'logout'])
    ->name('deconnexion');
Route::view('/inscription', 'inscription')->name('inscription');
Route::view('/panier', 'panier')->name('panier');
Route::get('/catalogue', [CategoryController::class, 'index'])
    ->name('catalogue');
Route::view('/boutiques', 'boutiques')->name('boutiques');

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

// ---------- Catégories : /catalogue-c0 ... /catalogue-c5 ----------
Route::get('/catalogue/{slug}', [CategoryController::class, 'index'])
    ->name('catalogue.categorie');

Route::get('/catalogue/{slug}/{sousSlug}', [CategoryController::class, 'subcategory'])
    ->name('catalogue.sous_categorie');

// ---------- Produits : /produit-1 ... /produit-50 ----------
Route::get('/produit-{id}', function ($id) {
    abort_unless(View::exists("produit-$id"), 404);
    return view("produit-$id");
})->where('id', '[0-9]+');


















