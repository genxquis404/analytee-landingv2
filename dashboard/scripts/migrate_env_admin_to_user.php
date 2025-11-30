<?php
require_once __DIR__ . '/../env.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../user_model.php';

loadEnv(__DIR__ . '/../../.env');

try {
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM users WHERE role = :role');
    $stmt->execute([':role' => 'superadmin']);
    $result = $stmt->fetch();
    
    if ($result['count'] > 0) {
        exit("Superadmin already exists. No migration needed.\n");
    }
    
    $email = $_ENV['ADMIN_EMAIL'] ?? $_ENV['ADMIN_USER'] ?? null;
    $name = $_ENV['ADMIN_NAME'] ?? 'Admin';
    $password = null;
    
    if (!$email) {
        exit("Error: ADMIN_EMAIL or ADMIN_USER not found in .env\n");
    }
    
    if (!empty($_ENV['ADMIN_PASS_HASH'])) {
        $password = $_ENV['ADMIN_PASS_HASH'];
    } elseif (!empty($_ENV['ADMIN_PASS'])) {
        $password = password_hash($_ENV['ADMIN_PASS'], PASSWORD_BCRYPT);
    } else {
        exit("Error: ADMIN_PASS_HASH or ADMIN_PASS not found in .env\n");
    }
    
    $userId = createUser([
        'name' => $name,
        'email' => $email,
        'password_hash' => $password,
        'role' => 'superadmin',
        'status' => 'active'
    ]);
    
    echo "Superadmin user created from env. ID: $userId\n";
    
} catch (Exception $e) {
    exit("Error: " . $e->getMessage() . "\n");
}
?>
