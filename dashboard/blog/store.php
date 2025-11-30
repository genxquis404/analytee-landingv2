<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/models/PostModel.php';
require_once __DIR__ . '/models/TagModel.php';
require_once __DIR__ . '/helpers.php';

LoggerManager::info('store.php iniciado');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
    header('Location: create.php');
    exit;
}

if ($action === 'preview') {
    $_SESSION['preview_data'] = [
        'title' => $title,
        'description' => $description,
        'content' => $content,
        'category_id' => $categoryId,
        'tags' => isset($_POST['tags']) ? $_POST['tags'] : []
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

$image = null;
if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads';
    $image = BlogHelpers::handleImageUpload('featured_image', $uploadDir);
}

$baseSlug = BlogHelpers::generateSlug($title);
$slug = BlogHelpers::ensureUniqueSlug($pdo, $baseSlug);

$categoryId = ($categoryId === 0) ? null : $categoryId;

try {
    $postModel = new PostModel($pdo);
    
    $postData = [
        'title' => $title,
        'slug' => $slug,
        'excerpt' => $description,
        'content' => $content,
        'image' => $image,
        'status' => $status,
        'category_id' => $categoryId
    ];
    
    $postId = $postModel->create($postData);
    
    if ($postId) {
        if (!empty($tags)) {
            $postModel->attachTags($postId, $tags);
        }
        
        LoggerManager::info('Post creado exitosamente', ['post_id' => $postId, 'slug' => $slug]);
        $_SESSION['success'] = 'Post creado exitosamente';
        header('Location: index.php');
    } else {
        throw new Exception('Error al crear el post');
    }
    
} catch (Exception $e) {
    LoggerManager::error('Error en store.php', ['error' => $e->getMessage()]);
    $_SESSION['error'] = 'Error al guardar el post: ' . $e->getMessage();
    header('Location: create.php');
}
exit;
?>
