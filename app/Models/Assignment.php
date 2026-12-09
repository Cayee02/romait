<?php

namespace App\Models;

use Database\Factories\AssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['collaborator_id', 'sector_id_snapshot', 'assigned_at', 'delivered_by', 'status', 'notes', 'closed_at'])]
class Assignment extends Model
{
    /** @use HasFactory<AssignmentFactory> */
    use HasFactory;

    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Collaborator, $this> */
    public function collaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class);
    }

    /** @return BelongsTo<Sector, $this> */
    public function sectorSnapshot(): BelongsTo
    {
        return $this->belongsTo(Sector::class, 'sector_id_snapshot');
    }

    /** @return BelongsTo<User, $this> */
    public function deliveredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }

    /** @return HasMany<AssignmentItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(AssignmentItem::class);
    }

    /** @return HasMany<AssignmentItem, $this> */
    public function pendingItems(): HasMany
    {
        return $this->items()->whereNull('returned_at');
    }

    /** @param Builder<Assignment> $query */
    public function scopeOpen(Builder $query): void
    {
        $query->where('status', self::STATUS_OPEN);
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }
}
