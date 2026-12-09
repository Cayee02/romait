<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\Collaborator;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'collaborator_id' => Collaborator::factory(),
            'sector_id_snapshot' => null,
            'assigned_at' => now(),
            'delivered_by' => User::factory(),
            'status' => Assignment::STATUS_OPEN,
            'notes' => null,
            'closed_at' => null,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Assignment::STATUS_CLOSED,
            'closed_at' => now(),
        ]);
    }
}
