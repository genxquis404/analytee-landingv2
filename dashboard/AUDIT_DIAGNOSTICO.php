<?php
/**
 * Script de Diagnóstico - Auditoría de login.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$issues = [];
$fixes = [];

// 1. Verificar archivo .env
$envPath = __DIR__ . '/../.env';
if (!file_exists($envPath)) {
    $issues[] = "❌ CRITICAL: Archivo .env no existe en " . dirname($envPath);
} else {
    echo "✓ Archivo .env existe\n";
}

// 2. Verificar todos los includes de login.php
$loginDeps = [
    'env-loader.php' => 'require_once',
    'security.php' => 'require_once',
    'db.php' => 'require_once',
    'user_model.php' => 'require_once'
];

foreach ($loginDeps as $file => $type) {
    $path = __DIR__ . '/' . $file;
    if (!file_exists($path)) {
        $issues[] = "❌ CRITICAL: Dependencia faltante: " . $file;
    } else {
        echo "✓ Dependencia OK: " . $file . "\n";
    }
}

// 3. Linter de cada archivo
$phpFiles = [
    'login.php',
    'security.php',
    'security-config.php',
    'db.php',
    'user_model.php',
    'env-loader.php',
    'logout.php'
];

foreach ($phpFiles as $file) {
    $path = __DIR__ . '/' . $file;
    $output = [];
    $status = 0;
    exec('php -l ' . escapeshellarg($path) . ' 2>&1', $output, $status);
    
    if ($status !== 0 || strpos(implode("\n", $output), 'No syntax errors') === false) {
        if (strpos(implode("\n", $output), 'Deprecated') === false) {
            $issues[] = "❌ ERROR en " . $file . ": " . implode("; ", $output);
        }
    } else {
        echo "✓ Sintaxis OK: " . $file . "\n";
    }
}

// 4. Verificar funciones críticas en security.php
$securityFile = file_get_contents(__DIR__ . '/security.php');
$requiredFunctions = [
    'startSecureSession',
    'setSecurityHeaders',
    'hashPassword',
    'verifyPassword',
    'generateCSRFToken',
    'verifyCSRFToken',
    'sanitizeInput',
    'checkLoginAttempts',
    'recordFailedLogin',
    'resetLoginAttempts',
    'getClientIP',
    'logSecurityEvent',
    'isPostRequest'
];

foreach ($requiredFunctions as $func) {
    if (strpos($securityFile, "function $func") === false) {
        $issues[] = "❌ CRITICAL: Función no encontrada en security.php: $func";
    } else {
        echo "✓ Función existe: $func\n";
    }
}

// 5. Verificar funciones en user_model.php
$userModelFile = file_get_contents(__DIR__ . '/user_model.php');
$userFunctions = [
    'getUserByEmail',
    'getUserById',
    'updateLastLogin'
];

foreach ($userFunctions as $func) {
    if (strpos($userModelFile, "function $func") === false) {
        $issues[] = "❌ CRITICAL: Función no encontrada en user_model.php: $func";
    } else {
        echo "✓ Función existe: $func\n";
    }
}

// 6. Detectar deprecated declarations (PHP 8.3)
$deprecatedPatterns = [
    ['pattern' => 'function verifyCSRFToken.*int \$maxAge = null', 'file' => 'security.php', 'fix' => '?int $maxAge'],
    ['pattern' => 'function checkLoginAttempts.*int \$maxAttempts = null', 'file' => 'security.php', 'fix' => '?int $maxAttempts'],
    ['pattern' => 'function checkLoginAttempts.*int \$lockoutTime = null', 'file' => 'security.php', 'fix' => '?int $lockoutTime'],
    ['pattern' => 'function recordFailedLogin.*int \$maxAttempts = null', 'file' => 'security.php', 'fix' => '?int $maxAttempts'],
    ['pattern' => 'function recordFailedLogin.*int \$lockoutTime = null', 'file' => 'security.php', 'fix' => '?int $lockoutTime'],
];

echo "\n=== DEPRECATED PHP 8.3 WARNINGS DETECTADOS ===\n";
foreach ($deprecatedPatterns as $item) {
    if (preg_match('/' . str_replace('\\$', '$', $item['pattern']) . '/', $securityFile)) {
        $fixes[] = [
            'file' => $item['file'],
            'issue' => 'Parámetro nullable sin declaración explícita',
            'fix' => $item['fix']
        ];
        echo "⚠️  " . $item['file'] . ": Parámetro nullable sin tipo explícito\n";
    }
}

// Resumen
echo "\n=== RESUMEN ===\n";
if (empty($issues) && empty($fixes)) {
    echo "✓ Todos los archivos están OK\n";
} else {
    if (!empty($issues)) {
        echo "\n❌ PROBLEMAS CRÍTICOS ENCONTRADOS:\n";
        foreach ($issues as $issue) {
            echo "  - " . $issue . "\n";
        }
    }
    
    if (!empty($fixes)) {
        echo "\n⚠️  DEPRECATED WARNINGS EN PHP 8.3:\n";
        foreach ($fixes as $fix) {
            echo "  - Archivo: " . $fix['file'] . "\n";
            echo "    Problema: " . $fix['issue'] . "\n";
            echo "    Solución: Cambiar a " . $fix['fix'] . "\n";
        }
    }
}

echo "\nTotal de problemas: " . count($issues) . "\n";
echo "Total de deprecated: " . count($fixes) . "\n";
?>
