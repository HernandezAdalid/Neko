<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/conexion.php';
try {
  $pdo = neko_connect();
} catch (Throwable $e) {
  error_log('Neko Mochi Market - error de base de datos: ' . $e->getMessage());
  http_response_code(500);
  exit('No se pudo conectar con la base de datos. Revisa la variable DATABASE_URL y los registros (Logs) en Render.');
}
