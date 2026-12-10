# 10 — Decisiones técnicas (Fase 0)

Registro de decisiones y versiones reales verificadas en el entorno local. Se actualiza al cerrar cada fase.

## Entorno verificado (09/12/2026)

| Componente | Versión real | Fuente |
|---|---|---|
| PHP CLI | 8.3.36 (ZTS, Visual C++ 2019 x64) | `php -v` |
| Composer | 2.10.3 (usa PHP 8.3.36 de Laragon) | `composer.bat --version` |
| MySQL | 8.4.3 (Laragon, puerto 3306) | `mysql.exe --version` y `SELECT VERSION()` |
| Laravel | 13.46.0 (`laravel/framework`), skeleton `laravel/laravel` v13.11.0 | `composer.lock` |
| PHPUnit | 12.5.48 | `composer.lock` |
| Laravel Boost | 2.11.1 (instalado como dependencia de desarrollo) | `composer.lock`, `php artisan boost:install` |
| Livewire | 4.4.12 | `composer.lock` |
| Bootstrap | 5.3.9 | `package.json` |
| Vite | 8.4.2 | `package.json`, `npm run build` |

El scaffold inicial incluye Tailwind CSS 4, Vite 8 y Laravel Boost. Boost generó las guías de `AGENTS.md` conservando íntegramente las reglas de negocio del proyecto.

Extensiones PHP requeridas por Laravel presentes: ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, session, tokenizer, xml. También disponibles: gd, intl, pdo_mysql, pdo_sqlite, zip.

La documentación oficial de Laravel 13 indica PHP mínimo 8.3, por lo que el entorno es compatible sin degradar la versión del framework.

## Decisiones

