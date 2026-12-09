<?php

namespace App\Models;

use Database\Factories\AssignmentItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['assignment_id', 'asset_id', 'returned_at', 'received_by', 'return_condition', 'return_notes'])]
class AssignmentItem extends Model
{
    /** @use HasFactory<AssignmentItemFactory> */
    use HasFactory;

    public const CONDITION_GOOD = 'good';

    public const CONDITION_DAMAGED = 'damaged';

    public const CONDITION_INCOMPLETE = 'incomplete';

    public const CONDITION_OTHER = 'other';

    /** @return array<string, string> */
    public static function conditionLabels(): array
    {
        return [
            self::CONDITION_GOOD => 'Buen estado',
            self::CONDITION_DAMAGED => 'Dañado',
            self::CONDITION_INCOMPLETE => 'Incompleto',
            self::CONDITION_OTHER => 'Otro',
        ];
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'returned_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Assignment, $this> */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /** @return BelongsTo<Asset, $this> */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /** @return BelongsTo<User, $this> */
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /** @param Builder<AssignmentItem> $query */
    public function scopePending(Builder $query): void
    {
        $query->whereNull('returned_at');
    }

    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }
}
