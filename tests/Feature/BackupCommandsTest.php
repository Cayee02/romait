<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class BackupCommandsTest extends TestCase
{
    public function test_backup_run_creates_a_zip_without_including_previous_backups(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('backups/old-backup.zip', 'contenido-de-prueba');
        Storage::disk('local')->put('livewire-tmp/archivo-temporal.bin', 'binario-temporal');

        $this->artisan('backup:run')->assertExitCode(0);

        $files = collect(Storage::disk('local')->files('backups'))
            ->filter(fn (string $file): bool => str_ends_with($file, '.zip'));

        $this->assertCount(2, $files);

        $newZipPath = $files->first(fn (string $file): bool => $file !== 'backups/old-backup.zip');

        $zip = new ZipArchive;
        $zip->open(Storage::disk('local')->path($newZipPath));

        $entries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entries[] = $zip->getNameIndex($i);
        }
        $zip->close();

        $this->assertNotContains('private/backups/old-backup.zip', $entries);
        $this->assertNotContains('private/livewire-tmp/archivo-temporal.bin', $entries);
    }

    public function test_backup_clean_respects_the_days_option_including_zero(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('backups/reciente.zip', 'contenido');

        $this->artisan('backup:clean', ['--days' => 0])->assertExitCode(0);

        $this->assertCount(0, Storage::disk('local')->files('backups'));
    }

    public function test_backup_clean_keeps_recent_backups_under_the_default_retention(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('backups/reciente.zip', 'contenido');

        $this->artisan('backup:clean')->assertExitCode(0);

        $this->assertCount(1, Storage::disk('local')->files('backups'));
    }
}
