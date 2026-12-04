<?php
/**
 * Conexión a PostgreSQL usando la variable de entorno DATABASE_URL.
 * En Render la define automáticamente el archivo render.yaml.
 * Formato: postgres://usuario:contraseña@host:5432/base?sslmode=require
 */
function neko_connect(): PDO {
    $url = getenv('DATABASE_URL');
    if (!$url) {
        throw new RuntimeException('Falta la variable de entorno DATABASE_URL.');
    }
    $p = parse_url($url);
    if (!$p || empty($p['host']) || empty($p['path'])) {
        throw new RuntimeException('DATABASE_URL no tiene un formato válido.');
    }
    parse_str($p['query'] ?? '', $q);
    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s',
        $p['host'], $p['port'] ?? 5432, ltrim($p['path'], '/'));
    if (!empty($q['sslmode'])) {
        $dsn .= ';sslmode=' . $q['sslmode'];
    }
    return new PDO($dsn, urldecode($p['user'] ?? ''), urldecode($p['pass'] ?? ''), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
