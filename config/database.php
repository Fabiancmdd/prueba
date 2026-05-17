<?php
/**
 * Configuración de la base de datos
 * Sistema de Control y Seguimiento de Participación
 *
 * Configure las credenciales en config/database.local.php o mediante variables de entorno.
 * Copie config/database.example.php a config/database.local.php y edite sus credenciales.
 */

$dbHost    = getenv('DB_HOST') ?: 'localhost';
$dbName    = getenv('DB_NAME') ?: 'sistema_participacion';
$dbUser    = getenv('DB_USER') ?: 'root';
$dbPass    = getenv('DB_PASS') ?: '';
$dbCharset = 'utf8mb4';

// Cargar configuración local si existe (sobrescribe las variables anteriores)
if (file_exists(__DIR__ . '/database.local.php')) {
    require_once __DIR__ . '/database.local.php';
}

/**
 * Conexión PDO a la base de datos
 */
function getConnection(): PDO
{
    global $dbHost, $dbName, $dbUser, $dbPass, $dbCharset;

    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES    => false,
            ];
            $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Error de conexión a la base de datos: ' . $e->getMessage()]));
        }
    }

    return $pdo;
}
