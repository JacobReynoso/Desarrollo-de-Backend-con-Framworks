# Blog API

API REST para la gestión de publicaciones de un blog, desarrollada con Laravel 13 y autenticación por tokens mediante Laravel Sanctum. Cada usuario se registra, inicia sesión y administra únicamente sus propias publicaciones.

Proyecto de la materia **Desarrollo de Backend con Frameworks Modernos**.

## Tecnologías

- PHP 8.4 o superior
- Laravel 13
- Laravel Sanctum 4
- SQLite (PostgreSQL como alternativa)

## Requisitos

- PHP con la extensión `pdo_sqlite` habilitada (`pdo_pgsql` si se usa PostgreSQL)
- Composer 2
- Git

## Instalación

1. Clonar el repositorio y entrar a la carpeta del proyecto:

   ```bash
   git clone https://github.com/JacobReynoso/Desarrollo-de-Backend-con-Framworks.git
   cd Desarrollo-de-Backend-con-Framworks/blog-api
   ```

2. Instalar las dependencias:

   ```bash
   composer install
   ```

3. Crear el archivo de entorno y generar la clave de la aplicación:

   ```bash
   copy .env.example .env      # Windows
   cp .env.example .env        # Linux / macOS
   php artisan key:generate
   ```

## Base de datos

El proyecto usa SQLite por defecto (`DB_CONNECTION=sqlite` en `.env.example`), por lo que no requiere un servidor de base de datos.

1. Crear el archivo de la base de datos:

   ```bash
   type nul > database\database.sqlite      # Windows (cmd)
   touch database/database.sqlite           # Linux / macOS
   ```

2. Crear las tablas y cargar los datos de prueba:

   ```bash
   php artisan migrate --seed
   ```

   Para reiniciar la base de datos desde cero en cualquier momento:

   ```bash
   php artisan migrate:fresh --seed
   ```

### Alternativa: PostgreSQL

Crear la base de datos con `psql -U postgres -c "CREATE DATABASE blog_api;"`, configurar la conexión en `.env` y ejecutar `php artisan migrate --seed`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=blog_api
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña
```

## Datos de prueba

El seeder crea los siguientes registros:

| Usuario | Correo | Contraseña | Publicaciones |
|---|---|---|---|
| Test User | test@example.com | password | 3 publicadas y 2 borradores |
| Other User | other@example.com | password | 2 publicadas |

El segundo usuario sirve para comprobar que un usuario no puede consultar, editar ni eliminar las publicaciones de otro (respuesta `403`).

## Ejecución

```bash
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000/api`.

## Endpoints

Todas las peticiones deben incluir el encabezado `Accept: application/json`. Las rutas protegidas requieren además `Authorization: Bearer <token>`, con el token que devuelven el registro o el inicio de sesión.

| Método | Ruta | Protegida | Descripción |
|---|---|:---:|---|
| POST | `/api/register` | No | Registra un usuario y devuelve un token |
| POST | `/api/login` | No | Inicia sesión y devuelve un token (máximo 5 intentos por minuto) |
| POST | `/api/logout` | Sí | Revoca el token actual |
| GET | `/api/user` | Sí | Devuelve el usuario autenticado |
| GET | `/api/posts` | Sí | Lista paginada de las publicaciones del usuario (15 por página) |
| POST | `/api/posts` | Sí | Crea una publicación |
| GET | `/api/posts/{id}` | Sí | Muestra una publicación |
| PUT/PATCH | `/api/posts/{id}` | Sí | Actualiza una publicación |
| DELETE | `/api/posts/{id}` | Sí | Elimina una publicación |

Campos de una publicación: `title` (obligatorio, máximo 255 caracteres), `content` (obligatorio) e `is_published` (opcional, booleano; por defecto `false`).

### Ejemplo de uso

Iniciar sesión con el usuario de prueba:

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password"}'
```

Crear una publicación con el token obtenido:

```bash
curl -X POST http://127.0.0.1:8000/api/posts \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -H "Authorization: Bearer <token>" \
  -d '{"title":"Mi primer post","content":"Contenido de prueba","is_published":true}'
```

> En PowerShell, `curl` es un alias de otro comando. Usar `curl.exe`, Git Bash o un cliente como Postman.

## Pruebas

Las pruebas utilizan SQLite en memoria (configurado en `phpunit.xml`):

```bash
php artisan test
```

Comprueban que una petición sin token se rechaza (`401`), que un usuario autenticado puede crear una publicación (`201`) y que no puede acceder a la publicación de otro usuario (`403`).

## Autor

Jacob Emanuel Reynoso
