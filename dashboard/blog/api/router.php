<?php
require_once __DIR__ . '/../../bootstrap.php';
require_once __DIR__ . '/../../auth.php';
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../models/PostModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/TagModel.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

$action = $pathParts[count($pathParts) - 1] ?? '';
$resource = $pathParts[count($pathParts) - 2] ?? '';
$id = (int)($pathParts[count($pathParts) - 3] ?? 0);

$postModel = new PostModel($pdo);
$categoryModel = new CategoryModel($pdo);
$tagModel = new TagModel($pdo);

try {
    if ($resource === 'posts') {
        handlePosts($method, $action, $id, $postModel, $categoryModel);
    } elseif ($resource === 'categories') {
        handleCategories($method, $action, $id, $categoryModel);
    } elseif ($resource === 'tags') {
        handleTags($method, $action, $id, $tagModel);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Resource not found']);
    }
} catch (Exception $e) {
    LoggerManager::error('API error', ['error' => $e->getMessage()]);
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}

function handlePosts($method, $action, $id, $postModel, $categoryModel) {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    if ($method === 'GET') {
        if ($id > 0) {
            $post = $postModel->getById($id);
            if (!$post) {
                http_response_code(404);
                echo json_encode(['error' => 'Post not found']);
                return;
            }
            $post['tags'] = $postModel->getTags($id);
            $post['categories'] = $categoryModel->getAll();
            echo json_encode($post);
        } else {
            $limit = (int)($_GET['limit'] ?? 10);
            $page = (int)($_GET['page'] ?? 1);
            $search = $_GET['search'] ?? '';
            $categoryId = (int)($_GET['category'] ?? 0);
            $status = $_GET['status'] ?? null;

            $offset = ($page - 1) * $limit;
            $posts = $postModel->getAll($limit, $offset, $search, $categoryId ?: null, $status);
            $total = $postModel->count($search, $categoryId ?: null, $status);

            echo json_encode([
                'data' => $posts,
                'pagination' => [
                    'total' => $total,
                    'page' => $page,
                    'limit' => $limit,
                    'pages' => ceil($total / $limit)
                ]
            ]);
        }
    } elseif ($method === 'POST') {
        $postData = [
            'title' => $data['title'] ?? '',
            'excerpt' => $data['excerpt'] ?? '',
            'content' => $data['content'] ?? '',
            'image' => $data['image'] ?? null,
            'status' => $data['status'] ?? 'draft',
            'category_id' => $data['category_id'] ?? null
        ];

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
                $postModel->attachTags($postId, (array)$data['tags']);
            }
            echo json_encode(['success' => true, 'id' => $postId]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to create post']);
        }
    } elseif ($method === 'PUT' && $id > 0) {
        $post = $postModel->getById($id);
        if (!$post) {
            http_response_code(404);
            echo json_encode(['error' => 'Post not found']);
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
                $postModel->attachTags($id, (array)$data['tags']);
            }
            echo json_encode(['success' => true, 'id' => $id]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to update post']);
        }
    } elseif ($method === 'DELETE' && $id > 0) {
        if ($postModel->delete($id)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete post']);
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
}

function handleCategories($method, $action, $id, $categoryModel) {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    if ($method === 'GET') {
        if ($id > 0) {
            $category = $categoryModel->getById($id);
            if (!$category) {
                http_response_code(404);
                echo json_encode(['error' => 'Category not found']);
                return;
            }
            echo json_encode($category);
        } else {
            echo json_encode($categoryModel->getAll());
        }
    } elseif ($method === 'POST') {
        $categoryId = $categoryModel->create($data['name'] ?? '', $data['slug'] ?? null);
        if ($categoryId) {
            echo json_encode(['success' => true, 'id' => $categoryId]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to create category']);
        }
    } elseif ($method === 'PUT' && $id > 0) {
        if ($categoryModel->update($id, $data['name'] ?? '', $data['slug'] ?? null)) {
            echo json_encode(['success' => true, 'id' => $id]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to update category']);
        }
    } elseif ($method === 'DELETE' && $id > 0) {
        if ($categoryModel->delete($id)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete category']);
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
}

function handleTags($method, $action, $id, $tagModel) {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    if ($method === 'GET') {
        if ($id > 0) {
            $tag = $tagModel->getById($id);
            if (!$tag) {
                http_response_code(404);
                echo json_encode(['error' => 'Tag not found']);
                return;
            }
            echo json_encode($tag);
        } else {
            echo json_encode($tagModel->getAll());
        }
    } elseif ($method === 'POST') {
        $tagId = $tagModel->create($data['name'] ?? '', $data['slug'] ?? null);
        if ($tagId) {
            echo json_encode(['success' => true, 'id' => $tagId]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to create tag']);
        }
    } elseif ($method === 'PUT' && $id > 0) {
        if ($tagModel->update($id, $data['name'] ?? '', $data['slug'] ?? null)) {
            echo json_encode(['success' => true, 'id' => $id]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to update tag']);
        }
    } elseif ($method === 'DELETE' && $id > 0) {
        if ($tagModel->delete($id)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to delete tag']);
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
}
?>
