<?php
require_once __DIR__ . '/db.php';

function getUserByEmail(string $email) {
    global $pdo;
    try {
        // Buscar por email O por nombre (username)
        $stmt = $pdo->prepare('SELECT * FROM users WHERE (email = :email OR name = :name) AND status = :status LIMIT 1');
        $stmt->execute([
            ':email' => $email,
            ':name' => $email,
            ':status' => 'active'
        ]);
        return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function getUserByName(string $name) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE name = :name AND status = :status LIMIT 1');
        $stmt->execute([
            ':name' => $name,
            ':status' => 'active'
        ]);
        return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function getUserById(int $id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id AND status = :status');
        $stmt->execute([':id' => $id, ':status' => 'active']);
        return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function createUser(array $data): int {
    global $pdo;
    try {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, status) VALUES (:name, :email, :password_hash, :role, :status)');
        $stmt->execute([
            ':name' => $data['name'] ?? 'User',
            ':email' => $data['email'],
            ':password_hash' => $data['password_hash'],
            ':role' => $data['role'] ?? 'client',
            ':status' => $data['status'] ?? 'active'
        ]);
        return (int)$pdo->lastInsertId();
    } catch (PDOException $e) {
        throw new Exception('Error creating user: ' . $e->getMessage());
    }
}

function updateLastLogin(int $id): void {
    global $pdo;
    try {
        $stmt = $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
    }
}

function userExists(string $email): bool {
    return getUserByEmail($email) !== null;
}
?>
