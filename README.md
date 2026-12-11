# Portafolio profesional — Cristian Flores

Sitio web personal y panel administrativo desarrollado con Laravel 12. El portafolio muestra información profesional, proyectos, habilidades, certificaciones y servicios administrables desde una base de datos. Incluye un formulario de contacto conectado a una bandeja de mensajes en el panel administrativo.

## Tecnologías

- Laravel 12 / PHP 8.2+
- PostgreSQL en producción (SQLite o PostgreSQL en local)
- Bootstrap 5, Bootstrap Icons y Font Awesome vía CDN
- GLightbox para las vistas previas de imágenes
- Nixpacks + Railway para el despliegue

## Funcionalidades

- Portafolio público con datos dinámicos del usuario.
- Sección **My Services** con 5 servicios: Desarrollo Web, Servicio de Internet, Servicio Técnico, Administración de Redes y Administración de Servidores.
- Página de detalle por servicio con enlaces, imágenes de vista previa y botón de contacto por WhatsApp.
- Panel administrativo protegido con autenticación.
- CRUD de títulos, certificados, habilidades, proyectos y servicios.
- Carga de imágenes principales y de enlaces para los servicios.
- Formulario de contacto público con validación y almacenamiento en base de datos.
- Bandeja de mensajes con estado leído/no leído y eliminación.
- Registro público desactivado y limitación de intentos en el login.

## Requisitos

- PHP 8.2 o superior con `pdo_pgsql` si se usa PostgreSQL.
- Composer 2.
- Una base de datos (SQLite para desarrollo rápido o PostgreSQL).
- Opcional: Node.js solo si deseas compilar assets con Vite (el sitio usa CDN).

## Instalación local

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Edita `.env` y define:

```env
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
ADMIN_EMAIL=tu-correo@example.com
ADMIN_PASSWORD=una-contraseña-segura
```

Crea la base de datos SQLite y ejecuta las migraciones con los datos iniciales:

```bash
# Windows
type nul > database/database.sqlite

# Linux / macOS
touch database/database.sqlite

php artisan migrate --seed
php artisan serve
```

El sitio estará disponible en `http://localhost:8000` y el panel en `http://localhost:8000/admin`.

> Los datos de demostración (proyectos, certificados y habilidades falsas) solo se generan cuando `APP_ENV=local` o `APP_ENV=testing`.

## Comandos útiles

```bash
php artisan migrate --seed     # Migrar y sembrar roles, admin y servicios
php artisan test               # Ejecutar las pruebas
php artisan view:cache         # Compilar las vistas Blade
vendor/bin/pint                # Formatear el código
php artisan route:list         # Revisar las rutas registradas
```

## Seguridad

- El registro público está deshabilitado (`Auth::routes(['register' => false])`).
- El login administrativo tiene limitación de intentos (`throttle:6,1`).
- La contraseña del administrador nunca se guarda en el repositorio: se toma de `ADMIN_PASSWORD`.
- El formulario de contacto tiene limitación de envíos (`throttle:5,1`) y validación estricta.
- Si la contraseña anterior del administrador estuvo expuesta en el historial de Git, cámbiala en la base de datos y en el entorno de producción.

## Despliegue en Railway

El proyecto incluye `railway.toml`, `nixpacks.toml` y `scripts/start.sh`. El arranque limpia cachés, ejecuta las migraciones, siembra datos si se solicita y publica la aplicación con el servidor PHP.

### 1. Crear el proyecto

1. Sube los cambios a GitHub.
2. En Railway, crea un proyecto con **Deploy from GitHub repo** y selecciona el repositorio.
3. Agrega un servicio **PostgreSQL** al mismo proyecto.
4. En el servicio web, abre **Variables** y añade las variables de `.env.railway.example`.

Variables mínimas:

```env
APP_NAME="Cristian Flores"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://tu-dominio.up.railway.app
SESSION_SECURE_COOKIE=true
ADMIN_EMAIL=tu-correo@example.com
ADMIN_PASSWORD=una-contraseña-muy-segura
ADMIN_USERNAME=admin
RUN_SEEDERS=true
```

Genera `APP_KEY` localmente con:

```bash
php artisan key:generate --show
```

`DATABASE_URL` la inyecta Railway automáticamente al enlazar PostgreSQL; el proyecto la detecta y usa el driver `pgsql`.

### 2. Primer despliegue

Con `RUN_SEEDERS=true`, el script de arranque ejecuta `php artisan db:seed --force` y crea:

- Los roles `user`, `admin` y `editor`.
- El usuario administrador definido en `ADMIN_*`.
- Los 5 servicios con sus portadas y enlaces de ejemplo.

Después del primer despliegue, cambia `RUN_SEEDERS` a `false` para no volver a ejecutar los seeders en cada redeploy.

La ruta de salud es `/up`.

### 3. Persistencia de imágenes

Railway usa un sistema de archivos efímero. Las imágenes nuevas se guardan en `storage/app/public` (disco `public` de Laravel). Para conservarlas entre despliegues:

1. En el servicio web de Railway, crea un **Volume**.
2. Móntalo en `/app/storage/app/public`.
3. El script de arranque ejecuta `php artisan storage:link` para publicar los archivos.

Las portadas e imágenes de ejemplo incluidas en el repositorio viven en `public/assets/img` y siempre están disponibles. Si no se configura un volumen, las imágenes subidas desde el panel se perderán al redeploy.

### 4. Comprobar el despliegue

- Abre `/` para ver el portafolio.
- Abre `/admin` e inicia sesión con `ADMIN_EMAIL` y `ADMIN_PASSWORD`.
- Envía un mensaje desde la sección de contacto y revísalo en **Mensajes**.
- Verifica que `/up` responda correctamente.

## Estructura relevante

```text
app/Http/Controllers/          Controladores públicos y administrativos
app/Models/                    Modelos Eloquent
app/Support/Imagenes.php       Resolución de imágenes públicas y persistentes
database/migrations/           Migraciones de la base de datos
database/seeders/              Roles, administrador, servicios y datos demo
resources/views/               Vistas Blade públicas y del panel
scripts/start.sh               Arranque para Railway
railway.toml                   Configuración de despliegue
nixpacks.toml                  Instalación de PHP sin build de Node
```
