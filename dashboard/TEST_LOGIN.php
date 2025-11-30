<?php
/**
 * Test de ejecución de login.php
 * Detecta errores en tiempo de ejecución
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "=== TEST DE EJECUCIÓN login.php ===\n";
echo "PHP Version: " . PHP_VERSION . "\n\n";

// Simular environment
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST'] = 'analytee.com';
$_SERVER['REQUEST_URI'] = '/dashboard/login.php';
$_SERVER['SERVER_NAME'] = 'analytee.com';
$_SERVER['HTTPS'] = 'on';
$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (Test)';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['REQUEST_SCHEME'] = 'https';
$_SERVER['SERVER_SOFTWARE'] = 'Apache/2.4.41';

// Capturar errores/warnings
$errors = [];
set_error_handler(function($errno, $errstr, $errfile, $errline) use (&$errors) {
    $errors[] = [
        'type' => $errno,
        'message' => $errstr,
        'file' => basename($errfile),
        'line' => $errline
    ];
    return false; // Continue with PHP's default error handling
}, E_ALL);

echo "Iniciando carga de login.php...\n";

try {
    // Inicializar sesión antes (login.php lo hace)
    session_start();
    
    // Incluir login.php pero solo la parte de lógica, no el HTML
    ob_start();
    include __DIR__ . '/login.php';
    $output = ob_get_clean();
    
    echo "\n✓ login.php cargó sin errores fatales\n";
    echo "  Output length: " . strlen($output) . " caracteres\n";
    
} catch (Error $e) {
    echo "\n❌ ERROR FATAL: " . $e->getMessage() . "\n";
    echo "  Archivo: " . $e->getFile() . "\n";
    echo "  Línea: " . $e->getLine() . "\n";
} catch (Exception $e) {
    echo "\n⚠️  EXCEPTION: " . $e->getMessage() . "\n";
}

restore_error_handler();

// Reporte de errores
if (!empty($errors)) {
    echo "\n=== ERRORES/WARNINGS DETECTADOS ===\n";
    foreach ($errors as $error) {
        $typeStr = match($error['type']) {
            E_DEPRECATED => 'DEPRECATED',
            E_WARNING => 'WARNING',
            E_NOTICE => 'NOTICE',
            E_ERROR => 'ERROR',
            E_STRICT => 'STRICT',
            default => 'OTHER'
        };
        
        echo "\n$typeStr en " . $error['file'] . ":" . $error['line'] . "\n";
        echo "  " . $error['message'] . "\n";
    }
} else {
    echo "\n✓ No hay errores/warnings\n";
}

echo "\n=== ESTADO DE VARIABLES DE ENTORNO ===\n";

$requiredEnvVars = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'SESSION_LIFETIME'];
foreach ($requiredEnvVars as $var) {
    $value = $_ENV[$var] ?? null;
    if ($value === null) {
        echo "❌ $var no está definida\n";
    } else {
        if (strpos($var, 'PASS') !== false) {
            echo "✓ $var está definida (valor oculto por seguridad)\n";
        } else {
            echo "✓ $var = " . substr($value, 0, 20) . "...\n";
        }
    }
}

echo "\n=== ESTADO DE SESIÓN ===\n";
echo "Session ID: " . (session_id() ? session_id() : 'No iniciada') . "\n";
echo "Session Name: " . session_name() . "\n";
if (isset($_SESSION)) {
    echo "Session Data: " . json_encode($_SESSION) . "\n";
}

echo "\n=== TEST COMPLETADO ===\n";
?>
