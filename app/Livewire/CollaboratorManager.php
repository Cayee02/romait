<?php

namespace App\Livewire;

use App\Models\AuditLog;
use App\Models\Collaborator;
use App\Models\Sector;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class CollaboratorManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $sectorFilter = '';

    public string $statusFilter = '';

    public ?string $employeeCode = null;

    public string $fullName = '';

    public ?string $jobTitle = null;

    public ?int $sectorId = null;

    public ?string $admissionDate = null;

    public ?string $notes = null;

    public ?int $editingId = null;

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'employeeCode' => ['nullable', 'string', 'max:50', Rule::unique('collaborators', 'employee_code')->ignore($this->editingId)],
            'fullName' => ['required', 'string', 'max:150'],
            'jobTitle' => ['nullable', 'string', 'max:100'],
            'sectorId' => $this->editingId !== null
                ? ['nullable', Rule::exists('sectors', 'id')]
                : ['nullable', Rule::exists('sectors', 'id')->where('is_active', true)],
            'admissionDate' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'fullName.required' => 'Ingresá el nombre del colaborador.',
            'fullName.max' => 'El nombre no puede superar los 150 caracteres.',
            'employeeCode.unique' => 'Ya existe otro colaborador con ese legajo.',
            'employeeCode.max' => 'El legajo no puede superar los 50 caracteres.',
            'sectorId.exists' => 'Seleccioná un sector activo.',
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'employeeCode' => 'legajo',
            'fullName' => 'nombre',
            'jobTitle' => 'cargo',
            'sectorId' => 'sector',
            'admissionDate' => 'fecha de ingreso',
            'notes' => 'observaciones',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSectorFilter(): void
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
            $collaborator = Collaborator::findOrFail($this->editingId);
            Gate::authorize('update', $collaborator);
        } else {
            Gate::authorize('create', Collaborator::class);
        }

        $validated = $this->validate();

        $data = [
            'employee_code' => $validated['employeeCode'] ?: null,
            'full_name' => $validated['fullName'],
            'job_title' => $validated['jobTitle'] ?: null,
            'sector_id' => $validated['sectorId'],
            'admission_date' => $validated['admissionDate'] ?: null,
            'notes' => $validated['notes'] ?: null,
        ];

        if ($this->editingId !== null) {
            $collaborator->update($data);
            $this->dispatch('notify', type: 'success', message: 'Colaborador actualizado correctamente.');
        } else {
            Collaborator::create($data);
            $this->dispatch('notify', type: 'success', message: 'Colaborador creado correctamente.');
        }

        $this->resetForm();
    }

    public function edit(int $collaboratorId): void
    {
        $collaborator = Collaborator::findOrFail($collaboratorId);
        Gate::authorize('update', $collaborator);

        $this->editingId = $collaborator->id;
        $this->employeeCode = $collaborator->employee_code;
        $this->fullName = $collaborator->full_name;
        $this->jobTitle = $collaborator->job_title;
        $this->sectorId = $collaborator->sector_id;
        $this->admissionDate = $collaborator->admission_date?->toDateString();
        $this->notes = $collaborator->notes;
    }

    public function deactivate(int $collaboratorId): void
    {
        $collaborator = Collaborator::findOrFail($collaboratorId);
        Gate::authorize('deactivate', $collaborator);

        $pending = $collaborator->pendingReturnsCount();

        $collaborator->update([
            'status' => 'inactive',
            'termination_date' => now()->toDateString(),
        ]);

        AuditLog::record('collaborator.deactivated', Collaborator::class, $collaborator->id, null, ['pending_returns' => $pending]);

        if ($pending > 0) {
            $this->dispatch('notify', type: 'warning', message: "Colaborador desactivado. Tiene {$pending} activo(s) sin devolver: registrá la devolución desde Asignaciones.");
        } else {
            $this->dispatch('notify', type: 'success', message: 'Colaborador marcado como inactivo.');
        }
    }

    public function activate(int $collaboratorId): void
    {
        $collaborator = Collaborator::findOrFail($collaboratorId);
        Gate::authorize('update', $collaborator);

        $collaborator->update([
            'status' => 'active',
            'termination_date' => null,
        ]);

        $this->dispatch('notify', type: 'success', message: 'Colaborador activado.');
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'employeeCode', 'fullName', 'jobTitle', 'sectorId', 'admissionDate', 'notes']);
        $this->resetValidation();
    }

    public function render()
    {
        $collaborators = Collaborator::query()
            ->with('sector')
            ->withCount(['assignmentItems as pending_items_count' => fn ($query) => $query->whereNull('returned_at')])
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('full_name', 'like', '%'.$this->search.'%')
                        ->orWhere('employee_code', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->sectorFilter !== '', fn ($query) => $query->where('sector_id', $this->sectorFilter))
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->orderBy('full_name')
            ->paginate(10);

        $allSectors = Sector::orderBy('name')->get();
        $sectorOptions = Sector::active()->orderBy('name')->get();

        if ($this->editingId !== null && $this->sectorId !== null && ! $sectorOptions->contains('id', $this->sectorId)) {
            $currentSector = Sector::find($this->sectorId);

            if ($currentSector !== null) {
                $sectorOptions->push($currentSector);
            }
        }

        return view('livewire.collaborator-manager', [
            'collaborators' => $collaborators,
            'sectorOptions' => $sectorOptions,
            'allSectors' => $allSectors,
        ]);
    }
}
