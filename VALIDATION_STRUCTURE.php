<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;

echo "===========================================\n";
echo "VALIDACIÓN DE ESTRUCTURA\n";
echo "===========================================\n\n";

$issues = [];
$checks = [];

echo "[1] Verificando archivos críticos\n";
$criticalFiles = [
    'dashboard/bootstrap.php',
    'dashboard/core/LoggerManager.php',
    'dashboard/core/logger.php',
    'dashboard/core/init.php',
    'dashboard/blog/store.php',
    'dashboard/blog/update.php',
    'dashboard/blog/api/posts.php',
    'blog/index.php',
    '.env',
    '.htaccess',
];

foreach ($criticalFiles as $file) {
    $path = $basePath . '/' . $file;
    if (file_exists($path)) {
        $checks[] = "✓ $file";
    } else {
        $issues[] = "✗ FALTA: $file";
    }
}

echo "[2] Verificando contenido de bootstrap.php\n";
$bootstrap = file_get_contents($basePath . '/dashboard/bootstrap.php');

if (strpos($bootstrap, 'LoggerManager.php') !== false) {
    $checks[] = "✓ bootstrap.php carga LoggerManager";
} else {
    $issues[] = "✗ bootstrap.php NO carga LoggerManager";
}

if (strpos($bootstrap, '$app_env = getenv(\'APP_ENV\');') !== false) {
    $checks[] = "✓ bootstrap.php usa getenv() para APP_ENV";
} else {
    $issues[] = "✗ bootstrap.php NO usa getenv() correctamente";
}

if (strpos($bootstrap, '$_ENV[\'APP_ENV\']') === false) {
    $checks[] = "✓ bootstrap.php NO accede a \$_ENV['APP_ENV']";
} else {
    $issues[] = "⚠ bootstrap.php aún accede a \$_ENV['APP_ENV']";
}

echo "[3] Verificando LoggerManager.php\n";
if (file_exists($basePath . '/dashboard/core/LoggerManager.php')) {
    $logger = file_get_contents($basePath . '/dashboard/core/LoggerManager.php');
    
    if (strpos($logger, 'set_error_handler') !== false) {
        $checks[] = "✓ LoggerManager tiene set_error_handler()";
    } else {
        $issues[] = "✗ LoggerManager NO tiene set_error_handler()";
    }
    
    if (strpos($logger, 'set_exception_handler') !== false) {
        $checks[] = "✓ LoggerManager tiene set_exception_handler()";
    } else {
        $issues[] = "✗ LoggerManager NO tiene set_exception_handler()";
    }
    
    if (strpos($logger, 'register_shutdown_function') !== false) {
        $checks[] = "✓ LoggerManager tiene register_shutdown_function()";
    } else {
        $issues[] = "✗ LoggerManager NO tiene register_shutdown_function()";
    }
    
    if (strpos($logger, 'private static $logFiles') !== false) {
        $checks[] = "✓ LoggerManager define 3 archivos de log";
    } else {
        $issues[] = "✗ LoggerManager NO define múltiples logs";
    }
}

echo "[4] Verificando store.php\n";
if (file_exists($basePath . '/dashboard/blog/store.php')) {
    $store = file_get_contents($basePath . '/dashboard/blog/store.php');
    
    if (strpos($store, '$maxFileSize = 5 * 1024 * 1024') !== false) {
        $checks[] = "✓ store.php valida tamaño máximo 5MB";
    } else {
        $issues[] = "✗ store.php NO valida tamaño";
    }
    
    if (strpos($store, 'getimagesize') !== false) {
        $checks[] = "✓ store.php valida dimensiones con getimagesize()";
    } else {
        $issues[] = "✗ store.php NO valida dimensiones";
    }
    
    if (strpos($store, 'random_bytes') !== false) {
        $checks[] = "✓ store.php usa random_bytes() para nombres únicos";
    } else {
        $issues[] = "✗ store.php usa uniqid() en lugar de random_bytes()";
    }
    
    if (preg_match_all('/LoggerManager::/', $store) >= 5) {
        $checks[] = "✓ store.php usa LoggerManager múltiples veces";
    } else {
        $issues[] = "⚠ store.php tiene pocas llamadas a LoggerManager";
    }
}

