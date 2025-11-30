<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$id = intval($_GET['id'] ?? 0);

if ($id === 0) {
    $_SESSION['error'] = 'ID de categoría no válido';
    header('Location: categories.php');
    exit;
}

try {
    $query = "DELETE FROM categories WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);

    $_SESSION['success'] = 'Categoría eliminada exitosamente';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al eliminar la categoría: ' . $e->getMessage();
}

header('Location: categories.php');
exit;
?>
