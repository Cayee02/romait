<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_rows', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('import_batch_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('row_number');
            $table->string('raw_usuario', 255)->nullable();
            $table->string('raw_sector', 255)->nullable();

            // Resolución del colaborador: null = sin resolver, 'existing', 'create'. Sin "raw_usuario" no aplica.
            $table->string('collaborator_decision', 20)->nullable();
            $table->foreignId('existing_collaborator_id')->nullable()->constrained('collaborators')->nullOnDelete();
            $table->string('new_collaborator_name', 150)->nullable();

            // Resolución del sector: null = sin resolver, 'existing', 'create', 'pending'.
            $table->string('sector_decision', 20)->nullable();
            $table->foreignId('existing_sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $table->string('new_sector_name', 100)->nullable();

            $table->boolean('is_skipped')->default(false);
            $table->text('notes')->nullable();

            // Resultado tras confirmar la importación (auditoría).
            $table->foreignId('resulting_collaborator_id')->nullable()->constrained('collaborators')->nullOnDelete();

            $table->timestamps();

            $table->unique(['import_batch_id', 'row_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_rows');
    }
};