1. **Laravel 13 sobre PHP 8.3.36.** No se baja a Laravel 12: el entorno cumple el requisito mínimo real (verificado en la documentación oficial).
2. **MySQL local de Laragon.** Se usan las bases `roma_it` (desarrollo) y `roma_it_test` (pruebas), creadas explícitamente para el proyecto. No se tocan las bases existentes de otros proyectos.
3. **Acceso local a MySQL con usuario `root` sin contraseña**, porque ese es el estado real del entorno Laragon. La credencial queda solo en `.env` local; `.env.example` no incluye secretos. En producción debe crearse un usuario dedicado con contraseña (decisión pendiente de despliegue, Fase 6).
4. **Livewire 4 y Bootstrap 5 (Fase 1).** Se retiraron Tailwind CSS 4 y su plugin de Vite del scaffold y se reemplazaron por Bootstrap 5.3.9 (CSS y JS importados en `resources/js/app.js`). Las pantallas de sectores, colaboradores y usuarios usan componentes Livewire de clase; las reglas de negocio y permisos quedan en modelos, policies y validación del componente, no en la vista.
5. **Sin módulos de negocio en Fase 0.** Solo se crea el esqueleto Laravel, la configuración de entorno, la conexión verificada y este registro.
6. **Repositorio Git local.** Se inicializa en la carpeta del proyecto con `.gitignore` del scaffold; no se sube `.env` ni `vendor/`.
7. **Sesión, caché y colas en archivo/sync para desarrollo local.** Se evita depender de tablas adicionales mientras no haya módulos. Revisar en Fase 6 para producción.
8. **Pruebas base con SQLite en memoria** (configuración por defecto de `phpunit.xml`), sin tocar la base de desarrollo. La base `roma_it_test` queda reservada para las pruebas de concurrencia de la Fase 6.
9. **Roles aplicados en servidor.** `admin` gestiona usuarios, sectores y colaboradores; `it_manager` gestiona sectores y colaboradores pero no usuarios; `viewer` solo consulta. Las policies se comprueban explícitamente en cada acción de Livewire y en los controladores.
10. **Baja lógica desde Fase 1.** Los colaboradores no se eliminan: se marcan inactivos guardando la fecha de desvinculación. Los sectores con colaboradores asociados no se eliminan; se desactivan. Un usuario no puede desactivarse a sí mismo.
11. **Sectores inactivos.** No se ofrecen ni se aceptan al crear colaboradores (validación `exists` con `is_active`); sí se conservan en el selector al editar un colaborador histórico y en los filtros.
12. **Usuario inicial por consola.** No se siembran credenciales. El primer usuario se crea con `php artisan user:create --name=... --email=... --password=... --role=admin`; la contraseña se hashea y se valida en el comando.
13. **Notificaciones con SweetAlert2 (post Fase 1).** Se reemplazaron las alertas Bootstrap planas y los `session()->flash()` por eventos Livewire (`$this->dispatch('notify', type:, message:)`) escuchados en `resources/js/app.js`, que muestran un toast. El `wire:confirm` nativo se sobreescribió con `Livewire.directive('confirm', ...)` para mostrar un diálogo SweetAlert2 en vez del `confirm()` del navegador; se usa `wire:confirm.danger="..."` para las acciones irreversibles (colores de alerta).
14. **Interfaz renovada (post Fase 1).** Se quitó Tailwind recién reinstalado por Bootstrap puro con una paleta y tipografía propias (`Plus Jakarta Sans` vía Bunny Fonts) en `resources/css/app.css`: navbar con degradado, tarjetas con sombra, formularios y tablas con más aire. No se tocó la lógica de negocio.
15. **Código interno de activos.** `Asset::nextInternalCode()` bloquea (`lockForUpdate`) la última fila de `assets` dentro de una transacción y genera `ROMA-IT-000001`, `ROMA-IT-000002`, etc. Es una medida suficiente para el volumen y la concurrencia real del equipo de TI interno; no protege la primera inserción en una tabla vacía ante una carrera exacta (caso extremo no realista en este contexto).
16. **Estado "Asignado" reservado a la Fase 3.** El formulario de alta de activos siempre crea en estado Disponible; en edición se puede pasar manualmente a Disponible, En reparación o Retirado, pero no a Asignado (ese estado solo lo fijará el futuro módulo de asignaciones, para no contradecir la regla de no asignar sin una asignación real).
17. **Baja lógica de activos y categorías.** Los activos nunca se eliminan: se "retiran" (estado Retirado, acción irreversible vía policy `retire`). Las categorías con activos asociados no pueden eliminarse, solo desactivarse.
18. **Concurrencia en asignaciones (Fase 3).** `AssignmentManager::confirmAssign()` bloquea (`lockForUpdate`) las filas de `assets` seleccionadas dentro de una transacción y vuelve a comprobar que sigan en estado Disponible antes de crear la asignación; si alguna ya no lo está, se revierte todo y se informa cuál. Esto impide que dos usuarios asignen el mismo activo simultáneamente.
19. **Sector histórico (snapshot).** `assignments.sector_id_snapshot` guarda el sector del colaborador al momento de la entrega. Si el colaborador cambia de sector después, las asignaciones anteriores no se modifican (regla 12 de docs/02).
20. **Condición de devolución → estado del activo.** "Buen estado" libera el activo a Disponible; "Dañado", "Incompleto" y "Otro" lo envían a En reparación (no hay un mapeo automático a Retirado: esa decisión queda para el responsable TI desde el módulo de Activos).
21. **Cierre de asignación.** Una asignación se marca `closed` únicamente cuando todos sus ítems tienen `returned_at`; una devolución parcial la mantiene `open`. No se vuelve a abrir una asignación cerrada.
22. **Movimientos inmutables.** Cada alta, asignación, devolución, retiro o cambio manual de estado de un activo genera un registro en `asset_movements` (no se edita ni se borra desde la interfaz). Se muestran en la ficha del activo como historial.
23. **No se puede retirar un activo asignado.** Debe devolverse primero (policy `AssetPolicy::retire`); tampoco se puede cambiar manualmente el estado de un activo asignado desde el formulario de edición (el selector de estado se deshabilita y el backend lo valida igual).
24. **Comprobante imprimible.** Vista con layout propio (`layouts/print.blade.php`, sin navbar) y botón "Imprimir"; no requiere librerías adicionales de PDF en esta fase.
25. **Importación con PhpSpreadsheet (Fase 4).** Se usa `phpoffice/phpspreadsheet` directamente (no Laravel Excel) para controlar exactamente qué se lee. `ExcelImportParser` carga el XLSX con `setReadDataOnly(true)` y lee valores crudos (`getValue()`/`toArray()` sin `calculateFormulas`), evitando ejecutar fórmulas del archivo. Los encabezados se normalizan (sin acentos, minúsculas, espacios colapsados) y se toleran variantes como "Celular Coorporativo"/"Celular Corporativo".
26. **Modelo de importación en 3 tablas.** `import_batches` (el lote y su resultado), `import_rows` (una fila del Excel con sus decisiones de colaborador/sector) e `import_row_items` (cada equipo detectado en la fila, con su propia decisión: crear activo, nota pendiente u omitir). Nada se crea en las tablas de negocio hasta confirmar.
27. **División automática solo en columnas de dispositivo.** Las celdas de Notebook/Mouse/Teclado/Monitor/Impresora/Celular/Ramal se separan por coma en activos candidatos individuales. La columna "Otros" nunca se divide automáticamente (se conserva como un único texto); el responsable TI puede omitirla o dejarla como nota pendiente, pero no se infiere su contenido.
28. **Valores ambiguos.** Se marca `is_ambiguous` en valores como "II", "N/A", "S/D", "-", "?" (lista cerrada y documentada, no heurística de IA). Un ítem ambiguo exige una decisión explícita (crear, nota u omitir con motivo) antes de poder confirmar el lote; nunca se importa automáticamente.
29. **Duplicados: se avisa, no se bloquea.** Antes de crear un colaborador o sector nuevo, la UI muestra una advertencia si ya existe uno con el mismo nombre (comparación case-insensitive), pero el responsable TI puede confirmar igual la creación si corresponde a una persona distinta. Para sectores, se usa `firstOrCreate` por nombre exacto al confirmar, evitando duplicar el mismo sector si varias filas del mismo lote lo repiten.
30. **Sin asignaciones automáticas desde la importación.** Un activo importado para un colaborador identificado en la planilla se crea en estado Disponible con una nota ("Según la planilla, en uso por…, pendiente de verificación física y asignación formal"), nunca con una `Assignment` creada automáticamente, para no fabricar historial de entregas que no fue confirmado por una persona.
31. **Cancelar no modifica datos.** Cancelar un lote en revisión borra el archivo subido de `storage/app/private/imports` y marca el lote `cancelled`; las filas/ítems quedan como registro de auditoría, pero no se tocan colaboradores, sectores ni activos.
32. **Permiso de usuario inicial corregido.** El único usuario sembrado por el scaffold (`test@example.com`, creado por `DatabaseSeeder`) tenía rol `viewer` por defecto, lo que ocultaba los botones de alta/edición en Sectores/Colaboradores/Categorías/Activos (comportamiento correcto de permisos, no un bug de CRUD). Se promovió ese usuario a `admin` en la base local. Recordatorio: `php artisan user:create` por defecto crea con `--role=viewer`; para administrar el sistema debe indicarse explícitamente `--role=admin` o `--role=it_manager`.
33. **Informes sin policy dedicada (Fase 5).** `/informes` y sus exportaciones están disponibles para cualquier usuario autenticado (incluido `viewer`), ya que el PRD define "Consulta/Auditoría: consulta datos e historial sin modificar." No se creó una policy `Report` porque no hay un modelo Eloquent "Informe"; el acceso de solo lectura ya está garantizado por los Gates de cada módulo subyacente (los datos mostrados son los mismos que ya puede ver en Activos/Asignaciones/Colaboradores).
34. **Exportación con PhpSpreadsheet, sin PDF dedicado.** Se reutilizó `phpoffice/phpspreadsheet` (ya instalado en Fase 4) para CSV y XLSX de cualquier informe, generados con los filtros activos vía `response()->streamDownload()`. La "vista imprimible" reutiliza `layouts/print.blade.php` (Fase 3); no se agregó una librería de PDF porque el botón "Imprimir → Guardar como PDF" del navegador cubre ese caso sin sumar una dependencia nueva.
35. **"Asignados por sector" y "Últimos movimientos" calculados en vivo.** El dashboard nunca hardcodea métricas: todas las tarjetas, el agrupamiento por sector y el listado de movimientos recientes se calculan con consultas reales en `HomeController@index` en cada carga.

