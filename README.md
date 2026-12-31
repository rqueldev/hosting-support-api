# API de soporte para alojamiento

Aplicación en Laravel 12 para registrar y dar seguimiento a solicitudes (tickets de soporte de hosting). API desacoplada funcional y verificada con Postman: incluye endpoints públicos, autenticación con Laravel Sanctum, control de roles y flujo de estados.

## Requisitos

- PHP 8.2+ (en mi equipo trabajo con PHP 8.3)
- Composer
- MySQL (uso WAMP en local)

## Puesta en marcha en local

1. Clona el repositorio y descarga las dependencias de PHP:

   ```bash
   git clone [https://github.com/rqueldev/hosting-support-api.git](https://github.com/rqueldev/hosting-support-api.git)
   cd hosting-support-api
   composer install
   ```

2. Crea la base de datos `hosting_support_db` en MySQL (por ejemplo desde phpMyAdmin).

3. Prepara el archivo `.env`, genera la clave de la app y corre las migraciones con los seeders iniciales (roles, categorías activas y usuarios de prueba):

   ```bash
   copy .env.example .env
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   ```

   *(En PowerShell o CMD; si usas Bash puedes usar `cp .env.example .env`).*

4. Revisa que `DB_CONNECTION=mysql` y `DB_DATABASE=hosting_support_db` estén en `.env` tal como figuran en `.env.example`.

5. Levanta el servidor local:

   ```bash
   php artisan serve
   ```

   Luego entra a `http://127.0.0.1:8000` para comprobar que responde. *(En producción usar `APP_DEBUG=false`).*

## Usuario de prueba

- Correo: `admin@hosting-support.local`
- Contraseña: `ChangeMe123!*`
- Rol: `admin`

(También se crea un usuario operador con correo `operador@hosting-support.local` y contraseña `ChangeMe123!*`).

## Endpoints disponibles

| Método | Endpoint | Acceso | Descripción |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/tickets` | Público | Crea un ticket y genera `tracking_code` (`201`, `422`) |
| `GET` | `/api/tickets/{tracking_code}` | Público | Consulta estado e historial del ticket (`200`, `404`) |
| `POST` | `/api/auth/login` | Público | Inicia sesión y devuelve Bearer Token (`200`, `401`, `422`, `429`) |
| `POST` | `/api/auth/logout` | Privado | Revoca el token actual (`200`, `401`) |
| `GET` | `/api/tickets` | Privado (`admin`, `operator`) | Bandeja paginada con filtros `search`, `status`, `category_id` (`200`, `401`, `403`) |
| `PATCH` | `/api/tickets/{id}/start` | Privado (`admin`, `operator`) | Pasa el ticket a `en_proceso` (`200`, `401`, `404`, `409`) |
| `PATCH` | `/api/tickets/{id}/resolve` | Privado (`admin`, `operator`) | Pasa a `resuelta` con `note` obligatoria (`200`, `401`, `404`, `409`, `422`) |
| `PATCH` | `/api/tickets/{id}/reject` | Privado (`admin`, `operator`) | Pasa a `rechazada` con `note` obligatoria (`200`, `401`, `404`, `409`, `422`) |

**Flujo de estados:** `recibida` → `en_proceso` → `resuelta` / `rechazada` (o `recibida` → `rechazada`). Los estados finales bloquean cambios con `409 Conflict`.

## Pruebas y CI

- **Pruebas manuales (Postman):** Verificados los códigos `200`, `201`, `401`, `403`, `404`, `409`, `422` y `429`. Para rutas privadas enviar el header `Authorization: Bearer <token>`.
- **Pruebas automatizadas en local:**

  ```bash
  php artisan test
  ```

- En GitHub Actions (`.github/workflows/ci.yml`), cada `push` hacia `main` instala las dependencias con Composer, genera un `.env` temporal y ejecuta `php artisan test` usando SQLite en memoria.