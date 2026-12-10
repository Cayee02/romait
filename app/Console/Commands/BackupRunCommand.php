<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use ZipArchive;

#[Signature('backup:run {--only-db : Volcar solo la base de datos} {--only-files : Copiar solo los archivos, sin la base de datos}')]
#[Description('Genera un respaldo (ZIP) de la base de datos y los archivos necesarios para restaurar el sistema')]
class BackupRunCommand extends Command
{
    public function handle(): int
    {
        $disk = Storage::disk('local');
        $disk->makeDirectory('backups');

        $timestamp = now()->format('Y-m-d_His');
        $zipPath = $disk->path("backups/backup-{$timestamp}.zip");

        $zip = new ZipArchive;

        if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
            $this->error('No se pudo crear el archivo de backup.');

            return self::FAILURE;
        }

        if (! $this->option('only-files')) {
            $this->dumpDatabase($zip);
        }

        if (! $this->option('only-db')) {
            $this->addConfiguredPaths($zip);
        }

        $zip->close();

        $this->info('Backup creado: '.$zipPath);

        return self::SUCCESS;
    }

    private function dumpDatabase(ZipArchive $zip): void
    {
        $connectionName = config('database.default');
        $connection = config("database.connections.{$connectionName}");

        if (($connection['driver'] ?? null) !== 'mysql') {
            $this->warn('La conexión activa no es MySQL: se omite el volcado de base de datos ('.$connectionName.').');

            return;
        }

        $dumpPath = tempnam(sys_get_temp_dir(), 'romait_db_').'.sql';

        $command = [
            config('backup.mysqldump_path', 'mysqldump'),
            '--host='.($connection['host'] ?? '127.0.0.1'),
            '--port='.($connection['port'] ?? 3306),
            '--user='.($connection['username'] ?? 'root'),
            '--single-transaction',
            '--result-file='.$dumpPath,
            $connection['database'],
        ];

        if (! empty($connection['password'])) {
            // Se agrega aparte para no exponer la contraseña en el listado de procesos del sistema operativo.
            $command[] = '--password='.$connection['password'];
        }

        $process = new Process($command);
        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful() || ! file_exists($dumpPath)) {
            $this->warn('No se pudo ejecutar mysqldump; se omite el volcado de base de datos. ¿Está instalado y en la ruta configurada (BACKUP_MYSQLDUMP_PATH)?');

            return;
        }

        $zip->addFile($dumpPath, 'database.sql');
        $this->info('Base de datos volcada correctamente.');
    }

    private function addConfiguredPaths(ZipArchive $zip): void
    {
        foreach (config('backup.include_paths', []) as $path) {
            if (is_file($path)) {
                $zip->addFile($path, basename($path));

                continue;
            }

            if (! is_dir($path)) {
                continue;
            }

            $this->addDirectoryToZip($zip, $path, basename($path));
        }
    }

    /**
     * Subcarpetas que nunca deben incluirse en el propio backup: los backups anteriores
     * (si no, cada ZIP contendría recursivamente a todos los anteriores) y los archivos
     * temporales de subida de Livewire (se regeneran solos y no son necesarios para restaurar).
     *
     * @var array<int, string>
     */
    private const EXCLUDED_RELATIVE_DIRECTORIES = ['backups', 'livewire-tmp'];

    private function addDirectoryToZip(ZipArchive $zip, string $directory, string $localPrefix): void
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isDir()) {
                continue;
            }

            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($directory) + 1));

            if ($this->isExcluded($relative)) {
                continue;
            }

            $zip->addFile($file->getPathname(), $localPrefix.'/'.$relative);
        }
    }

    private function isExcluded(string $relativePath): bool
    {
        foreach (self::EXCLUDED_RELATIVE_DIRECTORIES as $excluded) {
            if ($relativePath === $excluded || str_starts_with($relativePath, $excluded.'/')) {
                return true;
            }
        }

        return false;
    }
}
