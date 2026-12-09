# 08 — Plan de pruebas y aceptación

## Colaboradores
- Crear colaborador con sector.
- Editar sector.
- Desactivar colaborador.
- Impedir nuevas asignaciones a inactivos.
- Mantener historial al cambiar de sector.

## Activos
- Crear activo y generar código único.
- Permitir serie vacía.
- Filtrar por categoría/estado.
- Impedir asignar activos en reparación o retirados.
- Impedir eliminación de activo con historial.

## Asignación
- Asignar un activo disponible.
- Asignar varios activos en una operación.
- Confirmar que el estado cambia a Asignado.
- Impedir doble asignación.
- Simular dos solicitudes simultáneas para el mismo activo.
- Verificar movimiento y usuario ejecutor.

## Devolución
- Devolver un activo y comprobar estado Disponible.
- Devolver dañado y comprobar estado En reparación.
- Devolución parcial de una asignación múltiple.
- Cerrar asignación solo cuando todos los items fueron devueltos.
- Confirmar historial y responsable receptor.

## Desvinculación
- Desactivar colaborador sin activos pendientes.
- Desactivar colaborador con activos pendientes y mostrar alerta.
- Confirmar que los activos siguen asignados hasta registrar devolución real.

## Importación
- Importar archivo con estructura correcta.
- Rechazar archivo no compatible.
- Detectar filas sin nombre.
- Detectar celdas con varios equipos.
- Conservar valores ambiguos para revisión.
- Cancelar importación sin modificar datos.
- Confirmar importación y generar reporte.

## Permisos
- Viewer no puede modificar.
- IT Manager no puede administrar usuarios si no está autorizado.
- Usuario no autenticado no accede a módulos privados.

## Criterio de salida
No desplegar si falla alguna prueba de doble asignación, devolución, trazabilidad o permisos.
