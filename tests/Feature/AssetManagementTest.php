<?php

namespace Tests\Feature;

use App\Livewire\AssetManager;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AssetManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_an_admin_can_create_an_asset_with_an_automatic_internal_code(): void
    {
        $category = AssetCategory::factory()->create(['name' => 'Notebook']);

        Livewire::test(AssetManager::class)
            ->set('assetCategoryId', $category->id)
            ->set('brand', 'Dell')
            ->set('model', 'Latitude 5420')
            ->set('serialNumber', 'SN-0001')
            ->call('save')
            ->assertHasNoErrors();

        $asset = Asset::firstOrFail();

        $this->assertSame('ROMA-IT-000001', $asset->internal_code);
        $this->assertSame('available', $asset->current_status);
        $this->assertSame($category->id, $asset->asset_category_id);
    }

    public function test_internal_codes_are_sequential_and_unique(): void
    {
        $category = AssetCategory::factory()->create();

        Livewire::test(AssetManager::class)->set('assetCategoryId', $category->id)->call('save');
        Livewire::test(AssetManager::class)->set('assetCategoryId', $category->id)->call('save');

        $codes = Asset::orderBy('id')->pluck('internal_code')->all();

        $this->assertSame(['ROMA-IT-000001', 'ROMA-IT-000002'], $codes);
    }

    public function test_an_asset_cannot_be_created_with_an_inactive_category(): void
    {
        $category = AssetCategory::factory()->inactive()->create();

        Livewire::test(AssetManager::class)
            ->set('assetCategoryId', $category->id)
            ->call('save')
            ->assertHasErrors('assetCategoryId');

        $this->assertDatabaseCount('assets', 0);
    }

    public function test_assets_can_be_filtered_by_category_and_status(): void
    {
        $notebooks = AssetCategory::factory()->create(['name' => 'Notebook']);
        $monitors = AssetCategory::factory()->create(['name' => 'Monitor']);

        Asset::factory()->create(['asset_category_id' => $notebooks->id, 'brand' => 'Dell']);
        Asset::factory()->inRepair()->create(['asset_category_id' => $monitors->id, 'brand' => 'LG']);

        Livewire::test(AssetManager::class)
            ->set('categoryFilter', $notebooks->id)
            ->assertSee('Dell')
            ->assertDontSee('LG');

        Livewire::test(AssetManager::class)
            ->set('statusFilter', 'repair')
            ->assertSee('LG')
            ->assertDontSee('Dell');
    }

    public function test_an_asset_can_be_retired_but_not_retired_twice(): void
    {
        $asset = Asset::factory()->create();

        Livewire::test(AssetManager::class)
            ->call('retire', $asset->id)
            ->assertSet('error', null);

        $this->assertSame('retired', $asset->fresh()->current_status);

        Livewire::test(AssetManager::class)
            ->call('retire', $asset->id)
            ->assertSet('error', 'Este activo ya está retirado.');
    }

    public function test_the_asset_detail_page_shows_its_data(): void
    {
        $category = AssetCategory::factory()->create(['name' => 'Impresora']);
        $asset = Asset::factory()->create([
            'asset_category_id' => $category->id,
            'brand' => 'Epson',
            'model' => 'L3250',
        ]);

        $this->get(route('assets.show', $asset))
            ->assertOk()
            ->assertSee($asset->internal_code)
            ->assertSee('Epson')
            ->assertSee('Impresora');
    }

    public function test_a_viewer_cannot_create_or_retire_assets(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));
        $category = AssetCategory::factory()->create();
        $asset = Asset::factory()->create();

        Livewire::test(AssetManager::class)
            ->assertDontSee('Guardar activo');

        Livewire::test(AssetManager::class)
            ->set('assetCategoryId', $category->id)
            ->call('save');

        $this->assertDatabaseCount('assets', 1);

        Livewire::test(AssetManager::class)->call('retire', $asset->id);

        $this->assertSame('available', $asset->fresh()->current_status);
    }
}
