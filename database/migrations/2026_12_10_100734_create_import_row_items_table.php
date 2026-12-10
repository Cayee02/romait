<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_row_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('import_row_id')->constrained()->cascadeOnDelete();
            $table->string('source_column', 50);
            $table->text('original_text');
            $table->string('suggested_category', 100)->nullable();
            $table->boolean('is_ambiguous')->default(false);

            // Decisión del operador: null = sin resolver, 'create', 'note', 'skip'.
            $table->string('action', 10)->nullable();
            $table->text('skip_reason')->nullable();

            // Resultado tras confirmar la importación (auditoría).
            $table->foreignId('created_asset_id')->nullable()->constrained('assets')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_row_items');
    }
};
