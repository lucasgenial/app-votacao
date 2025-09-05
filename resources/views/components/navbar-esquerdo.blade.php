


<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/app/admin">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('img/logo-vivarte.png') }}" alt="Logo Vivarte" style="height: 40px;">
        </div>
        <div class="sidebar-brand-text mx-3">Vivarte</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item has-submenu active">
        <a class="nav-link" href="/app/admin">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Painel Inicial</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Arcevo -->
    <li class="nav-item has-submenu">
        <a class="nav-link" href="{{ route('acervos.view') }}">
            <!--<i class="fas fa-fw fa-books"></i>-->
            <i class="fa-solid fa-layer-group"></i>
            <span>Acervo</span></a>
    </li>

    <!-- Nav Item - Eventos -->
    <li class="nav-item has-submenu">
        <a class="nav-link" href="{{ route('eventos.view') }}">
            <i class="fas fa-solid fa-fw fa-calendar-days"></i>
            <span>Eventos</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Relatório -->
    <li class="nav-item has-submenu">
        <a class="nav-link" href="{{route('relatorios.tabelas')}}">
            <i class="fa-solid fa-share-from-square"></i>
            <span>Relatórios</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item has-submenu">
        <a class="nav-link" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Configurações</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{route('escolas.view')}}">ESCOLAS</a>
                <a class="collapse-item" href="{{route('usuarios.view')}}">USUÁRIOS</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
