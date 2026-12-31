<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use App\Models\Acheteur;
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
            $query = Acheteur::query();

            if (Schema::hasTable('litiges') && method_exists(Acheteur::class, 'litiges')) {
                $litigeFk = collect(['acheteur_id', 'user_id', 'client_id', 'buyer_id'])
                    ->first(fn ($col) => Schema::hasColumn('litiges', $col));
                if ($litigeFk) {
                    $query->withCount('litiges');
                }
            }

            $acheteurs = $query->latest()->paginate(20);

            $commandesParAcheteur = collect();

            if (Schema::hasTable('commandes') && $acheteurs->isNotEmpty()) {
                $ids = $acheteurs->pluck('id')->filter()->all();
                $emails = $acheteurs->pluck('email')
                    ->filter()
                    ->map(fn ($e) => mb_strtolower(trim($e)))
                    ->unique()
                    ->values()
                    ->all();

                $commandesRows = DB::table('commandes')
                    ->where(function ($q) use ($ids, $emails) {
                        if (!empty($ids)) {
                            $q->whereIn('user_id', $ids);
                        }
                        if (!empty($emails)) {
                            $q->orWhereIn(DB::raw('LOWER(TRIM(email))'), $emails);
                        }
                    })
                    ->orderByDesc('id')
                    ->get();

                // Chargement des boutiques indexées par user_id (car vendeur_id -> users.id)
                $boutiquesByUserId = collect();
                $nomBoutiqueCol = null;

                if (Schema::hasTable('boutiques')) {
                    $bCols = Schema::getColumnListing('boutiques');
                    $nomBoutiqueCol = collect(['nom', 'nom_boutique', 'raison_sociale', 'enseigne'])
                        ->first(fn ($col) => in_array($col, $bCols, true));

                    if ($nomBoutiqueCol && in_array('user_id', $bCols, true)) {
                        $boutiquesByUserId = DB::table('boutiques')
                            ->get()
                            ->groupBy('user_id')
                            ->map->first();
                    }
                }

                // Fallback via commande_lignes -> products.user_id si vendeur_id est null
                $lignesBoutiquesMap = collect();
                if (
                    Schema::hasTable('commande_lignes')
                    && Schema::hasTable('products')
                    && $commandesRows->isNotEmpty()
                ) {
                    $cmdIds = $commandesRows->pluck('id')->all();
                    $lignesBoutiquesMap = DB::table('commande_lignes')
                        ->join('products', 'commande_lignes.produit_id', '=', 'products.id')
                        ->whereIn('commande_lignes.commande_id', $cmdIds)
                        ->select('commande_lignes.commande_id', 'products.user_id')
                        ->get()
                        ->groupBy('commande_id');
                }

                $byKey = collect();
                $acheteursByEmail = $acheteurs->keyBy(fn ($a) => mb_strtolower(trim((string) $a->email)));

                foreach ($commandesRows as $cmd) {
                    $boutiqueNom = null;

                    if (!empty($cmd->vendeur_id) && $nomBoutiqueCol) {
                        $b = $boutiquesByUserId->get($cmd->vendeur_id);
                        $boutiqueNom = $b?->{$nomBoutiqueCol} ?? null;
                    }

                    if (!$boutiqueNom && $lignesBoutiquesMap->has($cmd->id) && $nomBoutiqueCol) {
                        $names = collect($lignesBoutiquesMap->get($cmd->id))
                            ->map(fn ($r) => optional($boutiquesByUserId->get($r->user_id))->{$nomBoutiqueCol})
                            ->filter()
                            ->unique()
                            ->values();
                        $boutiqueNom = $names->isNotEmpty() ? $names->implode(', ') : null;
                    }

                    $entry = [
                        'id' => $cmd->id,
                        'ref' => $cmd->reference ?: ('#' . $cmd->id),
                        'boutique' => $boutiqueNom ?: 'Boutique non précisée',
                        'montant' => (float) ($cmd->total_articles ?? 0) + (float) ($cmd->frais_livraison ?? 0),
                        'statut' => $cmd->statut ?? 'nouvelle',
                    ];

                    $emailNorm = mb_strtolower(trim((string) ($cmd->email ?? '')));
                    $acheteurMatch = $acheteursByEmail->get($emailNorm);
                    $ownerId = $acheteurMatch?->id ?? $cmd->user_id;

                    if ($ownerId) {
                        $current = $byKey->get($ownerId, collect());
                        if (!$current->contains('id', $cmd->id)) {
                            $current->push($entry);
                            $byKey->put($ownerId, $current);
                        }
                    }
                }

                $commandesParAcheteur = $byKey;
            }

            return view('admin-acheteurs', compact('acheteurs', 'commandesParAcheteur'));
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

        Route::get('/commandes', function (Request $request) {
            $commandes = collect();
            $boutiquesParUserId = collect();
            $lignesBoutiquesParCommande = collect();

            if (Schema::hasTable('commandes')) {
                $query = DB::table('commandes');

                $statut = (string) $request->get('statut', 'toutes');
                if ($statut !== '' && $statut !== 'toutes') {
                    $mapStatut = [
                        'payee' => 'pay',
                        'en_preparation' => 'prep',
                        'expediee' => 'exped',
                        'livree' => 'livr',
                        'litige' => 'litige',
                    ];
                    $needle = $mapStatut[$statut] ?? $statut;
                    $query->where('statut', 'like', "%{$needle}%");
                }

                $q = trim((string) $request->get('q', ''));
                if ($q !== '') {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('reference', 'like', "%{$q}%")
                            ->orWhere('prenom', 'like', "%{$q}%")
                            ->orWhere('nom', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                    });
                }

                $commandes = $query->orderByDesc('id')->paginate(25)->withQueryString();

                if (Schema::hasTable('boutiques')) {
                    $bCols = Schema::getColumnListing('boutiques');
                    $nomCol = collect(['nom', 'nom_boutique', 'raison_sociale', 'enseigne'])
                        ->first(fn ($c) => in_array($c, $bCols, true));

                    if ($nomCol && in_array('user_id', $bCols, true)) {
                        $boutiquesParUserId = DB::table('boutiques')
                            ->get()
                            ->groupBy('user_id')
                            ->map->first();
                    }
                }

                $cmdIds = $commandes->pluck('id')->filter()->all();
                if (!empty($cmdIds) && Schema::hasTable('commande_lignes') && Schema::hasTable('products')) {
                    $nomCol = collect(['nom', 'nom_boutique', 'raison_sociale', 'enseigne'])
                        ->first(fn ($c) => Schema::hasTable('boutiques') && Schema::hasColumn('boutiques', $c));

                    if ($nomCol) {
                        $rows = DB::table('commande_lignes')
                            ->join('products', 'commande_lignes.produit_id', '=', 'products.id')
                            ->leftJoin('boutiques', 'boutiques.user_id', '=', 'products.user_id')
                            ->whereIn('commande_lignes.commande_id', $cmdIds)
                            ->select('commande_lignes.commande_id', "boutiques.{$nomCol} as boutique_nom")
                            ->get();

                        $lignesBoutiquesParCommande = $rows
                            ->groupBy('commande_id')
                            ->map(fn ($grp) => $grp->pluck('boutique_nom')->filter()->unique()->values());
                    }
                }
            }

            return view('admin-commandes', compact(
                'commandes',
                'boutiquesParUserId',
                'lignesBoutiquesParCommande'
            ));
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