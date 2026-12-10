<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', AuditLog::class);

        $logs = AuditLog::query()
            ->with('user')
            ->when($request->filled('userId'), fn ($query) => $query->where('user_id', $request->integer('userId')))
            ->when($request->filled('action'), fn ($query) => $query->where('action', 'like', '%'.$request->string('action').'%'))
            ->when($request->filled('dateFrom'), fn ($query) => $query->whereDate('created_at', '>=', $request->string('dateFrom')))
            ->when($request->filled('dateTo'), fn ($query) => $query->whereDate('created_at', '<=', $request->string('dateTo')))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('audit-logs.index', [
            'logs' => $logs,
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
