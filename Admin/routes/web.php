<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BoutiqueController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\AvisController;
use App\Http\Controllers\Admin\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    // Authentification admin (accès public)
    Route::get('/connexion', [AuthController::class, 'showLoginForm'])->name('admin.connexion');
    Route::post('/connexion', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('admin.connexion.submit');

    // Espace admin protégé
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/deconnexion', [AuthController::class, 'logout'])->name('admin.deconnexion');

        Route::get('/dashboard', function () {
            return view('admin-dashboard');
        })->name('admin.dashboard');

        Route::get('/acheteurs', function () {
            return view('admin-acheteurs');
        })->name('admin.acheteurs');

        // Avis vérifiés (contrôleur)
        Route::get('/avis', [AvisController::class, 'index'])->name('admin.avis');
        Route::patch('/avis/{avis}/masquer', [AvisController::class, 'masquer'])->name('admin.avis.masquer');
        Route::patch('/avis/{avis}/restaurer', [AvisController::class, 'restaurer'])->name('admin.avis.restaurer');

        // Sous-catégories (contrôleur)
        Route::delete('/sous_categories/attributs/{attribute}', [SubCategoryController::class, 'destroyAttribute'])
            ->name('admin.sous_categories.attributes.destroy');
        Route::get('/sous_categories', [SubCategoryController::class, 'index'])->name('admin.sous_categories');
        Route::post('/sous_categories', [SubCategoryController::class, 'store'])->name('admin.sous_categories.store');
        Route::put('/sous_categories/{category}', [SubCategoryController::class, 'update'])->name('admin.sous_categories.update');
        Route::delete('/sous_categories/{category}', [SubCategoryController::class, 'destroy'])->name('admin.sous_categories.destroy');

        // Catégories générales (contrôleur)
        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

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

        // Vendeurs & dossiers boutiques (contrôleur)
        Route::get('/vendeurs', [BoutiqueController::class, 'index'])->name('admin.vendeurs');
        Route::get('/vendeurs/{boutique}', [BoutiqueController::class, 'show'])->name('admin.vendeur.detail');
        Route::get('/vendeurs/{boutique}/fichier/{type}', [BoutiqueController::class, 'fichier'])
            ->whereIn('type', ['rccm', 'identite', 'ifu'])
            ->name('admin.vendeur.fichier');
        Route::post('/vendeurs/{boutique}/valider', [BoutiqueController::class, 'valider'])->name('admin.vendeur.valider');
        Route::post('/vendeurs/{boutique}/rejeter', [BoutiqueController::class, 'rejeter'])->name('admin.vendeur.rejeter');
        Route::patch('/vendeurs/{boutique}/suspendre', [BoutiqueController::class, 'suspendre'])->name('admin.vendeur.suspendre');
    });
});