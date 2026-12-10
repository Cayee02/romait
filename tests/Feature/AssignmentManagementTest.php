<?php

namespace Tests\Feature;

use App\Livewire\AssignmentManager;
use App\Models\Asset;
use App\Models\Assignment;
use App\Models\Collaborator;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AssignmentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_an_admin_can_assign_available_assets_to_an_active_collaborator(): void
    {
        $sector = Sector::factory()->create(['name' => 'Ventas']);
        $collaborator = Collaborator::factory()->create(['sector_id' => $sector->id]);
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->set('notes', 'Entrega inicial')
            ->call('confirmAssign');

        $this->assertDatabaseHas('assignments', [
            'collaborator_id' => $collaborator->id,
            'sector_id_snapshot' => $sector->id,
            'status' => 'open',
        ]);

        $this->assertDatabaseHas('assignment_items', [
            'asset_id' => $asset->id,
            'returned_at' => null,
        ]);

        $this->assertSame('assigned', $asset->fresh()->current_status);

        $this->assertDatabaseHas('asset_movements', [
            'asset_id' => $asset->id,
            'movement_type' => 'assigned',
            'to_collaborator_id' => $collaborator->id,
        ]);
    }

    public function test_an_asset_cannot_be_assigned_twice(): void
    {
        $collaboratorOne = Collaborator::factory()->create();
        $collaboratorTwo = Collaborator::factory()->create();
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaboratorOne->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        $this->assertSame('assigned', $asset->fresh()->current_status);

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaboratorTwo->id)
            ->call('addAsset', $asset->id)
            ->assertSet('selectedAssetIds', []);

        $this->assertDatabaseCount('assignments', 1);
    }

    public function test_an_asset_that_became_unavailable_right_before_confirmation_is_rejected(): void
    {
        $collaborator = Collaborator::factory()->create();
        $asset = Asset::factory()->create();

        $component = Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id);

        // Simula que otro usuario asignó el mismo activo entre la selección y la confirmación.
        $asset->update(['current_status' => Asset::STATUS_ASSIGNED]);

        $component->call('confirmAssign');

        $this->assertDatabaseCount('assignments', 0);
        $this->assertSame('assigned', $asset->fresh()->current_status);
    }

    public function test_cannot_assign_without_selecting_collaborator_or_assets(): void
    {
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign')
            ->assertSet('error', 'Seleccioná un colaborador activo.');

        $collaborator = Collaborator::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('confirmAssign')
            ->assertSet('error', 'Agregá al menos un activo disponible.');

        $this->assertDatabaseCount('assignments', 0);
    }

    public function test_only_available_assets_can_be_added(): void
    {
        $collaborator = Collaborator::factory()->create();
        $repairedAsset = Asset::factory()->inRepair()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $repairedAsset->id)
            ->assertSet('selectedAssetIds', []);
    }

    public function test_the_assignment_detail_page_shows_delivered_items(): void
    {
        $collaborator = Collaborator::factory()->create();
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        $assignment = Assignment::firstOrFail();

        $this->get(route('assignments.show', $assignment))
            ->assertOk()
            ->assertSee($collaborator->full_name)
            ->assertSee($asset->internal_code);

        $this->get(route('assignments.receipt', $assignment))
            ->assertOk()
            ->assertSee($asset->internal_code);
    }

    public function test_a_viewer_cannot_create_assignments(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));
        $collaborator = Collaborator::factory()->create();
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        $this->assertDatabaseCount('assignments', 0);
        $this->assertSame('available', $asset->fresh()->current_status);
    }
}
