<?php

namespace App\Livewire;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    public string $statusFilter = '';

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $role = 'viewer';

    public bool $isActive = true;

    public ?int $editingId = null;

    public ?string $error = null;

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($this->editingId)],
            'password' => $this->editingId !== null
                ? ['nullable', 'string', 'min:8']
                : ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'it_manager', 'viewer'])],
            'isActive' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'name.required' => 'Ingresá el nombre del usuario.',
            'email.required' => 'Ingresá el correo electrónico.',
            'email.unique' => 'Ya existe un usuario con ese correo.',
            'password.required' => 'Ingresá una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'role' => 'rol',
            'isActive' => 'activo',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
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
            $user = User::findOrFail($this->editingId);
            Gate::authorize('update', $user);
        } else {
            Gate::authorize('create', User::class);
        }

        if ($this->editingId === Auth::id() && ! $this->isActive) {
            $this->error = 'No podés desactivar tu propio usuario.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $validated = $this->validate();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $validated['isActive'],
        ];

        if ($validated['password'] !== null && $validated['password'] !== '') {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($this->editingId !== null) {
            $oldValues = $user->only(['name', 'email', 'role', 'is_active']);
            $user->update($data);
            AuditLog::record('user.updated', User::class, $user->id, $oldValues, $user->only(['name', 'email', 'role', 'is_active']));
            $this->dispatch('notify', type: 'success', message: 'Usuario actualizado correctamente.');
        } else {
            $newUser = User::create($data);
            AuditLog::record('user.created', User::class, $newUser->id, null, $newUser->only(['name', 'email', 'role', 'is_active']));
            $this->dispatch('notify', type: 'success', message: 'Usuario creado correctamente.');
        }

        $this->resetForm();
    }

    public function edit(int $userId): void
    {
        $user = User::findOrFail($userId);
        Gate::authorize('update', $user);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->isActive = $user->is_active;
        $this->password = '';
    }

    public function delete(int $userId): void
    {
        $user = User::findOrFail($userId);
        Gate::authorize('delete', $user);

        if ($userId === Auth::id()) {
            $this->error = 'No podés eliminar tu propio usuario.';
            $this->dispatch('notify', type: 'error', message: $this->error);

            return;
        }

        $oldValues = $user->only(['name', 'email', 'role', 'is_active']);
        $user->delete();
        AuditLog::record('user.deleted', User::class, $userId, $oldValues);
        $this->dispatch('notify', type: 'success', message: 'Usuario eliminado.');
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'email', 'password']);
        $this->role = 'viewer';
        $this->isActive = true;
        $this->error = null;
        $this->resetValidation();
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->roleFilter !== '', fn ($query) => $query->where('role', $this->roleFilter))
            ->when($this->statusFilter === 'active', fn ($query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.user-manager', ['users' => $users]);
    }
}
