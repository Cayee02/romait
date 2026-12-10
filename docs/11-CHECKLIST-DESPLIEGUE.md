# 11 — Checklist de despliegue a producción

## 1. Servidor

- [ ] PHP 8.3 o superior, con las extensiones que ya usa el proyecto (ver `docs/10-DECISIONES-TECNICAS.md`, Fase 0): ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, pdo_mysql, session, tokenizer, xml, zip, gd o intl si se requieren.
- [ ] `mysqldump` instalado y accesible (necesario para `backup:run`). Si la ruta no está en el `PATH`, configurar `BACKUP_MYSQLDUMP_PATH` en `.env`.
- [ ] Servidor web (Apache/Nginx) con **DocumentRoot apuntando a `public/`**, nunca a la raíz del proyecto (ver incidente corregido en `docs/10-DECISIONES-TECNICAS.md`: exponer la raíz deja `.env` accesible).
- [ ] Certificado HTTPS instalado y forzado (redirección HTTP → HTTPS a nivel de servidor web, además de `URL::forceScheme('https')` que ya aplica la app cuando `APP_ENV=production`).

## 2. Variables de entorno (`.env` de producción)

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://` + dominio real
- [ ] `APP_KEY` generado para el entorno de producción (`php artisan key:generate --force`), **distinto** al de desarrollo.
- [ ] `SESSION_SECURE_COOKIE=true` (obliga a que la cookie de sesión solo viaje por HTTPS).
- [ ] `DB_*` con un usuario de MySQL dedicado y con contraseña (no usar `root` sin contraseña como en desarrollo local).
- [ ] `LOG_LEVEL=error` o `warning` (no `debug`).
- [ ] `BACKUP_RETENTION_DAYS` y `BACKUP_MYSQLDUMP_PATH` revisados si difieren del valor por defecto (30 días / `mysqldump`).

## 3. Permisos de archivos

- [ ] `storage/` y `bootstrap/cache/` con permisos de escritura para el usuario del servidor web (en Linux, típicamente `www-data` o el usuario del pool de PHP-FPM): `chmod -R 775 storage bootstrap/cache` y propietario correcto.
- [ ] `storage/app/private` (donde se guardan temporalmente los Excel de importación) y `storage/app/private/backups` deben existir y ser escribibles.
- [ ] El `.env` de producción no debe ser legible públicamente ni estar bajo `public/`.

## 4. Puesta en marcha

- [ ] `composer install --no-dev --optimize-autoloader`
- [ ] `npm ci && npm run build` (genera `public/build` y copia los íconos de Bootstrap vía `icons:copy`).
- [ ] `php artisan migrate --force`
- [ ] `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`
- [ ] Crear el primer usuario administrador: `php artisan user:create --name="..." --email="..." --password="..." --role=admin` (no se siembran credenciales por defecto).

## 5. Tareas programadas (cron)

Agregar una única entrada de cron que ejecute el programador de Laravel cada minuto:

```
* * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

Desde `routes/console.php` esto dispara automáticamente:
- `backup:run` todos los días a las 02:00 (vuelca la base de datos con `mysqldump` y copia `.env` y `storage/app/private` en un ZIP dentro de `storage/app/backups`).
- `backup:clean` todos los días a las 02:30 (borra backups con más de `BACKUP_RETENTION_DAYS` días, 30 por defecto).

## 6. Backups y restauración

- [ ] Verificar que `php artisan backup:run` genera un ZIP válido en `storage/app/backups` (incluye `database.sql`, `.env` y `storage/app/private`).
- [ ] Probar la restauración al menos una vez antes de salir a producción:
  1. Restaurar la base: `mysql -u usuario -p nombre_base < database.sql` (extraído del ZIP).
  2. Restaurar `storage/app/private` desde el ZIP si se perdió.
  3. Confirmar que la aplicación levanta y los datos coinciden.
- [ ] Guardar copias de los backups fuera del propio servidor (descarga periódica a otro equipo o almacenamiento externo); `backup:run` solo los genera localmente en `storage/app/backups`.

## 7. Verificación final antes de dar por listo el despliegue

- [ ] `php artisan test --compact` en verde (sin pruebas críticas fallidas).
- [ ] Login funciona por HTTPS y redirige correctamente.
- [ ] Un usuario sin rol admin no puede ver `/usuarios` ni `/auditoria`.
- [ ] Alta de activo, asignación y devolución probados manualmente con datos reales de prueba (no datos ficticios en el registro final).
- [ ] Importación de Excel probada con el archivo real del inventario, revisando el lote antes de confirmar.
