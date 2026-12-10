<?php

namespace App\Services;

use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;

class ExcelImportParser
{
    /** @var array<string, string> Encabezado normalizado => clave interna. */
    private const HEADER_MAP = [
        'usuario' => 'usuario',
        'sector' => 'sector',
        'notebook' => 'notebook',
        'mouse' => 'mouse',
        'teclado' => 'teclado',
        'monitor' => 'monitor',
        'impresora' => 'impresora',
        'celular coorporativo' => 'celular',
        'celular corporativo' => 'celular',
        'ramal coorporativo' => 'ramal',
        'ramal corporativo' => 'ramal',
        'otros' => 'otros',
    ];

    /** @var array<string, string> Clave interna de columna de dispositivo => nombre de categoría sugerido. */
    private const CATEGORY_MAP = [
        'notebook' => 'Notebook',
        'mouse' => 'Mouse',
        'teclado' => 'Teclado',
        'monitor' => 'Monitor',
        'impresora' => 'Impresora',
        'celular' => 'Celular corporativo',
        'ramal' => 'Ramal corporativo',
        'otros' => 'Otros',
    ];

    /** @var array<int, string> Claves de columnas de dispositivo cuyo contenido se separa por coma. */
    private const DEVICE_COLUMNS = ['notebook', 'mouse', 'teclado', 'monitor', 'impresora', 'celular', 'ramal', 'otros'];

    /** @var array<int, string> Valores que, aislados, no permiten inferir un equipo real. */
    private const AMBIGUOUS_VALUES = ['ii', 'n/a', 'na', 's/d', 'sd', '-', '?', 'x', '--'];

    /**
     * @return array{headers: array<string, string>, rows: array<int, array{row_number: int, raw_usuario: ?string, raw_sector: ?string, items: array<int, array{source_column: string, original_text: string, suggested_category: string, is_ambiguous: bool}>}>}
     */
    public function parse(string $absolutePath): array
    {
        $reader = IOFactory::createReader('Xlsx');
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($absolutePath);
        $worksheet = $spreadsheet->getSheetByName('Hoja1') ?? $spreadsheet->getActiveSheet();

        $matrix = $worksheet->toArray(null, false, false, false);

        if ($matrix === []) {
            throw new RuntimeException('El archivo no contiene filas.');
        }

        $headerRow = array_shift($matrix);
        $columns = $this->mapHeaders($headerRow);

        if (! in_array('usuario', $columns, true) || ! in_array('sector', $columns, true)) {
            throw new RuntimeException('El archivo no tiene la estructura esperada: faltan las columnas "Usuario" y/o "Sector".');
        }

        $rows = [];
        $rowNumber = 1; // La fila 1 es el encabezado.

        foreach ($matrix as $cells) {
            $rowNumber++;

            if ($this->isEmptyRow($cells)) {
                continue;
            }

            $values = [];

            foreach ($columns as $index => $key) {
                $values[$key] = isset($cells[$index]) ? trim((string) $cells[$index]) : '';
            }

            $items = [];

            foreach (self::DEVICE_COLUMNS as $columnKey) {
                $cellValue = $values[$columnKey] ?? '';

                if ($cellValue === '') {
                    continue;
                }

                if ($columnKey === 'otros') {
                    $items[] = [
                        'source_column' => 'Otros',
                        'original_text' => $cellValue,
                        'suggested_category' => self::CATEGORY_MAP['otros'],
                        'is_ambiguous' => false,
                    ];

                    continue;
                }

                foreach (explode(',', $cellValue) as $token) {
                    $token = trim($token);

                    if ($token === '') {
                        continue;
                    }

                    $items[] = [
                        'source_column' => ucfirst($columnKey),
                        'original_text' => $token,
                        'suggested_category' => self::CATEGORY_MAP[$columnKey],
                        'is_ambiguous' => $this->isAmbiguousToken($token),
                    ];
                }
            }

            $rows[] = [
                'row_number' => $rowNumber,
                'raw_usuario' => $values['usuario'] !== '' ? $values['usuario'] : null,
                'raw_sector' => $values['sector'] !== '' ? $values['sector'] : null,
                'items' => $items,
            ];
        }

        return [
            'headers' => $columns,
            'rows' => $rows,
        ];
    }

    /**
     * @param  array<int, mixed>  $headerRow
     * @return array<int, string> Índice de columna => clave interna reconocida.
     */
    private function mapHeaders(array $headerRow): array
    {
        $columns = [];

        foreach ($headerRow as $index => $label) {
            $normalized = $this->normalizeHeader((string) $label);

            if (isset(self::HEADER_MAP[$normalized])) {
                $columns[$index] = self::HEADER_MAP[$normalized];
            }
        }

        return $columns;
    }

    private function normalizeHeader(string $label): string
    {
        $ascii = Str::ascii($label);

        return trim(preg_replace('/\s+/', ' ', mb_strtolower($ascii)) ?? '');
    }

    /** @param array<int, mixed> $cells */
    private function isEmptyRow(array $cells): bool
    {
        foreach ($cells as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    private function isAmbiguousToken(string $token): bool
    {
        $normalized = mb_strtolower(trim($token));

        return in_array($normalized, self::AMBIGUOUS_VALUES, true);
    }
}
