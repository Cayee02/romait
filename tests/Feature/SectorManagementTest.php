<?php

namespace Tests\Feature;

use App\Livewire\CollaboratorManager;
use App\Livewire\SectorManager;
use App\Models\Collaborator;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SectorManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_an_admin_can_create_a_sector(): void
    {
        Livewire::test(SectorManager::class)
            ->set('name', 'RRHH')
            ->set('description', 'Recursos humanos')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('RRHH');

        $this->assertDatabaseHas('sectors', [
            'name' => 'RRHH',
            'description' => 'Recursos humanos',
            'is_active' => true,
        ]);
    }

    public function test_sector_names_must_be_unique(): void
    {
        Sector::factory()->create(['name' => 'Ventas']);

        Livewire::test(SectorManager::class)
            ->set('name', 'Ventas')
            ->call('save')
            ->assertHasErrors('name');

        $this->assertDatabaseCount('sectors', 1);
    }

    public function test_a_sector_with_collaborators_cannot_be_deleted(): void
    {
        $sector = Sector::factory()
            ->has(Collaborator::factory()->count(1), 'collaborators')
            ->create();

        Livewire::test(SectorManager::class)
            ->call('delete', $sector->id)
            ->assertSet('error', 'No se puede eliminar un sector con colaboradores asociados; desactivelo.');

        $this->assertDatabaseHas('sectors', ['id' => $sector->id]);
    }

    public function test_an_inactive_sector_is_not_offered_in_new_forms_nor_accepted_on_create(): void
    {
        $inactiveSector = Sector::factory()->inactive()->create(['name' => 'Sector viejo']);
        $activeSector = Sector::factory()->create(['name' => 'Sector activo']);

        Livewire::test(CollaboratorManager::class)
            ->assertViewHas('sectorOptions', function ($options) use ($inactiveSector, $activeSector): bool {
                return ! $options->contains('id', $inactiveSector->id)
                    && $options->contains('id', $activeSector->id);
            });

        Livewire::test(CollaboratorManager::class)
            ->set('fullName', 'Nuevo colaborador')
            ->set('sectorId', $inactiveSector->id)
            ->call('save')
            ->assertHasErrors('sectorId');
    }
}
