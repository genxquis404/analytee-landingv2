<?php
header('Content-Type: application/json');

require_once __DIR__ . '/dashboard/db.php';

$response = [];

try {
    $stmt = $pdo->prepare('
        SELECT p.id, p.title, p.slug, p.excerpt, p.image, p.created_at,
               COALESCE(c.name, "Sin categoría") AS category
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = "published"
        ORDER BY p.created_at DESC
        LIMIT 3
    ');
    $stmt->execute();
    $posts = $stmt->fetchAll();

    foreach ($posts as $post) {
        $response[] = [
            'id' => $post['id'],
            'title' => $post['title'],
            'slug' => $post['slug'],
            'excerpt' => $post['excerpt'],
            'image' => $post['image'],
            'created_at' => $post['created_at'],
            'category' => $post['category']
        ];
    }
} catch (PDOException $e) {
    http_response_code(500);
    exit(json_encode(['error' => $e->getMessage()]));
}

echo json_encode($response);
?>
