<?php

namespace Tests\Feature;

use App\Livewire\AssignmentManager;
use App\Livewire\CollaboratorManager;
use App\Models\Asset;
use App\Models\Collaborator;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CollaboratorDeactivationPendingAssetsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_deactivating_a_collaborator_with_pending_assets_warns_but_does_not_release_them(): void
    {
        $collaborator = Collaborator::factory()->create();
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        $this->assertSame(1, $collaborator->pendingReturnsCount());

        Livewire::test(CollaboratorManager::class)
            ->call('deactivate', $collaborator->id)
            ->assertSee('1 sin devolver');

        $this->assertSame('inactive', $collaborator->fresh()->status);
        $this->assertSame('assigned', $asset->fresh()->current_status);
        $this->assertSame(1, $collaborator->fresh()->pendingReturnsCount());
    }

    public function test_deactivating_a_collaborator_without_pending_assets_shows_no_warning_badge(): void
    {
        $collaborator = Collaborator::factory()->create();

        Livewire::test(CollaboratorManager::class)
            ->call('deactivate', $collaborator->id);

        $this->assertSame(0, $collaborator->fresh()->pendingReturnsCount());
    }
}
