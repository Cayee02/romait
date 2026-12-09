<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('collaborator_id')->constrained()->restrictOnDelete();
            $table->foreignId('sector_id_snapshot')->nullable()->constrained('sectors')->nullOnDelete();
            $table->dateTime('assigned_at');
            $table->foreignId('delivered_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 10)->default('open');
            $table->text('notes')->nullable();
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();

            $table->index(['collaborator_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
