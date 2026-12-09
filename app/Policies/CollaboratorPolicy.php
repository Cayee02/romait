<?php

namespace App\Policies;

use App\Models\Collaborator;
use App\Models\User;

class CollaboratorPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Collaborator $collaborator): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canManageCatalogs();
    }

    public function update(User $user, Collaborator $collaborator): bool
    {
        return $user->canManageCatalogs();
    }

    /**
     * Un colaborador desvinculado se marca inactivo; nunca se elimina.
     */
    public function deactivate(User $user, Collaborator $collaborator): bool
    {
        return $user->canManageCatalogs();
    }

    public function delete(User $user, Collaborator $collaborator): bool
    {
        return false;
    }

    public function restore(User $user, Collaborator $collaborator): bool
    {
        return false;
    }

    public function forceDelete(User $user, Collaborator $collaborator): bool
    {
        return false;
    }
}
