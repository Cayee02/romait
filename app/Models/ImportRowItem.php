<?php

namespace App\Models;

use Database\Factories\ImportRowItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'import_row_id',
    'source_column',
    'original_text',
    'suggested_category',
    'is_ambiguous',
    'action',
    'skip_reason',
    'created_asset_id',
])]
class ImportRowItem extends Model
{
    /** @use HasFactory<ImportRowItemFactory> */
    use HasFactory;

    public const ACTION_CREATE = 'create';

    public const ACTION_NOTE = 'note';

    public const ACTION_SKIP = 'skip';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_ambiguous' => 'boolean',
        ];
    }

    /** @return BelongsTo<ImportRow, $this> */
    public function row(): BelongsTo
    {
        return $this->belongsTo(ImportRow::class, 'import_row_id');
    }

    /** @return BelongsTo<Asset, $this> */
    public function createdAsset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'created_asset_id');
    }

    public function isResolved(): bool
    {
        if ($this->action === self::ACTION_SKIP) {
            return trim((string) $this->skip_reason) !== '';
        }

        return in_array($this->action, [self::ACTION_CREATE, self::ACTION_NOTE], true);
    }
}
