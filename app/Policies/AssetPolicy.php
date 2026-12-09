<?php

namespace App\Policies;

use App\Models\Asset;
use App\Models\User;

class AssetPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Asset $asset): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canManageCatalogs();
    }

    public function update(User $user, Asset $asset): bool
    {
        return $user->canManageCatalogs();
    }

    /**
     * Los activos nunca se eliminan: solo se pasan a estado Retirado (baja lógica).
     */
    public function retire(User $user, Asset $asset): bool
    {
        return $user->canManageCatalogs()
            && ! $asset->isRetired()
            && $asset->current_status !== Asset::STATUS_ASSIGNED;
    }

    public function delete(User $user, Asset $asset): bool
    {
        return false;
    }

    public function restore(User $user, Asset $asset): bool
    {
        return false;
    }

    public function forceDelete(User $user, Asset $asset): bool
    {
        return false;
    }
}
