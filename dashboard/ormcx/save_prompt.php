<?php
require_once(__DIR__ . '/../auth.php');
require_once(__DIR__ . '/../security.php');

// Verificar que la solicitud sea por POST
if (!isPostRequest()) {
    header('Location: prompt.php?error=invalid_method');
    exit;
}

// Verificar token CSRF
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    logSecurityEvent('CSRF_TOKEN_INVALID', 'Token CSRF inválido en save_prompt.php', [
        'ip' => getClientIP(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
    ]);
    header('Location: prompt.php?error=csrf_token');
    exit;
}

// Validar y sanitizar el prompt
try {
    $prompt = sanitizeInput($_POST['prompt'] ?? '', 'general');
    
    // Validación adicional para el prompt
    if (strlen($prompt) > 50000) { // Límite de 50,000 caracteres
        header('Location: prompt.php?error=prompt_too_long');
        exit;
    }
    
} catch (InvalidArgumentException $e) {
    logSecurityEvent('INVALID_INPUT', 'Entrada inválida en save_prompt.php', [
        'error' => $e->getMessage(),
        'ip' => getClientIP()
    ]);
    header('Location: prompt.php?error=invalid_input');
    exit;
}

// Ruta del archivo de datos
$dataDir = __DIR__ . '/data';
$promptFile = $dataDir . '/prompt.json';

// Crear directorio si no existe
if (!is_dir($dataDir)) {
    if (!mkdir($dataDir, 0755, true)) {
        logSecurityEvent('DIRECTORY_CREATE_FAILED', 'No se pudo crear el directorio de datos', [
            'directory' => $dataDir,
            'ip' => getClientIP()
        ]);
        header('Location: prompt.php?error=directory_error');
        exit;
    }
}

// Preparar datos para guardar
$promptData = [
    'prompt' => $prompt,
    'updated_at' => date('Y-m-d H:i:s'),
    'updated_by' => $_SESSION['username'] ?? 'unknown'
];

// Guardar en archivo JSON
$jsonContent = json_encode($promptData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

if (file_put_contents($promptFile, $jsonContent, LOCK_EX) === false) {
    logSecurityEvent('FILE_WRITE_FAILED', 'No se pudo guardar el archivo de prompt', [
        'file' => $promptFile,
        'ip' => getClientIP()
    ]);
    header('Location: prompt.php?error=save_failed');
    exit;
}

// Registrar evento de seguridad
logSecurityEvent('PROMPT_UPDATED', 'Prompt maestro actualizado exitosamente', [
    'username' => $_SESSION['username'] ?? 'unknown',
    'prompt_length' => strlen($prompt),
    'ip' => getClientIP()
]);

// Redirigir con éxito
header('Location: prompt.php?success=1');
exit;
?>