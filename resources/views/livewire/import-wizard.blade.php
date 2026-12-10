<div>
    @if ($batch === null)
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Subir planilla de equipos</h2>
                <p class="text-muted">Formato aceptado: XLSX, hasta 5&nbsp;MB. La planilla debe tener columnas "Usuario" y "Sector"; el resto de las columnas de equipos son opcionales.</p>

                <form wire:submit="uploadAndParse">
                    <div class="mb-3">
                        <input type="file" wire:model="file" class="form-control @error('file') is-invalid @enderror" accept=".xlsx">
                        @error('file') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        <div wire:loading wire:target="file" class="form-text">Cargando archivo…</div>
                    </div>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="uploadAndParse">
                        Analizar archivo
                    </button>
                </form>
            </div>
        </div>
    @elseif ($batch->isPendingReview())
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="d-flex gap-3">
                <span class="badge bg-warning text-dark fs-6">En revisión</span>
                <span class="text-muted small align-self-center">{{ $batch->total_rows }} fila(s) totales</span>
            </div>
            <div class="d-flex gap-2">
                @can('cancel', $batch)
                    <button type="button" class="btn btn-outline-danger" wire:click="cancelImport"
                            wire:confirm.danger="¿Cancelar esta importación? No se modificará ningún dato.">
                        Cancelar importación
                    </button>
                @endcan
                @can('confirm', $batch)
                    <button type="button" class="btn btn-primary" wire:click="confirmImport"
                            wire:confirm="¿Confirmás la importación? Se crearán los colaboradores, sectores y activos según lo decidido en cada fila.">
                        Confirmar importación
                    </button>
                @endcan
            </div>
        </div>

        @if ($error)
            <div class="alert alert-danger" role="alert">{{ $error }}</div>
        @endif

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-2 filter-bar">
                    <div class="col-12 col-md-6">
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control"
                               placeholder="Buscar por usuario o sector" aria-label="Buscar filas">
                    </div>
                    <div class="col-12 col-md-4">
                        <select wire:model.live="filterMode" class="form-select" aria-label="Filtrar filas">
                            <option value="">Todas las filas</option>
                            <option value="unresolved">Sin resolver</option>
                            <option value="ambiguous">Con valores ambiguos</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-center justify-content-end">
                        <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="saveProgress">Guardar avance</button>
                    </div>
                </div>
            </div>
        </div>

        @foreach ($rows as $row)
            <div class="card shadow-sm mb-3 {{ $row->is_skipped ? 'border-secondary' : ($row->isReady() ? 'border-success' : 'border-warning') }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                        <h2 class="h6 mb-0">
                            Fila {{ $row->row_number }}
                            @if ($row->raw_usuario)
                                — {{ $row->raw_usuario }}
                            @else
                                <span class="text-muted">(sin nombre de usuario)</span>
                            @endif
                        </h2>
                        <div>
                            @if ($rowStates[$row->id]['isSkipped'])
                                <span class="badge bg-secondary">Omitida</span>
                            @elseif ($row->isReady())
                                <span class="badge bg-success">Lista</span>
                            @else
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="omitirFila{{ $row->id }}"
                               wire:model="rowStates.{{ $row->id }}.isSkipped">
                        <label class="form-check-label" for="omitirFila{{ $row->id }}">Omitir esta fila completa de la importación</label>
                    </div>

                    @unless ($rowStates[$row->id]['isSkipped'])
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">Colaborador</label>
                                @if (! $row->raw_usuario)
                                    <p class="form-text mb-0">Sin nombre de usuario en la planilla: no se creará colaborador. Los equipos de esta fila se registrarán sin responsable asignado.</p>
                                @else
                                    <div class="d-flex flex-column gap-2">
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="colabExistente{{ $row->id }}"
                                                   wire:model="rowStates.{{ $row->id }}.collaboratorDecision" value="existing">
                                            <label class="form-check-label" for="colabExistente{{ $row->id }}">Usar colaborador existente</label>
                                        </div>
                                        @if ($rowStates[$row->id]['collaboratorDecision'] === 'existing')
                                            <select class="form-select form-select-sm" wire:model="rowStates.{{ $row->id }}.existingCollaboratorId">
                                                <option value="">Seleccioná...</option>
                                                @foreach ($this->collaboratorSuggestions as $option)
                                                    <option value="{{ $option->id }}">{{ $option->full_name }}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="colabNuevo{{ $row->id }}"
                                                   wire:model="rowStates.{{ $row->id }}.collaboratorDecision" value="create">
                                            <label class="form-check-label" for="colabNuevo{{ $row->id }}">Crear nuevo colaborador</label>
                                        </div>
                                        @if ($rowStates[$row->id]['collaboratorDecision'] === 'create')
                                            <input type="text" class="form-control form-control-sm"
                                                   wire:model.live.debounce.300ms="rowStates.{{ $row->id }}.newCollaboratorName"
                                                   placeholder="Nombre y apellido">
                                            @if ($this->collaboratorNameExists($rowStates[$row->id]['newCollaboratorName'] ?? ''))
                                                <span class="badge bg-warning text-dark align-self-start">Posible duplicado: ya existe un colaborador con ese nombre</span>
                                            @endif
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Sector</label>
                                @if (! $row->raw_sector)
                                    <p class="form-text mb-0">Sin sector informado en la planilla.</p>
                                @else
                                    <div class="d-flex flex-column gap-2">
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="sectorExistente{{ $row->id }}"
                                                   wire:model="rowStates.{{ $row->id }}.sectorDecision" value="existing">
                                            <label class="form-check-label" for="sectorExistente{{ $row->id }}">Usar sector existente</label>
                                        </div>
                                        @if ($rowStates[$row->id]['sectorDecision'] === 'existing')
                                            <select class="form-select form-select-sm" wire:model="rowStates.{{ $row->id }}.existingSectorId">
                                                <option value="">Seleccioná...</option>
                                                @foreach ($this->sectorSuggestions as $option)
                                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="sectorNuevo{{ $row->id }}"
                                                   wire:model="rowStates.{{ $row->id }}.sectorDecision" value="create">
                                            <label class="form-check-label" for="sectorNuevo{{ $row->id }}">Crear nuevo sector</label>
                                        </div>
                                        @if ($rowStates[$row->id]['sectorDecision'] === 'create')
                                            <input type="text" class="form-control form-control-sm"
                                                   wire:model.live.debounce.300ms="rowStates.{{ $row->id }}.newSectorName"
                                                   placeholder="Nombre del sector">
                                            @if ($this->sectorNameExists($rowStates[$row->id]['newSectorName'] ?? ''))
                                                <span class="badge bg-warning text-dark align-self-start">Posible duplicado: ya existe un sector con ese nombre</span>
                                            @endif
                                        @endif

                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" id="sectorPendiente{{ $row->id }}"
                                                   wire:model="rowStates.{{ $row->id }}.sectorDecision" value="pending">
                                            <label class="form-check-label" for="sectorPendiente{{ $row->id }}">Dejar sin sector por ahora</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <h3 class="h6">Equipos detectados ({{ $row->items->count() }})</h3>
                        @if ($row->items->isEmpty())
                            <p class="text-muted small">Esta fila no tiene equipos cargados en la planilla.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Columna</th>
                                            <th>Texto original</th>
                                            <th>Categoría sugerida</th>
                                            <th>Decisión</th>
                                            <th>Observación</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($row->items as $item)
                                            <tr class="{{ $item->is_ambiguous ? 'table-warning' : '' }}">
                                                <td>{{ $item->source_column }}</td>
                                                <td>
                                                    {{ $item->original_text }}
                                                    @if ($item->is_ambiguous)
                                                        <span class="badge bg-warning text-dark ms-1">Valor ambiguo</span>
                                                    @endif
                                                </td>
                                                <td>{{ $item->suggested_category }}</td>
                                                <td>
                                                    <select class="form-select form-select-sm" wire:model="itemStates.{{ $item->id }}.action">
                                                        <option value="">Sin decidir</option>
                                                        <option value="create">Crear activo individual</option>
                                                        <option value="note">Dejar como nota pendiente</option>
                                                        <option value="skip">Omitir</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    @if ($itemStates[$item->id]['action'] === 'skip')
                                                        <input type="text" class="form-control form-control-sm"
                                                               wire:model="itemStates.{{ $item->id }}.skipReason"
                                                               placeholder="Motivo de la omisión (requerido)">
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <div class="mt-2">
                            <label class="form-label">Observaciones de la fila (opcional)</label>
                            <input type="text" class="form-control form-control-sm" wire:model="rowStates.{{ $row->id }}.notes">
                        </div>
                    @endunless
                </div>
            </div>
        @endforeach

        <div class="mt-3">
            {{ $rows->links('pagination::bootstrap-5') }}
        </div>
    @else
        @php
            $statusLabel = $batch->status === 'confirmed' ? 'Confirmada' : 'Cancelada';
            $statusBadge = $batch->status === 'confirmed' ? 'bg-success' : 'bg-secondary';
        @endphp
        <span class="badge {{ $statusBadge }} fs-6 mb-3">{{ $statusLabel }}</span>

        @if ($batch->status === 'confirmed')
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-3">
                    <div class="card text-center"><div class="card-body">
                        <p class="text-muted small mb-1">Colaboradores creados</p>
                        <p class="h4 mb-0">{{ $batch->created_collaborators_count }}</p>
                    </div></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center"><div class="card-body">
                        <p class="text-muted small mb-1">Activos creados</p>
                        <p class="h4 mb-0">{{ $batch->created_assets_count }}</p>
                    </div></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center"><div class="card-body">
                        <p class="text-muted small mb-1">Notas pendientes</p>
                        <p class="h4 mb-0">{{ $batch->pending_notes_count }}</p>
                    </div></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center"><div class="card-body">
                        <p class="text-muted small mb-1">Omitidos</p>
                        <p class="h4 mb-0">{{ $batch->skipped_items_count }}</p>
                    </div></div>
                </div>
            </div>
        @else
            <p class="text-muted">Esta importación fue cancelada el {{ $batch->cancelled_at?->format('d/m/Y H:i') }}. No se modificó ningún dato.</p>
        @endif
    @endif
</div>
