# Roadmap de desarrollo

Estados: ⬜ Pendiente · 🟡 En progreso · ✅ Verificado

## Fase 0 — Preparación
- ✅ Inspeccionar entorno y versiones: PHP 8.3.36, Composer 2.10.3, MySQL 8.4.3, Laravel 13.46.0.
- ✅ Crear proyecto/configuración base: scaffold Laravel 13 + Laravel Boost 2.11.1, sin módulos de negocio.
- ✅ Confirmar conexión MySQL: migraciones base aplicadas en `roma_it`, verificadas con `db:show`.
- ✅ Preparar repositorio y `.env.example`: Git inicializado, `.env.example` configurado para MySQL, `.env` ignorado.
- ✅ Registrar decisiones técnicas: `docs/10-DECISIONES-TECNICAS.md`.

**Aceptación:** aplicación ejecutable y entorno documentado, sin módulos de negocio todavía.

## Fase 1 — Base, usuarios y administración
- ✅ Login y cierre de sesión, con bloqueo de usuarios inactivos.
- ✅ Usuarios internos y roles básicos (admin, it_manager, viewer) administrados solo por admin.
- ✅ CRUD de sectores (alta, edición, cambio de estado y baja solo si no tiene colaboradores).
- ✅ CRUD de colaboradores (sin eliminación física; baja lógica).
- ✅ Estado activo/inactivo del colaborador con fecha de desvinculación.
- ✅ Búsqueda, filtros y paginación en los tres listados.
- ✅ Validaciones y permisos verificados en backend mediante policies.

**Aceptación:** se pueden administrar usuarios autorizados, sectores y colaboradores.

## Fase 2 — Registro de activos
- ✅ Categorías administrables (CRUD, activar/desactivar, baja solo sin activos asociados).
- ✅ Alta, edición y detalle (ficha) de activos.
- ✅ Código interno automático y único (`ROMA-IT-000001`, generado con bloqueo transaccional).
- ✅ Marca, modelo, serie, ubicación, observaciones (todos opcionales salvo categoría).
- ✅ Estados: Disponible, Asignado, En reparación, Retirado. Alta siempre en Disponible; "Asignado" solo se fijará desde el módulo de asignaciones (Fase 3).
- ✅ Filtros por categoría y estado; búsqueda por código/marca/modelo/serie.
- ✅ Vista de activos disponibles (accesos directos desde el dashboard con `statusFilter` en la URL).
- Pendiente de Fase 3: filtro/columna por sector o responsable (requiere el modelo de asignaciones).

**Aceptación:** cada activo físico puede identificarse individualmente y consultarse sin duplicar registros.

## Fase 3 — Asignaciones y devoluciones
- ✅ Asignar uno o varios activos (disponibles) a un colaborador activo, con sector histórico (snapshot), responsable que entrega y observaciones.
- ✅ Confirmación de entrega (diálogo SweetAlert) antes de registrar la asignación.
- ✅ Comprobante imprimible de entrega (`/asignaciones/{id}/comprobante`).
- ✅ Devolver uno o varios activos (total o parcial) con condición por activo (buen estado / dañado / incompleto / otro).
- ✅ Registrar condición al devolver, receptor y observaciones.
- ✅ El activo solo vuelve a Disponible si la condición es "buen estado"; si no, pasa a En reparación. Nunca cambia de estado hasta confirmar la devolución.
- ✅ Bloqueo de doble asignación: transacción con `lockForUpdate` sobre los activos seleccionados antes de confirmar.
- ✅ Historial inmutable por activo (`asset_movements`), visible en la ficha del activo.
- ✅ Al desactivar colaborador, se muestra alerta con la cantidad de activos pendientes de devolución; nunca se liberan automáticamente (columna "Pendientes" en el listado de colaboradores).

**Aceptación:** ciclo completo de asignación/devolución probado y auditable.

