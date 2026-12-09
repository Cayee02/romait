<div>
    @can('create', App\Models\AssetCategory::class)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">{{ $editingId ? 'Editar categoría' : 'Nueva categoría' }}</h2>
                <form wire:submit="save">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="categoriaNombre" class="form-label">Nombre</label>
                            <input id="categoriaNombre" type="text" wire:model="name"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-5">
                            <label for="categoriaDescripcion" class="form-label">Descripción (opcional)</label>
                            <input id="categoriaDescripcion" type="text" wire:model="description"
                                   class="form-control @error('description') is-invalid @enderror">
                            @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-check mt-4">
                                <input id="categoriaActiva" type="checkbox" wire:model="isActive" class="form-check-input">
                                <label for="categoriaActiva" class="form-check-label">Activa</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar categoría</button>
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
                           placeholder="Buscar por nombre o descripción" aria-label="Buscar categorías">
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="statusFilter" class="form-select" aria-label="Filtrar por estado">
                        <option value="">Todos los estados</option>
                        <option value="active">Activas</option>
                        <option value="inactive">Inactivas</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex align-items-end">
                    <span class="text-muted small">Total: {{ $categories->total() }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Activos</th>
                            <th>Estado</th>
                            @can('create', App\Models\AssetCategory::class)
                                <th class="text-end">Acciones</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td>{{ $category->description ?? '—' }}</td>
                                <td>{{ $category->assets_count }}</td>
                                <td>
                                    <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $category->is_active ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </td>
                                @can('create', App\Models\AssetCategory::class)
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Acciones de la categoría">
                                            <button type="button" class="btn btn-outline-primary" wire:click="edit({{ $category->id }})">Editar</button>
                                            <button type="button" class="btn btn-outline-secondary"
                                                    wire:click="toggleStatus({{ $category->id }})"
                                                    wire:confirm="{{ $category->is_active ? '¿Desactivar esta categoría?' : '¿Activar esta categoría?' }}">
                                                {{ $category->is_active ? 'Desactivar' : 'Activar' }}
                                            </button>
                                            @if ($category->assets_count === 0)
                                                <button type="button" class="btn btn-outline-danger"
                                                        wire:click="delete({{ $category->id }})"
                                                        wire:confirm.danger="¿Eliminar esta categoría? Esta acción no se puede deshacer.">Eliminar</button>
                                            @endif
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4 text-center">No hay categorías para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
