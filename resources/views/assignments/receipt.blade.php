@extends('layouts.print')

@section('title', 'Comprobante de entrega #'.$assignment->id)

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h4 mb-0">Roma Shopping — Roma IT</h1>
            <p class="text-muted mb-0">Comprobante de entrega de equipos</p>
        </div>
        <div class="text-end">
            <p class="mb-0 fw-semibold">Asignación #{{ $assignment->id }}</p>
            <p class="mb-0 text-muted">{{ $assignment->assigned_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <dl class="row">
        <dt class="col-sm-3">Colaborador</dt>
        <dd class="col-sm-9">{{ $assignment->collaborator->full_name }}</dd>

        <dt class="col-sm-3">Sector</dt>
        <dd class="col-sm-9">{{ $assignment->sectorSnapshot?->name ?? 'Sin sector' }}</dd>

        <dt class="col-sm-3">Entregado por</dt>
        <dd class="col-sm-9">{{ $assignment->deliveredBy->name }}</dd>

        @if ($assignment->notes)
            <dt class="col-sm-3">Observaciones</dt>
            <dd class="col-sm-9">{{ $assignment->notes }}</dd>
        @endif
    </dl>

    <table class="table table-bordered mt-3">
        <thead class="table-light">
            <tr>
                <th>Código interno</th>
                <th>Categoría</th>
                <th>Marca / Modelo</th>
                <th>Número de serie</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($assignment->items as $item)
                <tr>
                    <td>{{ $item->asset->internal_code }}</td>
                    <td>{{ $item->asset->category->name }}</td>
                    <td>{{ trim(($item->asset->brand ?? '').' '.($item->asset->model ?? '')) ?: '—' }}</td>
                    <td>{{ $item->asset->serial_number ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="row mt-5 pt-5">
        <div class="col-6 text-center">
            <p class="border-top pt-2 mb-0">Firma de quien entrega</p>
            <p class="text-muted small">{{ $assignment->deliveredBy->name }}</p>
        </div>
        <div class="col-6 text-center">
            <p class="border-top pt-2 mb-0">Firma de quien recibe</p>
            <p class="text-muted small">{{ $assignment->collaborator->full_name }}</p>
        </div>
    </div>
@endsection
