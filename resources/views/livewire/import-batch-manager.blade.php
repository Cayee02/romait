<div>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-2 filter-bar mb-3">
                <div class="col-12 col-md-4">
                    <select wire:model.live="statusFilter" class="form-select" aria-label="Filtrar por estado">
                        <option value="">Todos los estados</option>
                        <option value="pending_review">En revisión</option>
                        <option value="confirmed">Confirmadas</option>
                        <option value="cancelled">Canceladas</option>
                    </select>
                </div>
                <div class="col-12 col-md-8 d-flex align-items-end justify-content-end">
                    <span class="text-muted small">Total: {{ $batches->total() }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Archivo</th>
                            <th>Subido por</th>
                            <th>Filas</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($batches as $batch)
                            <tr>
                                <td class="fw-semibold">{{ $batch->original_filename }}</td>
                                <td>{{ $batch->uploadedBy->name }}</td>
                                <td>{{ $batch->total_rows }}</td>
                                <td>
                                    @php
                                        $statusBadge = [
                                            'pending_review' => 'bg-warning text-dark',
                                            'confirmed' => 'bg-success',
                                            'cancelled' => 'bg-secondary',
                                        ];
                                        $statusLabel = [
                                            'pending_review' => 'En revisión',
                                            'confirmed' => 'Confirmada',
                                            'cancelled' => 'Cancelada',
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusBadge[$batch->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabel[$batch->status] ?? $batch->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('imports.show', $batch) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4 text-center">Todavía no se importó ningún archivo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $batches->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
