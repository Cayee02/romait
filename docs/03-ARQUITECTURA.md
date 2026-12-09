# 03 — Arquitectura técnica

## Enfoque
Aplicación web interna monolítica, desplegable en un dominio/subdominio de Roma Shopping. No es SaaS ni microservicios.

## Stack
- Laravel 13 (o versión estable compatible con el hosting).
- PHP 8.3+ recomendado.
- MySQL 8+.
- Blade + Livewire 4/Volt para interacciones puntuales.
- Bootstrap 5 para interfaz.
- Laravel Auth.
- Laravel Policies/Gates.
- Laravel Excel o PhpSpreadsheet para XLSX, según compatibilidad.

## Estructura sugerida
- `app/Models`: User, Sector, Collaborator, AssetCategory, Asset, Assignment, AssignmentItem, AssetMovement, AuditLog.
- `app/Actions`: AssignAssets, ReturnAssets, DeactivateCollaborator, ImportWorkbook.
- `app/Policies`: permisos por módulo.
- `app/Http/Requests`: validaciones.
- `app/Livewire`: pantallas y componentes.
- `resources/views`: layouts, componentes y páginas.
- `database/migrations`: esquema.
- `database/seeders`: roles y categorías iniciales.
- `tests/Feature`: flujos y permisos.

## Principios de diseño
- Separar reglas de negocio de componentes visuales.
- Usar transacciones DB para acciones que modifican estado y crean movimientos.
- Bloquear filas o usar restricciones adecuadas para prevenir asignaciones concurrentes.
- Usar soft deletes solo donde sea apropiado; preferir estado activo/inactivo para colaboradores y sectores.
- Registrar timestamps y usuario ejecutor.
- Paginación y filtros en listados.
- No exponer rutas de importación a usuarios sin permiso.

## Despliegue
Debe funcionar en hosting compatible con Laravel y MySQL. Verificar cron, permisos de storage/cache, versión PHP, extensiones y límites de subida antes de producción. No depender de servicios externos para el funcionamiento básico.

## Decisión pendiente de entorno
Antes de Fase 0 confirmar dónde se alojará, versión PHP disponible, acceso SSH/Composer y si será dominio interno o subdominio. No bloquear desarrollo local por esta decisión.
