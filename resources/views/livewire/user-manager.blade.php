<div>
    @if ($error)
        <div class="alert alert-danger" role="alert">{{ $error }}</div>
    @endif

    @can('create', App\Models\User::class)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 mb-3">{{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}</h2>
                <form wire:submit="save">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="usuarioNombre" class="form-label">Nombre</label>
                            <input id="usuarioNombre" type="text" wire:model="name"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="usuarioEmail" class="form-label">Correo electrónico</label>
                            <input id="usuarioEmail" type="email" wire:model="email"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="usuarioPassword" class="form-label">
                                Contraseña {{ $editingId ? '(dejar vacío para no cambiar)' : '' }}
                            </label>
                            <input id="usuarioPassword" type="password" wire:model="password"
                                   class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                            @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="usuarioRol" class="form-label">Rol</label>
                            <select id="usuarioRol" wire:model="role" class="form-select @error('role') is-invalid @enderror">
                                <option value="viewer">Consulta</option>
                                <option value="it_manager">Responsable TI</option>
                                <option value="admin">Administrador</option>
                            </select>
                            @error('role') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-check mt-4">
                                <input id="usuarioActivo" type="checkbox" wire:model="isActive" class="form-check-input">
                                <label for="usuarioActivo" class="form-check-label">Usuario activo</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar usuario</button>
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
                           placeholder="Buscar por nombre o correo" aria-label="Buscar usuarios">
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="roleFilter" class="form-select" aria-label="Filtrar por rol">
                        <option value="">Todos los roles</option>
                        <option value="admin">Administrador</option>
                        <option value="it_manager">Responsable TI</option>
                        <option value="viewer">Consulta</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <select wire:model.live="statusFilter" class="form-select" aria-label="Filtrar por estado">
                        <option value="">Todos</option>
                        <option value="active">Activos</option>
                        <option value="inactive">Inactivos</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end">
                    <span class="text-muted small">Total: {{ $users->total() }}</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            @can('create', App\Models\User::class)
                                <th class="text-end">Acciones</th>
                            @endcanany
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            @php
                                $roles = ['admin' => 'Administrador', 'it_manager' => 'Responsable TI', 'viewer' => 'Consulta'];
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $roles[$user->role] ?? 'Consulta' }}</td>
                                <td>
                                    <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                @can('create', App\Models\User::class)
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Acciones del usuario">
                                            @can('update', $user)
                                                <button type="button" class="btn btn-outline-primary" wire:click="edit({{ $user->id }})">Editar</button>
                                            @endcan
                                            @can('delete', $user)
                                                <button type="button" class="btn btn-outline-danger"
                                                        wire:click="delete({{ $user->id }})"
                                                        wire:confirm="¿Eliminar este usuario? Esta acción no se puede deshacer.">Eliminar</button>
                                            @endcan
                                        </div>
                                    </td>
                                @endcanany
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4 text-center">No hay usuarios para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
