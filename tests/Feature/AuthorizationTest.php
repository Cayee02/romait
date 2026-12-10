<?php

namespace Tests\Feature;

use App\Livewire\SectorManager;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Assignment;
use App\Models\ImportBatch;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_viewer_cannot_manage_catalogs_or_users(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        $this->actingAs($viewer);

        $this->get('/sectores')->assertOk();
        $this->get('/colaboradores')->assertOk();
        $this->get('/categorias-activos')->assertOk();
        $this->get('/activos')->assertOk();
        $this->get('/asignaciones')->assertOk();
        $this->get('/importacion')->assertForbidden();
        $this->get('/usuarios')->assertForbidden();

        $this->assertFalse(Gate::forUser($viewer)->allows('create', Sector::class));
        $this->assertFalse(Gate::forUser($viewer)->allows('create', AssetCategory::class));
        $this->assertFalse(Gate::forUser($viewer)->allows('create', Asset::class));
        $this->assertFalse(Gate::forUser($viewer)->allows('create', Assignment::class));
        $this->assertFalse(Gate::forUser($viewer)->allows('create', ImportBatch::class));
        $this->assertFalse(Gate::forUser($viewer)->allows('create', User::class));
    }

    public function test_an_it_manager_can_manage_catalogs_but_not_users(): void
    {
        $manager = User::factory()->itManager()->create();
        $this->actingAs($manager);

        $this->get('/sectores')->assertOk();
        $this->get('/colaboradores')->assertOk();
        $this->get('/categorias-activos')->assertOk();
        $this->get('/activos')->assertOk();
        $this->get('/asignaciones')->assertOk();
        $this->get('/importacion')->assertOk();
        $this->get('/usuarios')->assertForbidden();

        $this->assertTrue(Gate::forUser($manager)->allows('create', Sector::class));
        $this->assertTrue(Gate::forUser($manager)->allows('create', AssetCategory::class));
        $this->assertTrue(Gate::forUser($manager)->allows('create', Asset::class));
        $this->assertTrue(Gate::forUser($manager)->allows('create', Assignment::class));
        $this->assertTrue(Gate::forUser($manager)->allows('create', ImportBatch::class));
        $this->assertFalse(Gate::forUser($manager)->allows('create', User::class));
    }

    public function test_an_admin_can_manage_every_module(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->get('/sectores')->assertOk();
        $this->get('/colaboradores')->assertOk();
        $this->get('/categorias-activos')->assertOk();
        $this->get('/activos')->assertOk();
        $this->get('/asignaciones')->assertOk();
        $this->get('/importacion')->assertOk();
        $this->get('/usuarios')->assertOk();

        $this->assertTrue(Gate::forUser($admin)->allows('create', Sector::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', AssetCategory::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', Asset::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', Assignment::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', ImportBatch::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', User::class));
    }

    public function test_a_viewer_cannot_create_a_sector_through_the_livewire_component(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));

        Livewire::test(SectorManager::class)
            ->set('name', 'Sector no permitido')
            ->call('save');

        $this->assertDatabaseMissing('sectors', ['name' => 'Sector no permitido']);
    }
}
