<?php

namespace Database\Factories;

use App\Models\Collaborator;
use App\Models\Sector;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Collaborator>
 */
class CollaboratorFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'employee_code' => fake()->unique()->numerify('EMP-####'),
            'full_name' => fake()->name(),
            'sector_id' => Sector::factory(),
            'job_title' => fake()->optional(0.5)->jobTitle(),
            'admission_date' => fake()->optional(0.6)->date(),
            'termination_date' => null,
            'status' => 'active',
            'notes' => null,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'inactive',
            'termination_date' => fake()->date(),
        ]);
    }
}
