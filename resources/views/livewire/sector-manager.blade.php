<div>
    @if ($error)
        <div class="alert alert-danger" role="alert">{{ $error }}</div>
    @endif

    @can('create', App\Models\Sector::class)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">{{ $editingId ? 'Editar sector' : 'Nuevo sector' }}</h2>
                <form wire:submit="save">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="sectorNombre" class="form-label">Nombre</label>
                            <input id="sectorNombre" type="text" wire:model="name"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-5">
                            <label for="sectorDescripcion" class="form-label">Descripción (opcional)</label>
                            <input id="sectorDescripcion" type="text" wire:model="description"
                                   class="form-control @error('description') is-invalid @enderror">
                            @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-check mt-4">
                                <input id="sectorActivo" type="checkbox" wire:model="isActive" class="form-check-input">
                                <label for="sectorActivo" class="form-check-label">Activo</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar sector</button>
                        @if ($editingId)
                            <button type="button" class="btn btn-outline-secondary" wire:click="resetForm">Cancelar</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    @endcan

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-2 filter-bar mb-3">
                <div class="col-12 col-md-6">
                    <input type="search" wire:model.live.debounce.300ms="search" class="form-control"
                           placeholder="Buscar por nombre o descripción" aria-label="Buscar sectores">
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="statusFilter" class="form-select" aria-label="Filtrar por estado">
                        <option value="">Todos los estados</option>
                        <option value="active">Activos</option>
                        <option value="inactive">Inactivos</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex align-items-end">
                    <span class="text-muted small">Total: {{ $sectors->total() }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            @can('create', App\Models\Sector::class)
                                <th class="text-end">Acciones</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sectors as $sector)
                            <tr>
                                <td class="fw-semibold">{{ $sector->name }}</td>
                                <td>{{ $sector->description ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $sector->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $sector->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                @can('create', App\Models\Sector::class)
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Acciones del sector">
                                            @can('update', $sector)
                                                <button type="button" class="btn btn-outline-primary" wire:click="edit({{ $sector->id }})">Editar</button>
                                                <button type="button" class="btn btn-outline-secondary"
                                                        wire:click="toggleStatus({{ $sector->id }})"
                                                        wire:confirm="{{ $sector->is_active ? '¿Desactivar este sector?' : '¿Activar este sector?' }}">
                                                    {{ $sector->is_active ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            @endcan
                                            @can('delete', $sector)
                                                <button type="button" class="btn btn-outline-danger"
                                                        wire:click="delete({{ $sector->id }})"
                                                        wire:confirm="¿Eliminar este sector? Esta acción no se puede deshacer.">Eliminar</button>
                                            @endcan
                                        </div>
                                    </td>
                                @endcanany
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted py-4 text-center">No hay sectores para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $sectors->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
