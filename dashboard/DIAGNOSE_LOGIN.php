<?php
/**
 * Diagnóstico de problema de login
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cargar .env
$envPath = dirname(__DIR__) . '/.env';
$lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    if (trim($line) === '' || str_starts_with(trim($line), '#')) continue;
    if (str_contains($line, '=')) {
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

echo "=== DIAGNÓSTICO DE LOGIN ===\n\n";

echo "1. Configuración de BD:\n";
echo "   Host: " . ($_ENV['DB_HOST'] ?? 'NOT SET') . "\n";
echo "   DB: " . ($_ENV['DB_NAME'] ?? 'NOT SET') . "\n";
echo "   User: " . ($_ENV['DB_USER'] ?? 'NOT SET') . "\n";
echo "   Pass: " . (isset($_ENV['DB_PASS']) ? '***' : 'NOT SET') . "\n\n";

// Intentar conexión
try {
    $dsn = 'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'] . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASS'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "✓ Conexión a BD exitosa\n\n";
    
    // Verificar tabla users
    $stmt = $pdo->query('DESCRIBE users');
    $columns = $stmt->fetchAll();
    echo "2. Tabla 'users' columnas:\n";
    foreach ($columns as $col) {
        echo "   - " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
    
    // Buscar usuario
    echo "\n3. Buscando usuario 'leox433'...\n";
    
    // Intentar por email
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => 'leox433']);
    $user = $stmt->fetch();
    
    if (!$user) {
        // Intentar por name
        $stmt = $pdo->prepare('SELECT * FROM users WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $stmt->execute([':name' => 'leox433']);
        $user = $stmt->fetch();
    }
    
    if (!$user) {
        // Intentar por email = contacto@analytee.com (ADMIN_EMAIL)
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $_ENV['ADMIN_EMAIL'] ?? '']);
        $user = $stmt->fetch();
    }
    
    if ($user) {
        echo "   ✓ Usuario encontrado:\n";
        echo "     ID: " . $user['id'] . "\n";
        echo "     Email: " . $user['email'] . "\n";
        echo "     Name: " . $user['name'] . "\n";
        echo "     Role: " . $user['role'] . "\n";
        echo "     Status: " . $user['status'] . "\n";
        echo "     Password hash: " . substr($user['password_hash'], 0, 30) . "...\n";
        echo "     Hash type: " . (str_starts_with($user['password_hash'], '$2') ? 'bcrypt ✓' : 'NOT BCRYPT ✗') . "\n";
        
        // Probar verificación de contraseña
        echo "\n4. Probando verificación de contraseña:\n";
        $testPassword = $_ENV['ADMIN_PASS'] ?? 'xX6056622d.@';
        echo "   Password a verificar: ***\n";
        echo "   Hash en BD: " . substr($user['password_hash'], 0, 30) . "...\n";
        
        if (password_verify($testPassword, $user['password_hash'])) {
            echo "   ✓ Contraseña CORRECTA\n";
        } else {
            echo "   ✗ Contraseña INCORRECTA\n";
            echo "\n   Probando hash directo del .env:\n";
            $testHash = $_ENV['ADMIN_PASS_HASH'] ?? '';
            if ($testHash === $user['password_hash']) {
                echo "   ✓ Hash coincide exactamente\n";
            } else {
                echo "   ✗ Hash NO coincide\n";
                echo "   Expected: " . $testHash . "\n";
                echo "   Actual: " . $user['password_hash'] . "\n";
            }
        }
        
    } else {
        echo "   ✗ Usuario NO encontrado\n";
        echo "\n   Usuarios en la BD:\n";
        $stmt = $pdo->query('SELECT id, name, email, role, status FROM users ORDER BY id');
        $all = $stmt->fetchAll();
        if (count($all) > 0) {
            foreach ($all as $u) {
                echo "     - " . $u['name'] . " (" . $u['email'] . ") [" . $u['role'] . "]\n";
            }
        } else {
            echo "     ✗ No hay usuarios en la tabla\n";
        }
    }
    
    // Verificar función getUserByEmail
    echo "\n5. Verificando función getUserByEmail:\n";
    
    $getByEmailCode = file_get_contents(__DIR__ . '/user_model.php');
    if (preg_match('/function getUserByEmail.*?\{.*?\}/s', $getByEmailCode, $matches)) {
        echo "   ✓ Función existe\n";
        // Buscar el SELECT
        if (strpos($getByEmailCode, 'WHERE email') !== false) {
            echo "   ✓ Busca por 'email'\n";
        }
    }
    
} catch (PDOException $e) {
    echo "✗ Error de conexión: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

?>
