<aside class="sb" aria-label="Navigation principale">
  <a class="logo" href="{{ route('admin.dashboard') }}">Planetech<span>Admin</span></a>

  <h6>Pilotage</h6>
  <a class="n {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}">
    <i class="bi bi-speedometer2"></i><span>Tableau de bord</span>
  </a>
  <a class="n {{ request()->routeIs('admin.commandes') ? 'on' : '' }}" href="{{ route('admin.commandes') }}">
    <i class="bi bi-receipt"></i><span>Commandes</span>
  </a>

  <h6>Vendeurs</h6>
  <a class="n {{ request()->routeIs('admin.vendeurs', 'admin.vendeur.detail') ? 'on' : '' }}" href="{{ route('admin.vendeurs') }}">
    <i class="bi bi-shop"></i><span>Dossiers &amp; vendeurs</span><span class="bd">7</span>
  </a>
  {{-- <a class="n {{ request()->routeIs('admin.produits') ? 'on' : '' }}" href="{{ route('admin.produits') }}">
    <i class="bi bi-box-seam"></i><span>Modération produits</span><span class="bd">12</span>
  </a> --}}
  <a class="n {{ request()->routeIs('admin.avis') ? 'on' : '' }}" href="{{ route('admin.avis') }}">
    <i class="bi bi-star"></i><span>Avis vérifiés</span>
  </a>

  <h6>Catalogue</h6>
  <a class="n {{ request()->routeIs('admin.categories*') ? 'on' : '' }}" href="{{ route('admin.categories') }}">
    <i class="bi bi-diagram-3"></i><span>Catégories générales</span>
  </a>
  <a class="n {{ request()->routeIs('admin.sous_categories*') ? 'on' : '' }}" href="{{ route('admin.sous_categories') }}">
    <i class="bi bi-diagram-3"></i><span>Catégories &amp; attributs</span>
  </a>

  <h6>Finance</h6>
  <a class="n {{ request()->routeIs('admin.finance') ? 'on' : '' }}" href="{{ route('admin.finance') }}">
    <i class="bi bi-cash-coin"></i><span>Commissions &amp; revenus</span>
  </a>
  <a class="n {{ request()->routeIs('admin.retraits') ? 'on' : '' }}" href="{{ route('admin.retraits') }}">
    <i class="bi bi-wallet2"></i><span>Retraits vendeurs</span><span class="bd">5</span>
  </a>

  <h6>Opérations</h6>
  
  {{-- <a class="n {{ request()->routeIs('admin.logistique') ? 'on' : '' }}" href="{{ route('admin.logistique') }}">
    <i class="bi bi-truck"></i><span>Logistique globale</span>
  </a> --}}
  
  <a class="n {{ request()->routeIs('admin.litiges', 'admin.litige.detail') ? 'on' : '' }}" href="{{ route('admin.litiges') }}">
    <i class="bi bi-shield-exclamation"></i><span>Litiges</span><span class="bd">3</span>
  </a>

  <h6>Système</h6>
  <a class="n {{ request()->routeIs('admin.acheteurs') ? 'on' : '' }}" href="{{ route('admin.acheteurs') }}">
    <i class="bi bi-people"></i><span>Acheteurs</span>
  </a>
  <a class="n {{ request()->routeIs('admin.parametres') ? 'on' : '' }}" href="{{ route('admin.parametres') }}">
    <i class="bi bi-gear"></i><span>Paramètres &amp; audit</span>
  </a>
  <a class="n mt-4 logout" href="{{ route('admin.connexion') }}">
    <i class="bi bi-box-arrow-left"></i><span>Déconnexion</span>
  </a>
</aside>

<script>
  (() => {
    const sidebar = document.querySelector('.sb');
    if (!sidebar) return;

    sidebar.querySelectorAll('a.n').forEach((link) => {
      link.addEventListener('click', () => {
        sidebar.querySelectorAll('a.n.on').forEach((el) => el.classList.remove('on'));
        link.classList.add('on');
      });
    });
  })();
</script>