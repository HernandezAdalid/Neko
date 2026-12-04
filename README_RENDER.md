# Neko Mochi Market — despliegue en Render

Aplicación PHP 8.3 + Apache en Docker, conectada a PostgreSQL mediante PDO (`pdo_pgsql`). Esta versión utiliza PostgreSQL, no MySQL.

## Archivos en la raíz del repositorio

Sube el contenido de esta carpeta, no solamente el ZIP. `Dockerfile` y `render.yaml` deben quedar en la raíz, junto con las carpetas `docker/`, `database/`, `includes/`, `assets/` y los archivos PHP.

## Despliegue con Blueprint

1. En Render selecciona **New → Blueprint**.
2. Conecta el repositorio que contiene estos archivos.
3. Render leerá `render.yaml` y propondrá crear la base `neko-db` y el servicio web `neko-mochi-market`.
4. Confirma **Apply** y espera a que finalicen la compilación y el arranque.
5. Al iniciar, el contenedor espera a PostgreSQL y ejecuta `database/init.php`. El SQL crea las tablas y carga los productos demostrativos cuando la tabla de productos está vacía.

Si ya tienes un servicio y una base creados, evita crear duplicados. Comprueba que el servicio use la rama `main`, Dockerfile `./Dockerfile`, contexto `.` y que `DATABASE_URL` apunte a la **Internal Database URL** de la base correcta.

## Variables de entorno

- `DATABASE_URL`: la asigna el Blueprint desde la base PostgreSQL.
- `ADMIN_PASSWORD`: Render genera un valor aleatorio para la contraseña del administrador. Consúltalo en **Environment** del servicio.
- `SHOW_DEMO_CREDENTIALS`: opcional; usa `1` solo para pruebas y desactívala antes de publicar.

El arranque falla explícitamente si falta `DATABASE_URL` o no se puede inicializar la base, para que el error aparezca en los Logs y no quede una web sin datos.

## Persistencia

La base PostgreSQL gratuita de Render tiene límites y una fecha de expiración según las condiciones del plan vigente. Para una tienda que deba conservar sus datos, usa un plan de base de datos con persistencia adecuada. El disco del contenedor web es efímero; no guardes datos importantes únicamente en archivos locales.

## Pruebas locales

- Ejecuta `php -l` sobre los archivos PHP.
- Construye con `docker build -t neko-mochi-market .`.
- Prueba con `DATABASE_URL` apuntando a una instancia PostgreSQL accesible.
