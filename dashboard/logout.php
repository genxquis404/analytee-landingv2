<?php
// Bootstrap - Cargar todas las dependencias
require_once __DIR__ . '/bootstrap.php';

// Establecer headers de seguridad
setSecurityHeaders();

// Iniciar sesión segura
startSecureSession();

// Registrar logout si hay una sesión activa
if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    logSecurityEvent('LOGOUT', 'Cierre de sesión', [
        'username' => $_SESSION['username'] ?? 'unknown',
        'session_duration' => time() - ($_SESSION['login_time'] ?? time())
    ]);
}

// Destruir todos los datos de sesión
session_destroy();

// Eliminar cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirigir a login
header("Location: login.php");
exit;
?>