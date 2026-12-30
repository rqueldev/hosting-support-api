# API de soporte para alojamiento

Aplicación en Laravel 12 para registrar y dar seguimiento a solicitudes (tickets de soporte de hosting). Está en su etapa inicial: entorno local configurado, base de datos lista y flujo de pruebas automatizadas en marcha.

## Requisitos

* PHP 8.2+ (en mi equipo trabajo con PHP 8.3)
* Composer
* MySQL (uso WAMP en local)

## Puesta en marcha en local

1. Clona el repositorio y descarga las dependencias de PHP:

   ```
   git clone https://github.com/rqueldev/hosting-support-api.git
   cd hosting-support-api
   composer install
   
   ```

2. Crea la base de datos `hosting_support_db` en MySQL (por ejemplo desde phpMyAdmin).

3. Prepara el archivo `.env`, genera la clave de la app y corre las migraciones con los seeders iniciales (roles, categorías activas y usuarios de prueba):

   ```
   copy .env.example .env
   php artisan key:generate
   php artisan migrate
   php artisna db:seed
   
   ```

   *(En PowerShell o CMD; si usas Bash puedes usar `cp .env.example .env`).*

4. Revisa que `DB_CONNECTION=mysql` y `DB_DATABASE=hosting_support_db` estén en `.env` tal como figuran en `.env.example`.

5. Levanta el servidor local:

   ```
   php artisan serve
   
   ```

   Luego entra a `http://127.0.0.1:8000` para comprobar que responde.

## Usuario de prueba 

* Correo: admin@hosting-support.local
* Contraseña: ChangeMe123!*
* Rol: admin

(También se crea un usuario operador con correo operador@hosting-support.local y contraseña ChangeMe123!*)

## Pruebas y CI

* Para correr las pruebas en tu máquina:

  ```
  php artisan test
  
  ```

* En GitHub Actions (`.github/workflows/ci.yml`), cada `push` hacia `main` instala las dependencias con Composer, genera un `.env` temporal y ejecuta `php artisan test` usando SQLite en memoria.

