<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Création de catégories · Planetech Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
  @include('aside')
  <div class="main">
    <div class="top">
      <form action="{{ route('admin.vendeurs') }}">
        <input class="form-control" placeholder="Rechercher vendeur, commande, litige…">
      </form>
      <span class="ms-auto d-flex align-items-center gap-3">
        <a href="{{ route('admin.litiges') }}" class="position-relative text-dark fs-5">
          <i class="bi bi-bell"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
        </a>
        <span class="d-flex align-items-center gap-2">
          <span class="av">🛡️</span>
          <span class="lh-1"><b>Super Admin</b><br><small class="text-muted">Planetech</small></span>
        </span>
      </span>
    </div>

    <div class="content">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
          <h3 class="fw-bold mb-0">Création de catégories</h3>
          <small class="text-muted">Catégories générales compréhensibles par tous</small>
        </div>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
          {{ $categories->count() }} catégorie(s)
        </span>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="row g-3">
        <div class="col-lg-8">
          <div class="ca">
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th>Catégorie</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($categories as $category)
                    <tr>
                      <td>
                        <i class="bi bi-folder2-open text-success me-1"></i>
                        <b>{{ $category->name }}</b>
                      </td>
                      <td class="text-end text-nowrap">
                        <a href="{{ route('admin.categories', ['edit' => $category->id]) }}" class="btn btn-sm btn-outline-primary">
                          Modifier
                        </a>
                        @if(($category->children_count ?? 0) === 0)
                          <form
                            action="{{ route('admin.categories.destroy', $category) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Supprimer cette catégorie ?');"
                          >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                          </form>
                        @endif
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="2" class="text-center text-muted py-4">
                        Aucune catégorie enregistrée.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ca">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="mb-0">{{ $editingCategory ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}</h6>
              @if($editingCategory)
                <a href="{{ route('admin.categories') }}" class="small">Annuler</a>
              @endif
            </div>

            <form
              action="{{ $editingCategory ? route('admin.categories.update', $editingCategory) : route('admin.categories.store') }}"
              method="POST"
            >
              @csrf
              @if($editingCategory)
                @method('PUT')
              @endif

              <label class="form-label" for="category_name">Nom de la catégorie</label>
              <input
                id="category_name"
                type="text"
                name="name"
                list="generalCategoriesList"
                class="form-control mb-3"
                placeholder="Ex. Vêtements et accessoires"
                value="{{ old('name', $editingCategory?->name) }}"
                required
              >
              <datalist id="generalCategoriesList">
                <option value="Catégories pour vous">
                <option value="Vêtements et accessoires">
                <option value="Électronique grand public">
                <option value="Sports et divertissement">
                <option value="Bijoux, lunettes et montres">
                <option value="Emballage et impression">
                <option value="Maison et Jardin">
                <option value="Vêtements de sport et de plein air">
                <option value="Beauté">
                <option value="Chaussures et accessoires">
                <option value="Bagages, sacs et valises">
                <option value="Parents, enfants et jouets">
                <option value="Soins personnels et soins à domicile">
                <option value="Santé et médecine">
                <option value="Cadeaux et artisanat">
                <option value="Fournitures pour animaux de compagnie">
                <option value="Fournitures scolaires et de bureau">
              </datalist>

              <button type="submit" class="btn btn-g w-100">
                {{ $editingCategory ? 'Enregistrer' : 'Créer' }}
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>