<?php
/**
 * VALIDATE_DEPLOYMENT.php
 * Script para validar que el despliegue en Plesk fue exitoso
 * 
 * Uso: Coloca en la raíz del proyecto y accede a:
 * https://analytee.com/VALIDATE_DEPLOYMENT.php
 * 
 * ELIMINA este archivo después de validar!
 */

define('SUCCESS', '<span style="color: #22C55E; font-weight: bold;">✓ OK</span>');
define('ERROR', '<span style="color: #EF4444; font-weight: bold;">✗ ERROR</span>');
define('WARNING', '<span style="color: #FACC15; font-weight: bold;">⚠ WARNING</span>');

$checks = [];
$status = 'success';

// ============================================================================
// 1. PHP & Servidor
// ============================================================================
$checks['PHP Version'] = [
    'status' => version_compare(PHP_VERSION, '8.0.0', '>=') ? SUCCESS : ERROR,
    'value' => PHP_VERSION
];
if (!version_compare(PHP_VERSION, '8.0.0', '>=')) $status = 'error';

$checks['Max Upload Size'] = [
    'status' => SUCCESS,
    'value' => ini_get('upload_max_filesize')
];

$checks['Memory Limit'] = [
    'status' => SUCCESS,
    'value' => ini_get('memory_limit')
];

$checks['Max Execution Time'] = [
    'status' => SUCCESS,
    'value' => ini_get('max_execution_time') . 's'
];

// ============================================================================
// 2. Extensiones PHP
// ============================================================================
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'curl'];
foreach ($required_extensions as $ext) {
    $checks["Extension: $ext"] = [
        'status' => extension_loaded($ext) ? SUCCESS : ERROR,
        'value' => extension_loaded($ext) ? 'Cargada' : 'Faltante'
    ];
    if (!extension_loaded($ext)) $status = 'error';
}

// ============================================================================
// 3. Archivos y Directorios
// ============================================================================
$base_dir = __DIR__;

$required_files = [
    '.env' => 'dashboard/.env',
    'bootstrap.php' => 'dashboard/bootstrap.php',
    'db.php' => 'dashboard/db.php',
    'index.html' => 'index.html',
    'blog/index.php' => 'blog/index.php',
];

foreach ($required_files as $name => $path) {
    $full_path = "$base_dir/$path";
    $exists = file_exists($full_path);
    $checks["Archivo: $name"] = [
        'status' => $exists ? SUCCESS : ERROR,
        'value' => $exists ? 'Presente' : 'Faltante'
    ];
    if (!$exists) $status = 'error';
}

// ============================================================================
// 4. Directorios Escribibles
// ============================================================================
$writable_dirs = [
    'dashboard/logs' => 'dashboard/logs',
    'dashboard/uploads' => 'dashboard/uploads',
];

foreach ($writable_dirs as $name => $path) {
    $full_path = "$base_dir/$path";
    if (!is_dir($full_path)) {
        $checks["Directorio: $name"] = [
            'status' => ERROR,
            'value' => 'No existe'
        ];
        $status = 'error';
    } else {
        $is_writable = is_writable($full_path);
        $checks["Directorio: $name"] = [
            'status' => $is_writable ? SUCCESS : ERROR,
            'value' => $is_writable ? 'Escribible' : 'No escribible'
        ];
        if (!$is_writable) $status = 'error';
    }
}

