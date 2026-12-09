# 07 — Seguridad y auditoría

- Login obligatorio.
- Contraseñas con hashing nativo de Laravel.
- Middleware de autenticación en todos los módulos privados.
- Roles y permisos verificados en servidor.
- Solo admin gestiona usuarios y configuración sensible.
- Solo admin/IT Manager registra activos, asignaciones, devoluciones y estados.
- Viewer tiene acceso de solo lectura.
- Validación de archivos XLSX: MIME/extensión, tamaño y estructura esperada.
- No ejecutar fórmulas ni macros del archivo importado.
- Proteger formularios con CSRF.
- Escapar contenido mostrado para evitar XSS.
- No guardar contraseñas ni secretos en logs.
- Registrar usuario, fecha y acción en movimientos.
- Proteger cambios críticos con transacciones.
- Evitar eliminación física de activos con historial.
- Backups automáticos de base de datos y archivos necesarios.
- Definir política de retención de backups y probar restauración.
- Producción solo con HTTPS y `APP_DEBUG=false`.
