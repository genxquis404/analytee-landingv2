<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;
require_once $basePath . '/dashboard/bootstrap.php';

echo "===========================================\n";
echo "VALIDACIÓN COMPLETA DEL SISTEMA\n";
echo "===========================================\n\n";

$errors = [];
$warnings = [];
$success = [];

echo "[1] Verificando archivos críticos...\n";
$criticalFiles = [
    'dashboard/bootstrap.php',
    'dashboard/core/LoggerManager.php',
    'dashboard/core/logger.php',
    'dashboard/blog/store.php',
    'dashboard/blog/update.php',
    'dashboard/blog/api/posts.php',
    'blog/index.php',
];

foreach ($criticalFiles as $file) {
    $path = $basePath . '/' . $file;
    if (file_exists($path)) {
        $success[] = "✓ Archivo existe: $file";
    } else {
        $errors[] = "✗ Archivo FALTA: $file";
    }
}

echo "[2] Verificando LoggerManager...\n";
if (class_exists('LoggerManager')) {
    $success[] = "✓ Clase LoggerManager cargada";
    
    if (method_exists('LoggerManager', 'info')) {
        $success[] = "✓ Método info() existe";
    } else {
        $errors[] = "✗ Método info() NO existe";
    }
    
    if (method_exists('LoggerManager', 'error')) {
        $success[] = "✓ Método error() existe";
    } else {
        $errors[] = "✗ Método error() NO existe";
    }
} else {
    $errors[] = "✗ LoggerManager NO está cargado";
}

echo "[3] Verificando acceso a BD...\n";
try {
    global $pdo;
    if ($pdo instanceof PDO) {
        $success[] = "✓ Conexión PDO establecida";
        
        $stmt = $pdo->query('SELECT COUNT(*) as cnt FROM posts');
        $result = $stmt->fetch();
        $postCount = $result['cnt'] ?? 0;
        $success[] = "✓ Tabla posts: $postCount registros";
    } else {
        $errors[] = "✗ PDO no inicializado";
    }
} catch (Exception $e) {
    $errors[] = "✗ Error BD: " . $e->getMessage();
}

echo "[4] Verificando directorios de logs...\n";
$logsDir = $basePath . '/dashboard/logs';
if (is_dir($logsDir)) {
    $success[] = "✓ Directorio logs existe: $logsDir";
    
    $logFiles = ['app.log', 'error.log', 'debug.log'];
    foreach ($logFiles as $logFile) {
        $logPath = $logsDir . '/' . $logFile;
        if (is_writable($logsDir)) {
            $success[] = "✓ Directorio logs es escribible";
        } else {
            $warnings[] = "⚠ Directorio logs NO es escribible";
        }
    }
} else {
    $warnings[] = "⚠ Directorio logs NO existe (se creará automáticamente)";
}

echo "[5] Probando LoggerManager.info()...\n";
try {
    LoggerManager::info('Test message', ['test' => 'data']);
    $success[] = "✓ LoggerManager::info() funciona";
} catch (Exception $e) {
    $errors[] = "✗ LoggerManager::info() FALLA: " . $e->getMessage();
}

echo "[6] Probando LoggerManager.error()...\n";
try {
    LoggerManager::error('Test error', ['test' => 'error']);
    $success[] = "✓ LoggerManager::error() funciona";
} catch (Exception $e) {
    $errors[] = "✗ LoggerManager::error() FALLA: " . $e->getMessage();
}

echo "[7] Verificando APP_ENV...\n";
$appEnv = getenv('APP_ENV');
if ($appEnv !== false) {
    $success[] = "✓ APP_ENV desde getenv(): $appEnv";
} else {
    $warnings[] = "⚠ APP_ENV no definida en getenv(), usando fallback";
}

echo "[8] Verificando .env...\n";
$envFile = $basePath . '/.env';
if (file_exists($envFile)) {
    $success[] = "✓ Archivo .env existe";
    
    if (!is_readable($envFile)) {
        $warnings[] = "⚠ .env no es legible (posiblemente protegido correctamente)";
    }
} else {
    $errors[] = "✗ Archivo .env NO EXISTE";
}

echo "[9] Verificando .htaccess para proteger .env...\n";
$htaccess = $basePath . '/.htaccess';
if (file_exists($htaccess)) {
    $htaccessContent = file_get_contents($htaccess);
    if (strpos($htaccessContent, '.env') !== false) {
        $success[] = "✓ .htaccess protege .env";
    } else {
        $warnings[] = "⚠ .htaccess no menciona .env";
    }
} else {
    $errors[] = "✗ .htaccess NO EXISTE";
}

echo "[10] Verificando tablas de BD...\n";
try {
    $tables = ['users', 'posts', 'categories', 'tags', 'posts_tags'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT 1 FROM $table LIMIT 1");
        $success[] = "✓ Tabla existe: $table";
    }
} catch (Exception $e) {
    $errors[] = "✗ Tabla NO existe o error: " . $e->getMessage();
}

echo "[11] Verificando upload directory...\n";
$uploadDir = $basePath . '/dashboard/blog/uploads';
if (is_dir($uploadDir)) {
    if (is_writable($uploadDir)) {
        $success[] = "✓ Upload directory existe y es escribible";
    } else {
        $warnings[] = "⚠ Upload directory NO es escribible";
    }
} else {
    $warnings[] = "⚠ Upload directory NO existe (será creado al subir imagen)";
}

echo "[12] Verificando API de blog...\n";
$apiFile = $basePath . '/dashboard/blog/api/posts.php';
if (file_exists($apiFile)) {
    $apiContent = file_get_contents($apiFile);
    
    if (strpos($apiContent, 'listPosts') !== false) {
        $success[] = "✓ API endpoint listPosts existe";
    }
    
    if (strpos($apiContent, 'getSinglePost') !== false) {
        $success[] = "✓ API endpoint getSinglePost existe";
    }
    
    if (strpos($apiContent, 'searchPosts') !== false) {
        $success[] = "✓ API endpoint searchPosts existe";
    }
}

echo "\n===========================================\n";
echo "RESUMEN\n";
echo "===========================================\n\n";

if (!empty($success)) {
    echo "[✓] ÉXITOS (" . count($success) . ")\n";
    foreach ($success as $msg) {
        echo "  $msg\n";
    }
    echo "\n";
}

if (!empty($warnings)) {
    echo "[⚠] ADVERTENCIAS (" . count($warnings) . ")\n";
    foreach ($warnings as $msg) {
        echo "  $msg\n";
    }
    echo "\n";
}

if (!empty($errors)) {
    echo "[✗] ERRORES (" . count($errors) . ")\n";
    foreach ($errors as $msg) {
        echo "  $msg\n";
    }
    echo "\n";
}

$statusCode = empty($errors) ? 'LISTO' : 'ERRORES ENCONTRADOS';
echo "Estado Final: $statusCode\n";
echo "===========================================\n";

echo "\nLogs guardados en: $logsDir\n";
if (is_dir($logsDir)) {
    $logFiles = glob($logsDir . '/*.log');
    foreach ($logFiles as $logFile) {
        echo "  - " . basename($logFile) . " (" . filesize($logFile) . " bytes)\n";
    }
}
?>
