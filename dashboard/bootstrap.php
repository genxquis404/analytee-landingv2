<?php
/**
 * Bootstrap del Dashboard
 * Inicializa la aplicación y carga todas las dependencias correctamente
 * 
 * Incluir este archivo ANTES de cualquier otro código
 */

error_reporting(E_ALL);

$app_env = getenv('APP_ENV');
if ($app_env === false || $app_env === null || trim($app_env) === '') {
    $app_env = 'development';
}

if ($app_env === 'production') {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_reporting', E_ALL);
} else {
    ini_set('display_errors', 1);
}

if (!file_exists(__DIR__ . '/core/init.php')) {
    die('Error crítico: core/init.php no encontrado');
}
require_once __DIR__ . '/core/init.php';

if (!file_exists(__DIR__ . '/core/LoggerManager.php')) {
    die('Error crítico: core/LoggerManager.php no encontrado');
}
require_once __DIR__ . '/core/LoggerManager.php';

if (!file_exists(__DIR__ . '/core/logger.php')) {
    die('Error crítico: core/logger.php no encontrado');
}
require_once __DIR__ . '/core/logger.php';

LoggerManager::info('Bootstrap iniciado');

$envPath = dirname(__DIR__) . '/.env';
if (!file_exists($envPath)) {
    // Fallback: intentar en dashboard/.env
    $envPath = __DIR__ . '/.env';
}

if (file_exists($envPath) && is_readable($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (trim($line) === '' || str_starts_with(trim($line), '#')) {
            continue;
        }
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (!empty($key)) {
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
                putenv("$key=$value");
            }
        }
    }
} else {
    LoggerManager::warning("bootstrap.php: Archivo .env no encontrado en $envPath");
}

// 2. Cargar configuración de seguridad
if (!file_exists(__DIR__ . '/security-config.php')) {
    die('Error crítico: security-config.php no encontrado');
}
require_once __DIR__ . '/security-config.php';

// 3. Cargar funciones de seguridad
if (!file_exists(__DIR__ . '/security.php')) {
    die('Error crítico: security.php no encontrado');
}
require_once __DIR__ . '/security.php';

// 4. Cargar conexión a BD
if (!file_exists(__DIR__ . '/db.php')) {
    die('Error crítico: db.php no encontrado');
}
require_once __DIR__ . '/db.php';

// 5. Cargar modelo de usuario
if (!file_exists(__DIR__ . '/user_model.php')) {
    die('Error crítico: user_model.php no encontrado');
}
require_once __DIR__ . '/user_model.php';

// Punto de entrada único
return true;
?>
