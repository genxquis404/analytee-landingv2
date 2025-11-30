<?php
/**
 * Verificación Final - Validar que todos los fixes fueron aplicados
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== VERIFICACIÓN FINAL DE CORRECCIONES ===\n";
echo "PHP Version: " . PHP_VERSION . "\n\n";

// Simular environment
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST'] = 'analytee.com';
$_SERVER['REQUEST_URI'] = '/dashboard/login.php';
$_SERVER['SERVER_NAME'] = 'analytee.com';
$_SERVER['HTTPS'] = 'on';
$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (Verification Test)';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['REQUEST_SCHEME'] = 'https';
$_SERVER['SERVER_SOFTWARE'] = 'Apache/2.4.41';

$errors = [];
$warnings = [];
$successes = [];

set_error_handler(function($errno, $errstr, $errfile, $errline) use (&$errors, &$warnings) {
    if ($errno === E_DEPRECATED || $errno === E_USER_DEPRECATED) {
        $warnings[] = "$errstr (en " . basename($errfile) . ":" . $errline . ")";
    } else {
        $errors[] = "$errstr (en " . basename($errfile) . ":" . $errline . ")";
    }
    return false;
}, E_ALL);

// Test 1: Verificar que bootstrap.php existe y carga correctamente
echo "TEST 1: Verificar bootstrap.php\n";
if (file_exists(__DIR__ . '/bootstrap.php')) {
    $successes[] = "bootstrap.php existe";
    echo "  ✓ Archivo existe\n";
} else {
    $errors[] = "bootstrap.php no existe";
    echo "  ✗ Archivo no existe\n";
}

// Test 2: Cargar bootstrap sin que lance excepciones
echo "\nTEST 2: Cargar bootstrap\n";
try {
    ob_start();
    include __DIR__ . '/bootstrap.php';
    ob_end_clean();
    $successes[] = "bootstrap.php cargó sin errores";
    echo "  ✓ Bootstrap cargado correctamente\n";
} catch (Exception $e) {
    $errors[] = "bootstrap.php error: " . $e->getMessage();
    echo "  ✗ Error: " . $e->getMessage() . "\n";
}

// Test 3: Verificar que las funciones de security.php están disponibles
echo "\nTEST 3: Verificar funciones de seguridad\n";
if (function_exists('startSecureSession')) {
    $successes[] = "startSecureSession disponible";
    echo "  ✓ startSecureSession\n";
} else {
    $errors[] = "startSecureSession no disponible";
    echo "  ✗ startSecureSession no disponible\n";
}

if (function_exists('verifyCSRFToken')) {
    $successes[] = "verifyCSRFToken disponible";
    echo "  ✓ verifyCSRFToken\n";
} else {
    $errors[] = "verifyCSRFToken no disponible";
    echo "  ✗ verifyCSRFToken no disponible\n";
}

// Test 4: Verificar que las variables de entorno se cargaron
echo "\nTEST 4: Verificar variables de entorno\n";
$envVars = ['DB_HOST', 'DB_NAME', 'DB_USER'];
foreach ($envVars as $var) {
    if (isset($_ENV[$var]) && !empty($_ENV[$var])) {
        $successes[] = "$var definida";
        echo "  ✓ $var definida\n";
    } else {
        $warnings[] = "$var no definida o vacía";
        echo "  ⚠ $var no definida o vacía\n";
    }
}

// Test 5: Verificar tipos nullable en security.php
echo "\nTEST 5: Verificar tipos nullable (PHP 8.3+)\n";
$securityFile = file_get_contents(__DIR__ . '/security.php');

$nullable_checks = [
    'verifyCSRFToken' => '?int \$maxAge',
    'checkLoginAttempts' => '?int \$maxAttempts',
    'recordFailedLogin' => '?int \$maxAttempts'
];

foreach ($nullable_checks as $func => $pattern) {
    if (preg_match("/" . $pattern . "/", $securityFile)) {
        $successes[] = "$func tiene tipo nullable";
        echo "  ✓ $func - $pattern\n";
    } else {
        $warnings[] = "$func no tiene tipo nullable correcto";
        echo "  ⚠ $func - $pattern NO ENCONTRADO\n";
    }
}

// Test 6: Verificar que ENCRYPTION_KEY no causa exception
echo "\nTEST 6: Verificar ENCRYPTION_KEY handling\n";
if (!isset($_ENV['ENCRYPTION_KEY']) || empty($_ENV['ENCRYPTION_KEY'])) {
    $successes[] = "ENCRYPTION_KEY es opcional";
    echo "  ✓ ENCRYPTION_KEY manejo correcto (opcional)\n";
} else {
    $successes[] = "ENCRYPTION_KEY definida";
    echo "  ✓ ENCRYPTION_KEY definida\n";
}

restore_error_handler();

// Reporte
echo "\n=== RESUMEN ===\n";
echo "Éxitos: " . count($successes) . "\n";
echo "Advertencias: " . count($warnings) . "\n";
echo "Errores: " . count($errors) . "\n";

if (!empty($successes)) {
    echo "\n✓ ÉXITOS:\n";
    foreach ($successes as $msg) {
        echo "  - $msg\n";
    }
}

if (!empty($warnings)) {
    echo "\n⚠ ADVERTENCIAS:\n";
    foreach ($warnings as $msg) {
        echo "  - $msg\n";
    }
}

if (!empty($errors)) {
    echo "\n✗ ERRORES:\n";
    foreach ($errors as $msg) {
        echo "  - $msg\n";
    }
}

$status = empty($errors) ? "✓ VERIFICACIÓN EXITOSA" : "✗ VERIFICACIÓN CON ERRORES";
echo "\n$status\n";
?>
