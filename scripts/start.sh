#!/usr/bin/env bash

set -e

echo "Preparando la aplicación..."

# Crear directorios necesarios con permisos de escritura.
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

# Limpiar cachés de configuración y rutas para tomar las variables de Railway.
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Esperar a que la base de datos esté disponible y ejecutar migraciones.
attempt=1
until php artisan migrate --force; do
    if [ "$attempt" -ge 10 ]; then
        echo "No fue posible conectar con la base de datos después de $attempt intentos."
        exit 1
    fi

    echo "Base de datos no disponible. Reintentando en 3 segundos ($attempt/10)..."
    attempt=$((attempt + 1))
    sleep 3
done

# Recrear todas las tablas (BORRA TODOS LOS DATOS) solo si se solicita.
# Úsalo una vez y vuelve a poner MIGRATE_FRESH=false.
if [ "${MIGRATE_FRESH:-false}" = "true" ]; then
    echo "Ejecutando migrate:fresh (se borran todos los datos)..."
    php artisan migrate:fresh --force
fi

# Sembrar datos base (roles, administrador y servicios) solo si se solicita.
if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    echo "Ejecutando seeders..."
    php artisan db:seed --force
fi

# Enlazar almacenamiento público si existe el directorio.
php artisan storage:link >/dev/null 2>&1 || true

# Optimizar la aplicación para producción.
php artisan optimize

echo "Iniciando servidor en el puerto ${PORT:-8080}..."

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
