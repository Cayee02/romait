# Roma IT Asset Manager

Sistema interno de Roma Shopping para registrar equipos tecnológicos, asignarlos a colaboradores, gestionar devoluciones y consultar disponibilidad e historial.

## Objetivo
Reemplazar el control disperso en Excel por un registro centralizado, trazable y sencillo. No es un SaaS, no es un ERP y no es un inventario comercial.

## Stack propuesto
- Laravel 13
- Livewire 4 + Volt cuando aporte simplicidad
- PHP 8.3+
- MySQL 8+
- Bootstrap 5
- Blade
- Autenticación Laravel
- Diseño responsive, priorizando escritorio y tablet/touch

Si el entorno real del proyecto no soporta alguna versión, mantener la versión estable compatible sin cambiar la arquitectura general.

## Principios
1. Una ficha individual por cada equipo físico.
2. Una asignación activa por equipo como máximo.
3. Toda entrega y devolución genera un movimiento histórico; nunca borrar movimientos.
4. Un equipo devuelto pasa a Disponible solo después de confirmar la recepción.
5. Los colaboradores y sectores se administran desde el sistema.
6. La importación inicial desde Excel debe ser revisable antes de confirmar.
7. No inventar números de serie, códigos, personas ni datos faltantes.
8. Interfaz simple, pocos pasos y lenguaje no técnico.

## Inicio para la IA desarrolladora
Leer en este orden:
1. `AGENTS.md`
2. `docs/01-PRD.md`
3. `docs/02-ALCANCE-Y-REGLAS.md`
4. `docs/03-ARQUITECTURA.md`
5. `docs/04-MODELO-DATOS.md`
6. `docs/05-UX-UI.md`
7. `docs/06-IMPORTACION-EXCEL.md`
8. `docs/07-SEGURIDAD-Y-AUDITORIA.md`
9. `docs/08-PLAN-DE-PRUEBAS.md`
10. `ROADMAP.md`

## Desarrollo por fases
Ejecutar una fase a la vez. Antes de iniciar una fase, revisar los criterios de aceptación. Al terminar:
- ejecutar migraciones y pruebas;
- verificar manualmente los flujos principales;
- documentar decisiones y cambios;
- actualizar `ROADMAP.md`;
- no avanzar a la siguiente fase si existen errores críticos.

## Documentación de referencia
`importacion/Equipos Roma Diciembre 2026.xlsx` es el Excel entregado como fuente de referencia para el diseño de la importación inicial. No debe tratarse como una base de activos ya normalizada.
