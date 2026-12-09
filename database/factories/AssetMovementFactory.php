<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssetMovement>
 */
class AssetMovementFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'asset_id' => Asset::factory(),
            'assignment_id' => null,
            'movement_type' => AssetMovement::TYPE_REGISTERED,
            'from_status' => null,
            'to_status' => Asset::STATUS_AVAILABLE,
            'from_collaborator_id' => null,
            'to_collaborator_id' => null,
            'performed_by' => User::factory(),
            'occurred_at' => now(),
            'notes' => null,
            'metadata' => null,
        ];
    }
}
