<?php
// Bootstrap - Cargar todas las dependencias
require_once __DIR__ . '/bootstrap.php';

// Establecer headers de seguridad
setSecurityHeaders();

// Iniciar sesión segura
startSecureSession();

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: index.php');
    exit;
}

// Procesar formulario de login
if (isPostRequest()) {
    try {
        // Verificar token CSRF
        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!verifyCSRFToken($csrfToken)) {
            throw new Exception('Solicitud inválida. Por favor, recargue la página e intente nuevamente.');
        }
        
        // Sanitizar entrada cruda
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        // Validación básica
        if (empty($username) || empty($password)) {
            throw new Exception('Todos los campos son obligatorios');
        }
        // Protección contra fuerza bruta
        $attemptCheck = checkLoginAttempts($username);
        if (!$attemptCheck['allowed']) {
            $remainingMinutes = ceil($attemptCheck['remaining_time'] / 60);
            throw new Exception("Demasiados intentos fallidos. Cuenta bloqueada por {$remainingMinutes} minutos.");
        }
        // Determinar si es email o username
        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            // Es email
            $user = getUserByEmail($username);
        } else {
            // Es username
            $username = sanitizeInput($username, 'username');
            $user = getUserByName($username);
        }
        // Verificar contraseña
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['logged'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['login_time'] = time();
            $_SESSION['ip_address'] = getClientIP();
            updateLastLogin($user['id']);
            resetLoginAttempts($username);
            logSecurityEvent('LOGIN_SUCCESS', 'Login exitoso', [
                'user' => $user['email'],
                'role' => $user['role']
            ]);
            header('Location: index.php');
            exit;
        }
        // Fallo de credenciales
        recordFailedLogin($username);
        logSecurityEvent('LOGIN_FAILED', 'Intento de login fallido', [
            'username' => $username,
            'attempts' => ($attemptCheck['attempts'] + 1)
        ]);
        $error = 'Credenciales incorrectas';
        
    } catch (Exception $e) {
        $error = $e->getMessage();
        
        // Registrar error de seguridad
        logSecurityEvent('LOGIN_ERROR', $error, [
            'username' => $username ?? 'unknown'
        ]);
    }
}

// Generar token CSRF para el formulario
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
        }
        
        .container {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 32px;
            border: 1px solid #e2e8f0;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 32px;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background: #2563eb;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin-bottom: 16px;
        }
        
        h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .subtitle {
            color: #64748b;
            text-align: center;
            margin-bottom: 32px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .btn {
            width: 100%;
            padding: 12px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .btn:hover {
            background: #1d4ed8;
        }
        
        .error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="logo">
                <div class="logo-icon">⚠</div>
                <h1>Dashboard</h1>
                <p class="subtitle">Acceso al panel de administración</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                
                <div class="form-group">
                    <label for="username">Usuario o Email</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        required
                        autocomplete="username"
                        autofocus
                        maxlength="255"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        minlength="8"
                        title="La contraseña debe tener al menos 8 caracteres"
                    >
                </div>
                
                <button type="submit" class="btn">Iniciar Sesión</button>
            </form>
            
            <div class="footer">
                Área restringida - Solo personal autorizado
            </div>
        </div>
    </div>
</body>
</html>