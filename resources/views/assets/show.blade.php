@extends('layouts.app')

@section('title', $asset->internal_code.' — Roma IT')

@section('content')
    @php
        $statusBadge = [
            'available' => 'bg-success',
            'assigned' => 'bg-primary',
            'repair' => 'bg-warning text-dark',
            'retired' => 'bg-secondary',
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <a href="{{ route('assets.index') }}" class="small text-decoration-none">&larr; Volver a activos</a>
            <h1 class="h3 mb-0">{{ $asset->internal_code }}</h1>
        </div>
        <span class="badge fs-6 {{ $statusBadge[$asset->current_status] ?? 'bg-secondary' }}">
            {{ $asset->statusLabel() }}
        </span>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Datos del activo</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Categoría</dt>
                        <dd class="col-sm-8">{{ $asset->category->name }}</dd>

                        <dt class="col-sm-4">Marca</dt>
                        <dd class="col-sm-8">{{ $asset->brand ?? '—' }}</dd>

                        <dt class="col-sm-4">Modelo</dt>
                        <dd class="col-sm-8">{{ $asset->model ?? '—' }}</dd>

                        <dt class="col-sm-4">Número de serie</dt>
                        <dd class="col-sm-8">{{ $asset->serial_number ?? '—' }}</dd>

                        <dt class="col-sm-4">Ubicación</dt>
                        <dd class="col-sm-8">{{ $asset->current_location ?? '—' }}</dd>

                        <dt class="col-sm-4">Fecha de compra</dt>
                        <dd class="col-sm-8">{{ $asset->purchase_date?->format('d/m/Y') ?? '—' }}</dd>

                        <dt class="col-sm-4">Descripción</dt>
                        <dd class="col-sm-8">{{ $asset->description ?? '—' }}</dd>

                        <dt class="col-sm-4">Observaciones</dt>
                        <dd class="col-sm-8">{{ $asset->notes ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h2 class="h6 text-muted mb-2">Responsable actual</h2>
                    <p class="mb-0 text-muted">
                        @if ($asset->current_status === 'assigned')
                            Se mostrará aquí una vez implementadas las asignaciones.
                        @else
                            Sin asignar.
                        @endif
                    </p>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted mb-2">Registro</h2>
                    <p class="mb-1 small text-muted">Alta: {{ $asset->created_at->format('d/m/Y H:i') }}</p>
                    @if ($asset->createdBy)
                        <p class="mb-0 small text-muted">Registrado por: {{ $asset->createdBy->name }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <h2 class="h6 text-muted mb-2">Historial de movimientos</h2>
            <p class="mb-0 text-muted">El historial de entregas, devoluciones y cambios de estado estará disponible cuando se implemente el módulo de asignaciones.</p>
        </div>
    </div>
@endsection
