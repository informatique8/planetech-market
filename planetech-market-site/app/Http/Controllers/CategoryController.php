<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request, ?string $slug = null)
    {
        $categories = Category::with('children')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $activeSlug = $slug ?: $request->string('categorie')->toString();
        $currentCategory = null;

        $productsQuery = Product::with('boutique')
            ->where('statut', '!=', 'brouillon');

        if ($activeSlug !== '') {
            $currentCategory = Category::with('children')
                ->where('slug', $activeSlug)
                ->where('is_active', true)
                ->first();

            $childTerms = $currentCategory?->children
                ? $currentCategory->children->flatMap(fn ($c) => [$c->name, $c->slug])->all()
                : [];

            $terms = collect([
                $activeSlug,
                str_replace('-', ' ', $activeSlug),
                $currentCategory?->name,
                $currentCategory?->slug,
                ...$childTerms,
            ])->filter()->map(fn ($v) => Str::lower(trim((string) $v)))->unique();

            $productsQuery->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $escaped = addcslashes($term, '%_\\');
                    $q->orWhereRaw('LOWER(COALESCE(categorie, "")) LIKE ?', ['%' . $escaped . '%'])
                        ->orWhereRaw('LOWER(COALESCE(sous_categorie, "")) LIKE ?', ['%' . $escaped . '%'])
                        ->orWhereRaw('LOWER(COALESCE(attributs, "")) LIKE ?', ['%' . $escaped . '%']);
                }
            });
        }

        $q = trim($request->string('q')->toString());

        $extraTerms = collect((array) $request->input('terms', []))
            ->map(fn ($t) => Str::lower(trim((string) $t)))
            ->filter(fn ($t) => mb_strlen($t) >= 2)
            ->unique()
            ->take(25);

        if ($q !== '' || $extraTerms->isNotEmpty()) {
            $searchTerms = $extraTerms->when($q !== '', fn ($c) => $c->prepend(Str::lower($q)))->unique();

            $productsQuery->where(function ($query) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $escaped = addcslashes($term, '%_\\');
                    $like = '%' . $escaped . '%';
                    $query->orWhereRaw('LOWER(COALESCE(nom, "")) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(marque, "")) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(sku, "")) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(categorie, "")) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(sous_categorie, "")) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(description, "")) LIKE ?', [$like]);
                }
            });
        }

        $ids = collect(explode(',', (string) $request->string('ids')))
            ->map(fn ($id) => (int) trim($id))
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        if ($ids->isNotEmpty()) {
            $productsQuery->whereIn('id', $ids);
            $driver = $productsQuery->getConnection()->getDriverName();
            if ($driver === 'mysql') {
                $placeholders = implode(',', array_fill(0, $ids->count(), '?'));
                $productsQuery->orderByRaw("FIELD(id, {$placeholders})", $ids->all());
            } else {
                $productsQuery->latest();
            }
        } else {
            $productsQuery->latest();
        }

        $products = $productsQuery->paginate(20)->withQueryString();

        return view('catalogue', [
            'categories' => $categories,
            'products' => $products,
            'currentCategory' => $currentCategory,
            'q' => $q,
        ]);
    }

    public function recherche(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
            'image_recherche' => ['nullable', 'file', 'image', 'max:5120'],
            'fichier_recherche' => ['nullable', 'file', 'max:5120', 'mimes:txt,csv,json,tsv,pdf,doc,docx'],
        ]);

        $q = trim((string) $request->input('q', ''));
        $termes = collect();
        $modeRecherche = 'texte';

        if ($q !== '') {
            $termes->push($q);
        }

        $motsClesFichier = [];
        if ($request->hasFile('fichier_recherche')) {
            $modeRecherche = 'fichier';
            $motsClesFichier = $this->extraireTermesFichier($request->file('fichier_recherche'));
            $termes = $termes->merge($motsClesFichier);
        }

        $scoresImage = [];
        if ($request->hasFile('image_recherche')) {
            $modeRecherche = 'image';
            $imageUpload = $request->file('image_recherche');
            $scoresImage = $this->rechercherParImage($imageUpload);

            $nomBase = pathinfo($imageUpload->getClientOriginalName(), PATHINFO_FILENAME);
            $motsImage = collect(preg_split('/[\s_\-]+/', Str::lower($nomBase)))
                ->filter(fn ($m) => mb_strlen($m) >= 3)
                ->reject(fn ($m) => in_array($m, ['img', 'photo', 'image', 'dsc', 'pxl', 'screenshot', 'capture']));
            $termes = $termes->merge($motsImage);
        }

        $termes = $termes->map(fn ($t) => trim((string) $t))
            ->filter(fn ($t) => mb_strlen($t) >= 2)
            ->unique()
            ->take(25)
            ->values();

        $categories = Category::with('children')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $query = Product::with('boutique')->where('statut', '!=', 'brouillon');

        if ($modeRecherche === 'image' && !empty($scoresImage)) {
            $idsTries = array_keys($scoresImage);
            $query->where(function ($sub) use ($idsTries, $termes) {
                $sub->whereIn('id', $idsTries);
                foreach ($termes as $terme) {
                    $escaped = addcslashes($terme, '%_\\');
                    $like = '%' . $escaped . '%';
                    $sub->orWhereRaw('LOWER(COALESCE(nom, "")) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(categorie, "")) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(description, "")) LIKE ?', [$like]);
                }
            });

            $collection = $query->get()->sortBy(fn ($p) => -($scoresImage[$p->id] ?? 0))->values();
            $page = $request->integer('page', 1);
            $products = new LengthAwarePaginator(
                $collection->forPage($page, 20),
                $collection->count(),
                20,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            if ($termes->isNotEmpty()) {
                $query->where(function ($sub) use ($termes) {
                    foreach ($termes as $terme) {
                        $escaped = addcslashes(Str::lower($terme), '%_\\');
                        $like = '%' . $escaped . '%';
                        $sub->orWhereRaw('LOWER(COALESCE(nom, "")) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(COALESCE(marque, "")) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(COALESCE(sku, "")) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(COALESCE(categorie, "")) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(COALESCE(sous_categorie, "")) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(COALESCE(description, "")) LIKE ?', [$like]);
                    }
                });
            }

            $products = $query->latest()->paginate(20)->withQueryString();
        }

        return view('catalogue', [
            'categories' => $categories,
            'products' => $products,
            'currentCategory' => null,
            'q' => $q,
            'modeRecherche' => $modeRecherche,
            'motsClesFichier' => $motsClesFichier,
        ]);
    }

    private function extraireTermesFichier(UploadedFile $fichier): array
    {
        $ext = strtolower($fichier->getClientOriginalExtension());
        $contenu = @file_get_contents($fichier->getRealPath()) ?: '';

        if (in_array($ext, ['txt', 'csv', 'tsv', 'json'])) {
            $texte = $contenu;
        } else {
            preg_match_all('/[\p{L}\p{N}\-_]{3,40}/u', $contenu, $matches);
            $texte = implode(' ', $matches[0] ?? []);
        }

        $tokens = preg_split('/[\s,;\|\t"\'\[\]\{\}:()]+/u', $texte) ?: [];

        return collect($tokens)
            ->map(fn ($t) => trim($t))
            ->filter(fn ($t) => mb_strlen($t) >= 2 && mb_strlen($t) <= 60)
            ->reject(fn ($t) => in_array(Str::lower($t), ['http', 'https', 'pdf', 'obj', 'endobj', 'null', 'true', 'false']))
            ->unique()
            ->take(30)
            ->values()
            ->all();
    }

    private function rechercherParImage(UploadedFile $upload): array
    {
        if (!function_exists('imagecreatefromstring')) {
            return [];
        }

        $sigUpload = $this->empreinteImage(@file_get_contents($upload->getRealPath()) ?: '');
        if (!$sigUpload) {
            return [];
        }

        $scores = [];
        $produits = Product::where('statut', '!=', 'brouillon')
            ->whereNotNull('images')
            ->select(['id', 'images'])
            ->get();

        foreach ($produits as $produit) {
            $imgs = is_array($produit->images) ? $produit->images : [];
            $meilleurScore = 0.0;

            foreach ($imgs as $chemin) {
                if (!is_string($chemin) || $chemin === '') {
                    continue;
                }
                $contenu = $this->lireFichierProduit($chemin);
                if (!$contenu) {
                    continue;
                }
                $sigProduit = $this->empreinteImage($contenu);
                if (!$sigProduit) {
                    continue;
                }
                $similarite = $this->comparerEmpreintes($sigUpload, $sigProduit);
                if ($similarite > $meilleurScore) {
                    $meilleurScore = $similarite;
                }
            }

            if ($meilleurScore >= 0.45) {
                $scores[$produit->id] = $meilleurScore;
            }
        }

        arsort($scores);
        return array_slice($scores, 0, 40, true);
    }

    private function lireFichierProduit(string $chemin): ?string
    {
        if (Str::startsWith($chemin, ['http://', 'https://'])) {
            return null;
        }
        $clean = ltrim($chemin, '/');
        if (Storage::disk('public')->exists($clean)) {
            return Storage::disk('public')->get($clean);
        }
        $publicPath = public_path($clean);
        if (is_file($publicPath)) {
            return @file_get_contents($publicPath) ?: null;
        }
        return null;
    }

    private function empreinteImage(string $raw): ?array
    {
        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return null;
        }

        $w = 8;
        $h = 8;
        $thumb = imagecreatetruecolor($w, $h);
        imagecopyresampled($thumb, $src, 0, 0, 0, 0, $w, $h, imagesx($src), imagesy($src));

        $gris = [];
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgb = imagecolorat($thumb, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $gris[] = (int) round(0.299 * $r + 0.587 * $g + 0.114 * $b);
            }
        }

        imagedestroy($thumb);
        imagedestroy($src);

        $moyenne = array_sum($gris) / count($gris);
        return array_map(fn ($val) => $val >= $moyenne ? 1 : 0, $gris);
    }

    private function comparerEmpreintes(array $a, array $b): float
    {
        $total = min(count($a), count($b));
        if ($total === 0) {
            return 0.0;
        }
        $identiques = 0;
        for ($i = 0; $i < $total; $i++) {
            if ($a[$i] === $b[$i]) {
                $identiques++;
            }
        }
        return $identiques / $total;
    }
}