<?php

namespace App\Policies;

use App\Models\AssetCategory;
use App\Models\User;

class AssetCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AssetCategory $assetCategory): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->canManageCatalogs();
    }

    public function update(User $user, AssetCategory $assetCategory): bool
    {
        return $user->canManageCatalogs();
    }

    public function delete(User $user, AssetCategory $assetCategory): bool
    {
        return $user->canManageCatalogs() && ! $assetCategory->assets()->exists();
    }

    public function restore(User $user, AssetCategory $assetCategory): bool
    {
        return false;
    }

    public function forceDelete(User $user, AssetCategory $assetCategory): bool
    {
        return false;
    }
}
