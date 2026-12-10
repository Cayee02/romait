<?php

namespace Database\Factories;

use App\Models\ImportBatch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ImportBatch>
 */
class ImportBatchFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'original_filename' => 'equipos.xlsx',
            'disk_path' => 'imports/equipos.xlsx',
            'uploaded_by' => User::factory(),
            'status' => ImportBatch::STATUS_PENDING_REVIEW,
            'total_rows' => 0,
        ];
    }
}
