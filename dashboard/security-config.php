<?php
/**
 * Configuración centralizada de seguridad
 * Define todas las constantes y parámetros de seguridad
 */

// Cargar variables de entorno
require_once __DIR__ . '/env-loader.php';

// Configuración de sesión
define('SESSION_LIFETIME', (int)($_ENV['SESSION_LIFETIME'] ?? 3600));
define('SESSION_COOKIE_SECURE', filter_var($_ENV['SESSION_COOKIE_SECURE'] ?? true, FILTER_VALIDATE_BOOLEAN));
define('SESSION_COOKIE_HTTPONLY', filter_var($_ENV['SESSION_COOKIE_HTTPONLY'] ?? true, FILTER_VALIDATE_BOOLEAN));
define('SESSION_COOKIE_SAMESITE', $_ENV['SESSION_COOKIE_SAMESITE'] ?? 'Strict');

// Configuración de fuerza bruta
define('MAX_LOGIN_ATTEMPTS', (int)($_ENV['MAX_LOGIN_ATTEMPTS'] ?? 5));
define('LOGIN_LOCKOUT_TIME', (int)($_ENV['LOGIN_LOCKOUT_TIME'] ?? 900)); // 15 minutos

// Configuración de CSRF
define('CSRF_TOKEN_LIFETIME', (int)($_ENV['CSRF_TOKEN_LIFETIME'] ?? 3600)); // 1 hora

// Configuración de contraseñas
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_MAX_LENGTH', 128);
define('BCRYPT_COST', 12);

// Configuración de logs
define('SECURITY_LOG_ENABLED', filter_var($_ENV['SECURITY_LOG_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN));
define('SECURITY_LOG_PATH', __DIR__ . '/' . ($_ENV['SECURITY_LOG_PATH'] ?? 'security.log'));

// Configuración de la aplicación
define('APP_NAME', $_ENV['APP_NAME'] ?? 'AdminPanel');
define('APP_URL', $_ENV['APP_URL'] ?? 'https://localhost/dashboard/');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'production');

// Configuración de headers de seguridad
define('SECURITY_HEADERS_ENABLED', true);
define('CSP_ENABLED', true);
define('HSTS_ENABLED', true);

// Configuración de validación de entradas
define('USERNAME_MAX_LENGTH', 255);
define('USERNAME_PATTERN', '/^[a-zA-Z0-9_@.\-]+$/');
define('GENERAL_INPUT_MAX_LENGTH', 255);

// Configuración de IP y geolocalización
define('IP_VALIDATION_ENABLED', true);
define('GEOLOCATION_CHECK_ENABLED', false); // Desactivado por defecto

// Configuración de tiempo de sesión
define('SESSION_INACTIVITY_TIMEOUT', SESSION_LIFETIME);
define('SESSION_ABSOLUTE_TIMEOUT', SESSION_LIFETIME * 2); // Tiempo máximo absoluto

// Configuración de encriptación
define('ENCRYPTION_KEY', $_ENV['ENCRYPTION_KEY'] ?? null);
define('ENCRYPTION_CIPHER', 'aes-256-gcm');

// Configuración de backup y recuperación
define('BACKUP_ENABLED', false);
define('BACKUP_PATH', __DIR__ . '/backups/');

// Configuración de notificaciones de seguridad
define('SECURITY_NOTIFICATIONS_ENABLED', false);
define('ADMIN_EMAIL', $_ENV['ADMIN_EMAIL'] ?? null);

// Configuración de API (si aplica)
define('API_RATE_LIMIT_ENABLED', true);
define('API_RATE_LIMIT_REQUESTS', 100);
define('API_RATE_LIMIT_WINDOW', 3600); // 1 hora

// Configuración de auditoría
define('AUDIT_LOG_ENABLED', true);
define('AUDIT_LOG_PATH', __DIR__ . '/audit.log');
define('AUDIT_RETENTION_DAYS', 90);

// Configuración de monitoreo
define('MONITORING_ENABLED', false);
define('ALERT_THRESHOLD_FAILED_LOGINS', 10);
define('ALERT_THRESHOLD_SUSPICIOUS_ACTIVITY', 5);

// Configuración de desarrollo vs producción
if (APP_ENV === 'development') {
    // En desarrollo, permitimos más flexibilidad
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    define('DEBUG_MODE', true);
} else {
    // En producción, máxima seguridad
    error_reporting(0);
    ini_set('display_errors', 0);
    define('DEBUG_MODE', false);
}

// Validar configuración crítica
// ENCRYPTION_KEY es opcional, solo se usa si se implementa encriptación
if (empty(ENCRYPTION_KEY)) {
    error_log("Advertencia: ENCRYPTION_KEY no está configurada. Se recomienda configurarla en producción.");
}

if (!is_writable(dirname(SECURITY_LOG_PATH)) && SECURITY_LOG_ENABLED) {
    error_log("Advertencia: El directorio de logs de seguridad no es escribible: " . dirname(SECURITY_LOG_PATH));
}