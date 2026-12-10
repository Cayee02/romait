<?php

namespace App\Http\Controllers;

use App\Models\ImportBatch;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ImportBatchController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', ImportBatch::class);

        return view('imports.index');
    }

    public function create(): View
    {
        Gate::authorize('create', ImportBatch::class);

        return view('imports.create');
    }

    public function show(ImportBatch $import): View
    {
        Gate::authorize('view', $import);

        return view('imports.show', ['batch' => $import]);
    }
}
