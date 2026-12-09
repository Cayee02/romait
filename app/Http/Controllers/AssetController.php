<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function show(Asset $asset): View
    {
        Gate::authorize('view', $asset);

        $asset->load('category', 'createdBy', 'currentAssignmentItem.assignment.collaborator', 'currentAssignmentItem.assignment.sectorSnapshot', 'movements.performedBy');

        return view('assets.show', ['asset' => $asset]);
    }
}
