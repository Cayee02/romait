@extends('layouts.app')

@section('title', 'Asignación #'.$assignment->id.' — Roma IT')

@section('content')
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <a href="{{ route('assignments.index') }}" class="small text-decoration-none">&larr; Volver a asignaciones</a>
            <h1 class="h3 mb-0">Asignación #{{ $assignment->id }}</h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge fs-6 {{ $assignment->isOpen() ? 'bg-primary' : 'bg-secondary' }}">
                {{ $assignment->isOpen() ? 'Abierta' : 'Cerrada' }}
            </span>
            <a href="{{ route('assignments.receipt', $assignment) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                Imprimir comprobante
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Datos de la entrega</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Colaborador</dt>
                        <dd class="col-sm-7">{{ $assignment->collaborator->full_name }}</dd>

                        <dt class="col-sm-5">Sector (al momento)</dt>
                        <dd class="col-sm-7">{{ $assignment->sectorSnapshot?->name ?? 'Sin sector' }}</dd>

                        <dt class="col-sm-5">Fecha de entrega</dt>
                        <dd class="col-sm-7">{{ $assignment->assigned_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-5">Entregado por</dt>
                        <dd class="col-sm-7">{{ $assignment->deliveredBy->name }}</dd>

                        <dt class="col-sm-5">Observaciones</dt>
                        <dd class="col-sm-7">{{ $assignment->notes ?? '—' }}</dd>

                        @if ($assignment->closed_at)
                            <dt class="col-sm-5">Cerrada el</dt>
                            <dd class="col-sm-7">{{ $assignment->closed_at->format('d/m/Y H:i') }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Activos entregados</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Activo</th>
                                    <th>Estado</th>
                                    <th>Devolución</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assignment->items as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('assets.show', $item->asset) }}">{{ $item->asset->internal_code }}</a>
                                            <div class="small text-muted">{{ $item->asset->category->name }} {{ trim(($item->asset->brand ?? '').' '.($item->asset->model ?? '')) }}</div>
                                        </td>
                                        <td>
                                            @if ($item->isReturned())
                                                <span class="badge bg-success">Devuelto</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->isReturned())
                                                {{ $item->returned_at->format('d/m/Y H:i') }}
                                                — {{ App\Models\AssignmentItem::conditionLabels()[$item->return_condition] ?? $item->return_condition }}
                                                <div class="small text-muted">Recibió: {{ $item->receivedBy?->name }}</div>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @can('return', $assignment)
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <h2 class="h5 mb-3">Registrar devolución</h2>
                <livewire:return-assets-manager :assignment="$assignment" />
            </div>
        </div>
    @endcan
@endsection
