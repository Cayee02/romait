<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Assignment;
use App\Models\Collaborator;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'totalAssets' => Asset::count(),
            'availableAssets' => Asset::where('current_status', Asset::STATUS_AVAILABLE)->count(),
            'assignedAssets' => Asset::where('current_status', Asset::STATUS_ASSIGNED)->count(),
            'repairAssets' => Asset::where('current_status', Asset::STATUS_REPAIR)->count(),
        ]);
    }

    public function collaborators(): View
    {
        Gate::authorize('viewAny', Collaborator::class);

        return view('collaborators.index');
    }

    public function sectors(): View
    {
        Gate::authorize('viewAny', Sector::class);

        return view('sectors.index');
    }

    public function assetCategories(): View
    {
        Gate::authorize('viewAny', AssetCategory::class);

        return view('asset-categories.index');
    }

    public function assets(): View
    {
        Gate::authorize('viewAny', Asset::class);

        return view('assets.index');
    }

    public function assignments(): View
    {
        Gate::authorize('viewAny', Assignment::class);

        return view('assignments.index');
    }

    public function users(): View
    {
        Gate::authorize('viewAny', User::class);

        return view('users.index');
    }
}
