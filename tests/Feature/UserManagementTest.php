<?php

namespace Tests\Feature;

use App\Livewire\UserManager;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_create_a_user_with_a_role(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(UserManager::class)
            ->set('name', 'Responsable TI')
            ->set('email', 'nuevo@romait.test')
            ->set('password', 'clave-segura-123')
            ->set('role', 'it_manager')
            ->call('save')
            ->assertHasNoErrors();

        $user = User::where('email', 'nuevo@romait.test')->firstOrFail();
        $this->assertSame('it_manager', $user->role);
        $this->assertTrue(Hash::check('clave-segura-123', $user->password));
    }

    public function test_user_emails_must_be_unique(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $existing = User::factory()->create(['email' => 'existente@romait.test']);

        Livewire::test(UserManager::class)
            ->set('name', 'Duplicado')
            ->set('email', $existing->email)
            ->set('password', 'clave-segura-123')
            ->call('save')
            ->assertHasErrors('email');
    }

    public function test_an_admin_cannot_deactivate_their_own_account(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(UserManager::class)
            ->call('edit', $admin->id)
            ->set('isActive', false)
            ->call('save')
            ->assertSet('error', 'No podés desactivar tu propio usuario.');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'is_active' => true]);
    }

    public function test_a_viewer_does_not_see_the_user_form(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));

        Livewire::test(UserManager::class)
            ->assertDontSee('Guardar usuario');
    }

    public function test_the_first_admin_can_be_created_from_the_console(): void
    {
        $this->artisan('user:create', [
            '--name' => 'Administrador Roma',
            '--email' => 'admin@romait.test',
            '--password' => 'clave-segura-123',
            '--role' => 'admin',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@romait.test',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
