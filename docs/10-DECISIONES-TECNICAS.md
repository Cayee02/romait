# 10 — Decisiones técnicas (Fase 0)

Registro de decisiones y versiones reales verificadas en el entorno local. Se actualiza al cerrar cada fase.

## Entorno verificado (09/12/2026)

| Componente | Versión real | Fuente |
|---|---|---|
| PHP CLI | 8.3.36 (ZTS, Visual C++ 2019 x64) | `php -v` |
| Composer | 2.10.3 (usa PHP 8.3.36 de Laragon) | `composer.bat --version` |
| MySQL | 8.4.3 (Laragon, puerto 3306) | `mysql.exe --version` y `SELECT VERSION()` |
| Laravel | 13.46.0 (`laravel/framework`), skeleton `laravel/laravel` v13.11.0 | `composer.lock` |
| PHPUnit | 12.5.48 | `composer.lock` |

Extensiones PHP requeridas por Laravel presentes: ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, session, tokenizer, xml. También disponibles: gd, intl, pdo_mysql, pdo_sqlite, zip.

La documentación oficial de Laravel 13 indica PHP mínimo 8.3, por lo que el entorno es compatible sin degradar la versión del framework.

## Decisiones

1. **Laravel 13 sobre PHP 8.3.36.** No se baja a Laravel 12: el entorno cumple el requisito mínimo real (verificado en la documentación oficial).
2. **MySQL local de Laragon.** Se usan las bases `roma_it` (desarrollo) y `roma_it_test` (pruebas), creadas explícitamente para el proyecto. No se tocan las bases existentes de otros proyectos.
3. **Acceso local a MySQL con usuario `root` sin contraseña**, porque ese es el estado real del entorno Laragon. La credencial queda solo en `.env` local; `.env.example` no incluye secretos. En producción debe crearse un usuario dedicado con contraseña (decisión pendiente de despliegue, Fase 6).
4. **Sin Livewire ni Bootstrap todavía.** Se instalarán cuando se construya la primera pantalla (Fase 1), para no incorporar dependencias sin uso en esta fase.
5. **Sin módulos de negocio en Fase 0.** Solo se crea el esqueleto Laravel, la configuración de entorno, la conexión verificada y este registro.
6. **Repositorio Git local.** Se inicializa en la carpeta del proyecto con `.gitignore` del scaffold; no se sube `.env` ni `vendor/`.

## Pendientes de entorno (no bloquean Fase 0)

- Definir dominio/subdominio interno y hosting definitivo (Fase 6).
- Verificar cron, permisos de `storage/` y `bootstrap/cache/`, límites de subida y HTTPS en producción (Fase 6).
- Confirmar si se usa Laravel Excel o PhpSpreadsheet para la importación (Fase 4).
