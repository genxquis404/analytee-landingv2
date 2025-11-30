<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/models/PostModel.php';
require_once __DIR__ . '/models/CategoryModel.php';
require_once __DIR__ . '/models/TagModel.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

$postModel = new PostModel($pdo);
$categoryModel = new CategoryModel($pdo);
$tagModel = new TagModel($pdo);

try {
    switch ($action) {
        case 'create_post':
            handleCreatePost($_POST, $postModel);
            break;
        case 'update_post':
            handleUpdatePost($id, $_POST, $postModel);
            break;
        case 'delete_post':
            handleDeletePost($id, $postModel);
            break;
        case 'get_post':
            handleGetPost($id, $postModel, $categoryModel, $tagModel);
            break;
        case 'get_posts':
            handleGetPosts($postModel);
            break;

        case 'create_category':
            handleCreateCategory($_POST, $categoryModel);
            break;
        case 'update_category':
            handleUpdateCategory($id, $_POST, $categoryModel);
            break;
        case 'delete_category':
            handleDeleteCategory($id, $categoryModel);
            break;
        case 'get_categories':
            handleGetCategories($categoryModel);
            break;

        case 'create_tag':
            handleCreateTag($_POST, $tagModel);
            break;
        case 'update_tag':
            handleUpdateTag($id, $_POST, $tagModel);
            break;
        case 'delete_tag':
            handleDeleteTag($id, $tagModel);
            break;
        case 'get_tags':
            handleGetTags($tagModel);
            break;

        case 'upload_image':
            handleImageUpload($_FILES);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Acción no válida']);
    }
} catch (Exception $e) {
    LoggerManager::error('AJAX handler error', ['action' => $action, 'error' => $e->getMessage()]);
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Error del servidor']);
}

function handleCreatePost($data, $postModel) {
    $postData = [
        'title' => $data['title'] ?? '',
        'excerpt' => $data['excerpt'] ?? '',
        'content' => $data['content'] ?? '',
        'image' => $data['image'] ?? null,
        'status' => $data['status'] ?? 'draft',
        'category_id' => $data['category_id'] ?? null
    ];

    if (empty($postData['title']) || empty($postData['content'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Título y contenido requeridos']);
        return;
    }

    $baseSlug = strtolower(preg_replace('/[^a-z0-9]+/', '-', trim($postData['title'])));
    $slug = $baseSlug;
    $counter = 1;
    while ($postModel->slugExists($slug)) {
        $slug = $baseSlug . '-' . $counter++;
    }
    $postData['slug'] = $slug;

    $postId = $postModel->create($postData);
    if ($postId) {
        if (!empty($data['tags'])) {
            $tags = is_array($data['tags']) ? $data['tags'] : explode(',', $data['tags']);
            $postModel->attachTags($postId, array_map('intval', $tags));
        }
        LoggerManager::info('Post created via AJAX', ['id' => $postId]);
        echo json_encode(['success' => true, 'id' => $postId, 'message' => 'Post creado exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al crear el post']);
    }
}

function handleUpdatePost($id, $data, $postModel) {
    $post = $postModel->getById($id);
    if (!$post) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Post no encontrado']);
        return;
    }

    $postData = [
        'title' => $data['title'] ?? $post['title'],
        'excerpt' => $data['excerpt'] ?? $post['excerpt'],
        'content' => $data['content'] ?? $post['content'],
        'image' => $data['image'] ?? $post['image'],
        'status' => $data['status'] ?? $post['status'],
        'category_id' => $data['category_id'] ?? $post['category_id']
    ];

    $baseSlug = strtolower(preg_replace('/[^a-z0-9]+/', '-', trim($postData['title'])));
    $slug = $baseSlug;
    $counter = 1;
    while ($postModel->slugExists($slug, $id)) {
        $slug = $baseSlug . '-' . $counter++;
    }
    $postData['slug'] = $slug;

    if ($postModel->update($id, $postData)) {
        if (!empty($data['tags'])) {
            $tags = is_array($data['tags']) ? $data['tags'] : explode(',', $data['tags']);
            $postModel->attachTags($id, array_map('intval', $tags));
        }
        LoggerManager::info('Post updated via AJAX', ['id' => $id]);
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Post actualizado exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al actualizar el post']);
    }
}

function handleDeletePost($id, $postModel) {
    if ($postModel->delete($id)) {
        LoggerManager::info('Post deleted via AJAX', ['id' => $id]);
        echo json_encode(['success' => true, 'message' => 'Post eliminado exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al eliminar el post']);
    }
}

function handleGetPost($id, $postModel, $categoryModel, $tagModel) {
    $post = $postModel->getById($id);
    if (!$post) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Post no encontrado']);
        return;
    }

    $post['tags'] = $postModel->getTags($id);
    $post['categories'] = $categoryModel->getAll();
    $post['all_tags'] = $tagModel->getAll();

    echo json_encode(['success' => true, 'data' => $post]);
}

