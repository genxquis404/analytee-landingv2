<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../../bootstrap.php';

try {
    $method = $_SERVER['REQUEST_METHOD'];
    
    if ($method === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
    
    if ($method !== 'GET') {
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
        exit;
    }
    
    $action = $_GET['action'] ?? 'list';
    
    switch ($action) {
        case 'list':
            listPosts();
            break;
        case 'single':
            getSinglePost();
            break;
        case 'categories':
            listCategories();
            break;
        case 'tags':
            listTags();
            break;
        case 'search':
            searchPosts();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Acción no válida']);
    }
    
} catch (Exception $e) {
    LoggerManager::error('API error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
    http_response_code(500);
    echo json_encode(['error' => 'Error interno del servidor']);
}

function listPosts() {
    global $pdo;
    
    $page = max(1, intval($_GET['page'] ?? 1));
    $limit = min(20, intval($_GET['limit'] ?? 10));
    $offset = ($page - 1) * $limit;
    $category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
    $tag_id = isset($_GET['tag']) ? intval($_GET['tag']) : 0;
    
    $query = 'SELECT p.id, p.title, p.slug, p.excerpt, p.image, p.created_at, 
                     COALESCE(c.name, "Sin categoría") AS category,
                     COALESCE(p.reading_time, 5) AS reading_time,
                     COALESCE(p.author, "Analytee") AS author
              FROM posts p
              LEFT JOIN categories c ON p.category_id = c.id
              WHERE p.status = "published"';
    
    $countQuery = 'SELECT COUNT(DISTINCT p.id) as total FROM posts p
                   LEFT JOIN categories c ON p.category_id = c.id
                   WHERE p.status = "published"';
    
    $params = [];
    
    if ($category_id > 0) {
        $query .= ' AND p.category_id = ?';
        $countQuery .= ' AND p.category_id = ?';
        $params[] = $category_id;
    }
    
    if ($tag_id > 0) {
        $query .= ' AND p.id IN (SELECT post_id FROM posts_tags WHERE tag_id = ?)';
        $countQuery .= ' AND p.id IN (SELECT post_id FROM posts_tags WHERE tag_id = ?)';
        $params[] = $tag_id;
    }
    
    $countParams = $params;
    
    $query .= ' ORDER BY p.created_at DESC LIMIT ? OFFSET ?';
    $params[] = $limit;
    $params[] = $offset;
    
    $countStmt = $pdo->prepare($countQuery);
    $countStmt->execute($countParams);
    $totalResult = $countStmt->fetch();
    $total = $totalResult['total'] ?? 0;
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $posts = $stmt->fetchAll();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $posts,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ]
    ]);
    
    LoggerManager::info('API: Listed posts', ['page' => $page, 'limit' => $limit, 'category' => $category_id, 'tag' => $tag_id]);
}

function getSinglePost() {
    global $pdo;
    
    $slug = isset($_GET['slug']) ? sanitizeInput($_GET['slug']) : '';
    
    if (empty($slug)) {
        http_response_code(400);
        echo json_encode(['error' => 'Slug requerido']);
        return;
    }
    
    $query = 'SELECT p.id, p.title, p.slug, p.excerpt, p.content, p.image, 
                     p.created_at, p.updated_at,
                     COALESCE(c.name, "Sin categoría") AS category,
                     COALESCE(p.reading_time, 5) AS reading_time,
                     COALESCE(p.author, "Analytee") AS author
              FROM posts p
              LEFT JOIN categories c ON p.category_id = c.id
              WHERE p.slug = ? AND p.status = "published"
              LIMIT 1';
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
    
    if (!$post) {
        http_response_code(404);
        echo json_encode(['error' => 'Post no encontrado']);
        LoggerManager::warning('API: Post not found', ['slug' => $slug]);
        return;
    }
    
    $tagsQuery = 'SELECT t.id, t.name, t.slug FROM tags t
                  JOIN posts_tags pt ON t.id = pt.tag_id
                  WHERE pt.post_id = ?';
    $tagsStmt = $pdo->prepare($tagsQuery);
    $tagsStmt->execute([$post['id']]);
    $post['tags'] = $tagsStmt->fetchAll();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $post
    ]);
    
    LoggerManager::info('API: Retrieved post', ['slug' => $slug, 'post_id' => $post['id']]);
}

function listCategories() {
    global $pdo;
    
    $query = 'SELECT c.id, c.name, c.slug, COUNT(p.id) as post_count
              FROM categories c
              LEFT JOIN posts p ON c.id = p.category_id AND p.status = "published"
              GROUP BY c.id
              ORDER BY c.name ASC';
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $categories
    ]);
    
    LoggerManager::info('API: Listed categories');
}

function listTags() {
    global $pdo;
    
    $query = 'SELECT t.id, t.name, t.slug, COUNT(pt.post_id) as post_count
              FROM tags t
              LEFT JOIN posts_tags pt ON t.id = pt.tag_id
              LEFT JOIN posts p ON pt.post_id = p.id AND p.status = "published"
              GROUP BY t.id
              ORDER BY t.name ASC';
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $tags = $stmt->fetchAll();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $tags
    ]);
    
    LoggerManager::info('API: Listed tags');
}

function searchPosts() {
    global $pdo;
    
    $query = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
    
    if (strlen($query) < 2) {
        http_response_code(400);
        echo json_encode(['error' => 'Query debe tener al menos 2 caracteres']);
        return;
    }
    
    if (strlen($query) > 100) {
        http_response_code(400);
        echo json_encode(['error' => 'Query muy larga']);
        return;
    }
    
    $page = max(1, intval($_GET['page'] ?? 1));
    $limit = min(20, intval($_GET['limit'] ?? 10));
    $offset = ($page - 1) * $limit;
    
    $searchTerm = '%' . $query . '%';
    
    $countQuery = 'SELECT COUNT(DISTINCT p.id) as total 
                   FROM posts p
                   WHERE p.status = "published" 
                   AND (p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)';
    
    $countStmt = $pdo->prepare($countQuery);
    $countStmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    $totalResult = $countStmt->fetch();
    $total = $totalResult['total'] ?? 0;
    
    $query = 'SELECT p.id, p.title, p.slug, p.excerpt, p.image, p.created_at, 
                     COALESCE(c.name, "Sin categoría") AS category,
                     COALESCE(p.reading_time, 5) AS reading_time,
                     COALESCE(p.author, "Analytee") AS author
              FROM posts p
              LEFT JOIN categories c ON p.category_id = c.id
              WHERE p.status = "published" 
              AND (p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)
              ORDER BY p.created_at DESC
              LIMIT ? OFFSET ?';
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
    $posts = $stmt->fetchAll();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $posts,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ]
    ]);
    
    LoggerManager::info('API: Searched posts', ['query' => $query]);
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>
