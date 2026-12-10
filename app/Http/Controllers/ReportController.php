<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    public function print(Request $request, ReportService $service): View
    {
        $reportType = $request->string('reportType', 'assets')->toString();

        $filters = [
            'categoryId' => $request->filled('categoryFilter') ? (int) $request->input('categoryFilter') : null,
            'status' => $request->input('statusFilter') ?: null,
            'sectorId' => $request->filled('sectorFilter') ? (int) $request->input('sectorFilter') : null,
            'collaboratorId' => $request->filled('collaboratorFilter') ? (int) $request->input('collaboratorFilter') : null,
            'search' => $request->input('search') ?: null,
            'dateFrom' => $request->input('dateFrom') ?: null,
            'dateTo' => $request->input('dateTo') ?: null,
        ];

        $results = match ($reportType) {
            'assignments' => $service->assignments($filters)->get(),
            'pending_returns' => $service->pendingReturns($filters)->get(),
            default => $service->assets($filters)->get(),
        };

        return view('reports.print', [
            'reportType' => $reportType,
            'results' => $results,
            'generatedAt' => now(),
        ]);
    }
}
