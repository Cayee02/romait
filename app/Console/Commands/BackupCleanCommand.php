<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('backup:clean {--days= : Días de retención (por defecto, el configurado en backup.retention_days)}')]
#[Description('Elimina backups más antiguos que la política de retención configurada')]
class BackupCleanCommand extends Command
{
    public function handle(): int
    {
        $daysOption = $this->option('days');
        $days = (int) ($daysOption !== null ? $daysOption : config('backup.retention_days', 30));
        $disk = Storage::disk('local');
        $cutoff = now()->subDays($days)->getTimestamp();
        $removed = 0;

        foreach ($disk->files('backups') as $file) {
            if (! str_ends_with($file, '.zip')) {
                continue;
            }

            if ($disk->lastModified($file) <= $cutoff) {
                $disk->delete($file);
                $removed++;
            }
        }

        $this->info("Backups eliminados: {$removed} (retención: {$days} día(s)).");

        return self::SUCCESS;
    }
}
