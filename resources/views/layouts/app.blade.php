<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Roma IT Asset Manager')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">Roma IT</a>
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
                    @can('viewAny', App\Models\User::class)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Usuarios</a>
                        </li>
                    @endcan
                </ul>

                <div class="d-flex align-items-center gap-3 text-white-50">
                    <span class="small d-none d-sm-inline">
                        {{ Auth::user()->name }}
                        @php
                            $roles = ['admin' => 'Administrador', 'it_manager' => 'Responsable TI', 'viewer' => 'Consulta'];
                        @endphp
                        ({{ $roles[Auth::user()->role] ?? 'Consulta' }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('message'))
            <div class="alert alert-success mt-3" role="status">{{ session('message') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger mt-3" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
