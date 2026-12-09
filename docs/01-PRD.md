# 01 — Documento de requisitos (PRD)

## 1. Contexto
Roma Shopping necesita controlar los equipos informáticos y recursos tecnológicos entregados a sus colaboradores. Hoy existe una planilla Excel que relaciona personas, sectores y equipos. El sistema debe reemplazar gradualmente ese control manual.

## 2. Objetivo del producto
Conocer en todo momento:
- qué equipos existen;
- quién tiene cada equipo;
- a qué sector pertenece el colaborador;
- cuáles están disponibles;
- qué debe devolverse cuando una persona se desvincula;
- qué movimientos ocurrieron y quién los registró.

## 3. Usuarios
- **Administrador:** configura usuarios, sectores, categorías y parámetros.
- **Responsable TI:** administra activos, registra entregas/devoluciones y consulta informes.
- **Consulta/Auditoría:** consulta datos e historial sin modificar.

Los roles pueden simplificarse en la primera versión si el equipo es pequeño, pero los permisos deben quedar preparados.

## 4. Módulos
1. Inicio/Dashboard.
2. Colaboradores.
3. Sectores.
4. Activos.
5. Asignaciones y devoluciones.
6. Historial.
7. Informes.
8. Usuarios y configuración.

## 5. Casos de uso principales

### Alta de colaborador
Registrar nombre, sector, cargo opcional, fecha de ingreso opcional y estado. Un colaborador puede estar activo o inactivo.

### Alta de activo
Registrar categoría, marca, modelo, número de serie opcional, código interno, estado, ubicación y observaciones. El código interno debe ser único.

### Asignar equipos
Buscar y seleccionar colaborador activo. Agregar uno o varios activos disponibles. Mostrar resumen antes de confirmar. Registrar fecha, responsable que entrega y observaciones. La operación debe ser atómica.

### Devolver equipos
Abrir la ficha del colaborador o asignación, seleccionar activos a devolver, registrar fecha, responsable que recibe, condición y observaciones. Al confirmar, cerrar la asignación y liberar el activo si su condición lo permite.

### Desvincular colaborador
Marcar como inactivo. Mostrar advertencia si conserva activos asignados. Permitir registrar devoluciones pendientes en el mismo flujo o dejar una lista visible para seguimiento. No borrar colaborador ni historial.

## 6. Indicadores mínimos
- Total de activos registrados.
- Disponibles.
- Asignados.
- En reparación.
- Retirados.
- Asignados por sector.
- Activos pendientes de devolución por colaborador.

## 7. Fuera de alcance
- Compras y proveedores.
- Facturación/ventas.
- Contabilidad.
- Gestión de licencias de software avanzada.
- Monitoreo remoto, inventario automático de red o MDM.
- SaaS multiempresa.
- Nómina y gestión integral de RRHH.

## 8. Criterios de éxito
- Se puede identificar responsable actual de cada activo.
- No se puede asignar dos veces un mismo activo.
- Toda devolución deja evidencia.
- El historial permanece consultable.
- La importación desde Excel requiere revisión antes de confirmar.
- Las tareas habituales se completan con pocos pasos.
