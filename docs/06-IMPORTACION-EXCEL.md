# 06 — Importación inicial desde Excel

## Archivo fuente
`Equipos Roma Diciembre 2026.xlsx`, hoja `Hoja1`.

Columnas detectadas:
1. Usuario
2. Sector
3. Notebook
4. Mouse
5. Teclado
6. Monitor
7. Impresora
8. Celular Coorporativo
9. Ramal Coorporativo
10. Otros

## Observaciones de calidad
- Hay filas con sector y equipos, pero sin nombre de usuario.
- Hay celdas con varios equipos separados por coma.
- Hay valores vacíos, espacios y diferencias de escritura.
- Hay valores ambiguos como `II`.
- Algunos registros de `Otros` agrupan varios dispositivos en una descripción.
- Hay posibles nombres de sectores con variantes/errores tipográficos.
- El Excel no contiene de forma sistemática número de serie, código patrimonial, condición ni estado.

## Estrategia segura
1. Subir XLSX y leer hoja.
2. Mostrar cantidad de filas y columnas reconocidas.
3. Normalizar espacios para comparar, sin modificar el texto original almacenado.
4. Presentar previsualización por fila.
5. Separar filas con usuario identificado y filas sin usuario.
6. Permitir corregir/seleccionar sector y colaborador.
7. Para cada celda de equipo, permitir:
   - crear un único activo;
   - dividir en varios activos;
   - conservar como nota pendiente;
   - omitir con motivo.
8. Mostrar resumen final antes de importar.
9. Guardar referencia de importación y fila original.
10. Generar reporte de importados, omitidos y pendientes.

## Mapeo inicial
- Usuario → collaborators.full_name
- Sector → sectors.name (requiere revisión de nombres)
- Notebook → categoría Notebook + brand/model según criterio manual
- Mouse → categoría Mouse
- Teclado → categoría Teclado
- Monitor → categoría Monitor
- Impresora → categoría Impresora
- Celular Coorporativo → categoría Celular corporativo o recurso móvil
- Ramal Coorporativo → categoría Ramal corporativo (recurso lógico)
- Otros → revisión manual; no dividir automáticamente sin confirmación

## Regla crítica
El Excel representa una foto aproximada de asignaciones actuales, pero no un inventario individual confiable. No generar activos confirmados ni asignaciones históricas falsas. La importación debe crear registros preliminares o activos/asignaciones iniciales solo después de la validación del responsable TI.

## Recomendación operativa
Antes de la importación final, realizar una verificación física por sector: identificar cada equipo, asignar código interno y, cuando sea posible, registrar número de serie. El sistema debe permitir cargar primero lo que se conoce y completar los datos faltantes luego.
