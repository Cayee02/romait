<?php

namespace Database\Factories;

use App\Models\ImportRow;
use App\Models\ImportRowItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ImportRowItem>
 */
class ImportRowItemFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'import_row_id' => ImportRow::factory(),
            'source_column' => 'Notebook',
            'original_text' => 'Dell Latitude',
            'suggested_category' => 'Notebook',
            'is_ambiguous' => false,
        ];
    }
}
