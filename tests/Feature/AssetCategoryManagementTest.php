<?php

namespace Tests\Feature;

use App\Livewire\AssetCategoryManager;
use App\Livewire\AssetManager;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AssetCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_an_admin_can_create_a_category(): void
    {
        Livewire::test(AssetCategoryManager::class)
            ->set('name', 'Notebook')
            ->set('description', 'Equipos portátiles')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Notebook');

        $this->assertDatabaseHas('asset_categories', [
            'name' => 'Notebook',
            'is_active' => true,
        ]);
    }

    public function test_category_names_must_be_unique(): void
    {
        AssetCategory::factory()->create(['name' => 'Monitor']);

        Livewire::test(AssetCategoryManager::class)
            ->set('name', 'Monitor')
            ->call('save')
            ->assertHasErrors('name');

        $this->assertDatabaseCount('asset_categories', 1);
    }

    public function test_a_category_with_assets_cannot_be_deleted(): void
    {
        $category = AssetCategory::factory()
            ->has(Asset::factory()->count(1), 'assets')
            ->create();

        Livewire::test(AssetCategoryManager::class)
            ->call('delete', $category->id)
            ->assertSet('error', 'No se puede eliminar una categoría con activos asociados; desactivela.');

        $this->assertDatabaseHas('asset_categories', ['id' => $category->id]);
    }

    public function test_an_inactive_category_is_not_offered_when_creating_an_asset(): void
    {
        $inactive = AssetCategory::factory()->inactive()->create(['name' => 'Categoría vieja']);
        AssetCategory::factory()->create(['name' => 'Categoría activa']);

        Livewire::test(AssetManager::class)
            ->assertViewHas('categoryOptions', fn ($options) => ! $options->contains('id', $inactive->id));
    }
}
