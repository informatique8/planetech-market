<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Paramètres &amp; journal d'audit · Planetech Admin</title>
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
          <h3 class="fw-bold mb-0">Paramètres &amp; journal d'audit</h3>
          <small class="text-muted">Règles de la plateforme</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>
      <div class="row g-3">
        <div class="col-lg-6">
          <div class="ca">
            <h6>Règles</h6>
            <form class="row g-2">
              <div class="col-6">
                <label class="form-label small">Frais d'activation (F)</label>
                <input class="form-control" value="2000">
              </div>
              <div class="col-6">
                <label class="form-label small">Délai litige (jours)</label>
                <input class="form-control" value="7">
              </div>
              <div class="col-6">
                <label class="form-label small">Réponse vendeur (h)</label>
                <input class="form-control" value="48">
              </div>
              <div class="col-6">
                <label class="form-label small">Alerte note (&lt; /5 sur 10 ventes)</label>
                <input class="form-control" value="3">
              </div>
              <div class="col-12">
                <h6 class="mt-3">Moyens de paiement</h6>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" id="a" checked>
                  <label class="form-check-label" for="a">MTN MoMo</label>
                </div>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" id="b" checked>
                  <label class="form-check-label" for="b">Moov Money</label>
                </div>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" id="c" checked>
                  <label class="form-check-label" for="c">Celtiis Cash</label>
                </div>
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" id="d" checked>
                  <label class="form-check-label" for="d">