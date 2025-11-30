<?php
/**
 * Sistema de seguridad mejorado para el dashboard
 * Implementa protección contra vulnerabilidades críticas
 *
 * Funcionalidades:
 * - Hashing de contraseñas con bcrypt
 * - Protección contra fuerza bruta
 * - Tokens CSRF
 * - Validación y sanitización de entradas
 * - Configuración segura de sesiones
 */

// Cargar configuración de seguridad
require_once __DIR__ . '/security-config.php';

// Iniciar sesión segura
function startSecureSession() {
    // Configurar parámetros seguros de sesión
    ini_set('session.cookie_httponly', SESSION_COOKIE_HTTPONLY ? 1 : 0);
    ini_set('session.cookie_secure', SESSION_COOKIE_SECURE ? 1 : 0);
    ini_set('session.cookie_samesite', SESSION_COOKIE_SAMESITE);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
    
    // Iniciar sesión
    session_start();
    
    // Regenerar ID de sesión para prevenir fixation
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}

/**
 * Generar hash de contraseña con bcrypt
 * @param string $password Contraseña en texto plano
 * @return string Hash de la contraseña
 */
function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
}

/**
 * Verificar contraseña contra su hash
 * @param string $password Contraseña en texto plano
 * @param string $hash Hash almacenado
 * @return bool True si la contraseña es correcta
 */
function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

/**
 * Generar token CSRF
 * @return string Token CSRF generado
 */
function generateCSRFToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 * @param string $token Token a verificar
 * @param int|null $maxAge Tiempo máximo de validez en segundos
 * @return bool True si el token es válido
 */
function verifyCSRFToken(string $token, ?int $maxAge = null): bool {
    $maxAge = $maxAge ?? CSRF_TOKEN_LIFETIME;
    if (!isset($_SESSION['csrf_token']) || !isset($_SESSION['csrf_token_time'])) {
        return false;
    }
    
    // Verificar que el token coincida
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    
    // Verificar que el token no haya expirado
    if (time() - $_SESSION['csrf_token_time'] > $maxAge) {
        unset($_SESSION['csrf_token']);
        unset($_SESSION['csrf_token_time']);
        return false;
    }
    
    return true;
}

/**
 * Validar y sanitizar entrada de texto
 * @param string $input Entrada a validar
 * @param string $type Tipo de validación (username, password, general)
 * @return string Entrada sanitizada
 */
function sanitizeInput(string $input, string $type = 'general'): string {
    $input = trim($input);
    
    switch ($type) {
        case 'username':
            // Validar con patrón regex
            if (!preg_match(USERNAME_PATTERN, $input)) {
                throw new InvalidArgumentException('El usuario solo puede contener letras, números y guiones bajos');
            }
            // Limitar longitud
            $input = substr($input, 0, USERNAME_MAX_LENGTH);
            break;
            
        case 'password':
            // No sanitizar contraseñas, solo verificar longitud
            if (strlen($input) < PASSWORD_MIN_LENGTH) {
                throw new InvalidArgumentException('La contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres');
            }
            if (strlen($input) > PASSWORD_MAX_LENGTH) {
                throw new InvalidArgumentException('La contraseña no puede exceder ' . PASSWORD_MAX_LENGTH . ' caracteres');
            }
            return $input;
            
        case 'general':
        default:
            // Escapar caracteres HTML
            $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
            // Limitar longitud
            $input = substr($input, 0, GENERAL_INPUT_MAX_LENGTH);
            break;
    }
    
    return $input;
}

/**
 * Verificar intentos de login (protección contra fuerza bruta)
 * @param string $username Nombre de usuario
 * @param int|null $maxAttempts Máximo de intentos permitidos
 * @param int|null $lockoutTime Tiempo de bloqueo en segundos
 * @return array ['allowed' => bool, 'attempts' => int, 'remaining_time' => int]
 */
