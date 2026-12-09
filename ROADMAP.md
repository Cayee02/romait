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
- ⬜ Asignar uno o varios activos a un colaborador.
- ⬜ Confirmación de entrega.
- ⬜ Comprobante imprimible de entrega.
- ⬜ Devolver uno o varios activos.
- ⬜ Registrar condición al devolver.
- ⬜ Activo vuelve a Disponible solo tras confirmar recepción.
- ⬜ Bloqueo de doble asignación.
- ⬜ Historial por colaborador y por activo.
- ⬜ Al desactivar colaborador, alerta de activos pendientes.

**Aceptación:** ciclo completo de asignación/devolución probado y auditable.

## Fase 4 — Importación inicial desde Excel
- ⬜ Subir archivo XLSX.
- ⬜ Leer columnas actuales.
- ⬜ Previsualizar y validar filas.
- ⬜ Detectar colaboradores repetidos, filas sin nombre y valores ambiguos.
- ⬜ Permitir mapear/editar antes de importar.
- ⬜ Crear colaboradores, sectores, categorías y registros preliminares.
- ⬜ No generar asignaciones confirmadas sin validación humana.
- ⬜ Reporte de importación y errores.

**Aceptación:** Excel se importa con revisión, sin perder información ni asignar equipos a personas desconocidas.

## Fase 5 — Panel e informes
- ⬜ Dashboard de total de activos por estado.
- ⬜ Activos asignados por sector.
- ⬜ Activos por colaborador.
- ⬜ Colaboradores con devoluciones pendientes.
- ⬜ Historial de movimientos por período.
- ⬜ Exportación CSV/XLSX y vista imprimible/PDF si resulta útil.

**Aceptación:** administración puede conocer rápidamente disponibilidad y responsabilidad de cada activo.

## Fase 6 — Auditoría, respaldo y puesta en producción
- ⬜ Registro de acciones sensibles.
- ⬜ Revisión de permisos.
- ⬜ Pruebas de concurrencia en asignaciones.
- ⬜ Backups y procedimiento de restauración.
- ⬜ Configuración producción HTTPS.
- ⬜ Prueba de aceptación con datos reales revisados.
- ⬜ Manual breve para operador.

**Aceptación:** sistema listo para uso interno y con procedimiento de recuperación.

## Orden recomendado
No comenzar por el dashboard ni por la importación. Primero construir el modelo correcto de activos, colaboradores y movimientos.
