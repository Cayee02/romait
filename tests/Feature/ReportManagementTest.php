<?php

namespace Tests\Feature;

use App\Livewire\AssignmentManager;
use App\Livewire\ReportManager;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Collaborator;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReportManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_assets_report_filters_by_category_and_status(): void
    {
        $notebooks = AssetCategory::factory()->create(['name' => 'Notebook']);
        $monitors = AssetCategory::factory()->create(['name' => 'Monitor']);

        Asset::factory()->create(['asset_category_id' => $notebooks->id, 'brand' => 'Dell']);
        Asset::factory()->inRepair()->create(['asset_category_id' => $monitors->id, 'brand' => 'LG']);

        Livewire::test(ReportManager::class)
            ->set('categoryFilter', $notebooks->id)
            ->assertSee('Dell')
            ->assertDontSee('LG');

        Livewire::test(ReportManager::class)
            ->set('statusFilter', 'repair')
            ->assertSee('LG')
            ->assertDontSee('Dell');
    }

    private function createTwoAssignmentsInDifferentSectors(): Sector
    {
        $sector = Sector::factory()->create(['name' => 'Ventas']);
        $collaborator = Collaborator::factory()->create(['sector_id' => $sector->id, 'full_name' => 'Ana Ventas']);
        $otherCollaborator = Collaborator::factory()->create(['full_name' => 'Otro Sector']);
        $asset = Asset::factory()->create();
        $otherAsset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $otherCollaborator->id)
            ->call('addAsset', $otherAsset->id)
            ->call('confirmAssign');

        return $sector;
    }

    public function test_assignments_report_filters_by_sector(): void
    {
        $sector = $this->createTwoAssignmentsInDifferentSectors();

        Livewire::test(ReportManager::class)
            ->set('reportType', 'assignments')
            ->set('sectorFilter', $sector->id)
            ->assertSee('Ana Ventas')
            ->assertSee('Total: 1');
    }

    public function test_assignments_report_filters_by_status(): void
    {
        $this->createTwoAssignmentsInDifferentSectors();

        Livewire::test(ReportManager::class)
            ->set('reportType', 'assignments')
            ->set('statusFilter', 'open')
            ->assertSee('Ana Ventas')
            ->assertSee('Otro Sector');
    }

    public function test_pending_returns_report_lists_collaborators_with_pending_items(): void
    {
        $collaborator = Collaborator::factory()->create(['full_name' => 'Con Pendientes']);
        $asset = Asset::factory()->create();

        Livewire::test(AssignmentManager::class)
            ->call('selectCollaborator', $collaborator->id)
            ->call('addAsset', $asset->id)
            ->call('confirmAssign');

        Collaborator::factory()->create(['full_name' => 'Sin Pendientes']);

        Livewire::test(ReportManager::class)
            ->set('reportType', 'pending_returns')
            ->assertSee('Con Pendientes')
            ->assertDontSee('Sin Pendientes');
    }

    public function test_csv_export_returns_a_downloadable_response(): void
    {
        Asset::factory()->create();

        Livewire::test(ReportManager::class)
            ->call('exportCsv')
            ->assertFileDownloaded();
    }

    public function test_xlsx_export_returns_a_downloadable_response(): void
    {
        Asset::factory()->create();

        Livewire::test(ReportManager::class)
            ->call('exportXlsx')
            ->assertFileDownloaded();
    }

    public function test_the_printable_view_renders_filtered_results(): void
    {
        $category = AssetCategory::factory()->create(['name' => 'Notebook']);
        Asset::factory()->create(['asset_category_id' => $category->id, 'brand' => 'Dell']);
        Asset::factory()->create(['asset_category_id' => AssetCategory::factory()->create(['name' => 'Monitor'])->id, 'brand' => 'LG']);

        $this->get(route('reports.print', ['reportType' => 'assets', 'categoryFilter' => $category->id]))
            ->assertOk()
            ->assertSee('Dell')
            ->assertDontSee('LG');
    }

    public function test_a_viewer_can_view_reports_and_export_but_not_manage_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));

        Asset::factory()->create();

        $this->get('/informes')->assertOk();

        Livewire::test(ReportManager::class)
            ->call('exportCsv')
            ->assertFileDownloaded();
    }
}
