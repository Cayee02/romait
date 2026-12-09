<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\AssetCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory<Asset>
 */
class AssetFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'internal_code' => DB::transaction(fn () => Asset::nextInternalCode()),
            'asset_category_id' => AssetCategory::factory(),
            'brand' => fake()->company(),
            'model' => fake()->bothify('Modelo-####'),
            'serial_number' => fake()->optional(0.7)->bothify('SN-########'),
            'description' => null,
            'current_status' => Asset::STATUS_AVAILABLE,
            'current_location' => fake()->optional(0.4)->city(),
            'purchase_date' => fake()->optional(0.5)->date(),
            'notes' => null,
            'created_by' => null,
        ];
    }

    public function assigned(): static
    {
        return $this->state(fn (array $attributes): array => [
            'current_status' => Asset::STATUS_ASSIGNED,
        ]);
    }

    public function inRepair(): static
    {
        return $this->state(fn (array $attributes): array => [
            'current_status' => Asset::STATUS_REPAIR,
        ]);
    }

    public function retired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'current_status' => Asset::STATUS_RETIRED,
        ]);
    }
}
