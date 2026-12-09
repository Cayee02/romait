<?php

namespace Tests\Feature;

use App\Livewire\AssignmentManager;
use App\Livewire\ReturnAssetsManager;
use App\Models\Asset;
use App\Models\Assignment;
use App\Models\Collaborator;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReturnAssetsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    private function createOpenAssignmentWithTwoAssets(): Assignment
    {
        $collaborator = Collaborator::factory()->create();
        $assetOne = Asset::factory()->create();
        $assetTwo = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $assetOne->id)
            ->call('addAsset', $assetTwo->id)
            ->call('confirmAssign');

        return Assignment::firstOrFail();
    }

    public function test_returning_in_good_condition_makes_the_asset_available_again(): void
    {
        $assignment = $this->createOpenAssignmentWithTwoAssets();
        $item = $assignment->items()->first();

        Livewire::test(ReturnAssetsManager::class, ['assignment' => $assignment])
            ->set("itemStates.{$item->id}.included", true)
            ->set("itemStates.{$item->id}.condition", 'good')
            ->call('confirmReturn');

        $item->refresh();
        $this->assertNotNull($item->returned_at);
        $this->assertSame('good', $item->return_condition);
        $this->assertSame('available', $item->asset->fresh()->current_status);

        $this->assertDatabaseHas('asset_movements', [
            'asset_id' => $item->asset_id,
            'movement_type' => 'returned',
            'to_status' => 'available',
        ]);
    }

    public function test_returning_damaged_sends_the_asset_to_repair(): void
    {
        $assignment = $this->createOpenAssignmentWithTwoAssets();
        $item = $assignment->items()->first();

        Livewire::test(ReturnAssetsManager::class, ['assignment' => $assignment])
            ->set("itemStates.{$item->id}.included", true)
            ->set("itemStates.{$item->id}.condition", 'damaged')
            ->call('confirmReturn');

        $this->assertSame('repair', $item->asset->fresh()->current_status);
    }

    public function test_a_partial_return_keeps_the_assignment_open(): void
    {
        $assignment = $this->createOpenAssignmentWithTwoAssets();
        $items = $assignment->items()->get();

        Livewire::test(ReturnAssetsManager::class, ['assignment' => $assignment])
            ->set("itemStates.{$items[0]->id}.included", true)
            ->call('confirmReturn');

        $this->assertSame('open', $assignment->fresh()->status);
        $this->assertNull($assignment->fresh()->closed_at);

        Livewire::test(ReturnAssetsManager::class, ['assignment' => $assignment->fresh()])
            ->set("itemStates.{$items[1]->id}.included", true)
            ->call('confirmReturn');

        $this->assertSame('closed', $assignment->fresh()->status);
        $this->assertNotNull($assignment->fresh()->closed_at);
    }

    public function test_cannot_confirm_return_without_selecting_any_item(): void
    {
        $assignment = $this->createOpenAssignmentWithTwoAssets();

        Livewire::test(ReturnAssetsManager::class, ['assignment' => $assignment])
            ->call('confirmReturn')
            ->assertSet('error', 'Seleccioná al menos un activo a devolver.');

        $this->assertSame('open', $assignment->fresh()->status);
    }

    public function test_a_viewer_cannot_register_returns(): void
    {
        $assignment = $this->createOpenAssignmentWithTwoAssets();
        $item = $assignment->items()->first();

        $this->actingAs(User::factory()->create(['role' => 'viewer']));

        Livewire::test(ReturnAssetsManager::class, ['assignment' => $assignment])
            ->set("itemStates.{$item->id}.included", true)
            ->call('confirmReturn');

        $this->assertNull($item->fresh()->returned_at);
    }
}
