# 09 — Manual operativo

Guía breve para el uso diario del sistema por el equipo de Roma Shopping. Terminología simple, sin pasos técnicos.

## Ingresar al sistema

1. Entrar a la dirección del sistema en el navegador.
2. Escribir el correo y la contraseña asignados.
3. Si la cuenta fue dada de baja, el sistema no permite ingresar: pedir a un administrador que la reactive si corresponde.
4. Para salir, usar "Cerrar sesión" en el menú lateral.

## Registrar un equipo

1. Entrar en **Activos**.
2. Seleccionar **Nuevo activo**.
3. Elegir categoría y completar marca/modelo.
4. Completar serie si existe.
5. Guardar.
6. El sistema genera el código interno automáticamente (por ejemplo `ROMA-IT-000123`); no se escribe a mano.

## Entregar equipos

1. Entrar en **Asignaciones**.
2. Seleccionar colaborador.
3. Agregar los equipos disponibles.
4. Revisar y confirmar.
5. Imprimir o guardar el comprobante de entrega.

## Recibir equipos (devolución)

1. Buscar colaborador o asignación.
2. Seleccionar los equipos que devuelve.
3. Registrar la condición de cada equipo (buen estado, dañado, incompleto, otro).
4. Confirmar recepción.
5. Verificar que cada equipo quede Disponible (si estaba en buen estado) o En reparación (si no).

## Desvincular colaborador

1. Abrir ficha del colaborador.
2. Revisar equipos asignados.
3. Registrar la devolución física de cada equipo primero.
4. Marcar colaborador como inactivo.
5. Si falta algún equipo, dejarlo pendiente: el sistema seguirá mostrando la alerta hasta que se registre la devolución.

> Un colaborador desvinculado nunca se borra: queda visible como inactivo, con sus asignaciones pendientes a la vista.

## Retirar un equipo (baja definitiva)

1. Entrar en la ficha del activo.
2. Usar la opción **Retirar**.
3. Confirmar: el estado pasa a Retirado y no puede volver a asignarse.
4. Un equipo asignado no puede retirarse directamente; primero hay que registrar su devolución.

## Administrar usuarios del sistema (solo Administrador)

1. Entrar en **Usuarios**.
2. Crear un usuario indicando nombre, correo, contraseña y rol (Administrador, Responsable TI o Consulta).
3. Para dar de baja a alguien del equipo de TI, desactivar su usuario (no se puede desactivar la propia cuenta).

## Importar el inventario desde Excel (solo una vez, o cuando se recibe una planilla nueva)

1. Entrar en **Importar desde Excel**.
2. Subir el archivo `.xlsx`.
3. Revisar fila por fila: el sistema nunca inventa datos que no estén en la planilla.
4. Para cada equipo detectado, decidir: crear el activo, dejarlo como nota pendiente, u omitirlo (con motivo).
5. Resolver los valores dudosos antes de poder confirmar (por ejemplo "II", "N/A", "-").
6. Confirmar el lote: recién ahí se crean los colaboradores, sectores y activos reales.
7. Los equipos importados quedan **Disponibles** con una nota de origen; no se generan asignaciones automáticas. Si corresponde, entregarlos formalmente desde **Asignaciones**.
8. El archivo original de Excel nunca se modifica ni se borra del repositorio de origen.

## Informes y panel principal

1. El **Panel** (dashboard) muestra de un vistazo: activos por estado, colaboradores activos, devoluciones pendientes y los últimos movimientos.
2. En **Informes** se puede filtrar por categoría, estado, sector, colaborador o período, y exportar el resultado a CSV o Excel.
3. Para imprimir un informe, usar el botón "Imprimir" (permite guardar como PDF desde el propio navegador).

## Auditoría (solo Administrador)

1. Entrar en **Auditoría** para ver quién hizo qué y cuándo: creación/edición de usuarios, bajas de sectores/categorías, retiro de activos, asignaciones, devoluciones y confirmaciones/cancelaciones de importación.
2. Se puede filtrar por usuario, tipo de acción y rango de fechas.
3. Este historial no se puede editar ni borrar desde la aplicación.

## Roles disponibles

| Rol | Puede |
|---|---|
| Administrador | Todo lo anterior, incluida la gestión de usuarios y la auditoría. |
| Responsable TI | Sectores, colaboradores, activos, asignaciones, devoluciones e importación. No gestiona usuarios ni ve la auditoría. |
| Consulta | Solo ver el panel, los listados y los informes. No puede crear, editar ni dar de baja nada. |

## Si algo sale mal

- Si el sistema muestra un error inesperado, anotar la hora y la acción que se estaba haciendo, y avisar al Responsable TI o al administrador del sistema.
- Los respaldos diarios automáticos permiten recuperar la información ante un problema grave (ver `docs/11-CHECKLIST-DESPLIEGUE.md` para el procedimiento técnico de restauración).
