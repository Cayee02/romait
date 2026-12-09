# 02 — Alcance y reglas de negocio

## Conceptos
- **Colaborador:** persona que trabaja o trabajó en Roma Shopping.
- **Sector:** área/departamento administrable.
- **Activo:** equipo o recurso individual que puede asignarse y devolverse.
- **Asignación:** vínculo temporal entre un activo y un colaborador.
- **Movimiento:** evento histórico de entrega, devolución, cambio de estado o transferencia.

## Categorías iniciales sugeridas
Notebook, PC de escritorio, Monitor, Mouse, Teclado, Impresora, Celular corporativo, Ramal corporativo, Auricular, Tablet, Lector de código de barras, UPS/No-break, Accesorio y Otros.

Las categorías deben ser administrables. No asumir que esta lista es definitiva.

## Estados de activo
- Disponible: puede asignarse.
- Asignado: está bajo responsabilidad de un colaborador.
- En reparación: no se puede asignar.
- Retirado: fuera de servicio; no se puede asignar.

## Reglas
1. Cada activo físico se registra por separado, incluso si hay varios del mismo modelo.
2. Marca/modelo no identifica por sí solo un activo.
3. Código interno único generado por el sistema (ej. ROMA-IT-000001).
4. Número de serie es opcional, pero recomendable.
5. Solo activos Disponibles pueden asignarse.
6. Solo colaboradores Activos pueden recibir nuevas asignaciones.
7. Un activo no puede tener más de una asignación abierta.
8. La entrega y devolución deben guardar usuario autenticado que ejecuta la operación.
9. No se elimina historial.
10. Si se devuelve dañado, el operador puede dejarlo En reparación en lugar de Disponible.
11. El sector de asignación se obtiene del sector actual del colaborador y se conserva como dato histórico en la asignación.
12. Si el colaborador cambia de sector, no se modifica el historial de asignaciones anteriores.
13. Al desactivar colaborador, el sistema debe alertar sobre activos pendientes.
14. Una asignación puede contener varios activos, con devolución total o parcial.
15. Celular corporativo y ramal deben poder administrarse como recursos asignables; el ramal puede ser un recurso lógico sin número de serie.

## Transferencia entre colaboradores
En primera versión puede resolverse como devolución al responsable TI y nueva asignación al siguiente colaborador. Si se implementa transferencia directa, debe registrar ambos responsables y el operador.

## Casos ambiguos
- Fila de Excel con sector/equipos pero sin nombre: no crear colaborador ficticio. Enviar a revisión.
- Valor `II` en celular corporativo: conservar como valor original pendiente de aclaración, no interpretarlo automáticamente.
- Campo `Otros` con varios equipos en una celda: conservar texto original y permitir dividirlo manualmente en activos individuales.
- Valores como `ACER,ACER` o `EPSON L455, HP M127fn`: pueden representar más de un activo. Requieren revisión y separación.
- No deducir serie, estado físico, propiedad ni responsable si no aparecen en fuente.
