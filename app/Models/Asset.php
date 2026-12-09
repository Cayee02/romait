<?php

namespace App\Models;

use Database\Factories\AssetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'internal_code',
    'asset_category_id',
    'brand',
    'model',
    'serial_number',
    'description',
    'current_status',
    'current_location',
    'purchase_date',
    'notes',
    'created_by',
])]
class Asset extends Model
{
    /** @use HasFactory<AssetFactory> */
    use HasFactory;

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_ASSIGNED = 'assigned';

    public const STATUS_REPAIR = 'repair';

    public const STATUS_RETIRED = 'retired';

    /** @return array<string, string> */
    public static function statusLabels(): array
    {
        return [
            self::STATUS_AVAILABLE => 'Disponible',
            self::STATUS_ASSIGNED => 'Asignado',
            self::STATUS_REPAIR => 'En reparación',
            self::STATUS_RETIRED => 'Retirado',
        ];
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
        ];
    }

    /** @return BelongsTo<AssetCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<AssignmentItem, $this> */
    public function assignmentItems(): HasMany
    {
        return $this->hasMany(AssignmentItem::class);
    }

    /** @return HasOne<AssignmentItem, $this> */
    public function currentAssignmentItem(): HasOne
    {
        return $this->hasOne(AssignmentItem::class)->whereNull('returned_at')->latestOfMany();
    }

    /** @return HasMany<AssetMovement, $this> */
    public function movements(): HasMany
    {
        return $this->hasMany(AssetMovement::class)->latest('occurred_at');
    }

    /** @param Builder<Asset> $query */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('current_status', self::STATUS_AVAILABLE);
    }

    public function statusLabel(): string
    {
        return self::statusLabels()[$this->current_status] ?? $this->current_status;
    }

    public function isRetired(): bool
    {
        return $this->current_status === self::STATUS_RETIRED;
    }

    /**
     * Genera el próximo código interno secuencial (ROMA-IT-000001).
     * Debe invocarse dentro de una transacción para evitar duplicados por concurrencia.
     */
    public static function nextInternalCode(): string
    {
        $last = static::query()->lockForUpdate()->orderByDesc('id')->value('internal_code');
        $number = $last ? (int) substr($last, -6) : 0;

        return sprintf('ROMA-IT-%06d', $number + 1);
    }
}