## Verificación de Fase 0

- `php artisan migrate --force`: migraciones base aplicadas en `roma_it` (MySQL 8.4.3).
- `php artisan db:show`: conexión confirmada contra `roma_it`.
- `php artisan test --compact`: 2 pruebas, 2 aserciones, en verde.
- `php artisan route:list --except-vendor`: solo la ruta base `/`, sin módulos de negocio.

## Verificación de Fase 1

- `php artisan migrate --force`: 3 migraciones nuevas aplicadas (`users.role/is_active`, `sectors`, `collaborators`).
- `npm run build`: compilación de Bootstrap + Vite correcta.
- `php artisan test --compact`: 22 pruebas, 68 aserciones, en verde (autenticación, permisos, CRUD, búsqueda/filtros, validaciones, baja lógica y creación de usuarios por consola).
- `php artisan user:create`: comando para crear el primer usuario sin sembrar credenciales en el repositorio.
- `vendor/bin/pint --dirty --format agent`: estilo aplicado a los componentes Livewire.

## Verificación de Fase 2

- `php artisan migrate --force`: migraciones de `asset_categories` y `assets` aplicadas.
- `php artisan test --compact`: 33 pruebas, 113 aserciones, en verde (categorías, activos, código interno secuencial único, filtros, baja lógica/retiro, ficha detallada y permisos por rol).
- `npm run build`: compilación correcta incluyendo SweetAlert2 en el bundle.
- `vendor/bin/pint --dirty --format agent`: sin pendientes.

