<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_batches', function (Blueprint $table): void {
            $table->id();
            $table->string('original_filename', 255);
            $table->string('disk_path', 255);
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 20)->default('pending_review');
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('created_collaborators_count')->nullable();
            $table->unsignedInteger('created_assets_count')->nullable();
            $table->unsignedInteger('pending_notes_count')->nullable();
            $table->unsignedInteger('skipped_items_count')->nullable();
            $table->dateTime('confirmed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_batches');
    }
};
