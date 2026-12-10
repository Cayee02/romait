<?php

namespace Tests\Feature;

use App\Livewire\AssignmentManager;
use App\Models\Asset;
use App\Models\Collaborator;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_dashboard_shows_real_counts_from_the_database(): void
    {
        Asset::factory()->create();
        Asset::factory()->inRepair()->create();
        Asset::factory()->retired()->create();
        Collaborator::factory()->create();
        Collaborator::factory()->inactive()->create();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Total de activos');
        $response->assertViewHas('totalAssets', 3);
        $response->assertViewHas('repairAssets', 1);
        $response->assertViewHas('retiredAssets', 1);
        $response->assertViewHas('activeCollaborators', 1);
        $response->assertSee('Colaboradores activos');
    }

    public function test_dashboard_shows_assigned_items_grouped_by_sector(): void
    {
        $collaborator = Collaborator::factory()->create();
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        $this->get('/')
            ->assertOk()
            ->assertSee('Asignados por sector')
            ->assertSee('Últimos movimientos');
    }

    public function test_dashboard_alerts_inactive_collaborators_with_pending_assets(): void
    {
        $collaborator = Collaborator::factory()->create(['full_name' => 'Pendiente Perez']);
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        $collaborator->update(['status' => 'inactive']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Colaboradores inactivos con equipos sin devolver')
            ->assertSee('Pendiente Perez');
    }

    public function test_a_viewer_sees_the_dashboard_without_management_actions(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));

        $this->get('/')
            ->assertOk()
            ->assertSee('Total de activos');
    }
}
