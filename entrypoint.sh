#!/bin/sh
set -e
export PORT="${PORT:-10000}"
if [ -n "$DATABASE_URL" ]; then
  php /var/www/html/database/init.php || echo "AVISO: no se pudo inicializar la base de datos (revisa DATABASE_URL)."
else
  echo "AVISO: DATABASE_URL no está definida; el catálogo no tendrá base de datos."
fi
exec apache2-foreground
