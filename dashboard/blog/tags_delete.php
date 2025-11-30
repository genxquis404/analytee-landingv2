<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$id = intval($_GET['id'] ?? 0);

if ($id === 0) {
    $_SESSION['error'] = 'ID de tag no válido';
    header('Location: tags.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $stmtPosts = $pdo->prepare('DELETE FROM posts_tags WHERE tag_id = ?');
    $stmtPosts->execute([$id]);

    $stmtTag = $pdo->prepare('DELETE FROM tags WHERE id = ?');
    $stmtTag->execute([$id]);

    $pdo->commit();

    $_SESSION['success'] = 'Tag eliminado exitosamente';
} catch (PDOException $e) {
    $pdo->rollBack();
    $_SESSION['error'] = 'Error al eliminar el tag: ' . $e->getMessage();
}

header('Location: tags.php');
exit;
?>
