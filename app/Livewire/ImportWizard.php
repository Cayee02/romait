<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetMovement;
use App\Models\AuditLog;
use App\Models\Collaborator;
use App\Models\ImportBatch;
use App\Models\ImportRow;
use App\Models\ImportRowItem;
use App\Models\Sector;
use App\Services\ExcelImportParser;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ImportWizard extends Component
{
    use WithFileUploads;
    use WithPagination;

    public ?ImportBatch $batch = null;

    public $file;

    public string $search = '';

    public string $filterMode = '';

    /** @var array<int, array{collaboratorDecision: ?string, existingCollaboratorId: ?int, newCollaboratorName: ?string, sectorDecision: ?string, existingSectorId: ?int, newSectorName: ?string, isSkipped: bool, notes: ?string}> */
    public array $rowStates = [];

    /** @var array<int, array{action: ?string, skipReason: ?string}> */
    public array $itemStates = [];

    public ?string $error = null;

    public function mount(?ImportBatch $batch = null): void
    {
        $this->batch = $batch;

        if ($this->batch !== null) {
            $this->loadStatesFromDatabase();
        }
    }

    private function loadStatesFromDatabase(): void
    {
        $rows = $this->batch->rows()->with('items')->get();

        foreach ($rows as $row) {
            $this->rowStates[$row->id] = [
                'collaboratorDecision' => $row->collaborator_decision,
                'existingCollaboratorId' => $row->existing_collaborator_id,
                'newCollaboratorName' => $row->new_collaborator_name ?? $row->raw_usuario,
                'sectorDecision' => $row->sector_decision,
                'existingSectorId' => $row->existing_sector_id,
                'newSectorName' => $row->new_sector_name ?? $row->raw_sector,
                'isSkipped' => (bool) $row->is_skipped,
                'notes' => $row->notes,
            ];

            foreach ($row->items as $item) {
                $this->itemStates[$item->id] = [
                    'action' => $item->action,
                    'skipReason' => $item->skip_reason,
                ];
            }
        }
    }

    public function uploadAndParse(): void
    {
        Gate::authorize('create', ImportBatch::class);

        $this->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:5120'],
        ], [
            'file.required' => 'Seleccioná un archivo XLSX.',
            'file.mimes' => 'El archivo debe tener formato XLSX.',
            'file.max' => 'El archivo no puede superar los 5 MB.',
        ]);

        $parser = new ExcelImportParser;

        try {
            $parsed = $parser->parse($this->file->getRealPath());
        } catch (\RuntimeException $exception) {
            $this->addError('file', $exception->getMessage());

            return;
        }

        if ($parsed['rows'] === []) {
            $this->addError('file', 'El archivo no contiene filas con datos.');

            return;
        }

        $diskPath = $this->file->store('imports');
        $originalName = $this->file->getClientOriginalName();

        $batch = DB::transaction(function () use ($parsed, $diskPath, $originalName) {
            $batch = ImportBatch::create([
                'original_filename' => $originalName,
                'disk_path' => $diskPath,
                'uploaded_by' => Auth::id(),
                'status' => ImportBatch::STATUS_PENDING_REVIEW,
                'total_rows' => count($parsed['rows']),
            ]);

            foreach ($parsed['rows'] as $rowData) {
                $row = $batch->rows()->create([
                    'row_number' => $rowData['row_number'],
                    'raw_usuario' => $rowData['raw_usuario'],
                    'raw_sector' => $rowData['raw_sector'],
                    'sector_decision' => $rowData['raw_sector'] === null ? 'pending' : null,
                ]);

                foreach ($rowData['items'] as $itemData) {
                    $row->items()->create($itemData);
                }
            }

            return $batch;
        });

        $this->dispatch('notify', type: 'success', message: 'Archivo analizado: '.count($parsed['rows']).' fila(s) encontradas. Revisá cada una antes de confirmar.');

        $this->redirect(route('imports.show', $batch));
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterMode(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function collaboratorSuggestions()
    {
        return Collaborator::query()->active()->orderBy('full_name')->get(['id', 'full_name']);
    }

    #[Computed]
    public function sectorSuggestions()
    {
        return Sector::query()->orderBy('name')->get(['id', 'name']);
    }

    public function collaboratorNameExists(string $name): bool
    {
        $name = trim($name);

        if ($name === '') {
            return false;
        }

        return Collaborator::query()->whereRaw('LOWER(full_name) = ?', [mb_strtolower($name)])->exists();
    }

    public function sectorNameExists(string $name): bool
    {
        $name = trim($name);

        if ($name === '') {
            return false;
        }

        return Sector::query()->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->exists();
    }

    public function saveProgress(): void
    {
        Gate::authorize('create', ImportBatch::class);

        foreach ($this->rowStates as $rowId => $state) {
            ImportRow::whereKey($rowId)->update([
                'collaborator_decision' => $state['collaboratorDecision'],
                'existing_collaborator_id' => $state['existingCollaboratorId'],
                'new_collaborator_name' => $state['newCollaboratorName'],
                'sector_decision' => $state['sectorDecision'],
                'existing_sector_id' => $state['existingSectorId'],
                'new_sector_name' => $state['newSectorName'],
                'is_skipped' => $state['isSkipped'],
                'notes' => $state['notes'],
            ]);
        }

        foreach ($this->itemStates as $itemId => $state) {
            ImportRowItem::whereKey($itemId)->update([
                'action' => $state['action'],
                'skip_reason' => $state['skipReason'],
            ]);
        }
    }

    public function cancelImport(): void
    {
        Gate::authorize('cancel', $this->batch);

        Storage::disk('local')->delete($this->batch->disk_path);

        $this->batch->update([
            'status' => ImportBatch::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        AuditLog::record('import.cancelled', ImportBatch::class, $this->batch->id);

        $this->dispatch('notify', type: 'success', message: 'Importación cancelada. No se modificó ningún dato.');

        $this->redirect(route('imports.index'));
    }

    public function confirmImport(): void
    {
        Gate::authorize('confirm', $this->batch);

        $this->error = null;

        $this->saveProgress();

        $rows = $this->batch->rows()->with('items')->get();

        $unresolved = $rows->first(fn (ImportRow $row) => ! $row->isReady());

        if ($unresolved !== null) {
            $this->error = 'Hay filas sin resolver. Revisá cada fila marcada antes de confirmar.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $counters = ['collaborators' => 0, 'assets' => 0, 'notes' => 0, 'skipped' => 0];

        DB::transaction(function () use ($rows, &$counters): void {
            foreach ($rows as $row) {
                if ($row->is_skipped) {
                    $counters['skipped'] += $row->items->count();

                    continue;
                }

                $sectorId = match ($row->sector_decision) {
                    'existing' => $row->existing_sector_id,
                    'create' => Sector::query()->firstOrCreate(
                        ['name' => trim($row->new_sector_name)],
                        ['is_active' => true]
                    )->id,
                    default => null,
                };

                $collaborator = null;

                if ($row->hasUsuario()) {
                    if ($row->collaborator_decision === 'existing') {
                        $collaborator = Collaborator::find($row->existing_collaborator_id);
                    } else {
                        $collaborator = Collaborator::create([
                            'full_name' => trim($row->new_collaborator_name),
                            'sector_id' => $sectorId,
                            'status' => 'active',
                        ]);
                        $counters['collaborators']++;
                    }

                    $row->update(['resulting_collaborator_id' => $collaborator?->id]);
                }

                foreach ($row->items as $item) {
                    if ($item->action === ImportRowItem::ACTION_SKIP) {
                        $counters['skipped']++;

                        continue;
                    }

                    if ($item->action === ImportRowItem::ACTION_NOTE) {
                        $counters['notes']++;

                        continue;
                    }

                    $category = AssetCategory::query()->firstOrCreate(
                        ['name' => $item->suggested_category],
                        ['is_active' => true]
                    );

                    $notes = 'Importado desde Excel (fila '.$row->row_number.', columna '.$item->source_column.').';

                    if ($collaborator !== null) {
                        $notes .= ' Según la planilla, en uso por '.$collaborator->full_name.'; pendiente de verificación física y asignación formal.';
                    }

                    $asset = Asset::create([
                        'internal_code' => Asset::nextInternalCode(),
                        'asset_category_id' => $category->id,
                        'description' => $item->original_text,
                        'current_status' => Asset::STATUS_AVAILABLE,
                        'notes' => $notes,
                        'created_by' => Auth::id(),
                    ]);

                    AssetMovement::create([
                        'asset_id' => $asset->id,
                        'movement_type' => AssetMovement::TYPE_REGISTERED,
                        'to_status' => Asset::STATUS_AVAILABLE,
                        'performed_by' => Auth::id(),
                        'occurred_at' => now(),
                        'notes' => $notes,
                    ]);

                    $item->update(['created_asset_id' => $asset->id]);
                    $counters['assets']++;
                }
            }

            $this->batch->update([
                'status' => ImportBatch::STATUS_CONFIRMED,
                'confirmed_at' => now(),
                'created_collaborators_count' => $counters['collaborators'],
                'created_assets_count' => $counters['assets'],
                'pending_notes_count' => $counters['notes'],
                'skipped_items_count' => $counters['skipped'],
            ]);
        });

        AuditLog::record('import.confirmed', ImportBatch::class, $this->batch->id, null, $counters);

        $this->dispatch('notify', type: 'success', message: 'Importación confirmada correctamente.');

        $this->redirect(route('imports.show', $this->batch));
    }

    public function render()
    {
        if ($this->batch === null) {
            return view('livewire.import-wizard', ['rows' => null]);
        }

        $rows = $this->batch->rows()
            ->with('items')
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('raw_usuario', 'like', '%'.$this->search.'%')
                        ->orWhere('raw_sector', 'like', '%'.$this->search.'%');
                });
            })
            ->get()
            ->when($this->filterMode === 'unresolved', fn ($collection) => $collection->reject(fn (ImportRow $row) => $row->isReady()))
            ->when($this->filterMode === 'ambiguous', fn ($collection) => $collection->filter(fn (ImportRow $row) => $row->items->contains('is_ambiguous', true)));

        $perPage = 5;
        $page = (int) ($this->page ?? 1);
        $paginated = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        return view('livewire.import-wizard', ['rows' => $paginated]);
    }
}
