# BuildCost ERP

Proyecto base en Laravel 13 con la API configurada y autenticación por tokens mediante Laravel Sanctum. Corresponde a la configuración inicial del proyecto realizada en clase.

Proyecto de la materia **Desarrollo de Backend con Frameworks Modernos**.

## Tecnologías

- PHP 8.4 o superior
- Laravel 13
- Laravel Sanctum 4
- SQLite

## Requisitos

- PHP con la extensión `pdo_sqlite` habilitada
- Composer 2
- Git

## Instalación

1. Clonar el repositorio y entrar a la carpeta del proyecto:

   ```bash
   git clone https://github.com/JacobReynoso/Desarrollo-de-Backend-con-Framworks.git
   cd Desarrollo-de-Backend-con-Framworks/buildcost-erp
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

> En Windows no se recomienda ubicar el proyecto dentro de una carpeta sincronizada con OneDrive, ya que la sincronización puede impedir la escritura en `bootstrap/cache`.

## Base de datos

El proyecto usa SQLite (`DB_CONNECTION=sqlite` en `.env.example`), por lo que no requiere un servidor de base de datos.

1. Crear el archivo de la base de datos:

   ```bash
   type nul > database\database.sqlite      # Windows (cmd)
   touch database/database.sqlite           # Linux / macOS
   ```

2. Crear las tablas y cargar los datos de prueba:

   ```bash
   php artisan migrate --seed
   ```

   Para reiniciar la base de datos desde cero:

   ```bash
   php artisan migrate:fresh --seed
   ```

Las migraciones crean las tablas `users`, `password_reset_tokens`, `sessions`, `cache`, `jobs` y `personal_access_tokens`.

## Datos de prueba

El seeder crea el siguiente usuario:

| Nombre | Correo | Contraseña |
|---|---|---|
| Test User | test@example.com | password |

## Ejecución

```bash
php artisan serve
```

La aplicación queda disponible en `http://127.0.0.1:8000` y la API en `http://127.0.0.1:8000/api`.

## Endpoints

| Método | Ruta | Protegida | Descripción |
|---|---|:---:|---|
| GET | `/api/user` | Sí | Devuelve el usuario autenticado |

### Probar la ruta protegida

1. Generar un token para el usuario de prueba:

   ```bash
   php artisan tinker --execute="echo App\Models\User::first()->createToken('prueba')->plainTextToken;"
   ```

2. Consultar la ruta con el token obtenido:

   ```bash
   curl http://127.0.0.1:8000/api/user -H "Accept: application/json" -H "Authorization: Bearer <token>"
   ```

   Sin el token, la API responde `401 Unauthenticated`.

> En PowerShell, `curl` es un alias de otro comando. Usar `curl.exe`, Git Bash o un cliente como Postman.

## Autor

Jacob Emanuel Reynoso