function checkLoginAttempts(string $username, ?int $maxAttempts = null, ?int $lockoutTime = null): array {
    $maxAttempts = $maxAttempts ?? MAX_LOGIN_ATTEMPTS;
    $lockoutTime = $lockoutTime ?? LOGIN_LOCKOUT_TIME;
    $attemptsKey = 'login_attempts_' . md5($username);
    $lockoutKey = 'login_lockout_' . md5($username);
    
    // Verificar si está bloqueado
    if (isset($_SESSION[$lockoutKey]) && time() < $_SESSION[$lockoutKey]) {
        $remainingTime = $_SESSION[$lockoutKey] - time();
        return [
            'allowed' => false,
            'attempts' => $_SESSION[$attemptsKey] ?? 0,
            'remaining_time' => $remainingTime
        ];
    }
    
    // Si el tiempo de bloqueo ha pasado, resetear contador
    if (isset($_SESSION[$lockoutKey]) && time() >= $_SESSION[$lockoutKey]) {
        unset($_SESSION[$attemptsKey]);
        unset($_SESSION[$lockoutKey]);
    }
    
    $attempts = $_SESSION[$attemptsKey] ?? 0;
    
    return [
        'allowed' => $attempts < $maxAttempts,
        'attempts' => $attempts,
        'remaining_time' => 0
    ];
}

/**
 * Registrar intento de login fallido
 * @param string $username Nombre de usuario
 * @param int|null $maxAttempts Máximo de intentos permitidos
 * @param int|null $lockoutTime Tiempo de bloqueo en segundos
 */
function recordFailedLogin(string $username, ?int $maxAttempts = null, ?int $lockoutTime = null): void {
    $maxAttempts = $maxAttempts ?? MAX_LOGIN_ATTEMPTS;
    $lockoutTime = $lockoutTime ?? LOGIN_LOCKOUT_TIME;
    $attemptsKey = 'login_attempts_' . md5($username);
    $lockoutKey = 'login_lockout_' . md5($username);
    
    // Incrementar contador de intentos
    $_SESSION[$attemptsKey] = ($_SESSION[$attemptsKey] ?? 0) + 1;
    
    // Si se alcanza el máximo de intentos, bloquear
    if ($_SESSION[$attemptsKey] >= $maxAttempts) {
        $_SESSION[$lockoutKey] = time() + $lockoutTime;
    }
}

/**
 * Resetear contador de intentos de login (llamar al login exitoso)
 * @param string $username Nombre de usuario
 */
function resetLoginAttempts(string $username): void {
    $attemptsKey = 'login_attempts_' . md5($username);
    $lockoutKey = 'login_lockout_' . md5($username);
    
    unset($_SESSION[$attemptsKey]);
    unset($_SESSION[$lockoutKey]);
}

/**
 * Generar header de seguridad
 * @return void
 */
function setSecurityHeaders(): void {
    if (!SECURITY_HEADERS_ENABLED) {
        return;
    }
    
    // Prevenir clickjacking
    header('X-Frame-Options: DENY');
    
    // Prevenir MIME type sniffing
    header('X-Content-Type-Options: nosniff');
    
    // Habilitar XSS Protection
    header('X-XSS-Protection: 1; mode=block');
    
    // Política de seguridad de contenido
    if (CSP_ENABLED) {
        $csp = "default-src 'self'; ";
        $csp .= "script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com https://cdnjs.cloudflare.com https://cdn.plot.ly; ";
        $csp .= "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; ";
        $csp .= "font-src 'self' https://fonts.gstatic.com; ";
        $csp .= "img-src 'self' data: https:; ";
        $csp .= "connect-src 'self'; ";
        $csp .= "frame-ancestors 'none'; ";
        $csp .= "base-uri 'self'; ";
        $csp .= "form-action 'self';";
        header("Content-Security-Policy: " . $csp);
    }
    
    // Strict Transport Security
    if (HSTS_ENABLED && (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
    }
    
    // Referrer Policy
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // Permissions Policy
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

/**
 * Verificar si la solicitud es por POST
 * @return bool
 */
function isPostRequest(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Obtener dirección IP del cliente
 * @return string
 */
function getClientIP(): string {
    $ipKeys = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (!empty($_SERVER[$key])) {
            $ips = explode(',', $_SERVER[$key]);
            $ip = trim($ips[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Registrar evento de seguridad en log
 * @param string $event Tipo de evento
 * @param string $message Mensaje descriptivo
 * @param array $context Información adicional
 * @return void
 */
function logSecurityEvent(string $event, string $message, array $context = []): void {
    if (!SECURITY_LOG_ENABLED) {
        return;
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $ip = getClientIP();
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    $logEntry = sprintf(
        "[%s] %s - %s - IP: %s - UA: %s - Context: %s\n",
        $timestamp,
        $event,
        $message,
        $ip,
        $userAgent,
        json_encode($context)
    );
    
    error_log($logEntry, 3, SECURITY_LOG_PATH);
}