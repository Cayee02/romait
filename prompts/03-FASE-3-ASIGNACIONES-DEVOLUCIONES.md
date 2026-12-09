# Prompt — Fase 3: asignaciones y devoluciones

Implementá únicamente Fase 3.

Crear flujo para asignar uno o varios activos disponibles a un colaborador activo. Registrar fecha, usuario que entrega, sector histórico y observaciones.

Crear devolución total o parcial, condición por activo, usuario que recibe, fecha y observaciones. Si está dañado, pasar a En reparación; si está en buen estado, Disponible. Mantener asignación abierta mientras haya activos pendientes.

Usar transacciones y protección ante concurrencia. Crear movimientos inmutables. Desactivar colaborador debe alertar activos pendientes y nunca liberarlos automáticamente.

Generar comprobante imprimible. Cubrir pruebas críticas y actualizar ROADMAP.md.
