<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Roma IT Asset Manager')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    @if (session('message') || session('error'))
        <div id="server-flash" class="d-none"
             data-type="{{ session('error') ? 'error' : 'success' }}"
             data-message="{{ session('error') ?? session('message') }}"></div>
    @endif

    @php
        $roles = ['admin' => 'Administrador', 'it_manager' => 'Responsable TI', 'viewer' => 'Consulta'];
        $can = fn (string $ability, string $class) => \Illuminate\Support\Facades\Gate::check($ability, $class);
        $navItems = [
            ['route' => 'home', 'pattern' => 'home', 'icon' => 'bi-speedometer2', 'label' => 'Inicio', 'show' => true],
            ['route' => 'collaborators.index', 'pattern' => 'collaborators.*', 'icon' => 'bi-people', 'label' => 'Colaboradores', 'show' => $can('viewAny', App\Models\Collaborator::class)],
            ['route' => 'sectors.index', 'pattern' => 'sectors.*', 'icon' => 'bi-diagram-3', 'label' => 'Sectores', 'show' => $can('viewAny', App\Models\Sector::class)],
            ['route' => 'asset-categories.index', 'pattern' => 'asset-categories.*', 'icon' => 'bi-tags', 'label' => 'Categorías', 'show' => $can('viewAny', App\Models\AssetCategory::class)],
            ['route' => 'assets.index', 'pattern' => 'assets.*', 'icon' => 'bi-laptop', 'label' => 'Activos', 'show' => $can('viewAny', App\Models\Asset::class)],
            ['route' => 'assignments.index', 'pattern' => 'assignments.*', 'icon' => 'bi-arrow-left-right', 'label' => 'Asignaciones', 'show' => $can('viewAny', App\Models\Assignment::class)],
            ['route' => 'reports.index', 'pattern' => 'reports.*', 'icon' => 'bi-bar-chart-line', 'label' => 'Informes', 'show' => true],
            ['route' => 'imports.index', 'pattern' => 'imports.*', 'icon' => 'bi-file-earmark-spreadsheet', 'label' => 'Importar Excel', 'show' => $can('viewAny', App\Models\ImportBatch::class)],
            ['route' => 'users.index', 'pattern' => 'users.*', 'icon' => 'bi-person-gear', 'label' => 'Usuarios', 'show' => $can('viewAny', App\Models\User::class)],
            ['route' => 'audit-logs.index', 'pattern' => 'audit-logs.*', 'icon' => 'bi-shield-check', 'label' => 'Auditoría', 'show' => $can('viewAny', App\Models\AuditLog::class)],
        ];
    @endphp

    <div class="app-shell d-flex">
        <aside class="offcanvas-lg offcanvas-start app-sidebar d-flex flex-column" tabindex="-1" id="appSidebar">
            <div class="offcanvas-header d-lg-none">
                <span class="text-white fw-semibold">Menú</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Cerrar"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-0">
                <a href="{{ route('home') }}" class="sidebar-brand">
                    <span class="brand-mark">RI</span>
                    <span>
                        <span class="brand-text">Roma IT</span>
                        <span class="brand-sub">ASSET MANAGER</span>
                    </span>
                </a>

                <nav class="sidebar-nav nav flex-column">
                    @foreach ($navItems as $item)
                        @if ($item['show'])
                            <a class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>

                <div class="sidebar-footer">
                    <div class="user-chip">
                        <span class="user-chip-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="small">
                            {{ Auth::user()->name }}
                            <small class="d-block text-white-50">{{ $roles[Auth::user()->role] ?? 'Consulta' }}</small>
                        </span>
                    </div>
                </div>
            </div>
        </aside>

        <div class="app-content flex-grow-1 d-flex flex-column">
            <header class="app-topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
                <div class="d-flex align-items-center gap-3">
                    <button class="topbar-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-label="Abrir menú">
                        <i class="bi bi-list"></i>
                    </button>
                    <p class="topbar-page-title d-none d-sm-block">@yield('title', 'Roma IT Asset Manager')</p>
                </div>

                <div class="dropdown">
                    <button class="topbar-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-chip-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="small text-start d-none d-sm-block">
                            {{ str(Auth::user()->name)->limit(18) }}
                            <small class="d-block text-muted">{{ $roles[Auth::user()->role] ?? 'Consulta' }}</small>
                        </span>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><h6 class="dropdown-header">{{ Auth::user()->email }}</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <main class="app-main flex-grow-1">
                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
