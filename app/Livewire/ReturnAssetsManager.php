<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Assignment;
use App\Models\AssignmentItem;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class ReturnAssetsManager extends Component
{
    public Assignment $assignment;

    /** @var array<int, array{included: bool, condition: string, notes: string}> */
    public array $itemStates = [];

    public ?string $error = null;

    public function mount(Assignment $assignment): void
    {
        $this->assignment = $assignment;

        foreach ($assignment->pendingItems()->with('asset')->get() as $item) {
            $this->itemStates[$item->id] = [
                'included' => false,
                'condition' => AssignmentItem::CONDITION_GOOD,
                'notes' => '',
            ];
        }
    }

    public function confirmReturn(): void
    {
        Gate::authorize('return', $this->assignment);

        $this->error = null;

        $selectedIds = collect($this->itemStates)
            ->filter(fn (array $state) => $state['included'])
            ->keys()
            ->all();

        if ($selectedIds === []) {
            $this->error = 'Seleccioná al menos un activo a devolver.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $validConditions = array_keys(AssignmentItem::conditionLabels());

        foreach ($selectedIds as $itemId) {
            if (! in_array($this->itemStates[$itemId]['condition'], $validConditions, true)) {
                $this->error = 'Seleccioná una condición válida para cada activo devuelto.';
                $this->dispatch('notify', type: 'error', message: $this->error);

                return;
            }
        }

        $assignmentId = $this->assignment->id;
        $itemStates = $this->itemStates;

        DB::transaction(function () use ($selectedIds, $itemStates, $assignmentId): void {
            $items = AssignmentItem::query()
                ->whereIn('id', $selectedIds)
                ->whereNull('returned_at')
                ->lockForUpdate()
                ->with('asset')
                ->get();

            foreach ($items as $item) {
                $condition = $itemStates[$item->id]['condition'];
                $notes = $itemStates[$item->id]['notes'] ?: null;
                $newStatus = $condition === AssignmentItem::CONDITION_GOOD
                    ? Asset::STATUS_AVAILABLE
                    : Asset::STATUS_REPAIR;

                $item->update([
                    'returned_at' => now(),
                    'received_by' => Auth::id(),
                    'return_condition' => $condition,
                    'return_notes' => $notes,
                ]);

                $asset = $item->asset;
                $previousStatus = $asset->current_status;
                $asset->update(['current_status' => $newStatus]);

                AssetMovement::create([
                    'asset_id' => $asset->id,
                    'assignment_id' => $assignmentId,
                    'movement_type' => AssetMovement::TYPE_RETURNED,
                    'from_status' => $previousStatus,
                    'to_status' => $newStatus,
                    'from_collaborator_id' => $item->assignment->collaborator_id,
                    'performed_by' => Auth::id(),
                    'occurred_at' => now(),
                    'notes' => $notes,
                ]);
            }

            $assignment = Assignment::findOrFail($assignmentId);

            if ($assignment->pendingItems()->doesntExist()) {
                $assignment->update([
                    'status' => Assignment::STATUS_CLOSED,
                    'closed_at' => now(),
                ]);
            }
        });

        AuditLog::record('assignment.return_registered', Assignment::class, $assignmentId, null, [
            'item_ids' => $selectedIds,
            'conditions' => array_map(fn ($id) => $itemStates[$id]['condition'], $selectedIds),
        ]);

        $this->dispatch('notify', type: 'success', message: 'Devolución registrada correctamente.');

        $this->redirect(route('assignments.show', $assignmentId));
    }

    public function render()
    {
        $pendingItems = $this->assignment->pendingItems()->with('asset.category')->get();

        return view('livewire.return-assets-manager', ['pendingItems' => $pendingItems]);
    }
}