function handleGetPosts($postModel) {
    $limit = (int)($_GET['limit'] ?? 10);
    $page = (int)($_GET['page'] ?? 1);
    $search = $_GET['search'] ?? '';
    $categoryId = (int)($_GET['category'] ?? 0);
    $status = $_GET['status'] ?? null;

    $offset = ($page - 1) * $limit;
    $posts = $postModel->getAll($limit, $offset, $search, $categoryId ?: null, $status);
    $total = $postModel->count($search, $categoryId ?: null, $status);

    echo json_encode([
        'success' => true,
        'data' => $posts,
        'pagination' => [
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

function handleCreateCategory($data, $categoryModel) {
    if (empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Nombre requerido']);
        return;
    }

    $categoryId = $categoryModel->create($data['name'], $data['slug'] ?? null);
    if ($categoryId) {
        LoggerManager::info('Category created via AJAX', ['id' => $categoryId]);
        echo json_encode(['success' => true, 'id' => $categoryId, 'message' => 'Categoría creada exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al crear la categoría']);
    }
}

function handleUpdateCategory($id, $data, $categoryModel) {
    if (empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Nombre requerido']);
        return;
    }

    if ($categoryModel->update($id, $data['name'], $data['slug'] ?? null)) {
        LoggerManager::info('Category updated via AJAX', ['id' => $id]);
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Categoría actualizada exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al actualizar la categoría']);
    }
}

function handleDeleteCategory($id, $categoryModel) {
    if ($categoryModel->delete($id)) {
        LoggerManager::info('Category deleted via AJAX', ['id' => $id]);
        echo json_encode(['success' => true, 'message' => 'Categoría eliminada exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al eliminar la categoría']);
    }
}

function handleGetCategories($categoryModel) {
    $categories = $categoryModel->getAll();
    echo json_encode(['success' => true, 'data' => $categories]);
}

function handleCreateTag($data, $tagModel) {
    if (empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Nombre requerido']);
        return;
    }

    $tagId = $tagModel->create($data['name'], $data['slug'] ?? null);
    if ($tagId) {
        LoggerManager::info('Tag created via AJAX', ['id' => $tagId]);
        echo json_encode(['success' => true, 'id' => $tagId, 'message' => 'Tag creado exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al crear el tag']);
    }
}

function handleUpdateTag($id, $data, $tagModel) {
    if (empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Nombre requerido']);
        return;
    }

    if ($tagModel->update($id, $data['name'], $data['slug'] ?? null)) {
        LoggerManager::info('Tag updated via AJAX', ['id' => $id]);
        echo json_encode(['success' => true, 'id' => $id, 'message' => 'Tag actualizado exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al actualizar el tag']);
    }
}

function handleDeleteTag($id, $tagModel) {
    if ($tagModel->delete($id)) {
        LoggerManager::info('Tag deleted via AJAX', ['id' => $id]);
        echo json_encode(['success' => true, 'message' => 'Tag eliminado exitosamente']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al eliminar el tag']);
    }
}

function handleImageUpload($files) {
    if (!isset($files['image'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'No image provided']);
        return;
    }

    $file = $files['image'];
    $uploadDir = __DIR__ . '/uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Archivo muy grande (máx. 5MB)']);
        return;
    }

    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedMimes)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Formato de imagen no permitido']);
        return;
    }

    $filename = uniqid() . '_' . basename($file['name']);
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        LoggerManager::info('Image uploaded', ['filename' => $filename]);
        echo json_encode(['success' => true, 'filename' => $filename, 'path' => 'uploads/' . $filename]);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error al subir la imagen']);
    }
}
?>