// ============================================================================
// 5. Base de Datos
// ============================================================================
$db_ok = false;
try {
    $env_file = "$base_dir/dashboard/.env";
    if (file_exists($env_file)) {
        $env = parse_ini_file($env_file);
        
        if (isset($env['DB_HOST'], $env['DB_NAME'], $env['DB_USER'], $env['DB_PASS'])) {
            $pdo = new PDO(
                "mysql:host={$env['DB_HOST']};dbname={$env['DB_NAME']}",
                $env['DB_USER'],
                $env['DB_PASS'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            
            $checks['Conexión BD'] = [
                'status' => SUCCESS,
                'value' => "{$env['DB_HOST']} / {$env['DB_NAME']}"
            ];
            $db_ok = true;
            
            // Verificar tablas
            $tables = [];
            $stmt = $pdo->query("SHOW TABLES");
            while ($row = $stmt->fetch()) {
                $tables[] = array_values($row)[0];
            }
            
            $required_tables = ['users', 'posts', 'faqs', 'categories', 'tags'];
            foreach ($required_tables as $table) {
                if (in_array($table, $tables)) {
                    $checks["Tabla BD: $table"] = [
                        'status' => SUCCESS,
                        'value' => 'Existe'
                    ];
                } else {
                    $checks["Tabla BD: $table"] = [
                        'status' => ERROR,
                        'value' => 'No existe'
                    ];
                    $status = 'error';
                }
            }
            
            // Verificar usuario admin
            try {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
                $stmt->execute();
                $admin_count = $stmt->fetchColumn();
                
                $checks['Usuario Admin'] = [
                    'status' => $admin_count > 0 ? SUCCESS : WARNING,
                    'value' => $admin_count > 0 ? "Existe ($admin_count)" : 'No existe'
                ];
                if ($admin_count === 0) $status = 'warning';
            } catch (Exception $e) {
                $checks['Usuario Admin'] = [
                    'status' => ERROR,
                    'value' => 'Error al verificar'
                ];
            }
            
        } else {
            $checks['Configuración .env'] = [
                'status' => ERROR,
                'value' => 'Variables incompletas'
            ];
            $status = 'error';
        }
    } else {
        $checks['Archivo .env'] = [
            'status' => ERROR,
            'value' => 'No existe'
        ];
        $status = 'error';
    }
} catch (Exception $e) {
    $checks['Conexión BD'] = [
        'status' => ERROR,
        'value' => $e->getMessage()
    ];
    $status = 'error';
}

// ============================================================================
// 6. Seguridad
// ============================================================================
$checks['HTTPS'] = [
    'status' => !empty($_SERVER['HTTPS']) ? SUCCESS : WARNING,
    'value' => !empty($_SERVER['HTTPS']) ? 'Activo' : 'No detectado'
];
if (empty($_SERVER['HTTPS'])) $status = 'warning';

$checks['FILE_GET_CONTENTS URLs'] = [
    'status' => ini_get('allow_url_fopen') ? WARNING : SUCCESS,
    'value' => ini_get('allow_url_fopen') ? 'Habilitado (revisar seguridad)' : 'Deshabilitado'
];

// ============================================================================
// SALIDA HTML
// ============================================================================
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación de Despliegue - Analytee</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0F172A 0%, #020617 100%);
            color: #E2E8F0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #0B1220;
            border: 1px solid #1E293B;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.75);
        }
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #1E293B;
        }
        .header h1 {
            font-size: 28px;
            margin: 0;
            color: #2563EB;
        }
        .status-badge {
            margin-left: auto;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
        }
        .status-badge.success {
            background: #22C55E;
            color: white;
        }
        .status-badge.warning {
            background: #FACC15;
            color: black;
        }
        .status-badge.error {
            background: #EF4444;
            color: white;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #38BDF8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #1E293B;
        }
        .check-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #1E293B;
        }
        .check-row:last-child {
            border-bottom: none;
        }
        .check-label {
            color: #94A3B8;
            font-size: 14px;
            flex: 1;
        }
        .check-status {
            flex: 0 0 120px;
            text-align: right;
        }
        .check-value {
            color: #94A3B8;
            font-size: 12px;
            margin-left: 20px;
            text-align: right;
            width: 200px;
            word-wrap: break-word;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #1E293B;
        }
        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        .btn-success {
            background: #2563EB;
            color: white;
        }
        .btn-success:hover {
            background: #1D4ED8;
        }
        .btn-danger {
            background: #EF4444;
            color: white;
        }
        .btn-danger:hover {
            background: #DC2626;
        }
        .warning-box {
            background: #78350F;
            border-left: 4px solid #FACC15;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #FEF08A;
        }
        .error-box {
            background: #7F1D1D;
            border-left: 4px solid #EF4444;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #FCA5A5;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🚀 Validación de Despliegue</h1>
        <div class="status-badge <?php echo $status; ?>">
            <?php 
            echo match($status) {
                'success' => '✓ TODO OK',
                'warning' => '⚠ REVISAR',
                'error' => '✗ ERRORES',
            };
            ?>
        </div>
    </div>

    <?php if ($status === 'error'): ?>
        <div class="error-box">
            <strong>Hay errores que necesitan ser corregidos antes de usar en producción.</strong>
            Ver sección de problemas más abajo para soluciones.
        </div>
    <?php endif; ?>

    <?php if ($status === 'warning'): ?>
        <div class="warning-box">
            <strong>Hay advertencias.</strong> El sitio probablemente funciona, pero revisa los puntos amarillos.
        </div>
    <?php endif; ?>

    <!-- PHP & Servidor -->
    <div class="section">
        <div class="section-title">📊 PHP & Servidor</div>
        <?php foreach (array_slice($checks, 0, 4) as $label => $check): ?>
            <div class="check-row">
                <span class="check-label"><?php echo $label; ?></span>
                <span class="check-status"><?php echo $check['status']; ?></span>
                <span class="check-value"><?php echo $check['value']; ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Extensiones -->
    <div class="section">
        <div class="section-title">🔧 Extensiones PHP</div>
        <?php 
        $ext_keys = array_slice(array_keys($checks), 4, 5);
        foreach ($ext_keys as $key):
            $check = $checks[$key];
        ?>
            <div class="check-row">
                <span class="check-label"><?php echo $key; ?></span>
                <span class="check-status"><?php echo $check['status']; ?></span>
                <span class="check-value"><?php echo $check['value']; ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Archivos -->
    <div class="section">
        <div class="section-title">📁 Archivos & Directorios</div>
        <?php 
        $file_start = 9;
        $file_count = count($required_files) + count($writable_dirs);
        $file_keys = array_slice(array_keys($checks), $file_start, $file_count);
        foreach ($file_keys as $key):
            $check = $checks[$key];
        ?>
            <div class="check-row">
                <span class="check-label"><?php echo $key; ?></span>
                <span class="check-status"><?php echo $check['status']; ?></span>
                <span class="check-value"><?php echo $check['value']; ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Base de Datos -->
    <div class="section">
        <div class="section-title">🗄️ Base de Datos</div>
        <?php 
        $db_start = $file_start + $file_count;
        $remaining = array_slice($checks, $db_start);
        foreach ($remaining as $label => $check): ?>
            <div class="check-row">
                <span class="check-label"><?php echo $label; ?></span>
                <span class="check-status"><?php echo $check['status']; ?></span>
                <span class="check-value"><?php echo $check['value']; ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Acciones -->
    <div class="action-buttons">
        <button class="btn btn-success" onclick="location.href='/'">
            ← Ir a inicio
        </button>
        <button class="btn btn-success" onclick="location.href='/dashboard/'">
            → Ir a Dashboard
        </button>
        <button class="btn btn-danger" onclick="if(confirm('¿Eliminar este archivo?')) { fetch('VALIDATE_DEPLOYMENT.php?delete=1').then(() => alert('Eliminado')); }">
            🗑️ Eliminar este archivo
        </button>
    </div>
</div>
</body>
</html>

<?php
// Eliminar este archivo si se solicita
if (!empty($_GET['delete']) && $_GET['delete'] === '1') {
    if (unlink(__FILE__)) {
        echo "Archivo eliminado correctamente.";
        exit;
    }
}
