@extends('layouts.app')

@section('title', 'Auditoría — Roma IT')

@section('content')
    <h1 class="h3 mb-3">Auditoría</h1>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 filter-bar">
                <div class="col-12 col-md-3">
                    <label class="form-label">Usuario</label>
                    <select name="userId" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('userId') == $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label">Acción</label>
                    <input type="text" name="action" class="form-control" value="{{ request('action') }}" placeholder="p. ej. asset.retired">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label">Desde</label>
                    <input type="date" name="dateFrom" class="form-control" value="{{ request('dateFrom') }}">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label">Hasta</label>
                    <input type="date" name="dateTo" class="form-control" value="{{ request('dateTo') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-funnel"></i> Filtrar
                    </button>
                    <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <p class="text-muted small">Total: {{ $logs->total() }}</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Entidad</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $log->user?->name ?? 'Sistema' }}</td>
                                <td><code>{{ $log->action }}</code></td>
                                <td>{{ class_basename($log->entity_type) }} #{{ $log->entity_id }}</td>
                                <td class="text-muted small">{{ $log->ip_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted text-center py-4">No hay eventos registrados para los filtros seleccionados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
