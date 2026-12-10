<?php

namespace App\Livewire;

use App\Models\AuditLog;
use App\Models\Sector;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class SectorManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $name = '';

    public ?string $description = null;

    public bool $isActive = true;

    public ?int $editingId = null;

    public ?string $error = null;

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('sectors', 'name')->ignore($this->editingId)],
            'description' => ['nullable', 'string', 'max:255'],
            'isActive' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'name.required' => 'Ingresá el nombre del sector.',
            'name.unique' => 'Ya existe un sector con ese nombre.',
            'name.max' => 'El nombre no puede superar los 100 caracteres.',
            'description.max' => 'La descripción no puede superar los 255 caracteres.',
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return ['name' => 'nombre', 'description' => 'descripción', 'isActive' => 'activo'];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        if ($this->editingId !== null) {
            $sector = Sector::findOrFail($this->editingId);
            Gate::authorize('update', $sector);
        } else {
            Gate::authorize('create', Sector::class);
        }

        $validated = $this->validate();

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_active' => $validated['isActive'],
        ];

        if ($this->editingId !== null) {
            $sector->update($data);
            $this->dispatch('notify', type: 'success', message: 'Sector actualizado correctamente.');
        } else {
            Sector::create($data);
            $this->dispatch('notify', type: 'success', message: 'Sector creado correctamente.');
        }

        $this->resetForm();
    }

    public function edit(int $sectorId): void
    {
        $sector = Sector::findOrFail($sectorId);
        Gate::authorize('update', $sector);

        $this->editingId = $sector->id;
        $this->name = $sector->name;
        $this->description = $sector->description;
        $this->isActive = $sector->is_active;
    }

    public function toggleStatus(int $sectorId): void
    {
        $sector = Sector::findOrFail($sectorId);
        Gate::authorize('update', $sector);

        $sector->update(['is_active' => ! $sector->is_active]);
        $this->dispatch('notify', type: 'success', message: $sector->is_active ? 'Sector activado.' : 'Sector desactivado.');
    }

    public function delete(int $sectorId): void
    {
        $sector = Sector::findOrFail($sectorId);

        if (! Gate::allows('delete', $sector)) {
            $this->error = 'No se puede eliminar un sector con colaboradores asociados; desactivelo.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $oldValues = $sector->only(['name', 'description', 'is_active']);
        $sector->delete();
        AuditLog::record('sector.deleted', Sector::class, $sectorId, $oldValues);
        $this->dispatch('notify', type: 'success', message: 'Sector eliminado.');
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'description']);
        $this->isActive = true;
        $this->error = null;
        $this->resetValidation();
    }

    public function render()
    {
        $sectors = Sector::query()
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->statusFilter === 'active', fn ($query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.sector-manager', ['sectors' => $sectors]);
    }
}
