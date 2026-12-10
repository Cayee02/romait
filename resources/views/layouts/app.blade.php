<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Roma IT Asset Manager')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    @if (session('message') || session('error'))
        <div id="server-flash" class="d-none"
             data-type="{{ session('error') ? 'error' : 'success' }}"
             data-message="{{ session('error') ?? session('message') }}"></div>
    @endif

    <nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-mark">RI</span>
                <span class="brand-text">Roma IT</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
                    </li>
                    @can('viewAny', App\Models\Collaborator::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('collaborators.*') ? 'active' : '' }}" href="{{ route('collaborators.index') }}">Colaboradores</a>
                        </li>
                    @endcan
                    @can('viewAny', App\Models\Sector::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('sectors.*') ? 'active' : '' }}" href="{{ route('sectors.index') }}">Sectores</a>
                        </li>
                    @endcan
                    @can('viewAny', App\Models\AssetCategory::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('asset-categories.*') ? 'active' : '' }}" href="{{ route('asset-categories.index') }}">Categorías</a>
                        </li>
                    @endcan
                    @can('viewAny', App\Models\Asset::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('assets.*') ? 'active' : '' }}" href="{{ route('assets.index') }}">Activos</a>
                        </li>
                    @endcan
                    @can('viewAny', App\Models\Assignment::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}" href="{{ route('assignments.index') }}">Asignaciones</a>
                        </li>
                    @endcan
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Informes</a>
                    </li>
                    @can('viewAny', App\Models\ImportBatch::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('imports.*') ? 'active' : '' }}" href="{{ route('imports.index') }}">Importar</a>
                        </li>
                    @endcan
                    @can('viewAny', App\Models\User::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Usuarios</a>
                        </li>
                    @endcan
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <span class="user-chip small d-none d-sm-inline-flex">
                        <span class="user-chip-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                        <span>
                            {{ Auth::user()->name }}
                            @php
                                $roles = ['admin' => 'Administrador', 'it_manager' => 'Responsable TI', 'viewer' => 'Consulta'];
                            @endphp
                            <small class="d-block text-white-50">{{ $roles[Auth::user()->role] ?? 'Consulta' }}</small>
                        </span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3">Salir</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
