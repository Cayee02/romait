<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Assignment;
use App\Models\AuditLog;
use App\Models\Collaborator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class AssignmentManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $collaboratorSearch = '';

    public ?int $collaboratorId = null;

    public string $assetSearch = '';

    /** @var array<int, int> */
    public array $selectedAssetIds = [];

    public ?string $notes = null;

    public ?string $assignedAt = null;

    public ?string $error = null;

    public function mount(): void
    {
        $this->assignedAt = now()->format('Y-m-d\TH:i');
    }

    #[Computed]
    public function collaboratorResults()
    {
        if ($this->collaboratorId !== null || trim($this->collaboratorSearch) === '') {
            return collect();
        }

        return Collaborator::query()
            ->active()
            ->where(function ($query): void {
                $query->where('full_name', 'like', '%'.$this->collaboratorSearch.'%')
                    ->orWhere('employee_code', 'like', '%'.$this->collaboratorSearch.'%');
            })
            ->orderBy('full_name')
            ->limit(8)
            ->get();
    }

    #[Computed]
    public function selectedCollaborator(): ?Collaborator
    {
        return $this->collaboratorId !== null ? Collaborator::find($this->collaboratorId) : null;
    }

    #[Computed]
    public function assetResults()
    {
        if (trim($this->assetSearch) === '') {
            return collect();
        }

        return Asset::query()
            ->available()
            ->whereNotIn('id', $this->selectedAssetIds)
            ->where(function ($query): void {
                $query->where('internal_code', 'like', '%'.$this->assetSearch.'%')
                    ->orWhere('brand', 'like', '%'.$this->assetSearch.'%')
                    ->orWhere('model', 'like', '%'.$this->assetSearch.'%')
                    ->orWhere('serial_number', 'like', '%'.$this->assetSearch.'%');
            })
            ->with('category')
            ->orderBy('internal_code')
            ->limit(8)
            ->get();
    }

    #[Computed]
    public function selectedAssets()
    {
        if ($this->selectedAssetIds === []) {
            return collect();
        }

        return Asset::query()->with('category')->whereIn('id', $this->selectedAssetIds)->get();
    }

    public function selectCollaborator(int $collaboratorId): void
    {
        $this->collaboratorId = $collaboratorId;
        $this->collaboratorSearch = '';
    }

    public function clearCollaborator(): void
    {
        $this->collaboratorId = null;
    }

    public function addAsset(int $assetId): void
    {
        $isAvailable = Asset::query()->where('id', $assetId)->where('current_status', Asset::STATUS_AVAILABLE)->exists();

        if ($isAvailable && ! in_array($assetId, $this->selectedAssetIds, true)) {
            $this->selectedAssetIds[] = $assetId;
        }

        $this->assetSearch = '';
    }

    public function removeAsset(int $assetId): void
    {
        $this->selectedAssetIds = array_values(array_diff($this->selectedAssetIds, [$assetId]));
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function confirmAssign()
    {
        Gate::authorize('create', Assignment::class);

        $this->error = null;

        if ($this->collaboratorId === null) {
            $this->error = 'Seleccioná un colaborador activo.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        if ($this->selectedAssetIds === []) {
            $this->error = 'Agregá al menos un activo disponible.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $collaborator = Collaborator::find($this->collaboratorId);

        if ($collaborator === null || ! $collaborator->isActive()) {
            $this->error = 'El colaborador seleccionado ya no está activo.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $assignedAt = $this->assignedAt ?: now()->format('Y-m-d\TH:i');
        $assetIds = $this->selectedAssetIds;

        try {
            $assignment = DB::transaction(function () use ($collaborator, $assignedAt, $assetIds) {
                $assets = Asset::query()->whereIn('id', $assetIds)->lockForUpdate()->get();

                $unavailable = $assets->filter(fn (Asset $asset) => $asset->current_status !== Asset::STATUS_AVAILABLE);

                if ($unavailable->isNotEmpty() || $assets->count() !== count($assetIds)) {
                    throw new \RuntimeException(
                        'Alguno de los activos seleccionados ya no está disponible: '
                        .$unavailable->pluck('internal_code')->implode(', ')
                    );
                }

                $assignment = Assignment::create([
                    'collaborator_id' => $collaborator->id,
                    'sector_id_snapshot' => $collaborator->sector_id,
                    'assigned_at' => $assignedAt,
                    'delivered_by' => Auth::id(),
                    'status' => Assignment::STATUS_OPEN,
                    'notes' => $this->notes,
                ]);

                foreach ($assets as $asset) {
                    $assignment->items()->create(['asset_id' => $asset->id]);

                    $asset->update(['current_status' => Asset::STATUS_ASSIGNED]);

                    AssetMovement::create([
                        'asset_id' => $asset->id,
                        'assignment_id' => $assignment->id,
                        'movement_type' => AssetMovement::TYPE_ASSIGNED,
                        'from_status' => Asset::STATUS_AVAILABLE,
                        'to_status' => Asset::STATUS_ASSIGNED,
                        'to_collaborator_id' => $collaborator->id,
                        'performed_by' => Auth::id(),
                        'occurred_at' => now(),
                        'notes' => $this->notes,
                    ]);
                }

                return $assignment;
            });
        } catch (\RuntimeException $exception) {
            $this->error = $exception->getMessage();
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        AuditLog::record('assignment.created', Assignment::class, $assignment->id, null, [
            'collaborator_id' => $assignment->collaborator_id,
            'asset_ids' => $assetIds,
        ]);

        $this->dispatch('notify', type: 'success', message: 'Asignación registrada correctamente.');

        $this->redirect(route('assignments.show', $assignment));
    }

    public function resetForm(): void
    {
        $this->reset(['collaboratorId', 'collaboratorSearch', 'assetSearch', 'selectedAssetIds', 'notes', 'error']);
        $this->assignedAt = now()->format('Y-m-d\TH:i');
    }

    public function render()
    {
        $assignments = Assignment::query()
            ->with(['collaborator', 'items'])
            ->when($this->search !== '', function ($query): void {
                $query->whereHas('collaborator', function ($query): void {
                    $query->where('full_name', 'like', '%'.$this->search.'%')
                        ->orWhere('employee_code', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.assignment-manager', ['assignments' => $assignments]);
    }
}