## Verificación de Fase 3

- `php artisan migrate --force`: migraciones de `assignments`, `assignment_items` y `asset_movements` aplicadas.
- `php artisan test --compact`: 46 pruebas, 155 aserciones, en verde (alta de asignación, bloqueo de doble asignación, validaciones, devolución total/parcial, mapeo de condición a estado, cierre de asignación, alerta de pendientes al desactivar colaborador, comprobante imprimible y permisos por rol).
- `npm run build`: compilación correcta.
- `vendor/bin/pint --dirty --format agent`: sin pendientes.

## Verificación de Fase 4

- `php artisan migrate --force`: migraciones de `import_batches`, `import_rows` e `import_row_items` aplicadas.
- Parser verificado contra el archivo real `importacion/Equipos Roma Diciembre 2026.xlsx`: 59 filas con datos detectadas, valores ambiguos "II" identificados correctamente, sin dividir la columna "Otros".
- `php artisan test --compact`: 61 pruebas, 216 aserciones, en verde (parser unitario, subida y validación de estructura, confirmación con creación real de colaboradores/sectores/activos, fila sin usuario, bloqueo por filas sin resolver, valores ambiguos, cancelación sin efectos, aviso de duplicados sin bloqueo, reutilización de sector entre filas, y permisos por rol).
- `npm run build` y `vendor/bin/pint --dirty --format agent`: sin pendientes.
- El Excel original en `importacion/` no se modificó ni se borró.

## Verificación de Fase 5

- `php artisan test --compact`: 73 pruebas, 248 aserciones, en verde (conteos reales del dashboard, agrupación por sector, alertas de pendientes, filtros de los tres informes, exportación CSV/XLSX descargable, vista imprimible y acceso de solo lectura para el rol Consulta).
- `npm run build` y `vendor/bin/pint --dirty --format agent`: sin pendientes.

## Verificación de Fase 6

