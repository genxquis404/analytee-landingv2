<?php
require_once(__DIR__ . '/../auth.php');
require_once(__DIR__ . '/../security.php');

// Función para probar la lectura del prompt
function testPromptRead() {
    $promptFile = __DIR__ . '/data/prompt.json';
    
    if (!file_exists($promptFile)) {
        return ['success' => false, 'message' => 'El archivo prompt.json no existe'];
    }
    
    $jsonContent = file_get_contents($promptFile);
    if ($jsonContent === false) {
        return ['success' => false, 'message' => 'No se puede leer el archivo prompt.json'];
    }
    
    $promptData = json_decode($jsonContent, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['success' => false, 'message' => 'Error JSON: ' . json_last_error_msg()];
    }
    
    $prompt = $promptData['prompt'] ?? '';
    $updatedAt = $promptData['updated_at'] ?? 'Desconocido';
    $updatedBy = $promptData['updated_by'] ?? 'Desconocido';
    
    return [
        'success' => true,
        'prompt_length' => strlen($prompt),
        'word_count' => str_word_count($prompt),
        'line_count' => substr_count($prompt, "\n") + 1,
        'updated_at' => $updatedAt,
        'updated_by' => $updatedBy,
        'preview' => substr($prompt, 0, 200) . (strlen($prompt) > 200 ? '...' : '')
    ];
}

// Función para probar la escritura del prompt
function testPromptWrite() {
    $testPrompt = "Este es un prompt de prueba para verificar el funcionamiento del sistema.\n\nContenido de prueba:\n- Análisis de sentimiento\n- Métricas cuantitativas\n- Recomendaciones estratégicas";
    
    $dataDir = __DIR__ . '/data';
    $testFile = $dataDir . '/prompt_test.json';
    
    // Crear directorio si no existe
    if (!is_dir($dataDir)) {
        if (!mkdir($dataDir, 0755, true)) {
            return ['success' => false, 'message' => 'No se puede crear el directorio de datos'];
        }
    }
    
    $testData = [
        'prompt' => $testPrompt,
        'updated_at' => date('Y-m-d H:i:s'),
        'updated_by' => 'test_system'
    ];
    
    $jsonContent = json_encode($testData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    if (file_put_contents($testFile, $jsonContent, LOCK_EX) === false) {
        return ['success' => false, 'message' => 'No se puede escribir en el archivo de prueba'];
    }
    
    // Verificar que se escribió correctamente
    $verifyContent = file_get_contents($testFile);
    $verifyData = json_decode($verifyContent, true);
    
    // Limpiar archivo de prueba
    unlink($testFile);
    
    if ($verifyData['prompt'] !== $testPrompt) {
        return ['success' => false, 'message' => 'La verificación del contenido falló'];
    }
    
    return ['success' => true, 'message' => 'Escritura y verificación exitosas'];
}

// Ejecutar pruebas
$readTest = testPromptRead();
$writeTest = testPromptWrite();

// Generar token CSRF para pruebas
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Sistema de Prompt - ORM+CX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-6 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900 mb-2">Test Sistema de Gestión de Prompt</h1>
            <p class="text-slate-600">Verificación del funcionamiento del módulo ORM+CX Prompt</p>
        </div>

        <!-- Test Results -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Read Test -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-slate-900">Prueba de Lectura</h2>
                    <span class="px-3 py-1 <?php echo $readTest['success'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> text-sm font-semibold rounded-full">
                        <?php echo $readTest['success'] ? 'Exitoso' : 'Fallido'; ?>
                    </span>
                </div>
                
                <?php if ($readTest['success']): ?>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-slate-600">Longitud del prompt:</span>
                            <span class="font-semibold"><?php echo $readTest['prompt_length']; ?> caracteres</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Número de palabras:</span>
                            <span class="font-semibold"><?php echo $readTest['word_count']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Número de líneas:</span>
                            <span class="font-semibold"><?php echo $readTest['line_count']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Última actualización:</span>
                            <span class="font-semibold"><?php echo $readTest['updated_at']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Actualizado por:</span>
                            <span class="font-semibold"><?php echo $readTest['updated_by']; ?></span>
                        </div>
                        <div class="mt-4">
                            <p class="text-sm text-slate-600 mb-2">Vista previa:</p>
                            <div class="bg-slate-50 rounded-lg p-3 border border-slate-200">
                                <p class="text-sm text-slate-700 font-mono"><?php echo htmlspecialchars($readTest['preview']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="bg-red-50 rounded-lg p-4 border border-red-200">
                        <p class="text-red-700"><?php echo htmlspecialchars($readTest['message']); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Write Test -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-slate-900">Prueba de Escritura</h2>
                    <span class="px-3 py-1 <?php echo $writeTest['success'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> text-sm font-semibold rounded-full">
                        <?php echo $writeTest['success'] ? 'Exitoso' : 'Fallido'; ?>
                    </span>
                </div>
                
                <?php if ($writeTest['success']): ?>
                    <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                        <p class="text-green-700"><?php echo htmlspecialchars($writeTest['message']); ?></p>
                    </div>
                <?php else: ?>
                    <div class="bg-red-50 rounded-lg p-4 border border-red-200">
                        <p class="text-red-700"><?php echo htmlspecialchars($writeTest['message']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- System Information -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-8">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Información del Sistema</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-50 rounded-lg p-4">
                    <p class="text-sm text-slate-600 mb-1">Versión PHP</p>
                    <p class="font-semibold"><?php echo PHP_VERSION; ?></p>
                </div>
                <div class="bg-slate-50 rounded-lg p-4">
                    <p class="text-sm text-slate-600 mb-1">Directorio de datos</p>
                    <p class="font-semibold"><?php echo __DIR__ . '/data'; ?></p>
                </div>
                <div class="bg-slate-50 rounded-lg p-4">
                    <p class="text-sm text-slate-600 mb-1">Permisos de escritura</p>
                    <p class="font-semibold"><?php echo is_writable(__DIR__) ? 'Permitido' : 'Denegado'; ?></p>
                </div>
                <div class="bg-slate-50 rounded-lg p-4">
                    <p class="text-sm text-slate-600 mb-1">JSON Extension</p>
                    <p class="font-semibold"><?php echo extension_loaded('json') ? 'Disponible' : 'No disponible'; ?></p>
                </div>
                <div class="bg-slate-50 rounded-lg p-4">
                    <p class="text-sm text-slate-600 mb-1">Usuario actual</p>
                    <p class="font-semibold"><?php echo htmlspecialchars($_SESSION['username'] ?? 'No autenticado'); ?></p>
                </div>
                <div class="bg-slate-50 rounded-lg p-4">
                    <p class="text-sm text-slate-600 mb-1">Token CSRF</p>
                    <p class="font-mono text-xs"><?php echo substr($csrfToken, 0, 16) . '...'; ?></p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Acciones de Prueba</h2>
            <div class="flex flex-wrap gap-4">
                <a href="prompt.php" class="px-6 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg transition-colors">
                    <i class="fa-solid fa-edit mr-2"></i>Ir al Editor de Prompt
                </a>
                <a href="index.php" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition-colors">
                    <i class="fa-solid fa-chart-line mr-2"></i>Ir al Dashboard ORM+CX
                </a>
                <button onclick="location.reload()" class="px-6 py-3 bg-amber-100 hover:bg-amber-200 text-amber-700 font-semibold rounded-lg transition-colors">
                    <i class="fa-solid fa-refresh mr-2"></i>Recargar Pruebas
                </button>
            </div>
        </div>
    </div>
</body>
</html>