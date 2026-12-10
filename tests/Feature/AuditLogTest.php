<?php

namespace Tests\Feature;

use App\Livewire\SectorManager;
use App\Livewire\UserManager;
use App\Models\AuditLog;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_a_user_records_an_audit_log_entry(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(UserManager::class)
            ->set('name', 'Responsable TI')
            ->set('email', 'nuevo@romait.test')
            ->set('password', 'clave-segura-123')
            ->set('role', 'it_manager')
            ->call('save')
            ->assertHasNoErrors();

        $user = User::where('email', 'nuevo@romait.test')->firstOrFail();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'user.created',
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);
    }

    public function test_deleting_a_sector_records_an_audit_log_entry(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $sector = Sector::factory()->create(['name' => 'Depósito']);

        Livewire::test(SectorManager::class)
            ->call('delete', $sector->id);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'sector.deleted',
            'entity_type' => Sector::class,
            'entity_id' => $sector->id,
        ]);
    }

    public function test_only_an_admin_can_view_the_audit_log(): void
    {
        AuditLog::query()->create([
            'action' => 'user.created',
            'entity_type' => User::class,
            'entity_id' => 1,
            'created_at' => now(),
        ]);

        $this->actingAs(User::factory()->create(['role' => 'it_manager']))
            ->get(route('audit-logs.index'))
            ->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('audit-logs.index'))
            ->assertOk();
    }
}
