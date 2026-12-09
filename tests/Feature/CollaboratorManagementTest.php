<?php

namespace Tests\Feature;

use App\Livewire\CollaboratorManager;
use App\Models\Collaborator;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CollaboratorManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_a_collaborator_can_be_created_with_an_active_sector(): void
    {
        $sector = Sector::factory()->create(['name' => 'Marketing']);

        Livewire::test(CollaboratorManager::class)
            ->set('fullName', 'Ana Pérez')
            ->set('employeeCode', 'EMP-001')
            ->set('sectorId', $sector->id)
            ->set('jobTitle', 'Analista')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('collaborators', [
            'full_name' => 'Ana Pérez',
            'employee_code' => 'EMP-001',
            'sector_id' => $sector->id,
            'job_title' => 'Analista',
            'status' => 'active',
        ]);
    }

    public function test_employee_codes_must_be_unique(): void
    {
        Collaborator::factory()->create(['employee_code' => 'EMP-100']);

        Livewire::test(CollaboratorManager::class)
            ->set('fullName', 'Otro colaborador')
            ->set('employeeCode', 'EMP-100')
            ->call('save')
            ->assertHasErrors('employeeCode');
    }

    public function test_a_collaborator_can_be_deactivated_without_being_deleted(): void
    {
        $collaborator = Collaborator::factory()->create(['full_name' => 'Pedro López']);

        Livewire::test(CollaboratorManager::class)
            ->call('deactivate', $collaborator->id)
            ->assertSee('Inactivo');

        $collaborator->refresh();
        $this->assertSame('inactive', $collaborator->status);
        $this->assertNotNull($collaborator->termination_date);
    }

    public function test_collaborators_can_be_searched_and_filtered_by_status(): void
    {
        $sector = Sector::factory()->create(['name' => 'Ventas']);
        Collaborator::factory()->create(['full_name' => 'María Buscada', 'sector_id' => $sector->id]);
        Collaborator::factory()->inactive()->create(['full_name' => 'Juan Inactivo', 'sector_id' => $sector->id]);

        Livewire::test(CollaboratorManager::class)
            ->set('search', 'Buscada')
            ->assertSee('María Buscada')
            ->assertDontSee('Juan Inactivo');

        Livewire::test(CollaboratorManager::class)
            ->set('statusFilter', 'inactive')
            ->assertSee('Juan Inactivo')
            ->assertDontSee('María Buscada');
    }
}
