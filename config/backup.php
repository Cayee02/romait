<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ruta del binario mysqldump
    |--------------------------------------------------------------------------
    |
    | En Windows/Laragon suele requerir la ruta completa; en el servidor de
    | producción (Linux) normalmente alcanza con "mysqldump" si está en el PATH.
    |
    */
    'mysqldump_path' => env('BACKUP_MYSQLDUMP_PATH', 'mysqldump'),

    /*
    |--------------------------------------------------------------------------
    | Retención de backups (días)
    |--------------------------------------------------------------------------
    */
    'retention_days' => (int) env('BACKUP_RETENTION_DAYS', 30),

    /*
    |--------------------------------------------------------------------------
    | Archivos y carpetas a incluir además del volcado de base de datos
    |--------------------------------------------------------------------------
    |
    | No se incluye el código fuente (ya está en git); solo lo que no se puede
    | reconstruir desde el repositorio: configuración de entorno y archivos
    | subidos por los usuarios (p. ej. planillas de importación).
    |
    */
    'include_paths' => [
        base_path('.env'),
        storage_path('app/private'),
    ],

];
