<?php
/**
 * Crear/Actualizar usuario admin desde .env
 * Ejecutar: https://analytee.com/dashboard/CREATE_ADMIN_USER.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== CREAR/ACTUALIZAR USUARIO ADMIN ===\n\n";

// Cargar bootstrap (incluye BD)
require_once __DIR__ . '/bootstrap.php';

try {
    global $pdo;
    
    if (!$pdo) {
        die("✗ No hay conexión a BD\n");
    }
    
    echo "✓ Conexión a BD exitosa\n\n";
    
    // Datos del admin desde .env
    $adminName = $_ENV['ADMIN_NAME'] ?? 'Admin';
    $adminEmail = $_ENV['ADMIN_EMAIL'] ?? 'contacto@analytee.com';
    $adminUser = $_ENV['ADMIN_USER'] ?? 'leox433';
    $adminHash = $_ENV['ADMIN_PASS_HASH'] ?? null;
    $adminPass = $_ENV['ADMIN_PASS'] ?? 'xX6056622d.@';
    
    echo "Datos del admin:\n";
    echo "  Name: $adminName\n";
    echo "  Email: $adminEmail\n";
    echo "  Username: $adminUser\n";
    echo "  Role: superadmin\n\n";
    
    // Si no hay hash, generarlo
    if (empty($adminHash)) {
        $adminHash = password_hash($adminPass, PASSWORD_BCRYPT, ['cost' => 12]);
        echo "⚠️  ADMIN_PASS_HASH no definido en .env\n";
        echo "    Generando nuevo: $adminHash\n\n";
    }
    
    // Verificar si el usuario ya existe
    echo "Buscando usuario existente...\n";
    $stmt = $pdo->prepare('SELECT id, email, name FROM users WHERE email = :email OR name = :name LIMIT 1');
    $stmt->execute([':email' => $adminEmail, ':name' => $adminUser]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        echo "  ✓ Usuario encontrado:\n";
        echo "    ID: " . $existing['id'] . "\n";
        echo "    Email: " . $existing['email'] . "\n";
        echo "    Name: " . $existing['name'] . "\n\n";
        
        // Actualizar
        echo "Actualizando usuario...\n";
        $stmt = $pdo->prepare('UPDATE users SET 
            name = :name, 
            email = :email, 
            password_hash = :hash, 
            role = :role, 
            status = :status 
            WHERE id = :id');
        
        $stmt->execute([
            ':id' => $existing['id'],
            ':name' => $adminName,
            ':email' => $adminEmail,
            ':hash' => $adminHash,
            ':role' => 'superadmin',
            ':status' => 'active'
        ]);
        
        echo "  ✓ Usuario actualizado correctamente\n\n";
        
    } else {
        echo "  ✗ Usuario no encontrado\n";
        echo "    Creando nuevo...\n\n";
        
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status) 
            VALUES (:name, :email, :hash, :role, :status)');
        
        $stmt->execute([
            ':name' => $adminName,
            ':email' => $adminEmail,
            ':hash' => $adminHash,
            ':role' => 'superadmin',
            ':status' => 'active'
        ]);
        
        echo "  ✓ Usuario creado correctamente\n";
        echo "    ID: " . $pdo->lastInsertId() . "\n\n";
    }
    
    // Verificación final
    echo "Verificando credenciales...\n";
    $stmt = $pdo->prepare('SELECT * FROM users WHERE (email = :email OR name = :name) AND status = :status LIMIT 1');
    $stmt->execute([
        ':email' => $adminEmail,
        ':name' => $adminUser,
        ':status' => 'active'
    ]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($adminPass, $user['password_hash'])) {
        echo "  ✓ Credenciales verificadas correctamente\n\n";
        
        echo "=== DATOS DE ACCESO ===\n";
        echo "URL: https://analytee.com/dashboard/login.php\n";
        echo "Usuario (Email): $adminEmail\n";
        echo "Usuario (Name): $adminUser\n";
        echo "Contraseña: ***\n\n";
        
        echo "✓ ¡LISTO! Ahora puedes acceder al dashboard\n";
        
    } else {
        echo "  ✗ Error en verificación de credenciales\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "   Archivo: " . $e->getFile() . "\n";
    echo "   Línea: " . $e->getLine() . "\n";
}

?>
