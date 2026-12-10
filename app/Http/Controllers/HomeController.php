<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetMovement;
use App\Models\Assignment;
use App\Models\AssignmentItem;
use App\Models\Collaborator;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $assignedBySector = AssignmentItem::query()
            ->whereNull('returned_at')
            ->join('assignments', 'assignments.id', '=', 'assignment_items.assignment_id')
            ->leftJoin('sectors', 'sectors.id', '=', 'assignments.sector_id_snapshot')
            ->selectRaw("COALESCE(sectors.name, 'Sin sector') as sector_name, COUNT(*) as total")
            ->groupBy('sector_name')
            ->orderByDesc('total')
            ->get();

        $recentMovements = AssetMovement::query()
            ->with(['asset', 'performedBy'])
            ->orderByDesc('occurred_at')
            ->limit(8)
            ->get();

        $inactiveWithPending = Collaborator::query()
            ->inactive()
            ->whereHas('assignmentItems', fn ($query) => $query->whereNull('returned_at'))
            ->withCount(['assignmentItems as pending_items_count' => fn ($query) => $query->whereNull('returned_at')])
            ->orderBy('full_name')
            ->get();

        return view('home', [
            'totalAssets' => Asset::count(),
            'availableAssets' => Asset::where('current_status', Asset::STATUS_AVAILABLE)->count(),
            'assignedAssets' => Asset::where('current_status', Asset::STATUS_ASSIGNED)->count(),
            'repairAssets' => Asset::where('current_status', Asset::STATUS_REPAIR)->count(),
            'retiredAssets' => Asset::where('current_status', Asset::STATUS_RETIRED)->count(),
            'activeCollaborators' => Collaborator::active()->count(),
            'pendingReturnsTotal' => AssignmentItem::whereNull('returned_at')->count(),
            'assignedBySector' => $assignedBySector,
            'recentMovements' => $recentMovements,
            'inactiveWithPending' => $inactiveWithPending,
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
