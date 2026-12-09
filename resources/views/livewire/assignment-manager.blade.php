<div>
    @can('create', App\Models\Assignment::class)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">Nueva asignación</h2>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Colaborador</label>
                        @if ($this->selectedCollaborator)
                            <div class="d-flex align-items-center justify-content-between border rounded-3 p-2 px-3">
                                <div>
                                    <div class="fw-semibold">{{ $this->selectedCollaborator->full_name }}</div>
                                    <div class="small text-muted">{{ $this->selectedCollaborator->sector?->name ?? 'Sin sector' }}</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="clearCollaborator">Cambiar</button>
                            </div>
                        @else
                            <input type="search" wire:model.live.debounce.300ms="collaboratorSearch" class="form-control"
                                   placeholder="Buscar colaborador activo por nombre o legajo">
                            @if ($this->collaboratorResults->isNotEmpty())
                                <div class="list-group mt-1">
                                    @foreach ($this->collaboratorResults as $option)
                                        <button type="button" class="list-group-item list-group-item-action"
                                                wire:click="selectCollaborator({{ $option->id }})">
                                            {{ $option->full_name }}
                                            <span class="text-muted small">— {{ $option->sector?->name ?? 'Sin sector' }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="asignacionFecha" class="form-label">Fecha y hora de entrega</label>
                        <input id="asignacionFecha" type="datetime-local" wire:model="assignedAt" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Activos a entregar</label>
                        <input type="search" wire:model.live.debounce.300ms="assetSearch" class="form-control"
                               placeholder="Buscar activo disponible por código, marca, modelo o serie">
                        @if ($this->assetResults->isNotEmpty())
                            <div class="list-group mt-1">
                                @foreach ($this->assetResults as $option)
                                    <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between"
                                            wire:click="addAsset({{ $option->id }})">
                                        <span>{{ $option->internal_code }} — {{ $option->category->name }} {{ trim(($option->brand ?? '').' '.($option->model ?? '')) }}</span>
                                        <span class="badge bg-success align-self-center">Disponible</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        @if ($this->selectedAssets->isNotEmpty())
                            <ul class="list-group mt-2">
                                @foreach ($this->selectedAssets as $asset)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>{{ $asset->internal_code }} — {{ $asset->category->name }} {{ trim(($asset->brand ?? '').' '.($asset->model ?? '')) }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-danger" wire:click="removeAsset({{ $asset->id }})">Quitar</button>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="col-12">
                        <label for="asignacionNotas" class="form-label">Observaciones (opcional)</label>
                        <input id="asignacionNotas" type="text" wire:model="notes" class="form-control">
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="button" class="btn btn-primary" wire:click="confirmAssign"
                            wire:confirm="Vas a entregar {{ count($selectedAssetIds) }} activo(s). ¿Confirmás la entrega?">
                        Confirmar entrega
                    </button>
                    <button type="button" class="btn btn-outline-secondary" wire:click="resetForm">Limpiar</button>
                </div>
            </div>
        </div>
    @endcan

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-2 filter-bar mb-3">
                <div class="col-12 col-md-7">
                    <input type="search" wire:model.live.debounce.300ms="search" class="form-control"
                           placeholder="Buscar por colaborador o legajo" aria-label="Buscar asignaciones">
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="statusFilter" class="form-select" aria-label="Filtrar por estado">
                        <option value="">Todas</option>
                        <option value="open">Abiertas</option>
                        <option value="closed">Cerradas</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end">
                    <span class="text-muted small">Total: {{ $assignments->total() }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Colaborador</th>
                            <th>Fecha de entrega</th>
                            <th>Activos</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assignments as $assignment)
                            <tr>
                                <td class="fw-semibold">{{ $assignment->collaborator->full_name }}</td>
                                <td>{{ $assignment->assigned_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $assignment->items->count() }} ({{ $assignment->items->whereNull('returned_at')->count() }} pendientes)</td>
                                <td>
                                    <span class="badge {{ $assignment->isOpen() ? 'bg-primary' : 'bg-secondary' }}">
                                        {{ $assignment->isOpen() ? 'Abierta' : 'Cerrada' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4 text-center">No hay asignaciones registradas todavía.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $assignments->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
