<?php

namespace Tests\Unit;

use App\Services\ExcelImportParser;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Tests\TestCase;

class ExcelImportParserTest extends TestCase
{
    private function writeFixture(array $rows): string
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($rows, null, 'A1');

        $path = tempnam(sys_get_temp_dir(), 'xlsx_test_').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return $path;
    }

    public function test_it_parses_headers_and_splits_device_columns_by_comma(): void
    {
        $path = $this->writeFixture([
            ['Usuario', 'Sector', 'Notebook', 'Mouse', 'Teclado', 'Monitor', 'Impresora', 'Celular Coorporativo', 'Ramal Coorporativo', 'Otros'],
            ['Juan Pérez', 'Ventas', 'Dell, HP', '', '', '', '', '', '', ''],
        ]);

        $result = (new ExcelImportParser)->parse($path);

        $this->assertSame(['usuario', 'sector', 'notebook', 'mouse', 'teclado', 'monitor', 'impresora', 'celular', 'ramal', 'otros'], array_values($result['headers']));
        $this->assertCount(1, $result['rows']);

        $row = $result['rows'][0];
        $this->assertSame('Juan Pérez', $row['raw_usuario']);
        $this->assertSame('Ventas', $row['raw_sector']);
        $this->assertCount(2, $row['items']);
        $this->assertSame('Dell', $row['items'][0]['original_text']);
        $this->assertSame('HP', $row['items'][1]['original_text']);
        $this->assertSame('Notebook', $row['items'][0]['suggested_category']);

        unlink($path);
    }

    public function test_it_flags_ambiguous_values_like_ii(): void
    {
        $path = $this->writeFixture([
            ['Usuario', 'Sector', 'Notebook', 'Mouse', 'Teclado', 'Monitor', 'Impresora', 'Celular Coorporativo', 'Ramal Coorporativo', 'Otros'],
            ['', 'Depósito', '', '', '', '', '', 'II', '', ''],
        ]);

        $result = (new ExcelImportParser)->parse($path);
        $row = $result['rows'][0];

        $this->assertNull($row['raw_usuario']);
        $this->assertCount(1, $row['items']);
        $this->assertTrue($row['items'][0]['is_ambiguous']);

        unlink($path);
    }

    public function test_it_does_not_split_the_otros_column(): void
    {
        $path = $this->writeFixture([
            ['Usuario', 'Sector', 'Notebook', 'Mouse', 'Teclado', 'Monitor', 'Impresora', 'Celular Coorporativo', 'Ramal Coorporativo', 'Otros'],
            ['Ana Gómez', 'Ventas', '', '', '', '', '', '', '', 'Cámara de seguridad, trípode y soporte'],
        ]);

        $result = (new ExcelImportParser)->parse($path);
        $row = $result['rows'][0];

        $this->assertCount(1, $row['items']);
        $this->assertSame('Cámara de seguridad, trípode y soporte', $row['items'][0]['original_text']);
        $this->assertSame('Otros', $row['items'][0]['suggested_category']);

        unlink($path);
    }

    public function test_it_skips_fully_empty_rows(): void
    {
        $path = $this->writeFixture([
            ['Usuario', 'Sector', 'Notebook', 'Mouse', 'Teclado', 'Monitor', 'Impresora', 'Celular Coorporativo', 'Ramal Coorporativo', 'Otros'],
            ['', '', '', '', '', '', '', '', '', ''],
            ['Ana Gómez', 'Ventas', 'HP', '', '', '', '', '', '', ''],
        ]);

        $result = (new ExcelImportParser)->parse($path);

        $this->assertCount(1, $result['rows']);
        $this->assertSame(3, $result['rows'][0]['row_number']);

        unlink($path);
    }

    public function test_it_rejects_files_without_the_expected_structure(): void
    {
        $path = $this->writeFixture([
            ['Nombre', 'Departamento'],
            ['Juan', 'Ventas'],
        ]);

        $this->expectException(RuntimeException::class);

        (new ExcelImportParser)->parse($path);

        unlink($path);
    }
}
