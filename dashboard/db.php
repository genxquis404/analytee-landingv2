<?php
require_once __DIR__ . '/env.php';
loadEnv(__DIR__ . '/../.env');

if (!function_exists('Logger')) {
    require_once __DIR__ . '/core/logger.php';
}

$host = $_ENV['DB_HOST'] ?? 'localhost';
$db = $_ENV['DB_NAME'] ?? '';
$user = $_ENV['DB_USER'] ?? '';
$pass = $_ENV['DB_PASS'] ?? '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::ATTR_PERSISTENT         => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    LoggerManager::info('Conexión MySQL exitosa', ['host' => $host, 'db' => $db]);
} catch (PDOException $e) {
    LoggerManager::error('Error en conexión MySQL', [
        'host' => $host,
        'db' => $db,
        'error' => $e->getMessage()
    ]);
    exit('Error en la conexión MySQL: ' . $e->getMessage());
}
?>
