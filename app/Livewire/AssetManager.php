<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\AssetCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class AssetManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $categoryFilter = '';

    #[Url]
    public string $statusFilter = '';

    public ?int $assetCategoryId = null;

    public ?string $brand = null;

    public ?string $model = null;

    public ?string $serialNumber = null;

    public ?string $description = null;

    public string $currentStatus = Asset::STATUS_AVAILABLE;

    public ?string $currentLocation = null;

    public ?string $purchaseDate = null;

    public ?string $notes = null;

    public ?int $editingId = null;

    public ?string $error = null;

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'assetCategoryId' => $this->editingId !== null
                ? ['required', Rule::exists('asset_categories', 'id')]
                : ['required', Rule::exists('asset_categories', 'id')->where('is_active', true)],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serialNumber' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'currentStatus' => $this->editingId !== null
                ? ['required', Rule::in([Asset::STATUS_AVAILABLE, Asset::STATUS_REPAIR, Asset::STATUS_RETIRED, Asset::STATUS_ASSIGNED])]
                : [],
            'currentLocation' => ['nullable', 'string', 'max:150'],
            'purchaseDate' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'assetCategoryId.required' => 'Seleccioná una categoría.',
            'assetCategoryId.exists' => 'Seleccioná una categoría activa.',
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'assetCategoryId' => 'categoría',
            'brand' => 'marca',
            'model' => 'modelo',
            'serialNumber' => 'número de serie',
            'description' => 'descripción',
            'currentLocation' => 'ubicación',
            'purchaseDate' => 'fecha de compra',
            'notes' => 'observaciones',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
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
            $asset = Asset::findOrFail($this->editingId);
            Gate::authorize('update', $asset);
        } else {
            Gate::authorize('create', Asset::class);
        }

        $validated = $this->validate();

        $data = [
            'asset_category_id' => $validated['assetCategoryId'],
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'serial_number' => $validated['serialNumber'],
            'description' => $validated['description'],
            'current_location' => $validated['currentLocation'],
            'purchase_date' => $validated['purchaseDate'] ?: null,
            'notes' => $validated['notes'],
        ];

        if ($this->editingId !== null) {
            $data['current_status'] = $validated['currentStatus'];
            $asset->update($data);
            $this->dispatch('notify', type: 'success', message: 'Activo actualizado correctamente.');
        } else {
            DB::transaction(function () use ($data): void {
                $data['internal_code'] = Asset::nextInternalCode();
                $data['current_status'] = Asset::STATUS_AVAILABLE;
                $data['created_by'] = Auth::id();

                Asset::create($data);
            });

            $this->dispatch('notify', type: 'success', message: 'Activo creado correctamente.');
        }

        $this->resetForm();
    }

    public function edit(int $assetId): void
    {
        $asset = Asset::findOrFail($assetId);
        Gate::authorize('update', $asset);

        $this->editingId = $asset->id;
        $this->assetCategoryId = $asset->asset_category_id;
        $this->brand = $asset->brand;
        $this->model = $asset->model;
        $this->serialNumber = $asset->serial_number;
        $this->description = $asset->description;
        $this->currentStatus = $asset->current_status;
        $this->currentLocation = $asset->current_location;
        $this->purchaseDate = $asset->purchase_date?->toDateString();
        $this->notes = $asset->notes;
    }

    public function retire(int $assetId): void
    {
        $asset = Asset::findOrFail($assetId);

        if (! Gate::allows('retire', $asset)) {
            $this->error = 'Este activo ya está retirado.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $asset->update(['current_status' => Asset::STATUS_RETIRED]);
        $this->dispatch('notify', type: 'success', message: 'Activo retirado.');
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'assetCategoryId', 'brand', 'model', 'serialNumber', 'description', 'currentLocation', 'purchaseDate', 'notes']);
        $this->currentStatus = Asset::STATUS_AVAILABLE;
        $this->error = null;
        $this->resetValidation();
    }

    public function render()
    {
        $assets = Asset::query()
            ->with('category')
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('internal_code', 'like', '%'.$this->search.'%')
                        ->orWhere('brand', 'like', '%'.$this->search.'%')
                        ->orWhere('model', 'like', '%'.$this->search.'%')
                        ->orWhere('serial_number', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->categoryFilter !== '', fn ($query) => $query->where('asset_category_id', $this->categoryFilter))
            ->when($this->statusFilter !== '', fn ($query) => $query->where('current_status', $this->statusFilter))
            ->orderByDesc('id')
            ->paginate(10);

        $allCategories = AssetCategory::orderBy('name')->get();
        $categoryOptions = AssetCategory::active()->orderBy('name')->get();

        if ($this->editingId !== null && $this->assetCategoryId !== null && ! $categoryOptions->contains('id', $this->assetCategoryId)) {
            $currentCategory = AssetCategory::find($this->assetCategoryId);

            if ($currentCategory !== null) {
                $categoryOptions->push($currentCategory);
            }
        }

        return view('livewire.asset-manager', [
            'assets' => $assets,
            'categoryOptions' => $categoryOptions,
            'allCategories' => $allCategories,
        ]);
    }
}
