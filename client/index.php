<?php
require_once __DIR__ . '/../dashboard/env-loader.php';
require_once __DIR__ . '/../dashboard/security.php';
require_once __DIR__ . '/../dashboard/db.php';
require_once __DIR__ . '/../dashboard/user_model.php';

setSecurityHeaders();
startSecureSession();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true || $_SESSION['user_role'] !== 'client') {
    header('Location: ../dashboard/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Cliente</title>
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
        }
        
        .header {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info {
            font-size: 14px;
            color: #64748b;
        }
        
        .btn {
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s;
        }
        
        .btn:hover {
            background: #1d4ed8;
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .welcome-card {
            background: white;
            border-radius: 8px;
            padding: 32px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .welcome-card h2 {
            font-size: 20px;
            margin-bottom: 16px;
            color: #2563eb;
        }
        
        .welcome-card p {
            color: #64748b;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Panel de Cliente</h1>
        <div class="header-right">
            <div class="user-info">
                Usuario: <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? $_SESSION['user_email']); ?></strong>
            </div>
            <a href="../dashboard/logout.php" class="btn">Cerrar Sesión</a>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Bienvenido al Panel de Cliente</h2>
            <p>Este es tu área de cliente. Aquí podrás acceder a tus servicios y datos.</p>
        </div>
    </div>
</body>
</html>
