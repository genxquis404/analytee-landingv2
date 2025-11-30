<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/dashboard/db.php';

try {
    $stmt = $pdo->prepare('
        SELECT question, answer
        FROM faqs
        WHERE status = :status
        ORDER BY created_at DESC
    ');
    $stmt->execute([':status' => 'published']);
    $faqs = $stmt->fetchAll();
    
    $response = [
        'faqs' => $faqs
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar las FAQs']);
}
?>
