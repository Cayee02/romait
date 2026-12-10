@extends('layouts.print')

@php
    $titles = [
        'assets' => 'Informe de activos',
        'assignments' => 'Informe de asignaciones',
        'pending_returns' => 'Informe de devoluciones pendientes',
    ];
@endphp

@section('title', $titles[$reportType] ?? 'Informe')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h4 mb-0">Roma Shopping — Roma IT</h1>
            <p class="text-muted mb-0">{{ $titles[$reportType] ?? 'Informe' }}</p>
        </div>
        <div class="text-end text-muted small">
            Generado el {{ $generatedAt->format('d/m/Y H:i') }}
        </div>
    </div>

    @if ($reportType === 'assignments')
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Colaborador</th>
                    <th>Sector</th>
                    <th>Fecha de entrega</th>
                    <th>Estado</th>
                    <th>Activos</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($results as $assignment)
                    <tr>
                        <td>{{ $assignment->collaborator->full_name }}</td>
                        <td>{{ $assignment->sectorSnapshot?->name ?? 'Sin sector' }}</td>
                        <td>{{ $assignment->assigned_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $assignment->isOpen() ? 'Abierta' : 'Cerrada' }}</td>
                        <td>{{ $assignment->items->count() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Sin resultados.</td></tr>
                @endforelse
            </tbody>
        </table>
    @elseif ($reportType === 'pending_returns')
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Colaborador</th>
                    <th>Sector</th>
                    <th>Estado</th>
                    <th>Activos sin devolver</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($results as $collaborator)
                    <tr>
                        <td>{{ $collaborator->full_name }}</td>
                        <td>{{ $collaborator->sector?->name ?? 'Sin sector' }}</td>
                        <td>{{ $collaborator->isActive() ? 'Activo' : 'Inactivo' }}</td>
                        <td>{{ $collaborator->pending_items_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Sin resultados.</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Categoría</th>
                    <th>Marca / Modelo</th>
                    <th>Estado</th>
                    <th>Responsable actual</th>
                    <th>Alta</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($results as $asset)
                    <tr>
                        <td>{{ $asset->internal_code }}</td>
                        <td>{{ $asset->category->name }}</td>
                        <td>{{ trim(($asset->brand ?? '').' '.($asset->model ?? '')) ?: '—' }}</td>
                        <td>{{ $asset->statusLabel() }}</td>
                        <td>{{ $asset->currentAssignmentItem?->assignment->collaborator->full_name ?? '—' }}</td>
                        <td>{{ $asset->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Sin resultados.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <p class="text-muted small mt-3">Total de registros: {{ $results->count() }}</p>
@endsection