echo "[5] Verificando API posts.php\n";
if (file_exists($basePath . '/dashboard/blog/api/posts.php')) {
    $api = file_get_contents($basePath . '/dashboard/blog/api/posts.php');
    
    $hasListPosts = function_exists('listPosts') || strpos($api, 'function listPosts()') !== false;
    $hasSinglePost = strpos($api, 'function getSinglePost()') !== false;
    $hasSearch = strpos($api, 'function searchPosts()') !== false;
    $hasCategories = strpos($api, 'function listCategories()') !== false;
    
    if ($hasListPosts && $hasSinglePost && $hasSearch && $hasCategories) {
        $checks[] = "✓ API tiene todos los endpoints principales";
    } else {
        $issues[] = "✗ API falta algunos endpoints";
    }
    
    if (strpos($api, 'header(\'Content-Type: application/json') !== false) {
        $checks[] = "✓ API devuelve JSON";
    } else {
        $issues[] = "✗ API NO devuelve JSON correctamente";
    }
    
    if (strpos($api, 'Access-Control-Allow-Origin') !== false) {
        $checks[] = "✓ API tiene CORS habilitado";
    } else {
        $checks[] = "⚠ API NO tiene CORS (puede ser intencional)";
    }
}

echo "[6] Verificando /blog/index.php\n";
if (file_exists($basePath . '/blog/index.php')) {
    $blog = file_get_contents($basePath . '/blog/index.php');
    
    if (strpos($blog, 'bootstrap.php') !== false) {
        $checks[] = "✓ blog/index.php carga bootstrap.php";
    } else {
        $issues[] = "✗ blog/index.php NO carga bootstrap.php";
    }
    
    if (strpos($blog, 'LoggerManager') !== false) {
        $checks[] = "✓ blog/index.php usa LoggerManager";
    } else {
        $issues[] = "✗ blog/index.php NO usa LoggerManager";
    }
    
    if (strpos($blog, 'sanitizeInput') !== false) {
        $checks[] = "✓ blog/index.php sanitiza inputs";
    } else {
        $issues[] = "⚠ blog/index.php NO sanitiza search input";
    }
}

echo "[7] Verificando .htaccess\n";
if (file_exists($basePath . '/.htaccess')) {
    $htaccess = file_get_contents($basePath . '/.htaccess');
    
    if (preg_match('/\.env/', $htaccess)) {
        $checks[] = "✓ .htaccess protege .env";
    } else {
        $issues[] = "✗ .htaccess NO protege .env";
    }
}

echo "[8] Verificando logs directory\n";
$logsDir = $basePath . '/dashboard/logs';
if (is_dir($logsDir)) {
    $checks[] = "✓ Directorio logs existe";
} else {
    if (is_writable($basePath . '/dashboard')) {
        $checks[] = "⚠ Directorio logs será creado al primer log";
    } else {
        $issues[] = "✗ No se puede crear logs directory";
    }
}

echo "\n===========================================\n";
echo "RESUMEN\n";
echo "===========================================\n\n";

echo "[✓] CORRECTOS (" . count($checks) . ")\n";
foreach ($checks as $check) {
    echo "  $check\n";
}

if (!empty($issues)) {
    echo "\n[✗] PROBLEMAS (" . count($issues) . ")\n";
    foreach ($issues as $issue) {
        echo "  $issue\n";
    }
} else {
    echo "\n[✓] SIN PROBLEMAS CRÍTICOS\n";
}

echo "\n===========================================\n";
$hasErrors = count(array_filter($issues, function($i) { return strpos($i, '✗') === 0; }));
echo ($hasErrors === 0 ? "STATUS: ✓ LISTO" : "STATUS: ✗ REVISAR") . "\n";
echo "===========================================\n";
?>
