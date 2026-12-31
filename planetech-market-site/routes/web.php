<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\CatalogueAttributeController;

// ---------- Pages simples ----------
Route::view('/', 'index')->name('accueil');

Route::get('/boutiques', function () {
    $boutiques = \App\Models\Boutique::with(['user', 'produits'])
        ->where('statut', 'actif')->latest()->paginate(12);

    return view('boutiques', compact('boutiques'));
})->name('boutiques');

Route::get('/boutique/{boutique}', function (\App\Models\Boutique $boutique) {
    abort_unless($boutique->statut === 'actif', 404);

    return view('boutique', ['boutique' => $boutique->load(['user', 'produits'])]);
})->name('boutique');

// ---------- Authentification vendeur ----------
Route::view('/connexion', 'connexion')->name('connexion');
Route::view('/inscription', 'inscription')->name('inscription');
Route::post('/connexion', [LoginController::class, 'login'])->name('connexion.login');
Route::post('/inscription', [RegisterController::class, 'register'])->name('inscription.register');

Route::post('/deconnexion', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('deconnexion');

// ---------- OAuth ----------
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('social.redirect');

Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('social.callback');

// ---------- Espace vendeur ----------
Route::middleware('auth')->group(function () {
    Route::view('/vendeur-dashboard', 'vendeur-dashboard')->name('vendeur.dashboard');
    Route::view('/vendeur-dashboard-actif', 'vendeur-dashboard-actif')->name('vendeur.dashboard.actif');
});

// ---------- Boutiques statiques ----------
Route::get('/boutique-v{n}', function ($n) {
    return view("boutique-v$n");
})->where('n', '[1-6]');

// ---------- Chat (acheteurs) ----------
Route::middleware('auth:acheteur')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::get('/chat/{conversation}/messages', [ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/messages', [ChatController::class, 'store'])->name('chat.messages.store');

    Route::get('/chat-v{n}', function ($n) {
        return redirect()->route('chat', ['conversation' => $n]);
    })->where('n', '[1-6]');
});

// ---------- Catalogue & filtrage ----------
Route::get('/catalogue', [CategoryController::class, 'index'])
    ->middleware(\App\Http\Middleware\EnregistrerRecherche::class)
    ->name('catalogue');

Route::post('/catalogue/recherche', [CategoryController::class, 'recherche'])
    ->name('catalogue.recherche');

Route::get('/catalogue/{slug}', [CategoryController::class, 'index'])
    ->name('catalogue.categorie');

Route::get('/catalogue/{categorySlug}/{attributeSlug}', [CatalogueAttributeController::class, 'show'])
    ->name('catalogue.attribute');

// ---------- Produits ----------
Route::get('/produit-{id}', function ($id) {
    $produit = \App\Models\Product::findOrFail($id);

    $historique = collect(explode(',', (string) request()->cookie('historique')))
        ->filter()->reject(fn ($v) => $v == $id)->prepend($id)->take(10)->implode(',');

    return response()->view('produit', ['produit' => $produit])
        ->cookie('historique', $historique, 60 * 24 * 30);
})->where('id', '[0-9]+');

// ---------- Avis ----------
Route::post('/boutique/{boutique}/avis', [\App\Http\Controllers\AvisController::class, 'store'])
    ->middleware('throttle:5,1')->name('boutique.avis');

// ---------- Panier et commande ----------
Route::controller(\App\Http\Controllers\PanierController::class)->group(function () {
    Route::get('/panier', 'voir')->name('panier');
    Route::post('/panier/ajouter/{produit}', 'ajouter')->name('panier.ajouter');
    Route::post('/panier/livraison', 'livraison')->name('panier.livraison');
    Route::post('/panier/commander', 'commander')->middleware('throttle:5,1')->name('panier.commander');
    Route::post('/panier/{cle}', 'modifier')->name('panier.modifier');
});

// ---------- Comptes acheteurs ----------
Route::controller(\App\Http\Controllers\AcheteurController::class)
    ->prefix('acheteur')->name('acheteur.')->middleware('throttle:10,1')->group(function () {
        Route::post('/verifier', 'verifier')->name('verifier');
        Route::post('/connexion', 'connexion')->name('connexion');
        Route::post('/inscription', 'inscription')->name('inscription');
        Route::post('/deconnexion', 'deconnexion')->name('deconnexion');
    });