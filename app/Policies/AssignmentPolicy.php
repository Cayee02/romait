<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Assignment $assignment): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canManageCatalogs();
    }

    /**
     * Registrar una devolución (total o parcial) sobre una asignación abierta.
     */
    public function return(User $user, Assignment $assignment): bool
    {
        return $user->canManageCatalogs() && $assignment->isOpen();
    }

    public function update(User $user, Assignment $assignment): bool
    {
        return false;
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return false;
    }

    public function restore(User $user, Assignment $assignment): bool
    {
        return false;
    }

    public function forceDelete(User $user, Assignment $assignment): bool
    {
        return false;
    }
}
