<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Assignment;
use App\Models\Collaborator;
use Illuminate\Database\Eloquent\Builder;

class ReportService
{
    /**
     * @param  array{categoryId?: ?int, status?: ?string, sectorId?: ?int, dateFrom?: ?string, dateTo?: ?string}  $filters
     * @return Builder<Asset>
     */
    public function assets(array $filters): Builder
    {
        return Asset::query()
            ->with(['category', 'currentAssignmentItem.assignment.collaborator', 'currentAssignmentItem.assignment.sectorSnapshot'])
            ->when($filters['categoryId'] ?? null, fn ($query, $value) => $query->where('asset_category_id', $value))
            ->when($filters['status'] ?? null, fn ($query, $value) => $query->where('current_status', $value))
            ->when($filters['sectorId'] ?? null, fn ($query, $value) => $query->whereHas(
                'currentAssignmentItem.assignment',
                fn ($q) => $q->where('sector_id_snapshot', $value)
            ))
            ->when($filters['dateFrom'] ?? null, fn ($query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when($filters['dateTo'] ?? null, fn ($query, $value) => $query->whereDate('created_at', '<=', $value))
            ->orderBy('internal_code');
    }

    /**
     * @param  array{sectorId?: ?int, collaboratorId?: ?int, status?: ?string, dateFrom?: ?string, dateTo?: ?string}  $filters
     * @return Builder<Assignment>
     */
    public function assignments(array $filters): Builder
    {
        return Assignment::query()
            ->with(['collaborator', 'sectorSnapshot', 'deliveredBy', 'items'])
            ->when($filters['sectorId'] ?? null, fn ($query, $value) => $query->where('sector_id_snapshot', $value))
            ->when($filters['collaboratorId'] ?? null, fn ($query, $value) => $query->where('collaborator_id', $value))
            ->when($filters['status'] ?? null, fn ($query, $value) => $query->where('status', $value))
            ->when($filters['dateFrom'] ?? null, fn ($query, $value) => $query->whereDate('assigned_at', '>=', $value))
            ->when($filters['dateTo'] ?? null, fn ($query, $value) => $query->whereDate('assigned_at', '<=', $value))
            ->orderByDesc('assigned_at');
    }

    /**
     * @param  array{sectorId?: ?int, search?: ?string}  $filters
     * @return Builder<Collaborator>
     */
    public function pendingReturns(array $filters): Builder
    {
        return Collaborator::query()
            ->with('sector')
            ->whereHas('assignmentItems', fn ($query) => $query->whereNull('returned_at'))
            ->withCount(['assignmentItems as pending_items_count' => fn ($query) => $query->whereNull('returned_at')])
            ->when($filters['sectorId'] ?? null, fn ($query, $value) => $query->where('sector_id', $value))
            ->when($filters['search'] ?? null, fn ($query, $value) => $query->where('full_name', 'like', '%'.$value.'%'))
            ->orderBy('full_name');
    }
}
