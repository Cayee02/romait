<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function show(Assignment $assignment): View
    {
        Gate::authorize('view', $assignment);

        $assignment->load(['collaborator.sector', 'deliveredBy', 'sectorSnapshot', 'items.asset.category', 'items.receivedBy']);

        return view('assignments.show', ['assignment' => $assignment]);
    }

    public function receipt(Assignment $assignment): View
    {
        Gate::authorize('view', $assignment);

        $assignment->load(['collaborator.sector', 'deliveredBy', 'sectorSnapshot', 'items.asset.category']);

        return view('assignments.receipt', ['assignment' => $assignment]);
    }
}
