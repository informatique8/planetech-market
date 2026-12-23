<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sous-catégories (4 niveaux max) · Planetech Admin</title>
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
          <h3 class="fw-bold mb-0">Sous-catégories &amp; attributs</h3>
          <small class="text-muted">Niv. 1 obligatoire · Niv. 2, 3 et 4 optionnels · Photo obligatoire</small>
        </div>
        <a href="{{ route('admin.categories') }}" class="btn btn-sm btn-outline-secondary">
          Gérer les catégories générales
        </a>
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
          <div class="ca tree">
            @if($rootCategories->isEmpty())
              <p class="text-muted mb-0">
                Aucune catégorie générale trouvée. Créez-en d'abord dans <a href="{{ route('admin.categories') }}">Catégories</a>.
              </p>
            @else
              <ul class="ps-0 border-0">
                @foreach($rootCategories as $root)
                  <li class="mb-3">
                    <span class="d-inline-flex align-items-center gap-2 mb-1">
                      <i class="bi bi-folder2-open text-success"></i>
                      <b>{{ $root->name }}</b>
                      <small class="text-muted">générale</small>
                    </span>

                    @if($root->childrenRecursive->isNotEmpty())
                      <ul>
                        @foreach($root->childrenRecursive as $n1)
                          @include('partials.category-node', ['node' => $n1])
                        @endforeach
                      </ul>
                    @endif
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ca">
            @if($editing)
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Modifier (niv. {{ $editing->level }})</h6>
                <a href="{{ route('admin.sous_categories') }}" class="small">Annuler</a>
              </div>

              <form action="{{ route('admin.sous_categories.update', $editing) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <label class="form-label">Nom</label>
                <input type="text" name="name" class="form-control mb-2" value="{{ old('name', $editing->name) }}" required>

                <label class="form-label">
                  Photo de la sous-catégorie
                  @if(!$editing->image)
                    <span class="text-danger">*</span>
                  @else
                    <small class="text-muted">(optionnel, laisser vide pour garder)</small>
                  @endif
                </label>
                <input
                  type="file"
                  name="image"
                  id="editImageInput"
                  accept="image/jpeg,image/png,image/webp"
                  class="form-control mb-2"
                  @if(!$editing->image) required @endif
                >
                <div class="mb-3">
                  <img
                    id="editImagePreview"
                    src="{{ $editing->image_url ?? '' }}"
                    alt="Aperçu"
                    class="rounded-circle border object-fit-cover {{ $editing->image_url ? '' : 'd-none' }}"
                    style="width: 64px; height: 64px;"
                  >
                </div>

                @if($editing->relationLoaded('visualAttributes') && $editing->visualAttributes->isNotEmpty())
                  <label class="form-label d-block">Attributs visuels enregistrés</label>
                  <div class="d-flex flex-wrap gap-1 mb-3">
                    @foreach($editing->visualAttributes as $attr)
                      <span class="badge rounded-pill bg-light text-dark border d-inline-flex align-items-center gap-1 px-2 py-1">
                        <img
                          src="{{ $attr->image_url }}"
                          alt="{{ $attr->name }}"
                          class="rounded-circle object-fit-cover"
                          style="width: 18px; height: 18px;"
                        >
                        <span>{{ $attr->name }}</span>
                        <button
                          type="submit"
                          form="delete-attr-{{ $attr->id }}"
                          class="btn-close ms-1"
                          style="font-size: 0.55rem;"
                          aria-label="Supprimer {{ $attr->name }}"
                          onclick="return confirm('Supprimer cet attribut ?');"
                        ></button>
                      </span>
                    @endforeach
                  </div>
                @endif

                <label class="form-label">Nouvel attribut visuel <small class="text-muted">(optionnel)</small></label>
                <input
                  type="text"
                  name="new_attr_name"
                  id="newAttrName"
                  class="form-control form-control-sm mb-1"
                  placeholder="Ex. Caméra solaire 4G ou Short"
                  value="{{ old('new_attr_name') }}"
                >
                <input
                  type="file"
                  name="new_attr_image"
                  id="newAttrImage"
                  accept="image/jpeg,image/png,image/webp"
                  class="form-control form-control-sm mb-3"
                >

                <button class="btn btn-g w-100">Enregistrer</button>
              </form>

              @if($editing->relationLoaded('visualAttributes'))
                @foreach($editing->visualAttributes as $attr)
                  <form
                    id="delete-attr-{{ $attr->id }}"
                    action="{{ route('admin.sous_categories.attributes.destroy', $attr) }}"
                    method="POST"
                    class="d-none"
                  >
                    @csrf
                    @method('DELETE')
                  </form>
                @endforeach
              @endif
            @else
              <h6 class="mb-3">Ajouter une arborescence</h6>
              <form action="{{ route('admin.sous_categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label class="form-label">Catégorie générale (base)</label>
                <select name="root_id" id="rootSelect" class="form-select mb-2" required>
                  <option value="">— Choisir une catégorie générale —</option>
                  @foreach($rootCategories as $root)
                    <option value="{{ $root->id }}" @selected((int) old('root_id') === $root->id)>
                      {{ $root->name }}
                    </option>
                  @endforeach
                </select>

                <label class="form-label">Niveau 1 <span class="text-danger">*</span></label>
                <input
                  type="text"
                  name="level_1"
                  list="lvl1List"
                  class="form-control mb-2"
                  placeholder="Ex. Caméras de surveillance"
                  value="{{ old('level_1') }}"
                  required
                >
                <datalist id="lvl1List"></datalist>

                <label class="form-label">Niveau 2 <small class="text-muted">(optionnel)</small></label>
                <input
                  type="text"
                  name="level_2"
                  list="lvl2List"
                  class="form-control mb-2"
                  placeholder="Ex. Caméras solaires"
                  value="{{ old('level_2') }}"
                >
                <datalist id="lvl2List"></datalist>

                <label class="form-label">Niveau 3 <small class="text-muted">(optionnel)</small></label>
                <input
                  type="text"
                  name="level_3"
                  list="lvl3List"
                  class="form-control mb-2"
                  placeholder="Ex. Caméras solaires 4G"
                  value="{{ old('level_3') }}"
                >
                <datalist id="lvl3List"></datalist>

                <label class="form-label">Niveau 4 <small class="text-muted">(optionnel)</small></label>
                <input
                  type="text"
                  name="level_4"
                  class="form-control mb-2"
                  placeholder="Ex. Kit double objectif"
                  value="{{ old('level_4') }}"
                >

                <label class="form-label">
                  Photo illustrative <span class="text-danger">*</span>
                  <small class="text-muted">(JPG, PNG, WEBP · max 2 Mo)</small>
                </label>
                <input
                  type="file"
                  name="image"
                  id="createImageInput"
                  accept="image/jpeg,image/png,image/webp"
                  class="form-control mb-2"
                  required
                >
                <div class="mb-2">
                  <img
                    id="createImagePreview"
                    src=""
                    alt="Aperçu"
                    class="rounded-circle border object-fit-cover d-none"
                    style="width: 64px; height: 64px;"
                  >
                </div>

                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label mb-0">
                    Attributs visuels <small class="text-muted">(photo obligatoire si ajouté)</small>
                  </label>
                  <button type="button" id="addAttrRow" class="btn btn-sm btn-outline-success py-0 px-2">+ Attribut</button>
                </div>
                <div id="attrRows" class="mb-3">
                  <div class="border rounded p-2 mb-2 bg-light-subtle">
                    <input
                      type="text"
                      name="attr_names[]"
                      class="form-control form-control-sm mb-1 attr-name-input"
                      placeholder="Ex. Caméra solaire 4G ou Short"
                    >
                    <input
                      type="file"
                      name="attr_images[]"
                      accept="image/jpeg,image/png,image/webp"
                      class="form-control form-control-sm attr-file-input"
                    >
                  </div>
                </div>

                <button class="btn btn-g w-100">Enregistrer la hiérarchie</button>
              </form>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const treeNodes = @json($treeData ?? []);
  const rootSelect = document.getElementById('rootSelect');
  const lvl1List = document.getElementById('lvl1List');
  const lvl2List = document.getElementById('lvl2List');
  const lvl3List = document.getElementById('lvl3List');

  function fillDatalist(datalist, items) {
    if (!datalist) return;
    datalist.innerHTML = items
      .map(item => `<option value="${item.name.replace(/"/g, '&quot;')}"></option>`)
      .join('');
  }

  if (rootSelect) {
    const refreshSuggestions = () => {
      const rootId = Number(rootSelect.value || 0);
      const n1 = treeNodes.filter(n => n.level === 1 && n.parent_id === rootId);
      const n1Ids = new Set(n1.map(n => n.id));
      const n2 = treeNodes.filter(n => n.level === 2 && n1Ids.has(n.parent_id));
      const n2Ids = new Set(n2.map(n => n.id));
      const n3 = treeNodes.filter(n => n.level === 3 && n2Ids.has(n.parent_id));

      fillDatalist(lvl1List, n1);
      fillDatalist(lvl2List, n2);
      fillDatalist(lvl3List, n3);
    };

    rootSelect.addEventListener('change', refreshSuggestions);
    refreshSuggestions();
  }

  function bindPreview(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    if (!input || !preview) return;

    let currentUrl = null;
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (!file) return;
      if (currentUrl) URL.revokeObjectURL(currentUrl);
      currentUrl = URL.createObjectURL(file);
      preview.src = currentUrl;
      preview.classList.remove('d-none');
    });
  }

  bindPreview('createImageInput', 'createImagePreview');
  bindPreview('editImageInput', 'editImagePreview');

  function bindAttrRow(row) {
    const nameInput = row.querySelector('.attr-name-input');
    const fileInput = row.querySelector('.attr-file-input');
    if (!nameInput || !fileInput) return;

    const syncRequired = () => {
      fileInput.required = nameInput.value.trim().length > 0;
    };

    nameInput.addEventListener('input', syncRequired);
    syncRequired();
  }

  document.querySelectorAll('#attrRows > div').forEach(bindAttrRow);

  const newAttrName = document.getElementById('newAttrName');
  const newAttrImage = document.getElementById('newAttrImage');
  if (newAttrName && newAttrImage) {
    const syncEditAttr = () => {
      newAttrImage.required = newAttrName.value.trim().length > 0;
    };
    newAttrName.addEventListener('input', syncEditAttr);
    syncEditAttr();
  }

  document.getElementById('addAttrRow')?.addEventListener('click', () => {
    const container = document.getElementById('attrRows');
    if (!container) return;
    const div = document.createElement('div');
    div.className = 'border rounded p-2 mb-2 bg-light-subtle';
    div.innerHTML = `
      <input type="text" name="attr_names[]" class="form-control form-control-sm mb-1 attr-name-input" placeholder="Ex. Caméra solaire 4G ou Short">
      <input type="file" name="attr_images[]" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm attr-file-input" required>
    `;
    container.appendChild(div);
    bindAttrRow(div);
  });
</script>
</body>
</html>