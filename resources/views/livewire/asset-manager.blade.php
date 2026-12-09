<div>
    @can('create', App\Models\Asset::class)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">{{ $editingId ? 'Editar activo' : 'Nuevo activo' }}</h2>
                <form wire:submit="save">
                    <div class="row g-3">
                        <div class="col-12 col-md-3">
                            <label for="activoCategoria" class="form-label">Categoría</label>
                            <select id="activoCategoria" wire:model="assetCategoryId"
                                    class="form-select @error('assetCategoryId') is-invalid @enderror">
                                <option value="">Seleccioná una categoría</option>
                                @foreach ($categoryOptions as $option)
                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                @endforeach
                            </select>
                            @error('assetCategoryId') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="activoMarca" class="form-label">Marca (opcional)</label>
                            <input id="activoMarca" type="text" wire:model="brand"
                                   class="form-control @error('brand') is-invalid @enderror">
                            @error('brand') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="activoModelo" class="form-label">Modelo (opcional)</label>
                            <input id="activoModelo" type="text" wire:model="model"
                                   class="form-control @error('model') is-invalid @enderror">
                            @error('model') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="activoSerie" class="form-label">Número de serie (opcional)</label>
                            <input id="activoSerie" type="text" wire:model="serialNumber"
                                   class="form-control @error('serialNumber') is-invalid @enderror">
                            @error('serialNumber') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="activoUbicacion" class="form-label">Ubicación (opcional)</label>
                            <input id="activoUbicacion" type="text" wire:model="currentLocation"
                                   class="form-control @error('currentLocation') is-invalid @enderror">
                            @error('currentLocation') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="activoCompra" class="form-label">Fecha de compra (opcional)</label>
                            <input id="activoCompra" type="date" wire:model="purchaseDate"
                                   class="form-control @error('purchaseDate') is-invalid @enderror">
                            @error('purchaseDate') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        @if ($editingId)
                            <div class="col-12 col-md-4">
                                <label for="activoEstado" class="form-label">Estado</label>
                                <select id="activoEstado" wire:model="currentStatus"
                                        class="form-select @error('currentStatus') is-invalid @enderror"
                                        @if ($currentStatus === 'assigned') disabled @endif>
                                    <option value="available">Disponible</option>
                                    <option value="repair">En reparación</option>
                                    <option value="retired">Retirado</option>
                                    @if ($currentStatus === 'assigned')
                                        <option value="assigned">Asignado</option>
                                    @endif
                                </select>
                                @if ($currentStatus === 'assigned')
                                    <div class="form-text">El estado Asignado se gestiona desde el módulo de asignaciones.</div>
                                @endif
                                @error('currentStatus') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        @endif
                        <div class="col-12 col-md-8">
                            <label for="activoDescripcion" class="form-label">Descripción (opcional)</label>
                            <input id="activoDescripcion" type="text" wire:model="description"
                                   class="form-control @error('description') is-invalid @enderror">
                            @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="activoNotas" class="form-label">Observaciones (opcional)</label>
                            <input id="activoNotas" type="text" wire:model="notes"
                                   class="form-control @error('notes') is-invalid @enderror">
                            @error('notes') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar activo</button>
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
                <div class="col-12 col-md-4">
                    <input type="search" wire:model.live.debounce.300ms="search" class="form-control"
                           placeholder="Buscar por código, marca, modelo o serie" aria-label="Buscar activos">
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="categoryFilter" class="form-select" aria-label="Filtrar por categoría">
                        <option value="">Todas las categorías</option>
                        @foreach ($allCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="statusFilter" class="form-select" aria-label="Filtrar por estado">
                        <option value="">Todos los estados</option>
                        <option value="available">Disponible</option>
                        <option value="assigned">Asignado</option>
                        <option value="repair">En reparación</option>
                        <option value="retired">Retirado</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end">
                    <span class="text-muted small">Total: {{ $assets->total() }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Categoría</th>
                            <th>Marca / Modelo</th>
                            <th>Serie</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assets as $asset)
                            <tr>
                                <td class="fw-semibold">
                                    <a href="{{ route('assets.show', $asset) }}">{{ $asset->internal_code }}</a>
                                </td>
                                <td>{{ $asset->category->name }}</td>
                                <td>{{ trim(($asset->brand ?? '').' '.($asset->model ?? '')) ?: '—' }}</td>
                                <td>{{ $asset->serial_number ?? '—' }}</td>
                                <td>
                                    @php
                                        $statusBadge = [
                                            'available' => 'bg-success',
                                            'assigned' => 'bg-primary',
                                            'repair' => 'bg-warning text-dark',
                                            'retired' => 'bg-secondary',
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusBadge[$asset->current_status] ?? 'bg-secondary' }}">
                                        {{ $asset->statusLabel() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Acciones del activo">
                                        <a href="{{ route('assets.show', $asset) }}" class="btn btn-outline-secondary">Ver</a>
                                        @can('update', $asset)
                                            <button type="button" class="btn btn-outline-primary" wire:click="edit({{ $asset->id }})">Editar</button>
                                        @endcan
                                        @can('retire', $asset)
                                            <button type="button" class="btn btn-outline-danger"
                                                    wire:click="retire({{ $asset->id }})"
                                                    wire:confirm.danger="¿Retirar este activo? No podrá volver a asignarse.">Retirar</button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-4 text-center">No hay activos para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $assets->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
