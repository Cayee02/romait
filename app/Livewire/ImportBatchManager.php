<?php

namespace App\Livewire;

use App\Models\ImportBatch;
use Livewire\Component;
use Livewire\WithPagination;

class ImportBatchManager extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $batches = ImportBatch::query()
            ->with('uploadedBy')
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.import-batch-manager', ['batches' => $batches]);
    }
}
