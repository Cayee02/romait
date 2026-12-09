<div>
    @if ($pendingItems->isEmpty())
        <div class="alert alert-success mb-0" role="status">Todos los activos de esta asignación ya fueron devueltos.</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-3">
                <thead class="table-light">
                    <tr>
                        <th style="width: 2.5rem;"></th>
                        <th>Activo</th>
                        <th>Condición al devolver</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendingItems as $item)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input" wire:model="itemStates.{{ $item->id }}.included">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->asset->internal_code }}</div>
                                <div class="small text-muted">{{ $item->asset->category->name }} {{ trim(($item->asset->brand ?? '').' '.($item->asset->model ?? '')) }}</div>
                            </td>
                            <td>
                                <select wire:model="itemStates.{{ $item->id }}.condition" class="form-select form-select-sm">
                                    @foreach (App\Models\AssignmentItem::conditionLabels() as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" wire:model="itemStates.{{ $item->id }}.notes" class="form-control form-control-sm" placeholder="Opcional">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="button" class="btn btn-primary"
                wire:click="confirmReturn"
                wire:confirm="¿Confirmás la devolución de los activos seleccionados?">
            Registrar devolución
        </button>
    @endif
</div>