- **Auditoría.** Tabla `audit_logs` (migración `2026_12_10_120000_create_audit_logs_table.php`) y modelo `AuditLog::record()`, llamado desde: `UserManager` (alta/edición/baja de usuario), `CollaboratorManager` (desactivación), `SectorManager` y `AssetCategoryManager` (baja), `AssetManager` (retiro), `AssignmentManager` (alta de asignación), `ReturnAssetsManager` (devolución) e `ImportWizard` (confirmación/cancelación de lote). `AuditLog::redact()` nunca persiste `password` ni `remember_token`. Pantalla `/auditoria` (`AuditLogController` + `audit-logs/index.blade.php`) solo accesible para `admin` (`AuditLogPolicy`), con filtros por usuario, acción y rango de fechas.
- **Concurrencia.** La protección contra doble asignación ya existía desde la Fase 3 (`lockForUpdate` + recomprobación dentro de una transacción en `AssignmentManager::confirmAssign`). En esta fase se agregó un test (`AssignmentManagementTest::test_an_asset_that_became_unavailable_right_before_confirmation_is_rejected`) que fuerza la condición de carrera real (el estado del activo cambia entre la selección en el formulario y la confirmación) para ejercer esa ruta de código, que no estaba cubierta antes.
- **Backups.** Se optó por comandos Artisan propios (`backup:run`, `backup:clean`) en vez de `spatie/laravel-backup`, porque las versiones de ese paquete compatibles con Laravel 13 y PHP 8.3 (hasta la 10.3.x) conviven con versiones más nuevas que ya exigen PHP 8.4; una dependencia externa para una necesidad simple (volcar MySQL + copiar `.env`/`storage/app/private`) no se justificaba. `backup:run` usa `Symfony\Process` para invocar `mysqldump` (ruta configurable vía `BACKUP_MYSQLDUMP_PATH`, necesaria en Windows/Laragon) y arma un ZIP con `ZipArchive`; excluye explícitamente sus propias carpetas `backups/` y `livewire-tmp/` del archivo generado (bug detectado y corregido en esta fase: sin la exclusión, cada backup se incluía a sí mismo y a los anteriores, creciendo sin límite). `backup:clean` borra por antigüedad (`BACKUP_RETENTION_DAYS`, 30 por defecto, o `--days` explícito, incluyendo `--days=0`; se corrigió un bug donde `--days=0` se interpretaba como "no pasado" por la coerción de PHP de `'0'` a falso). Ambos probados con `Storage::fake` (`BackupCommandsTest`) y manualmente contra la base MySQL real del entorno local (volcado real con `mysqldump` de Laragon, ZIP verificado con contenido correcto).
- **Producción.** `AppServiceProvider::boot()` fuerza HTTPS (`URL::forceScheme('https')`) solo cuando `app()->environment('production')`, sin afectar el desarrollo local. El resto de la configuración de producción (`APP_DEBUG=false`, `SESSION_SECURE_COOKIE`, usuario MySQL dedicado, permisos de `storage/`/`bootstrap/cache`, cron de `schedule:run`) se deja documentada como checklist en vez de código, porque depende del servidor real de destino (`docs/11-CHECKLIST-DESPLIEGUE.md`).
- **Manual operativo.** `docs/09-MANUAL-OPERATIVO-BORRADOR.md` se completó con todos los módulos (login, usuarios, importación, informes, auditoría, roles) manteniendo el lenguaje simple ya usado en el borrador original de Fase 0.
- `php artisan test --compact`: 80 pruebas, 263 aserciones, en verde (se sumaron pruebas de auditoría, de la condición de carrera en asignaciones y de los comandos de backup).
- `npm run build` y `vendor/bin/pint --dirty --format agent`: sin pendientes.

## Pendientes de entorno (no bloquean Fase 0)

- Definir dominio/subdominio interno y hosting definitivo (Fase 6).
- Verificar cron, permisos de `storage/` y `bootstrap/cache/`, límites de subida y HTTPS en producción (Fase 6).
- Confirmar si se usa Laravel Excel o PhpSpreadsheet para la importación (Fase 4).
