<?php
require_once(__DIR__ . '/../auth.php');
require_once(__DIR__ . '/../security.php');

// Verificar que la solicitud sea por POST
if (!isPostRequest()) {
    header('Location: config.php?error=invalid_method');
    exit;
}

// Verificar token CSRF
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    logSecurityEvent('CSRF_INVALID', 'Token CSRF inválido en configuración', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'ip' => getClientIP()
    ]);
    header('Location: config.php?error=csrf_invalid');
    exit;
}

// Archivo de configuración
$settingsFile = __DIR__ . '/data/settings.json';

// Cargar configuración existente
$settings = [];
if (file_exists($settingsFile)) {
    $settings = json_decode(file_get_contents($settingsFile), true) ?? [];
}

try {
    // Sanitizar y validar entradas
    $googlePlacesApi = isset($_POST['google_places_api']) ? sanitizeInput($_POST['google_places_api'], 'general') : '';
    $googleBusinessApi = isset($_POST['google_business_api']) ? sanitizeInput($_POST['google_business_api'], 'general') : '';
    $openaiApi = isset($_POST['openai_api']) ? sanitizeInput($_POST['openai_api'], 'general') : '';

    // Validar que los campos requeridos no estén vacíos
    if (empty($googlePlacesApi)) {
        throw new InvalidArgumentException('La Google Places API Key es obligatoria');
    }
    if (empty($openaiApi)) {
        throw new InvalidArgumentException('La OpenAI API Key es obligatoria');
    }

    // Validar formato básico de API Keys
    if (!preg_match('/^[A-Za-z0-9_-]+$/', $googlePlacesApi)) {
        throw new InvalidArgumentException('Formato de Google Places API Key inválido');
    }
    if (!empty($googleBusinessApi) && !preg_match('/^[A-Za-z0-9_-]+$/', $googleBusinessApi)) {
        throw new InvalidArgumentException('Formato de Google Business API Key inválido');
    }
    if (!preg_match('/^sk-[A-Za-z0-9_-]+$/', $openaiApi)) {
        throw new InvalidArgumentException('Formato de OpenAI API Key inválido (debe comenzar con "sk-")');
    }

    // Actualizar configuración
    $settings['google_places_api'] = $googlePlacesApi;
    $settings['google_business_api'] = $googleBusinessApi;
    $settings['openai_api'] = $openaiApi;
    $settings['updated_at'] = date('Y-m-d H:i:s');
    $settings['updated_by'] = $_SESSION['username'] ?? 'unknown';

    // Guardar configuración en archivo JSON
    $jsonContent = json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    // Crear backup del archivo anterior si existe
    if (file_exists($settingsFile)) {
        $backupFile = $settingsFile . '.backup.' . date('Y-m-d_H-i-s');
        if (!copy($settingsFile, $backupFile)) {
            error_log('No se pudo crear backup del archivo de configuración');
        }
    }
    
    // Escribir nueva configuración
    if (file_put_contents($settingsFile, $jsonContent, LOCK_EX) === false) {
        throw new RuntimeException('No se pudo guardar el archivo de configuración');
    }

    // Establecer permisos seguros
    chmod($settingsFile, 0600);

    // Registrar evento de seguridad
    logSecurityEvent('CONFIG_UPDATED', 'Configuración de APIs actualizada', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'ip' => getClientIP(),
        'fields_updated' => ['google_places_api', 'google_business_api', 'openai_api']
    ]);

    // Redirigir con éxito
    header('Location: config.php?success=1');
    exit;

} catch (InvalidArgumentException $e) {
    // Error de validación
    logSecurityEvent('CONFIG_VALIDATION_ERROR', 'Error de validación en configuración', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'ip' => getClientIP(),
        'error' => $e->getMessage()
    ]);
    
    header('Location: config.php?error=' . urlencode($e->getMessage()));
    exit;

} catch (RuntimeException $e) {
    // Error del sistema
    logSecurityEvent('CONFIG_SYSTEM_ERROR', 'Error del sistema al guardar configuración', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'ip' => getClientIP(),
        'error' => $e->getMessage()
    ]);
    
    header('Location: config.php?error=' . urlencode('Error del sistema: ' . $e->getMessage()));
    exit;

} catch (Exception $e) {
    // Error inesperado
    logSecurityEvent('CONFIG_UNEXPECTED_ERROR', 'Error inesperado en configuración', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'ip' => getClientIP(),
        'error' => $e->getMessage()
    ]);
    
    header('Location: config.php?error=' . urlencode('Error inesperado'));
    exit;
}
?>