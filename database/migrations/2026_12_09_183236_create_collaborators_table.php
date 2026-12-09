<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collaborators', function (Blueprint $table): void {
            $table->id();
            $table->string('employee_code', 50)->nullable()->unique();
            $table->string('full_name', 150);
            $table->foreignId('sector_id')->nullable()->constrained()->nullOnDelete();
            $table->string('job_title', 100)->nullable();
            $table->date('admission_date')->nullable();
            $table->date('termination_date')->nullable();
            $table->string('status', 20)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'sector_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collaborators');
    }
};
