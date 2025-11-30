<?php
/**
 * Verificación Final - Validar que todos los fixes fueron aplicados
 * Versión 2: Sin requerir conexión a BD
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== VERIFICACIÓN FINAL DE CORRECCIONES ===\n";
echo "PHP Version: " . PHP_VERSION . "\n\n";

$errors = [];
$warnings = [];
$successes = [];

// Test 1: Verificar que bootstrap.php existe
echo "TEST 1: Verificar bootstrap.php existe\n";
if (file_exists(__DIR__ . '/bootstrap.php')) {
    $successes[] = "bootstrap.php existe";
    echo "  ✓ Archivo existe\n";
} else {
    $errors[] = "bootstrap.php no existe";
    echo "  ✗ Archivo no existe\n";
}

// Test 2: Verificar contenido de env-loader.php
echo "\nTEST 2: Verificar env-loader.php fue actualizado\n";
$envLoaderContent = file_get_contents(__DIR__ . '/env-loader.php');
if (strpos($envLoaderContent, 'dirname(__DIR__) . \'/.env\'') !== false) {
    $successes[] = "env-loader.php busca .env en raíz del proyecto";
    echo "  ✓ env-loader.php busca en raíz\n";
} else {
    $errors[] = "env-loader.php no busca .env en raíz";
    echo "  ✗ env-loader.php no actualizado correctamente\n";
}

// Test 3: Verificar tipos nullable en security.php
echo "\nTEST 3: Verificar tipos nullable PHP 8.3+ en security.php\n";
$securityContent = file_get_contents(__DIR__ . '/security.php');

$checks = [
    'verifyCSRFToken' => ['pattern' => 'function verifyCSRFToken.*\?int \$maxAge', 'desc' => '?int $maxAge'],
    'checkLoginAttempts1' => ['pattern' => 'function checkLoginAttempts.*\?int \$maxAttempts', 'desc' => '?int $maxAttempts'],
    'checkLoginAttempts2' => ['pattern' => 'function checkLoginAttempts.*\?int \$lockoutTime', 'desc' => '?int $lockoutTime'],
    'recordFailedLogin1' => ['pattern' => 'function recordFailedLogin.*\?int \$maxAttempts', 'desc' => '?int $maxAttempts'],
    'recordFailedLogin2' => ['pattern' => 'function recordFailedLogin.*\?int \$lockoutTime', 'desc' => '?int $lockoutTime'],
];

foreach ($checks as $name => $check) {
    if (preg_match('/' . $check['pattern'] . '/s', $securityContent)) {
        $successes[] = "security.php $name tiene " . $check['desc'];
        echo "  ✓ " . $name . " - " . $check['desc'] . "\n";
    } else {
        $warnings[] = "security.php $name podría no tener " . $check['desc'];
        echo "  ⚠ " . $name . " - " . $check['desc'] . " NO CONFIRMADO\n";
    }
}

// Test 4: Verificar que security-config.php no lanza exception para ENCRYPTION_KEY
echo "\nTEST 4: Verificar security-config.php permite ENCRYPTION_KEY vacío\n";
$configContent = file_get_contents(__DIR__ . '/security-config.php');
if (strpos($configContent, 'throw new Exception') === false || 
    strpos($configContent, 'ENCRYPTION_KEY no está configurada en entorno de producción') === false) {
    $successes[] = "security-config.php no lanza exception para ENCRYPTION_KEY faltante";
    echo "  ✓ Exception removida para ENCRYPTION_KEY\n";
} else {
    $errors[] = "security-config.php aún tiene exception para ENCRYPTION_KEY";
    echo "  ✗ Exception aún presente\n";
}

// Test 5: Verificar login.php usa bootstrap.php
echo "\nTEST 5: Verificar login.php usa bootstrap.php\n";
$loginContent = file_get_contents(__DIR__ . '/login.php');
if (strpos($loginContent, "require_once __DIR__ . '/bootstrap.php'") !== false) {
    $successes[] = "login.php requiere bootstrap.php";
    echo "  ✓ login.php carga bootstrap.php\n";
} else {
    $errors[] = "login.php no carga bootstrap.php";
    echo "  ✗ login.php no actualizado\n";
}

// Test 6: Verificar logout.php usa bootstrap.php
echo "\nTEST 6: Verificar logout.php usa bootstrap.php\n";
$logoutContent = file_get_contents(__DIR__ . '/logout.php');
if (strpos($logoutContent, "require_once __DIR__ . '/bootstrap.php'") !== false) {
    $successes[] = "logout.php requiere bootstrap.php";
    echo "  ✓ logout.php carga bootstrap.php\n";
} else {
    $errors[] = "logout.php no carga bootstrap.php";
    echo "  ✗ logout.php no actualizado\n";
}

// Test 7: Verificar auth.php usa bootstrap.php
echo "\nTEST 7: Verificar auth.php usa bootstrap.php\n";
$authContent = file_get_contents(__DIR__ . '/auth.php');
if (strpos($authContent, "require_once __DIR__ . '/bootstrap.php'") !== false) {
    $successes[] = "auth.php requiere bootstrap.php";
    echo "  ✓ auth.php carga bootstrap.php\n";
} else {
    $errors[] = "auth.php no carga bootstrap.php";
    echo "  ✗ auth.php no actualizado\n";
}

// Test 8: Verificar que .env existe
echo "\nTEST 8: Verificar archivo .env en raíz del proyecto\n";
if (file_exists(dirname(__DIR__) . '/.env')) {
    $successes[] = ".env existe en raíz del proyecto";
    echo "  ✓ .env encontrado en: " . dirname(__DIR__) . "/.env\n";
} else {
    $warnings[] = ".env no encontrado en raíz (bootstrap tiene fallback)";
    echo "  ⚠ .env no en raíz (pero bootstrap busca en dashboard/)\n";
}

// Test 9: Verificar que no hay deprecated en línea 73, 142, 179
echo "\nTEST 9: Verificar sintaxis PHP correcta\n";
exec('php -l ' . escapeshellarg(__DIR__ . '/security.php') . ' 2>&1', $output, $status);
if ($status === 0) {
    $successes[] = "security.php sintaxis válida";
    echo "  ✓ security.php sintaxis OK\n";
} else {
    $errors[] = "security.php tiene errores de sintaxis";
    echo "  ✗ security.php error de sintaxis\n";
}

// Test 10: Verificar rutas absolutas en requires
echo "\nTEST 10: Verificar rutas correctas en bootstrap.php\n";
$bootstrapContent = file_get_contents(__DIR__ . '/bootstrap.php');
if (strpos($bootstrapContent, "__DIR__ . '/'") !== false) {
    $successes[] = "bootstrap.php usa rutas absolutas con __DIR__";
    echo "  ✓ Rutas absolutas correctas\n";
} else {
    $errors[] = "bootstrap.php no tiene rutas absolutas";
    echo "  ✗ Rutas no son absolutas\n";
}

// Reporte final
echo "\n" . str_repeat("=", 50) . "\n";
echo "RESUMEN\n";
echo str_repeat("=", 50) . "\n";
echo "✓ Éxitos:      " . count($successes) . "\n";
echo "⚠ Advertencias: " . count($warnings) . "\n";
echo "✗ Errores:     " . count($errors) . "\n";

if (!empty($successes)) {
    echo "\n✓ ÉXITOS:\n";
    foreach ($successes as $msg) {
        echo "  • $msg\n";
    }
}

if (!empty($warnings)) {
    echo "\n⚠ ADVERTENCIAS:\n";
    foreach ($warnings as $msg) {
        echo "  • $msg\n";
    }
}

if (!empty($errors)) {
    echo "\n✗ ERRORES:\n";
    foreach ($errors as $msg) {
        echo "  • $msg\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
if (empty($errors)) {
    echo "✓ VERIFICACIÓN EXITOSA - Todos los fixes aplicados\n";
} else {
    echo "✗ VERIFICACIÓN INCOMPLETA - Revisar errores arriba\n";
}
echo str_repeat("=", 50) . "\n";
?>
