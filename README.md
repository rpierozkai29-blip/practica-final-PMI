# Sistema de gestión de solicitudes de soporte técnico

Práctica final de desarrollo web en Laravel 13 (PHP 8.3+). Usa autenticación nativa, sin Breeze, y Bootstrap 5 incluido en `public/vendor/bootstrap`, así que no hace falta `npm` ni internet.

## Instalación

```bash
composer install
cp .env.example .env        # en Windows: copy .env.example .env
php artisan key:generate
```

### Base de datos

**Opción A: SQLite (la más rápida, no necesita XAMPP)**
```bash
# Linux/Mac
touch database/database.sqlite
# Windows (PowerShell)
New-Item database/database.sqlite
```
En `.env` deja `DB_CONNECTION=sqlite`.

**Opción B: MySQL (XAMPP/Laragon)**
Crea la base `soporte_tecnico` en phpMyAdmin y en `.env` pon:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=soporte_tecnico
DB_USERNAME=root
DB_PASSWORD=
```

### Migrar, poblar y levantar
```bash
php artisan migrate:fresh --seed
php artisan serve
```
Entra a http://127.0.0.1:8000

## Credenciales de acceso

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@soporte.com | admin12345 |
| Usuario normal | usuario@soporte.com | usuario12345 |
| Usuario normal (2) | docente@soporte.com | docente12345 |

## Tests

```bash
php artisan test
```
Cubren el login, el registro, el CRUD, las validaciones y los permisos: un usuario no puede tocar tickets ajenos manipulando la URL y uno normal no puede entrar al panel admin.

## Estructura (MVC)

| Elemento | Archivo(s) |
|---|---|
| Rutas | `routes/web.php` |
| Controladores | `app/Http/Controllers/Auth/LoginController.php`, `Auth/RegisterController.php`, `TicketController.php`, `Admin/TicketController.php` |
| Modelos | `app/Models/User.php` (`hasMany`), `app/Models/SupportTicket.php` (`belongsTo`) |
| Vistas Blade | `resources/views/layouts`, `auth`, `tickets`, `admin/tickets` |
| Migraciones | `database/migrations/*_add_role_to_users_table.php`, `*_create_support_tickets_table.php` |
| Middleware | `app/Http/Middleware/AdminMiddleware.php` (alias `admin` en `bootstrap/app.php`) + `auth` |
| Propiedad de solicitudes | `app/Policies/SupportTicketPolicy.php` (se usa con `Gate::authorize` en el controlador) |
| Validaciones | `app/Http/Requests/TicketRequest.php` y `validate()` en los controladores de auth y admin |
| Datos de prueba | `database/seeders/DatabaseSeeder.php`, `database/factories/SupportTicketFactory.php` |

## Decisiones de diseño

- **Estado:** toda solicitud nueva nace como `pendiente` y solo el administrador cambia su estado. El usuario lo ve pero no lo edita.
- **Rol:** `role` no está en `$fillable`. Aunque alguien envíe `role=admin` en el registro, siempre queda como `user`.
- **Propiedad:** si un usuario cambia el ID en la URL (`/tickets/7/edit`) y el ticket no es suyo, la Policy devuelve **403**.
