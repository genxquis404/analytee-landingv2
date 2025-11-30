<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/models/PostModel.php';
require_once __DIR__ . '/models/TagModel.php';
require_once __DIR__ . '/helpers.php';

LoggerManager::info('update.php iniciado');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$postId = (int)($_POST['id'] ?? 0);
if ($postId <= 0) {
    $_SESSION['error'] = 'ID de post inválido';
    header('Location: index.php');
    exit;
}

$action = $_POST['submit'] ?? 'save_draft';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$content = $_POST['content'] ?? '';
$content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
$categoryId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : null;

if (empty($title) || empty($content)) {
    $_SESSION['error'] = 'Por favor completa los campos requeridos';
    header('Location: edit.php?id=' . $postId);
    exit;
}

if ($action === 'preview') {
    $_SESSION['preview_data'] = [
        'title' => $title,
        'description' => $description,
        'content' => $content,
        'category_id' => $categoryId,
        'tags' => isset($_POST['tags']) ? $_POST['tags'] : [],
        'post_id' => $postId
    ];
    header('Location: preview.php');
    exit;
}

$status = ($action === 'publish') ? 'published' : 'draft';

$tags = [];
if (isset($_POST['tags']) && is_array($_POST['tags'])) {
    foreach ($_POST['tags'] as $tag) {
        $tag = trim(strip_tags($tag));
        if (!empty($tag)) {
            $tags[] = (int)$tag;
        }
    }
}

try {
    $postModel = new PostModel($pdo);
    $post = $postModel->getById($postId);
    
    if (!$post) {
        $_SESSION['error'] = 'Post no encontrado';
        header('Location: index.php');
        exit;
    }

    $image = $post['image'];
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads';
        $newImage = BlogHelpers::handleImageUpload('featured_image', $uploadDir);
        if ($newImage) {
            $image = $newImage;
            
            if (!empty($post['image'])) {
                $oldImagePath = __DIR__ . '/' . $post['image'];
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
        }
    }

    $baseSlug = BlogHelpers::generateSlug($title);
    $slug = BlogHelpers::ensureUniqueSlug($pdo, $baseSlug, $postId);

    $categoryId = ($categoryId === 0) ? null : $categoryId;

    $postData = [
        'title' => $title,
        'slug' => $slug,
        'excerpt' => $description,
        'content' => $content,
        'image' => $image,
        'status' => $status,
        'category_id' => $categoryId
    ];
    
    $result = $postModel->update($postId, $postData);
    
    if ($result) {
        if (!empty($tags)) {
            $postModel->attachTags($postId, $tags);
        }
        
        LoggerManager::info('Post actualizado exitosamente', ['post_id' => $postId, 'slug' => $slug]);
        $_SESSION['success'] = 'Post actualizado exitosamente';
        header('Location: index.php');
    } else {
        throw new Exception('Error al actualizar el post');
    }
    
} catch (Exception $e) {
    LoggerManager::error('Error en update.php', ['error' => $e->getMessage()]);
    $_SESSION['error'] = 'Error al actualizar el post: ' . $e->getMessage();
    header('Location: edit.php?id=' . $postId);
}
exit;
?>
