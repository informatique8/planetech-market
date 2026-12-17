<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::get('/connexion', function () {
        return view('admin-connexion');
    })->name('admin.connexion');

    Route::get('/dashboard', function () {
        return view('admin-dashboard');
    })->name('admin.dashboard');

    Route::get('/acheteurs', function () {
        return view('admin-acheteurs');
    })->name('admin.acheteurs');

    Route::get('/avis', function () {
        return view('admin-avis');
    })->name('admin.avis');

    Route::get('/categories', function () {
        return view('admin-categories');
    })->name('admin.categories');

    Route::get('/commandes', function () {
        return view('admin-commandes');
    })->name('admin.commandes');

    Route::get('/finance', function () {
        return view('admin-finance');
    })->name('admin.finance');

    Route::get('/litiges', function () {
        return view('admin-litiges');
    })->name('admin.litiges');

    Route::get('/litiges/{id}', function ($id) {
        return view('admin-litige-detail', ['id' => $id]);
    })->name('admin.litige.detail');

    Route::get('/logistique', function () {
        return view('admin-logistique');
    })->name('admin.logistique');

    Route::get('/parametres', function () {
        return view('admin-parametres');
    })->name('admin.parametres');

    Route::get('/produits', function () {
        return view('admin-produits');
    })->name('admin.produits');

    Route::get('/retraits', function () {
        return view('admin-retraits');
    })->name('admin.retraits');

    Route::get('/vendeurs', function () {
        return view('admin-vendeurs');
    })->name('admin.vendeurs');

    Route::get('/vendeurs/{id}', function ($id) {
        return view('admin-vendeur-detail', ['id' => $id]);
    })->name('admin.vendeur.detail');
});