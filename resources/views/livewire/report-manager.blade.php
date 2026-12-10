<div>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-2 filter-bar mb-2">
                <div class="col-12 col-md-4">
                    <label class="form-label">Tipo de informe</label>
                    <select wire:model.live="reportType" class="form-select">
                        <option value="assets">Activos</option>
                        <option value="assignments">Asignaciones</option>
                        <option value="pending_returns">Devoluciones pendientes</option>
                    </select>
                </div>

                @if ($reportType === 'assets')
                    <div class="col-12 col-md-4">
                        <label class="form-label">Categoría</label>
                        <select wire:model.live="categoryFilter" class="form-select">
                            <option value="">Todas</option>
                            @foreach ($categoryOptions as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Estado</label>
                        <select wire:model.live="statusFilter" class="form-select">
                            <option value="">Todos</option>
                            <option value="available">Disponible</option>
                            <option value="assigned">Asignado</option>
                            <option value="repair">En reparación</option>
                            <option value="retired">Retirado</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Sector del responsable actual</label>
                        <select wire:model.live="sectorFilter" class="form-select">
                            <option value="">Todos</option>
                            @foreach ($sectorOptions as $sector)
                                <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif ($reportType === 'assignments')
                    <div class="col-12 col-md-4">
                        <label class="form-label">Sector (al momento de entregar)</label>
                        <select wire:model.live="sectorFilter" class="form-select">
                            <option value="">Todos</option>
                            @foreach ($sectorOptions as $sector)
                                <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Colaborador</label>
                        <select wire:model.live="collaboratorFilter" class="form-select">
                            <option value="">Todos</option>
                            @foreach ($collaboratorOptions as $collaborator)
                                <option value="{{ $collaborator->id }}">{{ $collaborator->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Estado</label>
                        <select wire:model.live="statusFilter" class="form-select">
                            <option value="">Todos</option>
                            <option value="open">Abiertas</option>
                            <option value="closed">Cerradas</option>
                        </select>
                    </div>
                @else
                    <div class="col-12 col-md-4">
                        <label class="form-label">Sector</label>
                        <select wire:model.live="sectorFilter" class="form-select">
                            <option value="">Todos</option>
                            @foreach ($sectorOptions as $sector)
                                <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">Buscar colaborador</label>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Nombre">
                    </div>
                @endif

                @if ($reportType !== 'pending_returns')
                    <div class="col-12 col-md-3">
                        <label class="form-label">Desde</label>
                        <input type="date" wire:model.live="dateFrom" class="form-control">
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label">Hasta</label>
                        <input type="date" wire:model.live="dateTo" class="form-control">
                    </div>
                @endif
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="exportCsv">Exportar CSV</button>
                <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="exportXlsx">Exportar XLSX</button>
                <a href="{{ route('reports.print', request()->query()) }}" target="_blank" class="btn btn-outline-secondary btn-sm">Vista imprimible</a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <p class="text-muted small">Total: {{ $results->total() }}</p>

            @if ($reportType === 'assets')
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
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
                                    <td><a href="{{ route('assets.show', $asset) }}">{{ $asset->internal_code }}</a></td>
                                    <td>{{ $asset->category->name }}</td>
                                    <td>{{ trim(($asset->brand ?? '').' '.($asset->model ?? '')) ?: '—' }}</td>
                                    <td>{{ $asset->statusLabel() }}</td>
                                    <td>{{ $asset->currentAssignmentItem?->assignment->collaborator->full_name ?? '—' }}</td>
                                    <td>{{ $asset->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-muted text-center py-4">No hay resultados para los filtros seleccionados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @elseif ($reportType === 'assignments')
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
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
                                    <td><a href="{{ route('assignments.show', $assignment) }}">{{ $assignment->collaborator->full_name }}</a></td>
                                    <td>{{ $assignment->sectorSnapshot?->name ?? 'Sin sector' }}</td>
                                    <td>{{ $assignment->assigned_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge {{ $assignment->isOpen() ? 'bg-primary' : 'bg-secondary' }}">
                                            {{ $assignment->isOpen() ? 'Abierta' : 'Cerrada' }}
                                        </span>
                                    </td>
                                    <td>{{ $assignment->items->count() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted text-center py-4">No hay resultados para los filtros seleccionados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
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
                                    <td>
                                        <span class="badge {{ $collaborator->isActive() ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $collaborator->isActive() ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td><span class="badge bg-warning text-dark">{{ $collaborator->pending_items_count }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted text-center py-4">No hay devoluciones pendientes para los filtros seleccionados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="mt-3">
                {{ $results->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
