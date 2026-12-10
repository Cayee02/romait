<?php

namespace App\Livewire;

use App\Models\AssetCategory;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class AssetCategoryManager extends Component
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
            'name' => ['required', 'string', 'max:100', Rule::unique('asset_categories', 'name')->ignore($this->editingId)],
            'description' => ['nullable', 'string', 'max:255'],
            'isActive' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'name.required' => 'Ingresá el nombre de la categoría.',
            'name.unique' => 'Ya existe una categoría con ese nombre.',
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
            $category = AssetCategory::findOrFail($this->editingId);
            Gate::authorize('update', $category);
        } else {
            Gate::authorize('create', AssetCategory::class);
        }

        $validated = $this->validate();

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'],
            'is_active' => $validated['isActive'],
        ];

        if ($this->editingId !== null) {
            $category->update($data);
            $this->dispatch('notify', type: 'success', message: 'Categoría actualizada correctamente.');
        } else {
            AssetCategory::create($data);
            $this->dispatch('notify', type: 'success', message: 'Categoría creada correctamente.');
        }

        $this->resetForm();
    }

    public function edit(int $categoryId): void
    {
        $category = AssetCategory::findOrFail($categoryId);
        Gate::authorize('update', $category);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description;
        $this->isActive = $category->is_active;
    }

    public function toggleStatus(int $categoryId): void
    {
        $category = AssetCategory::findOrFail($categoryId);
        Gate::authorize('update', $category);

        $category->update(['is_active' => ! $category->is_active]);
        $this->dispatch('notify', type: 'success', message: $category->is_active ? 'Categoría activada.' : 'Categoría desactivada.');
    }

    public function delete(int $categoryId): void
    {
        $category = AssetCategory::findOrFail($categoryId);

        if (! Gate::allows('delete', $category)) {
            $this->error = 'No se puede eliminar una categoría con activos asociados; desactivela.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $oldValues = $category->only(['name', 'description', 'is_active']);
        $category->delete();
        AuditLog::record('asset_category.deleted', AssetCategory::class, $categoryId, $oldValues);
        $this->dispatch('notify', type: 'success', message: 'Categoría eliminada.');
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
        $categories = AssetCategory::query()
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->statusFilter === 'active', fn ($query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($query) => $query->where('is_active', false))
            ->withCount('assets')
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.asset-category-manager', ['categories' => $categories]);
    }
}
