<?php

namespace App\Models;

use Database\Factories\AssetMovementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'asset_id',
    'assignment_id',
    'movement_type',
    'from_status',
    'to_status',
    'from_collaborator_id',
    'to_collaborator_id',
    'performed_by',
    'occurred_at',
    'notes',
    'metadata',
])]
class AssetMovement extends Model
{
    /** @use HasFactory<AssetMovementFactory> */
    use HasFactory;

    public const TYPE_REGISTERED = 'registered';

    public const TYPE_ASSIGNED = 'assigned';

    public const TYPE_RETURNED = 'returned';

    public const TYPE_SENT_TO_REPAIR = 'sent_to_repair';

    public const TYPE_REPAIRED = 'repaired';

    public const TYPE_RETIRED = 'retired';

    public const TYPE_TRANSFERRED = 'transferred';

    public const TYPE_ADJUSTED = 'adjusted';

    /**
     * Inmutable: no se actualiza ni se elimina desde la interfaz normal.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /** @return BelongsTo<Asset, $this> */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /** @return BelongsTo<Assignment, $this> */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /** @return BelongsTo<Collaborator, $this> */
    public function fromCollaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'from_collaborator_id');
    }

    /** @return BelongsTo<Collaborator, $this> */
    public function toCollaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'to_collaborator_id');
    }

    /** @return BelongsTo<User, $this> */
    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
