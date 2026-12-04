<?php
/**
 * Inicializa la base de datos al arrancar el contenedor (se ejecuta desde docker/entrypoint.sh).
 * - Crea las tablas y carga los 100 productos si están vacías (idempotente).
 * - Si existe la variable ADMIN_PASSWORD, la usa como contraseña del usuario "admin".
 */
require_once __DIR__ . '/../includes/conexion.php';

$pdo = null;
for ($i = 1; $i <= 10; $i++) {            // la base puede tardar unos segundos en estar lista
    try { $pdo = neko_connect(); break; }
    catch (Throwable $e) { fwrite(STDERR, "Intento $i: " . $e->getMessage() . "\n"); sleep(3); }
}
if (!$pdo) { fwrite(STDERR, "No se pudo conectar a la base de datos.\n"); exit(1); }

$pdo->exec(file_get_contents(__DIR__ . '/neko_mochi_market_postgres.sql'));

$adminPass = getenv('ADMIN_PASSWORD');
if ($adminPass) {
    $st = $pdo->prepare("UPDATE usuarios SET password_hash = ? WHERE username = 'admin'");
    $st->execute([password_hash($adminPass, PASSWORD_DEFAULT)]);
    echo "Contraseña de admin actualizada desde ADMIN_PASSWORD.\n";
}
echo "Base de datos lista.\n";
