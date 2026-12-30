<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Logistique globale · Planetech Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
  @include('aside')
  <div class="main">
    @include('entete')
    <div class="content">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
          <h3 class="fw-bold mb-0">Logistique globale</h3>
          <small class="text-muted">Grille tarifaire, distance dynamique, suivi des expéditions</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>
      <div class="ca mb-3">
        <h6>Mode 1 · Tarifs par zones (FCFA) — départ vendeur ↓ / arrivée acheteur →</h6>
        <form>
          <div class="table-responsive">
            <table class="tbl">
              <thead>
                <tr>
                  <th>Départ \ Arrivée</th>
                  <th>Cotonou Centre</th>
                  <th>Abomey-Calavi</th>
                  <th>Porto-Novo</th>
                  <th>Ouidah</th>
                  <th>Bohicon</th>
                  <th>Parakou</th>
                  <th>Hors-zone</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><b>Cotonou Centre</b></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="1000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="12000"></td>
                </tr>
                <tr>
                  <td><b>Abomey-Calavi</b></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="1000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="12000"></td>
                </tr>
                <tr>
                  <td><b>Porto-Novo</b></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="1000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="12000"></td>
                </tr>
                <tr>
                  <td><b>Ouidah</b></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="2500"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="1000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="12000"></td>
                </tr>
                <tr>
                  <td><b>Bohicon</b></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="5000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="1000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="12000"></td>
                </tr>
                <tr>
                  <td><b>Parakou</b></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min-width:78px" value="9000"></td>
                  <td><input type="number" class="form-control form-control-sm" style="min