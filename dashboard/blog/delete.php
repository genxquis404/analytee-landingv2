<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/models/PostModel.php';

LoggerManager::info('delete.php iniciado');

$postId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($postId <= 0) {
    $_SESSION['error'] = 'ID de post inválido';
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $postModel = new PostModel($pdo);
        $post = $postModel->getById($postId);
        
        if (!$post) {
            $_SESSION['error'] = 'Post no encontrado';
            header('Location: index.php');
            exit;
        }

        if ($postModel->delete($postId)) {
            LoggerManager::info('Post eliminado exitosamente', ['post_id' => $postId]);
            $_SESSION['success'] = 'Post eliminado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el post';
        }
    } catch (Exception $e) {
        LoggerManager::error('Error en delete.php', ['error' => $e->getMessage()]);
        $_SESSION['error'] = 'Error al eliminar el post: ' . $e->getMessage();
    }

    header('Location: index.php');
    exit;
}

http_response_code(405);
?>
