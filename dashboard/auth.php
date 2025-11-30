<?php
// Bootstrap - Cargar todas las dependencias
require_once __DIR__ . '/bootstrap.php';

// Establecer headers de seguridad
setSecurityHeaders();

// Iniciar sesión segura
startSecureSession();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true || !isset($_SESSION['user_id'])) {
    logSecurityEvent('UNAUTHORIZED_ACCESS', 'Intento de acceso sin autenticación', [
        'requested_page' => $_SERVER['REQUEST_URI'] ?? 'unknown',
        'ip' => getClientIP()
    ]);
    
    header('Location: login.php');
    exit;
}

$user = getUserById($_SESSION['user_id']);
if (!$user || $user['status'] !== 'active') {
    session_destroy();
    logSecurityEvent('USER_INACTIVE', 'Usuario inactivo o no encontrado', [
        'user_id' => $_SESSION['user_id'] ?? 'unknown'
    ]);
    header('Location: login.php?error=unauthorized');
    exit;
}

// Verificar tiempo de sesión (expiración por inactividad)
$maxInactiveTime = 3600; // 1 hora
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $maxInactiveTime) {
    // Destruir sesión por expiración
    session_destroy();
    
    // Registrar expiración de sesión
    logSecurityEvent('SESSION_EXPIRED', 'Sesión expirada por inactividad', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'session_duration' => time() - ($_SESSION['login_time'] ?? time())
    ]);
    
    // Redirigir a login con mensaje
    header('Location: login.php?error=session_expired');
    exit;
}

// Verificar dirección IP (previene secuestro de sesión)
if (isset($_SESSION['ip_address']) && $_SESSION['ip_address'] !== getClientIP()) {
    // Destruir sesión por cambio de IP
    session_destroy();
    
    // Registrar cambio de IP sospechoso
    logSecurityEvent('IP_CHANGE', 'Cambio de IP detectado durante sesión activa', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'original_ip' => $_SESSION['ip_address'] ?? 'unknown',
        'current_ip' => getClientIP()
    ]);
    
    // Redirigir a login con mensaje
    header('Location: login.php?error=security_violation');
    exit;
}

// Actualizar tiempo de última actividad
$_SESSION['login_time'] = time();
?>