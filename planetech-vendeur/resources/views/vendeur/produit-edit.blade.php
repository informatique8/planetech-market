<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ajouter / modifier un produit · Espace vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">

    <style>
        /* Style propre au formulaire produit */
        .pe .ca h6 {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: .9rem;
            padding-bottom: .6rem;
            border-bottom: 1px solid rgba(0, 0, 0, .08);
            font-weight: 700;
        }

        .pe .ca h6 i {
            opacity: .7;
        }

        .pe .form-label {
            margin-bottom: .25rem;
            font-size: .8rem;
            font-weight: 600;
        }

        .pe .form-control,
        .pe .form-select {
            font-size: .9rem;
        }

        .pe .tbl th,
        .pe .tbl td {
            padding: .35rem .4rem;
        }

        .pe .tbl th {
            font-size: .75rem;
        }

        .pe .sticky-col {
            position: sticky;
            top: 1rem;
        }

        .pe .btn-supprimer-ligne {
            padding: .1rem .5rem;
            line-height: 1.2;
        }

        .pe .ajout-ligne {
            margin-top: .5rem;
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="shell">

    {{-- ===== MENU LATÉRAL ===== --}}
    @include('partials.sidebar')

    <div class="main">

        {{-- ===== BARRE DU HAUT ===== --}}
        <div class="top">
            <form action="{{ route('vendeur.commandes') }}">
                <input class="form-control" placeholder="Rechercher commande, produit, acheteur…">
            </form>

            <span class="ms-auto d-flex align-items-center gap-3">

                <span class="d-none d-md-block">
                    <span class="pill p-ok">Boutique visible</span>
                    <span class="pill p-w">Or · Confiance</span>
                </span>

                <a href="{{ route('vendeur.devis') }}" class="position-relative text-dark fs-5">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                </a>

                <span class="d-flex align-items-center gap-2">
                    <span class="av">☀️</span>
                    <span class="lh-1">
                        <b>SolarTech Cotonou</b><br>
                        <small class="text-muted">Cadjèhoun, Cotonou</small>
                    </span>
                </span>

            </span>
        </div>

        {{-- ===== CONTENU ===== --}}
        <div class="content pe">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h3 class="fw-bold mb-0">Ajouter / modifier un produit</h3>
                    <small class="text-muted">Catégorie, attributs, variantes, MOQ, échantillon et prix dégressifs</small>
                </div>
                <a class="btn btn-sm btn-o" href="{{ route('vendeur.catalogue') }}">← Catalogue</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i> Veuillez corriger les champs signalés en rouge.
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data"
            action="{{ isset($product) ? route('vendeur.produits.update', $product) : route('vendeur.produits.store') }}">
            @csrf
            @isset($product) @method('PUT') @endisset

                <div class="row g-3">

                    {{-- ===== COLONNE GAUCHE ===== --}}
                    <div class="col-lg-8">

                        <div class="d-flex flex-column gap-3">

                            {{-- Informations --}}
                            <div class="ca">
                                <h6><i class="bi bi-info-circle"></i> Informations</h6>

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">Nom du produit</label>
                                        <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" placeholder="Caméra solaire 4G extérieure 2K">
                                        @error('nom') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Marque</label>
                                        <input type="text" name="marque" class="form-control" value="{{ old('marque') }}" placeholder="SolarEye">
                                        @error('marque') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Référence SKU</label>
                                        <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" placeholder="SE-4G-2K">
                                        @error('sku') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Catégorie</label>
                                        <select name="categorie" id="categorie" class="form-select">
                                            <option value="">-- Choisir une catégorie --</option>
                                            @foreach ($arbre as $nom => $enfants)
                                            <option value="{{ $nom }}" @selected(old('categorie') == $nom)>{{ $nom }}</option>
                                            @endforeach
                                        </select>
                                        @error('categorie') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Sous-catégorie</label>
                                        <select name="sous_categorie" id="sous_categorie" class="form-select" data-old="{{ old('sous_categorie') }}" disabled></select>
                                        @error('sous_categorie') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Attribut</label>
                                        <select name="attribut" id="attribut" class="form-select" data-old="{{ old('attribut') }}" disabled></select>
                                        @error('attribut') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                </div>
                            </div>

                            {{-- Attributs de la catégorie --}}
                            <div class="ca">
                                <h6><i class="bi bi-sliders"></i> Attributs de la catégorie</h6>

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">Résolution</label>
                                        <input type="text" class="form-control" value="2K (3 Mp)" placeholder="2K (3 Mp)">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Capacité batterie</label>
                                        <input type="text" class="form-control" value="15 000 mAh" placeholder="15 000 mAh">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Puissance panneau</label>
                                        <input type="text" class="form-control" value="10 W" placeholder="10 W">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Connectivité</label>
                                        <input type="text" class="form-control" value="4G / WiFi" placeholder="4G / WiFi">
                                    </div>

                                </div>
                            </div>

                            {{-- Variantes --}}
                            <div class="ca">
                                <h6><i class="bi bi-palette"></i> Variantes (prix et stock)</h6>

                                @error('variantes') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror
                                @if ($errors->has('variantes.*'))
                                    <small class="text-danger d-block mb-2">Vérifiez les variantes : le nom et le stock sont obligatoires.</small>
                                @endif

                                <div class="table-responsive">
                                    <table class="tbl">
                                        <thead>
                                            <tr>
                                                <th>Variante</th>
                                                <th>Supplément (F)</th>
                                                <th>Stock</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="variantes-corps">

                                            @foreach (old('variantes', [['nom' => '', 'supplement' => '', 'stock' => '']]) as $i => $variante)
                                                <tr>
                                                    <td><input type="text" name="variantes[{{ $i }}][nom]" class="form-control form-control-sm" value="{{ $variante['nom'] ?? '' }}" placeholder="Blanc"></td>
                                                    <td><input type="number" name="variantes[{{ $i }}][supplement]" class="form-control form-control-sm" value="{{ $variante['supplement'] ?? '' }}" placeholder="0"></td>
                                                    <td><input type="number" name="variantes[{{ $i }}][stock]" class="form-control form-control-sm" value="{{ $variante['stock'] ?? '' }}" placeholder="120"></td>
                                                    <td><button type="button" class="btn btn-sm btn-o btn-supprimer-ligne">×</button></td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>

                                <template id="variante-modele">
                                    <tr>
                                        <td><input type="text" name="variantes[__INDEX__][nom]" class="form-control form-control-sm" placeholder="Blanc"></td>
                                        <td><input type="number" name="variantes[__INDEX__][supplement]" class="form-control form-control-sm" placeholder="0"></td>
                                        <td><input type="number" name="variantes[__INDEX__][stock]" class="form-control form-control-sm" placeholder="120"></td>
                                        <td><button type="button" class="btn btn-sm btn-o btn-supprimer-ligne">×</button></td>
                                    </tr>
                                </template>

                                <button type="button" id="ajouter-variante" class="btn btn-link p-0 ajout-ligne">+ Ajouter une variante</button>
                            </div>

                            {{-- Prix dégressifs --}}
                            <div class="ca">
                                <h6><i class="bi bi-percent"></i> Prix dégressifs</h6>

                                @error('prix_degressifs') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror
                                @if ($errors->has('prix_degressifs.*'))
                                    <small class="text-danger d-block mb-2">Vérifiez les paliers : la quantité de départ et le prix sont obligatoires.</small>
                                @endif

                                <div class="table-responsive">
                                    <table class="tbl">
                                        <thead>
                                            <tr>
                                                <th>Quantité de</th>
                                                <th>à</th>
                                                <th>Prix unitaire (F)</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="paliers-corps">

                                            @foreach (old('prix_degressifs', [['min' => '', 'max' => '', 'prix' => '']]) as $i => $palier)
                                                <tr>
                                                    <td><input type="number" name="prix_degressifs[{{ $i }}][min]" class="form-control form-control-sm" value="{{ $palier['min'] ?? '' }}" placeholder="2"></td>
                                                    <td><input type="number" name="prix_degressifs[{{ $i }}][max]" class="form-control form-control-sm" value="{{ $palier['max'] ?? '' }}" placeholder="9"></td>
                                                    <td><input type="number" name="prix_degressifs[{{ $i }}][prix]" class="form-control form-control-sm" value="{{ $palier['prix'] ?? '' }}" placeholder="65000"></td>
                                                    <td><button type="button" class="btn btn-sm btn-o btn-supprimer-ligne">×</button></td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>

                                <template id="palier-modele">
                                    <tr>
                                        <td><input type="number" name="prix_degressifs[__INDEX__][min]" class="form-control form-control-sm" placeholder="2"></td>
                                        <td><input type="number" name="prix_degressifs[__INDEX__][max]" class="form-control form-control-sm" placeholder="9"></td>
                                        <td><input type="number" name="prix_degressifs[__INDEX__][prix]" class="form-control form-control-sm" placeholder="65000"></td>
                                        <td><button type="button" class="btn btn-sm btn-o btn-supprimer-ligne">×</button></td>
                                    </tr>
                                </template>

                                <button type="button" id="ajouter-palier" class="btn btn-link p-0 ajout-ligne">+ Ajouter un palier</button>
                            </div>

                        </div>
                    </div>

                    {{-- ===== COLONNE DROITE (reste visible au défilement) ===== --}}
                    <div class="col-lg-4">

                        <div class="sticky-col d-flex flex-column gap-3">

                            {{-- Médias --}}
                            <div class="ca">
                                <h6><i class="bi bi-images"></i> Médias</h6>

                                <label class="form-label">Images HD <span class="text-danger">*</span></label>
                                <input type="file" name="images[]" class="form-control" multiple accept="image/*" @required(! isset($product))>
                                <small class="text-muted d-block mt-1">Au moins 1 image · 5 Mo max chacune</small>
                                @error('images') <small class="text-danger d-block">{{ $message }}</small> @enderror
                                @error('images.*') <small class="text-danger d-block">{{ $message }}</small> @enderror

                                <label class="form-label mt-3">Vidéo de démonstration</label>
                                <input type="file" name="video" class="form-control" accept="video/*">
                                <small class="text-muted d-block mt-1">Facultative · 50 Mo max</small>
                                @error('video') <small class="text-danger d-block">{{ $message }}</small> @enderror
                            </div>

                            {{-- Vente --}}
                            <div class="ca">
                                <h6><i class="bi bi-cart-check"></i> Vente</h6>

                                <label class="form-label">MOQ (quantité minimale)</label>
                                <input type="number" name="moq" class="form-control" value="{{ old('moq', 1) }}">
                                @error('moq') <small class="text-danger d-block">{{ $message }}</small> @enderror

                                <div class="form-check form-switch mt-3 mb-2">
                                    <input class="form-check-input" type="checkbox" name="echantillon_autorise" value="1" id="s1" @checked(old('echantillon_autorise', ! $errors->any()))>
                                    <label class="form-check-label" for="s1">Échantillon autorisé</label>
                                </div>

                                <label class="form-label">Prix échantillon (F)</label>
                                <input type="number" name="prix_echantillon" class="form-control" value="{{ old('prix_echantillon') }}">
                                @error('prix_echantillon') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            {{-- Actions --}}
                            <div class="d-grid gap-2">
                                <button class="btn btn-g" type="submit" name="action" value="soumettre">Soumettre à la modération</button>
                                <button class="btn btn-o" type="submit" name="action" value="brouillon">Enregistrer en brouillon</button>
                            </div>

                        </div>

                    </div>

                </div>
            </form>

        </div>
    </div>

</div>

<script>
    function brancherLignes(boutonId, corpsId, modeleId) {
        const corps = document.getElementById(corpsId);
        const modele = document.getElementById(modeleId);
        let index = Date.now();

        document.getElementById(boutonId).addEventListener('click', () => {
            corps.insertAdjacentHTML('beforeend', modele.innerHTML.replaceAll('__INDEX__', index++));
        });

        corps.addEventListener('click', (e) => {
            const bouton = e.target.closest('.btn-supprimer-ligne');
            if (bouton) {
                bouton.closest('tr').remove();
            }
        });
    }

    brancherLignes('ajouter-variante', 'variantes-corps', 'variante-modele');
    brancherLignes('ajouter-palier', 'paliers-corps', 'palier-modele');

    const arbre = @json($arbre);
const categorie = document.getElementById('categorie');
const sousCategorie = document.getElementById('sous_categorie');
const attribut = document.getElementById('attribut');

function remplir(select, valeurs, texte, choix = '') {
    select.replaceChildren(new Option(texte, ''));
    valeurs.forEach(v => select.add(new Option(v, v, false, v === choix)));
    select.disabled = valeurs.length === 0;
}

function majSousCategories(choix = '') {
    remplir(sousCategorie, Object.keys(arbre[categorie.value] || {}), '-- Choisir une sous-catégorie --', choix);
}

function majAttributs(choix = '') {
    const liste = (arbre[categorie.value] || {})[sousCategorie.value] || [];
    remplir(attribut, liste, '-- Choisir un attribut --', choix);
}

categorie.addEventListener('change', () => { majSousCategories(); majAttributs(); });
sousCategorie.addEventListener('change', () => majAttributs());

majSousCategories(sousCategorie.dataset.old);
majAttributs(attribut.dataset.old);
</script>

</body>

</html>
