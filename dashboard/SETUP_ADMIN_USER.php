<?php
/**
 * Setup del usuario admin desde .env
 * Crea o actualiza el usuario leox433 con las credenciales correctas
 * 
 * Usar: https://analytee.com/dashboard/SETUP_ADMIN_USER.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
<meta charset='utf-8'>
<title>Setup Admin User</title>
<style>
body { font-family: monospace; background: #f0f0f0; padding: 20px; }
.container { background: white; padding: 20px; border-radius: 5px; max-width: 800px; margin: 0 auto; }
.success { background: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 3px; margin: 10px 0; }
.error { background: #f8d7da; color: #721c24; padding: 10px; border: 1px solid #f5c6cb; border-radius: 3px; margin: 10px 0; }
.info { background: #d1ecf1; color: #0c5460; padding: 10px; border: 1px solid #bee5eb; border-radius: 3px; margin: 10px 0; }
h1 { color: #333; border-bottom: 2px solid #2563eb; padding-bottom: 10px; }
h2 { color: #555; margin-top: 20px; }
pre { background: #f5f5f5; padding: 10px; border-radius: 3px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
table td { padding: 8px; border: 1px solid #ddd; }
table th { padding: 8px; border: 1px solid #ddd; background: #f5f5f5; text-align: left; }
.code { background: #f5f5f5; padding: 5px 10px; border-radius: 3px; font-family: monospace; }
</style>
</head>
<body>
<div class='container'>
<h1>🔐 SETUP - Usuario Admin</h1>
";

try {
    // Bootstrap
    require_once __DIR__ . '/bootstrap.php';
    global $pdo;
    
    if (!$pdo) {
        throw new Exception("No hay conexión a BD");
    }
    
    echo "<div class='success'>✓ Conexión a BD exitosa</div>\n";
    
    // Datos desde .env
    $adminName = $_ENV['ADMIN_NAME'] ?? 'Admin';
    $adminEmail = $_ENV['ADMIN_EMAIL'] ?? 'contacto@analytee.com';
    $adminUser = $_ENV['ADMIN_USER'] ?? 'leox433';
    $adminPass = $_ENV['ADMIN_PASS'] ?? 'xX6056622d.@';
    $adminHash = $_ENV['ADMIN_PASS_HASH'] ?? null;
    
    // Si no hay hash, generarlo
    if (empty($adminHash)) {
        $adminHash = password_hash($adminPass, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    echo "<h2>📋 Datos a configurar</h2>\n";
    echo "<table>\n";
    echo "<tr><th>Campo</th><th>Valor</th></tr>\n";
    echo "<tr><td>Nombre</td><td>$adminName</td></tr>\n";
    echo "<tr><td>Email</td><td>$adminEmail</td></tr>\n";
    echo "<tr><td>Usuario</td><td>$adminUser</td></tr>\n";
    echo "<tr><td>Rol</td><td>superadmin</td></tr>\n";
    echo "<tr><td>Estado</td><td>active</td></tr>\n";
    echo "<tr><td>Hash</td><td><code style='font-size:10px;'>" . substr($adminHash, 0, 30) . "...</code></td></tr>\n";
    echo "</table>\n";
    
    // Verificar si existe
    echo "<h2>🔍 Buscando usuario existente</h2>\n";
    $stmt = $pdo->prepare('SELECT id, name, email, role, status FROM users WHERE email = :email OR name = :name LIMIT 1');
    $stmt->execute([':email' => $adminEmail, ':name' => $adminUser]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        echo "<div class='info'>Usuario encontrado:\n";
        echo "<table>\n";
        echo "<tr><th>Campo</th><th>Valor Actual</th></tr>\n";
        echo "<tr><td>ID</td><td>" . $existing['id'] . "</td></tr>\n";
        echo "<tr><td>Nombre</td><td>" . $existing['name'] . "</td></tr>\n";
        echo "<tr><td>Email</td><td>" . $existing['email'] . "</td></tr>\n";
        echo "<tr><td>Rol</td><td>" . $existing['role'] . "</td></tr>\n";
        echo "<tr><td>Estado</td><td>" . $existing['status'] . "</td></tr>\n";
        echo "</table>\n";
        echo "</div>\n";
        
        // Actualizar
        echo "<h2>🔄 Actualizando usuario</h2>\n";
        $stmt = $pdo->prepare('UPDATE users SET 
            name = :name, 
            email = :email, 
            password_hash = :hash, 
            role = :role, 
            status = :status 
            WHERE id = :id');
        
        $result = $stmt->execute([
            ':id' => $existing['id'],
            ':name' => $adminName,
            ':email' => $adminEmail,
            ':hash' => $adminHash,
            ':role' => 'superadmin',
            ':status' => 'active'
        ]);
        
        if ($result) {
            echo "<div class='success'>✓ Usuario actualizado correctamente</div>\n";
        } else {
            echo "<div class='error'>✗ Error al actualizar</div>\n";
            throw new Exception("Error al actualizar usuario");
        }
        
    } else {
        // Crear nuevo
        echo "<div class='info'>Usuario no encontrado. Creando nuevo...</div>\n";
        
        echo "<h2>➕ Creando usuario nuevo</h2>\n";
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status) 
            VALUES (:name, :email, :hash, :role, :status)');
        
        $result = $stmt->execute([
            ':name' => $adminName,
            ':email' => $adminEmail,
            ':hash' => $adminHash,
            ':role' => 'superadmin',
            ':status' => 'active'
        ]);
        
        if ($result) {
            $newId = $pdo->lastInsertId();
            echo "<div class='success'>✓ Usuario creado correctamente (ID: $newId)</div>\n";
        } else {
            echo "<div class='error'>✗ Error al crear usuario</div>\n";
            throw new Exception("Error al crear usuario");
        }
    }
    
    // Verificación final
    echo "<h2>✅ Verificación de credenciales</h2>\n";
    $stmt = $pdo->prepare('SELECT * FROM users WHERE (email = :email OR name = :name) AND status = :status LIMIT 1');
    $stmt->execute([
        ':email' => $adminEmail,
        ':name' => $adminUser,
        ':status' => 'active'
    ]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo "<div class='error'>✗ Usuario no encontrado tras setup</div>\n";
        throw new Exception("Usuario no encontrado");
    }
    
    echo "<div class='info'>Usuario encontrado:\n";
    echo "<table>\n";
    echo "<tr><th>Campo</th><th>Valor</th></tr>\n";
    echo "<tr><td>ID</td><td>" . $user['id'] . "</td></tr>\n";
    echo "<tr><td>Nombre</td><td>" . $user['name'] . "</td></tr>\n";
    echo "<tr><td>Email</td><td>" . $user['email'] . "</td></tr>\n";
    echo "<tr><td>Rol</td><td>" . $user['role'] . "</td></tr>\n";
    echo "<tr><td>Estado</td><td>" . $user['status'] . "</td></tr>\n";
    echo "</table>\n";
    echo "</div>\n";
    
    // Verificar hash
    if (password_verify($adminPass, $user['password_hash'])) {
        echo "<div class='success'>✓ Contraseña verificada correctamente con bcrypt</div>\n";
    } else {
        echo "<div class='error'>✗ Error en verificación de contraseña</div>\n";
        throw new Exception("Error en verificación de contraseña");
    }
    
    // Resumen
    echo "<h2>📊 Resumen - LISTO PARA USAR</h2>\n";
    echo "<div class='success'>\n";
    echo "<strong>✓ Setup completado exitosamente</strong><br><br>\n";
    echo "Datos de acceso al dashboard:<br>\n";
    echo "<table>\n";
    echo "<tr><td><strong>URL</strong></td><td>https://analytee.com/dashboard/login.php</td></tr>\n";
    echo "<tr><td><strong>Usuario (Email)</strong></td><td>$adminEmail</td></tr>\n";
    echo "<tr><td><strong>Usuario (Name)</strong></td><td>$adminUser</td></tr>\n";
    echo "<tr><td><strong>Contraseña</strong></td><td>***</td></tr>\n";
    echo "</table>\n";
    echo "</div>\n";
    
    // SQL Info
    echo "<h2>💾 Información para referencia</h2>\n";
    echo "<p>Si necesitas ejecutar esto vía SQL directly:</p>\n";
    echo "<pre>-- Verificar estructura\nDESCRIBE users;\n\n-- SQL usado:\n" . 
         "UPDATE users SET \n" .
         "  name = '$adminName',\n" .
         "  email = '$adminEmail',\n" .
         "  password_hash = '$adminHash',\n" .
         "  role = 'superadmin',\n" .
         "  status = 'active'\n" .
         "WHERE email = '$adminEmail' OR name = '$adminUser';\n\n" .
         "-- O INSERT si no existe:\n" .
         "INSERT INTO users (name, email, password_hash, role, status)\n" .
         "VALUES ('$adminName', '$adminEmail', '$adminHash', 'superadmin', 'active');</pre>\n";
    
} catch (Exception $e) {
    echo "<div class='error'>\n";
    echo "<strong>✗ Error:</strong> " . htmlspecialchars($e->getMessage()) . "\n";
    echo "<br><br>\n";
    echo "<strong>Archivo:</strong> " . htmlspecialchars($e->getFile()) . "\n";
    echo "<br><strong>Línea:</strong> " . $e->getLine() . "\n";
    echo "</div>\n";
    
    echo "<h2>🔧 Solución manual</h2>\n";
    echo "<p>Si este script falla, ejecuta directamente en phpMyAdmin:</p>\n";
    echo "<pre>UPDATE users SET \n" .
         "  password_hash = '\$2y\$12\$NiVN3rK0YIyUm3I68cWPFehq3lpnDQ62J0YfeXDoGSrXJJQQGNzdO',\n" .
         "  role = 'superadmin',\n" .
         "  status = 'active'\n" .
         "WHERE email = 'contacto@analytee.com' OR name = 'leox433';</pre>\n";
}

echo "
</div>
</body>
</html>
";
?>
