<div>
    @can('create', App\Models\Collaborator::class)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">{{ $editingId ? 'Editar colaborador' : 'Nuevo colaborador' }}</h2>
                <form wire:submit="save">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="colaboradorNombre" class="form-label">Nombre y apellido</label>
                            <input id="colaboradorNombre" type="text" wire:model="fullName"
                                   class="form-control @error('fullName') is-invalid @enderror">
                            @error('fullName') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-2">
                            <label for="colaboradorLegajo" class="form-label">Legajo</label>
                            <input id="colaboradorLegajo" type="text" wire:model="employeeCode"
                                   class="form-control @error('employeeCode') is-invalid @enderror">
                            @error('employeeCode') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="colaboradorSector" class="form-label">Sector</label>
                            <select id="colaboradorSector" wire:model="sectorId"
                                    class="form-select @error('sectorId') is-invalid @enderror">
                                <option value="">Sin sector</option>
                                @foreach ($sectorOptions as $option)
                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                @endforeach
                            </select>
                            @error('sectorId') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="colaboradorCargo" class="form-label">Cargo (opcional)</label>
                            <input id="colaboradorCargo" type="text" wire:model="jobTitle"
                                   class="form-control @error('jobTitle') is-invalid @enderror">
                            @error('jobTitle') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="colaboradorIngreso" class="form-label">Fecha de ingreso</label>
                            <input id="colaboradorIngreso" type="date" wire:model="admissionDate"
                                   class="form-control @error('admissionDate') is-invalid @enderror">
                            @error('admissionDate') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-9">
                            <label for="colaboradorNotas" class="form-label">Observaciones (opcional)</label>
                            <input id="colaboradorNotas" type="text" wire:model="notes"
                                   class="form-control @error('notes') is-invalid @enderror">
                            @error('notes') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar colaborador</button>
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
                <div class="col-12 col-md-5">
                    <input type="search" wire:model.live.debounce.300ms="search" class="form-control"
                           placeholder="Buscar por nombre o legajo" aria-label="Buscar colaboradores">
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="sectorFilter" class="form-select" aria-label="Filtrar por sector">
                        <option value="">Todos los sectores</option>
                        @foreach ($allSectors as $sector)
                            <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <select wire:model.live="statusFilter" class="form-select" aria-label="Filtrar por estado">
                        <option value="">Todos</option>
                        <option value="active">Activos</option>
                        <option value="inactive">Inactivos</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end">
                    <span class="text-muted small">Total: {{ $collaborators->total() }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Legajo</th>
                            <th>Sector</th>
                            <th>Estado</th>
                            <th>Pendientes</th>
                            @can('create', App\Models\Collaborator::class)
                                <th class="text-end">Acciones</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($collaborators as $collaborator)
                            <tr>
                                <td class="fw-semibold">{{ $collaborator->full_name }}</td>
                                <td>{{ $collaborator->employee_code ?? '—' }}</td>
                                <td>{{ $collaborator->sector?->name ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $collaborator->isActive() ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $collaborator->isActive() ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($collaborator->pending_items_count > 0)
                                        <span class="badge bg-warning text-dark">{{ $collaborator->pending_items_count }} sin devolver</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                @can('create', App\Models\Collaborator::class)
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Acciones del colaborador">
                                            @can('update', $collaborator)
                                                <button type="button" class="btn btn-outline-primary" wire:click="edit({{ $collaborator->id }})">Editar</button>
                                            @endcan
                                            @if ($collaborator->isActive())
                                                @can('deactivate', $collaborator)
                                                    <button type="button" class="btn btn-outline-danger"
                                                            wire:click="deactivate({{ $collaborator->id }})"
                                                            wire:confirm="¿Marcar al colaborador como inactivo? Conservará su historial.">Desactivar</button>
                                                @endcan
                                            @else
                                                @can('update', $collaborator)
                                                    <button type="button" class="btn btn-outline-success"
                                                            wire:click="activate({{ $collaborator->id }})"
                                                            wire:confirm="¿Volver a activar al colaborador?">Activar</button>
                                                @endcan
                                            @endif
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-4 text-center">No hay colaboradores para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $collaborators->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
