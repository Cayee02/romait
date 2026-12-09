<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use Illuminate\Database\Seeder;

class AssetCategorySeeder extends Seeder
{
    /**
     * Categorías iniciales sugeridas en docs/02-ALCANCE-Y-REGLAS.md.
     * Son un punto de partida administrable, no una lista cerrada.
     */
    public function run(): void
    {
        $categories = [
            'Notebook', 'PC de escritorio', 'Monitor', 'Mouse', 'Teclado',
            'Impresora', 'Celular corporativo', 'Ramal corporativo',
            'Auricular', 'Tablet', 'Lector de código de barras', 'UPS/No-break',
            'Accesorio', 'Otros',
        ];

        foreach ($categories as $name) {
            AssetCategory::query()->firstOrCreate(['name' => $name]);
        }
    }
}
