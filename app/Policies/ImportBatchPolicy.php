<?php

namespace App\Policies;

use App\Models\ImportBatch;
use App\Models\User;

class ImportBatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageCatalogs();
    }

    public function view(User $user, ImportBatch $importBatch): bool
    {
        return $user->canManageCatalogs();
    }

    public function create(User $user): bool
    {
        return $user->canManageCatalogs();
    }

    /**
     * Confirmar la importación: mismo criterio que crear, pero solo sobre lotes en revisión.
     */
    public function confirm(User $user, ImportBatch $importBatch): bool
    {
        return $user->canManageCatalogs() && $importBatch->isPendingReview();
    }

    public function cancel(User $user, ImportBatch $importBatch): bool
    {
        return $user->canManageCatalogs() && $importBatch->isPendingReview();
    }

    public function update(User $user, ImportBatch $importBatch): bool
    {
        return false;
    }

    public function delete(User $user, ImportBatch $importBatch): bool
    {
        return false;
    }

    public function restore(User $user, ImportBatch $importBatch): bool
    {
        return false;
    }

    public function forceDelete(User $user, ImportBatch $importBatch): bool
    {
        return false;
    }
}
