@extends('layouts.app')

@section('title', 'Inicio — Roma IT')

@section('content')
    <div class="row mb-3">
        <div class="col-12">
            <h1 class="h3 mb-1">Hola, {{ Auth::user()->name }} 👋</h1>
            <p class="text-muted">Panel general de Roma IT Asset Manager.</p>
        </div>
    </div>

    @can('viewAny', App\Models\Asset::class)
        <div class="row g-3 mb-1">
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <i class="bi bi-boxes stat-icon"></i>
                        <p class="text-muted small mb-1">Total de activos</p>
                        <p class="h3 mb-0">{{ $totalAssets }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <a class="card stat-card h-100 text-decoration-none" href="{{ route('assets.index', ['statusFilter' => 'available']) }}">
                    <div class="card-body">
                        <i class="bi bi-check-circle stat-icon text-success"></i>
                        <p class="text-muted small mb-1">Disponibles</p>
                        <p class="h3 mb-0 text-success">{{ $availableAssets }}</p>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a class="card stat-card h-100 text-decoration-none" href="{{ route('assets.index', ['statusFilter' => 'assigned']) }}">
                    <div class="card-body">
                        <i class="bi bi-person-check stat-icon text-primary"></i>
                        <p class="text-muted small mb-1">Asignados</p>
                        <p class="h3 mb-0 text-primary">{{ $assignedAssets }}</p>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a class="card stat-card h-100 text-decoration-none" href="{{ route('assets.index', ['statusFilter' => 'repair']) }}">
                    <div class="card-body">
                        <i class="bi bi-tools stat-icon text-warning"></i>
                        <p class="text-muted small mb-1">En reparación</p>
                        <p class="h3 mb-0 text-warning">{{ $repairAssets }}</p>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a class="card stat-card h-100 text-decoration-none" href="{{ route('assets.index', ['statusFilter' => 'retired']) }}">
                    <div class="card-body">
                        <i class="bi bi-trash3 stat-icon text-secondary"></i>
                        <p class="text-muted small mb-1">Retirados</p>
                        <p class="h3 mb-0 text-secondary">{{ $retiredAssets }}</p>
                    </div>
                </a>
            </div>
            @can('viewAny', App\Models\Collaborator::class)
                <div class="col-6 col-lg-3">
                    <a class="card stat-card h-100 text-decoration-none" href="{{ route('collaborators.index') }}">
                        <div class="card-body">
                            <i class="bi bi-people stat-icon"></i>
                            <p class="text-muted small mb-1">Colaboradores activos</p>
                            <p class="h3 mb-0">{{ $activeCollaborators }}</p>
                        </div>
                    </a>
                </div>
            @endcan
            @can('viewAny', App\Models\Assignment::class)
                <div class="col-6 col-lg-3">
                    <a class="card stat-card h-100 text-decoration-none" href="{{ route('reports.index', ['reportType' => 'pending_returns']) }}">
                        <div class="card-body">
                            <i class="bi bi-exclamation-triangle stat-icon text-danger"></i>
                            <p class="text-muted small mb-1">Devoluciones pendientes</p>
                            <p class="h3 mb-0 text-danger">{{ $pendingReturnsTotal }}</p>
                        </div>
                    </a>
                </div>
            @endcan
        </div>
    @endcan

    <h2 class="h6 text-muted mt-4 mb-2">Accesos rápidos</h2>
    <div class="row g-3 mb-2">
        @can('viewAny', App\Models\Asset::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('assets.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-laptop fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Activos</h3>
                            <p class="small text-muted mb-0">Alta, edición, código interno y estados.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\Assignment::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('assignments.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-arrow-left-right fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Asignaciones</h3>
                            <p class="small text-muted mb-0">Entregas, devoluciones y comprobantes.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('reports.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-bar-chart-line fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Informes</h3>
                            <p class="small text-muted mb-0">Filtros por sector, colaborador, categoría, estado y período. Exportá a CSV/XLSX.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\ImportBatch::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('imports.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-file-earmark-spreadsheet fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Importar desde Excel</h3>
                            <p class="small text-muted mb-0">Cargar la planilla de equipos con revisión previa.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\AssetCategory::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('asset-categories.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-tags fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Categorías</h3>
                            <p class="small text-muted mb-0">Administrá los tipos de equipo disponibles.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\Collaborator::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('collaborators.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-people fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Colaboradores</h3>
                            <p class="small text-muted mb-0">Altas, edición y estado activo/inactivo.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\Sector::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('sectors.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-diagram-3 fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Sectores</h3>
                            <p class="small text-muted mb-0">Altas, edición y activación.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
        @can('viewAny', App\Models\User::class)
            <div class="col-12 col-md-4">
                <a class="card text-decoration-none h-100" href="{{ route('users.index') }}">
                    <div class="card-body d-flex align-items-start gap-3">
                        <i class="bi bi-person-gear fs-3 text-primary"></i>
                        <div>
                            <h3 class="h6 mb-1">Usuarios</h3>
                            <p class="small text-muted mb-0">Usuarios autorizados y roles.</p>
                        </div>
                    </div>
                </a>
            </div>
        @endcan
    </div>

    @can('viewAny', App\Models\Assignment::class)
        <div class="row g-3 mt-1">
            <div class="col-12 col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h6 text-muted mb-3"><i class="bi bi-diagram-3 me-1"></i>Asignados por sector</h2>
                        @if ($assignedBySector->isEmpty())
                            <p class="text-muted small mb-0">No hay activos asignados actualmente.</p>
                        @else
                            <ul class="list-unstyled mb-0">
                                @foreach ($assignedBySector as $row)
                                    <li class="d-flex justify-content-between border-bottom py-1">
                                        <span>{{ $row->sector_name }}</span>
                                        <span class="fw-semibold">{{ $row->total }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h6 text-muted mb-3"><i class="bi bi-clock-history me-1"></i>Últimos movimientos</h2>
                        @if ($recentMovements->isEmpty())
                            <p class="text-muted small mb-0">Todavía no hay movimientos registrados.</p>
                        @else
                            <ul class="list-unstyled mb-0">
                                @foreach ($recentMovements as $movement)
                                    <li class="d-flex justify-content-between border-bottom py-1">
                                        <span>
                                            <a href="{{ route('assets.show', $movement->asset) }}">{{ $movement->asset->internal_code }}</a>
                                            — {{ App\Models\Asset::statusLabels()[$movement->to_status] ?? $movement->movement_type }}
                                            <span class="text-muted small">(por {{ $movement->performedBy->name }})</span>
                                        </span>
                                        <span class="text-muted small">{{ $movement->occurred_at->format('d/m/Y H:i') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($inactiveWithPending->isNotEmpty())
            <div class="card shadow-sm mt-3 border-warning">
                <div class="card-body">
                    <h2 class="h6 text-warning mb-3"><i class="bi bi-exclamation-triangle me-1"></i>Colaboradores inactivos con equipos sin devolver</h2>
                    <ul class="list-unstyled mb-0">
                        @foreach ($inactiveWithPending as $collaborator)
                            <li class="d-flex justify-content-between border-bottom py-1">
                                <span>{{ $collaborator->full_name }}</span>
                                <span class="badge bg-warning text-dark">{{ $collaborator->pending_items_count }} sin devolver</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    @endcan
@endsection
