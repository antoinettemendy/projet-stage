

<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Divider -->
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
     BIENVENUE! :
    </div>
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-user"></i>
            <span>{{ Auth::user()->name ?? 'Admin' }}</span>
        </a>
    </li>



    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}"">
        <a class="nav-link" href="{{route('admin.dashboard')}}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="/" target="blanck">
            <i class="fas fa-fw fa-globe"></i>
            <span>Voir le site</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Parametrage
    </div>


    <li class="nav-item {{ Request::is('categories*') ? 'active' : '' }}"">
        <a class="nav-link" href="{{route('categories.liste')}}">
            <i class="fa fa-tag" aria-hidden="true"></i>
            <span>Categories</span></a>
    </li>


    <li class="nav-item {{ Request::is('produits*') ? 'active' : '' }}"">
        <a class="nav-link" href="{{route('produits')}}">
            <i class="fa fa-tasks" aria-hidden="true"></i>
            <span>Produits</span></a>
    </li>

    <li class="nav-item {{ Request::is('brand*') ? 'active' : '' }}"">
        <a class="nav-link" href="{{route('brands.index')}}">
            <i class="fas fa-fw fa-box"></i>
            <span>Marques</span></a>
    </li>

         <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Request::is('admin.commandes*') ? 'active' : '' }}" ">
        <a class="nav-link" href="{{ route('admin.commandes.index') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Commandes</span></a>
    </li>

    <li class="nav-item {{ Request::is('slides*') ? 'active' : '' }}"">
        <a class="nav-link" href="{{route('slides.index')}}">
            <i class="fas fa-fw fa-image"></i>
            <span>Slides</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Bouton Déconnexion -->
    <li class="nav-item">
        <a class="nav-link" href="#"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Déconnexion</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->