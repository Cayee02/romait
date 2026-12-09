<?php

namespace App\Models;

use Database\Factories\CollaboratorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'employee_code',
    'full_name',
    'sector_id',
    'job_title',
    'admission_date',
    'termination_date',
    'status',
    'notes',
])]
class Collaborator extends Model
{
    /** @use HasFactory<CollaboratorFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
            'termination_date' => 'date',
        ];
    }

    /** @return BelongsTo<Sector, $this> */
    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    /** @return HasMany<Assignment, $this> */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /** @return HasManyThrough<AssignmentItem, Assignment, $this> */
    public function assignmentItems(): HasManyThrough
    {
        return $this->hasManyThrough(AssignmentItem::class, Assignment::class);
    }

    /** @param Builder<Collaborator> $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }

    /** @param Builder<Collaborator> $query */
    public function scopeInactive(Builder $query): void
    {
        $query->where('status', 'inactive');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function pendingReturnsCount(): int
    {
        return $this->assignmentItems()->whereNull('returned_at')->count();
    }
}
