<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\Assignment;
use App\Models\AssignmentItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssignmentItem>
 */
class AssignmentItemFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'assignment_id' => Assignment::factory(),
            'asset_id' => Asset::factory(),
            'returned_at' => null,
            'received_by' => null,
            'return_condition' => null,
            'return_notes' => null,
        ];
    }

    public function returned(string $condition = AssignmentItem::CONDITION_GOOD): static
    {
        return $this->state(fn (array $attributes): array => [
            'returned_at' => now(),
            'return_condition' => $condition,
        ]);
    }
}
