<?php

namespace App\Models;

use Database\Factories\ImportRowFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'import_batch_id',
    'row_number',
    'raw_usuario',
    'raw_sector',
    'collaborator_decision',
    'existing_collaborator_id',
    'new_collaborator_name',
    'sector_decision',
    'existing_sector_id',
    'new_sector_name',
    'is_skipped',
    'notes',
    'resulting_collaborator_id',
])]
class ImportRow extends Model
{
    /** @use HasFactory<ImportRowFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_skipped' => 'boolean',
        ];
    }

    /** @return BelongsTo<ImportBatch, $this> */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class, 'import_batch_id');
    }

    /** @return BelongsTo<Collaborator, $this> */
    public function existingCollaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'existing_collaborator_id');
    }

    /** @return BelongsTo<Sector, $this> */
    public function existingSector(): BelongsTo
    {
        return $this->belongsTo(Sector::class, 'existing_sector_id');
    }

    /** @return BelongsTo<Collaborator, $this> */
    public function resultingCollaborator(): BelongsTo
    {
        return $this->belongsTo(Collaborator::class, 'resulting_collaborator_id');
    }

    /** @return HasMany<ImportRowItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(ImportRowItem::class);
    }

    public function hasUsuario(): bool
    {
        return trim((string) $this->raw_usuario) !== '';
    }

    public function isCollaboratorResolved(): bool
    {
        if (! $this->hasUsuario()) {
            return true;
        }

        return match ($this->collaborator_decision) {
            'existing' => $this->existing_collaborator_id !== null,
            'create' => trim((string) $this->new_collaborator_name) !== '',
            default => false,
        };
    }

    public function isSectorResolved(): bool
    {
        return match ($this->sector_decision) {
            'existing' => $this->existing_sector_id !== null,
            'create' => trim((string) $this->new_sector_name) !== '',
            'pending' => true,
            default => false,
        };
    }

    public function isReady(): bool
    {
        if ($this->is_skipped) {
            return true;
        }

        if (! $this->isCollaboratorResolved() || ! $this->isSectorResolved()) {
            return false;
        }

        return $this->items->every(fn (ImportRowItem $item) => $item->isResolved());
    }
}
