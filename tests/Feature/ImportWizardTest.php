<?php

namespace Tests\Feature;

use App\Livewire\ImportWizard;
use App\Models\Asset;
use App\Models\Collaborator;
use App\Models\ImportBatch;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class ImportWizardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->actingAs(User::factory()->admin()->create());
    }

    private function fakeExcel(array $rows, string $name = 'equipos.xlsx'): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray($rows, null, 'A1');

        $path = tempnam(sys_get_temp_dir(), 'xlsx_').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        $content = file_get_contents($path);
        unlink($path);

        return UploadedFile::fake()->createWithContent($name, $content);
    }

    private function headerRow(): array
    {
        return ['Usuario', 'Sector', 'Notebook', 'Mouse', 'Teclado', 'Monitor', 'Impresora', 'Celular Coorporativo', 'Ramal Coorporativo', 'Otros'];
    }

    public function test_uploading_a_valid_file_creates_a_pending_batch_with_rows_and_items(): void
    {
        $file = $this->fakeExcel([
            $this->headerRow(),
            ['Juan Pérez', 'Ventas', 'Dell, HP', '', '', '', '', '', '', ''],
        ]);

        Livewire::test(ImportWizard::class)
            ->set('file', $file)
            ->call('uploadAndParse');

        $batch = ImportBatch::firstOrFail();
        $this->assertSame('pending_review', $batch->status);
        $this->assertSame(1, $batch->total_rows);

        $row = $batch->rows()->firstOrFail();
        $this->assertSame('Juan Pérez', $row->raw_usuario);
        $this->assertCount(2, $row->items);

        Storage::disk('local')->assertExists($batch->disk_path);
    }

    public function test_uploading_a_file_with_wrong_structure_is_rejected(): void
    {
        $file = $this->fakeExcel([
            ['Nombre', 'Departamento'],
            ['Juan', 'Ventas'],
        ]);

        Livewire::test(ImportWizard::class)
            ->set('file', $file)
            ->call('uploadAndParse')
            ->assertHasErrors('file');

        $this->assertDatabaseCount('import_batches', 0);
    }

    public function test_confirming_the_import_creates_collaborator_sector_and_assets(): void
    {
        $file = $this->fakeExcel([
            $this->headerRow(),
            ['Juan Pérez', 'Ventas', 'Dell, HP', '', '', '', '', '', '', ''],
        ]);

        Livewire::test(ImportWizard::class)->set('file', $file)->call('uploadAndParse');

        $batch = ImportBatch::firstOrFail();
        $row = $batch->rows()->firstOrFail();
        $items = $row->items;

        Livewire::test(ImportWizard::class, ['batch' => $batch])
            ->set("rowStates.{$row->id}.collaboratorDecision", 'create')
            ->set("rowStates.{$row->id}.newCollaboratorName", 'Juan Pérez')
            ->set("rowStates.{$row->id}.sectorDecision", 'create')
            ->set("rowStates.{$row->id}.newSectorName", 'Ventas')
            ->set("itemStates.{$items[0]->id}.action", 'create')
            ->set("itemStates.{$items[1]->id}.action", 'create')
            ->call('confirmImport');

        $batch->refresh();
        $this->assertSame('confirmed', $batch->status);
        $this->assertSame(1, $batch->created_collaborators_count);
        $this->assertSame(2, $batch->created_assets_count);

        $collaborator = Collaborator::where('full_name', 'Juan Pérez')->firstOrFail();
        $this->assertSame('active', $collaborator->status);

        $sector = Sector::where('name', 'Ventas')->firstOrFail();
        $this->assertSame($sector->id, $collaborator->sector_id);

        $this->assertSame(2, Asset::count());
        $this->assertTrue(Asset::where('description', 'Dell')->exists());
        $this->assertTrue(Asset::where('description', 'HP')->exists());
    }

    public function test_a_row_without_usuario_can_still_register_an_unassigned_asset(): void
    {
        $file = $this->fakeExcel([
            $this->headerRow(),
            ['', 'Depósito', '', '', '', '', '', '', '', 'Impresora de etiquetas vieja'],
        ]);

        Livewire::test(ImportWizard::class)->set('file', $file)->call('uploadAndParse');

        $batch = ImportBatch::firstOrFail();
        $row = $batch->rows()->firstOrFail();
        $item = $row->items->first();

        Livewire::test(ImportWizard::class, ['batch' => $batch])
            ->set("rowStates.{$row->id}.sectorDecision", 'pending')
            ->set("itemStates.{$item->id}.action", 'create')
            ->call('confirmImport');

        $this->assertSame(0, Collaborator::count());
        $this->assertSame(1, Asset::count());
        $this->assertSame('available', Asset::firstOrFail()->current_status);
    }

    public function test_cannot_confirm_while_rows_are_unresolved(): void
    {
        $file = $this->fakeExcel([
            $this->headerRow(),
            ['Juan Pérez', 'Ventas', 'Dell', '', '', '', '', '', '', ''],
        ]);

        Livewire::test(ImportWizard::class)->set('file', $file)->call('uploadAndParse');
        $batch = ImportBatch::firstOrFail();

        Livewire::test(ImportWizard::class, ['batch' => $batch])
            ->call('confirmImport')
            ->assertSet('error', 'Hay filas sin resolver. Revisá cada fila marcada antes de confirmar.');

        $batch->refresh();
        $this->assertSame('pending_review', $batch->status);
        $this->assertSame(0, Asset::count());
        $this->assertSame(0, Collaborator::count());
    }

    public function test_an_ambiguous_item_blocks_confirmation_until_resolved(): void
    {
        $file = $this->fakeExcel([
            $this->headerRow(),
            ['', 'Depósito', '', '', '', '', '', 'II', '', ''],
        ]);

        Livewire::test(ImportWizard::class)->set('file', $file)->call('uploadAndParse');
        $batch = ImportBatch::firstOrFail();
        $row = $batch->rows()->firstOrFail();
        $item = $row->items->first();

        $this->assertTrue($item->is_ambiguous);

        Livewire::test(ImportWizard::class, ['batch' => $batch])
            ->set("rowStates.{$row->id}.sectorDecision", 'pending')
            ->call('confirmImport')
            ->assertSet('error', 'Hay filas sin resolver. Revisá cada fila marcada antes de confirmar.');

        Livewire::test(ImportWizard::class, ['batch' => $batch])
            ->set("rowStates.{$row->id}.sectorDecision", 'pending')
            ->set("itemStates.{$item->id}.action", 'skip')
            ->set("itemStates.{$item->id}.skipReason", 'Valor ambiguo, requiere verificación física')
            ->call('confirmImport');

        $this->assertSame('confirmed', $batch->fresh()->status);
        $this->assertSame(0, Asset::count());
    }

    public function test_cancelling_an_import_does_not_modify_data(): void
    {
        $file = $this->fakeExcel([
            $this->headerRow(),
            ['Juan Pérez', 'Ventas', 'Dell', '', '', '', '', '', '', ''],
        ]);

        Livewire::test(ImportWizard::class)->set('file', $file)->call('uploadAndParse');
        $batch = ImportBatch::firstOrFail();

        Livewire::test(ImportWizard::class, ['batch' => $batch])->call('cancelImport');

        $batch->refresh();
        $this->assertSame('cancelled', $batch->status);
        $this->assertSame(0, Asset::count());
        $this->assertSame(0, Collaborator::count());
        Storage::disk('local')->assertMissing($batch->disk_path);
    }

    public function test_duplicate_collaborator_name_is_flagged_but_still_created_as_a_new_record(): void
    {
        Collaborator::factory()->create(['full_name' => 'Juan Pérez']);

        $file = $this->fakeExcel([
            $this->headerRow(),
            ['Juan Pérez', 'Ventas', 'Dell', '', '', '', '', '', '', ''],
        ]);

        Livewire::test(ImportWizard::class)->set('file', $file)->call('uploadAndParse');
        $batch = ImportBatch::firstOrFail();
        $row = $batch->rows()->firstOrFail();
        $item = $row->items->first();

        $component = Livewire::test(ImportWizard::class, ['batch' => $batch]);
        $this->assertTrue($component->instance()->collaboratorNameExists('Juan Pérez'));

        $component
            ->set("rowStates.{$row->id}.collaboratorDecision", 'create')
            ->set("rowStates.{$row->id}.newCollaboratorName", 'Juan Pérez')
            ->set("rowStates.{$row->id}.sectorDecision", 'pending')
            ->set("itemStates.{$item->id}.action", 'create')
            ->call('confirmImport');

        $this->assertSame(2, Collaborator::where('full_name', 'Juan Pérez')->count());
    }

    public function test_a_viewer_cannot_access_the_import_module(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));

        $this->get('/importacion')->assertForbidden();
        $this->get('/importacion/nueva')->assertForbidden();
    }

    public function test_reusing_a_sector_name_across_rows_does_not_create_duplicate_sectors(): void
    {
        $file = $this->fakeExcel([
            $this->headerRow(),
            ['Juan Pérez', 'Ventas', 'Dell', '', '', '', '', '', '', ''],
            ['Ana Gómez', 'Ventas', 'HP', '', '', '', '', '', '', ''],
        ]);

        Livewire::test(ImportWizard::class)->set('file', $file)->call('uploadAndParse');
        $batch = ImportBatch::firstOrFail();
        $rows = $batch->rows()->get();

        $component = Livewire::test(ImportWizard::class, ['batch' => $batch]);

        foreach ($rows as $row) {
            $component->set("rowStates.{$row->id}.collaboratorDecision", 'create')
                ->set("rowStates.{$row->id}.newCollaboratorName", $row->raw_usuario)
                ->set("rowStates.{$row->id}.sectorDecision", 'create')
                ->set("rowStates.{$row->id}.newSectorName", 'Ventas');

            foreach ($row->items as $item) {
                $component->set("itemStates.{$item->id}.action", 'create');
            }
        }

        $component->call('confirmImport');

        $this->assertSame(1, Sector::where('name', 'Ventas')->count());
        $this->assertSame(2, Collaborator::count());
    }
}
