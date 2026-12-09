@extends('layouts.app')

@section('title', 'Inicio — Roma IT')

@section('content')
    <div class="row">
        <div class="col-12">
            <h1 class="h3">Hola, {{ Auth::user()->name }}</h1>
            <p class="text-muted">Administrá colaboradores, sectores y usuarios desde el menú.</p>
        </div>
    </div>

    <div class="row g-3 mt-2">
        @can('viewAny', App\Models\Collaborator::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('collaborators.index') }}">
                    <div class="card-body">
                        <h2 class="h5 card-title">Colaboradores</h2>
                        <p class="card-text text-muted mb-0">Altas, edición y estado activo/inactivo.</p>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\Sector::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('sectors.index') }}">
                    <div class="card-body">
                        <h2 class="h5 card-title">Sectores</h2>
                        <p class="card-text text-muted mb-0">Altas, edición y activación.</p>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\User::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('users.index') }}">
                    <div class="card-body">
                        <h2 class="h5 card-title">Usuarios</h2>
                        <p class="card-text text-muted mb-0">Usuarios autorizados y roles.</p>
                    </div>
                </a>
            </div>
        @endcan
    </div>
@endsection