## Fase 4 — Importación inicial desde Excel
- ✅ Subir archivo XLSX (validado por extensión, MIME y tamaño; sin ejecutar fórmulas).
- ✅ Leer columnas actuales (Usuario, Sector, Notebook, Mouse, Teclado, Monitor, Impresora, Celular/Ramal corporativo, Otros), tolerando variantes de encabezado.
- ✅ Previsualizar y validar fila por fila antes de confirmar.
- ✅ Detectar posibles colaboradores/sectores duplicados (aviso, no bloqueo), filas sin nombre de usuario y valores ambiguos como "II" (bloquean la confirmación hasta resolverse).
- ✅ Permitir, por cada fila: usar o crear colaborador, usar/crear/dejar pendiente el sector; por cada equipo: crear activo individual, dejar como nota pendiente, u omitir con motivo. "Otros" nunca se divide automáticamente.
- ✅ Crear colaboradores, sectores, categorías y activos reales solo al confirmar, tras la revisión humana completa.
- ✅ No se generan asignaciones: los activos importados quedan Disponibles con una nota de origen (colaborador según planilla, pendiente de verificación física y asignación formal).
- ✅ Reporte de importación (contadores de colaboradores/activos creados, notas pendientes y omitidos) persistido en el lote.

**Aceptación:** Excel se importa con revisión, sin perder información ni asignar equipos a personas desconocidas.

## Fase 5 — Panel e informes
- ✅ Dashboard con total de activos por estado (disponible/asignado/en reparación/retirado), colaboradores activos y devoluciones pendientes, con accesos directos filtrados.
- ✅ Activos asignados por sector (tarjeta "Asignados por sector" en el dashboard, calculada en tiempo real).
- ✅ Informe de activos (filtros: categoría, estado, sector del responsable actual, período de alta).
- ✅ Informe de asignaciones (filtros: sector, colaborador, estado abierta/cerrada, período de entrega).
- ✅ Informe de devoluciones pendientes por colaborador (filtros: sector, búsqueda por nombre).
- ✅ Últimos movimientos y alerta de colaboradores inactivos con equipos sin devolver en el dashboard.
- ✅ Exportación a CSV y XLSX de cualquier informe con los filtros aplicados.
- ✅ Vista imprimible de cada informe (sin PDF dedicado: la vista de impresión del navegador cubre ese caso sin agregar una librería adicional).

**Aceptación:** administración puede conocer rápidamente disponibilidad y responsabilidad de cada activo.

## Fase 6 — Auditoría, respaldo y puesta en producción
- ✅ Registro de acciones sensibles (`audit_logs`: altas/ediciones/bajas de usuarios, baja de sectores/categorías, retiro de activos, asignaciones, devoluciones, confirmación/cancelación de importación), con pantalla `/auditoria` de solo lectura para administradores (filtros por usuario, acción y fecha).
- ✅ Revisión de permisos: policies existentes re-verificadas; la auditoría queda restringida a `admin` (`AuditLogPolicy`), probado en `AuditLogTest`.
- ✅ Prueba de concurrencia en asignaciones: se agregó un test que fuerza la condición de carrera (el activo cambia de estado entre la selección y la confirmación) para ejercer el `lockForUpdate` + recomprobación dentro de la transacción.
- ✅ Backups y procedimiento de restauración: comandos `backup:run` (vuelca MySQL con `mysqldump` y empaqueta `.env` + `storage/app/private` en un ZIP) y `backup:clean` (purga por retención, configurable con `--days` o `BACKUP_RETENTION_DAYS`), programados diariamente en `routes/console.php`. Probados manualmente en el entorno local (volcado real con `mysqldump` de Laragon) y con tests automatizados; procedimiento de restauración documentado en `docs/11-CHECKLIST-DESPLIEGUE.md`.
- ✅ Configuración de producción: `AppServiceProvider` fuerza HTTPS (`URL::forceScheme`) cuando `APP_ENV=production`; variables y permisos documentados en el checklist de despliegue.
- ✅ Checklist de despliegue (`docs/11-CHECKLIST-DESPLIEGUE.md`) y manual final para operador (`docs/09-MANUAL-OPERATIVO-BORRADOR.md`, ya cubre todos los módulos).
- ✅ Suite completa ejecutada: 80 pruebas, 263 aserciones, en verde (ver `docs/10-DECISIONES-TECNICAS.md`).
- ⬜ Prueba de aceptación con datos reales revisados por el usuario final (pendiente de que Roma Shopping la ejecute en el entorno de producción real).

**Aceptación:** sistema listo para uso interno y con procedimiento de recuperación.

## Orden recomendado
No comenzar por el dashboard ni por la importación. Primero construir el modelo correcto de activos, colaboradores y movimientos.
