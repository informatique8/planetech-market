<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

// ---------- Pages simples ----------
Route::view('/', 'index')->name('accueil');
Route::view('/connexion', 'connexion')->name('connexion');
Route::view('/inscription', 'inscription')->name('inscription');
Route::view('/panier', 'panier')->name('panier');
Route::view('/catalogue', 'catalogue')->name('catalogue');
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
Route::get('/catalogue-c{c}', function ($c) {
    return view("catalogue-c$c");
})->where('c', '[0-5]');

// ---------- Sous-catégories : /catalogue-c0-s0 ... /catalogue-c5-s5 ----------
Route::get('/catalogue-c{c}-s{s}', function ($c, $s) {
    return view("catalogue-c$c-s$s");
})->where(['c' => '[0-5]', 's' => '[0-5]']);

// ---------- Produits : /produit-1 ... /produit-50 ----------
Route::get('/produit-{id}', function ($id) {
    abort_unless(View::exists("produit-$id"), 404);
    return view("produit-$id");
})->where('id', '[0-9]+');