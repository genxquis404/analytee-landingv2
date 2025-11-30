<?php
// =============================================================
// ORM+CX — GET RESULTS
// Devuelve los datos de un análisis y sus reseñas asociadas
// para usarlos en el dashboard (gráficos, tablas, etc.)
// =============================================================

require_once __DIR__ . '/../../auth.php';
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

// -------------------------------
// 1. Verificar sesión
// -------------------------------
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'status'  => 'error',
        'message' => 'No autorizado'
    ]);
    exit;
}

$userId = (int)$_SESSION['user_id'];

// -------------------------------
// 2. Solo GET
// -------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Método no permitido'
    ]);
    exit;
}

// -------------------------------
// 3. Validar analysis_id
// -------------------------------
$analysisId = isset($_GET['analysis_id']) ? (int)$_GET['analysis_id'] : 0;

if ($analysisId <= 0) {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => 'analysis_id inválido'
    ]);
    exit;
}

// -------------------------------
// 4. Cargar análisis
// -------------------------------
$stmt = $pdo->prepare("
    SELECT 
        id,
        user_id,
        file_name,
        file_path,
        original_source,
        status,
        total_reviews,
        avg_rating,
        metrics,
        created_at,
        updated_at
    FROM ormcx_analyses
    WHERE id = :id AND user_id = :uid
    LIMIT 1
");

$stmt->execute([
    ':id'  => $analysisId,
    ':uid' => $userId
]);

$analysis = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$analysis) {
    http_response_code(404);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Análisis no encontrado'
    ]);
    exit;
}

// Decodificar métricas JSON si existen
$metrics = null;
if (!empty($analysis['metrics'])) {
    $decoded = json_decode($analysis['metrics'], true);
    $metrics = is_array($decoded) ? $decoded : null;
}

// -------------------------------
// 5. Cargar reseñas asociadas (limitadas)
// -------------------------------

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
if ($limit <= 0 || $limit > 200) {
    $limit = 50;
}

$reviewsStmt = $pdo->prepare("
    SELECT
        id,
        analysis_id,
        external_id,
        author_name,
        rating,
        review_text,
        language,
        review_time,
        sentiment,
        sentiment_score,
        metadata,
        created_at
    FROM ormcx_reviews
    WHERE analysis_id = :aid
    ORDER BY id DESC
    LIMIT :limit
");

// bindParam necesita tipo explícito para LIMIT
$reviewsStmt->bindValue(':aid', $analysisId, PDO::PARAM_INT);
$reviewsStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$reviewsStmt->execute();

$rawReviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);

// Normalizar metadata JSON
$reviews = [];
foreach ($rawReviews as $r) {
    $meta = null;
    if (!empty($r['metadata'])) {
        $decodedMeta = json_decode($r['metadata'], true);
        $meta = is_array($decodedMeta) ? $decodedMeta : null;
    }

    $reviews[] = [
        'id'              => (int)$r['id'],
        'author_name'     => $r['author_name'],
        'rating'          => $r['rating'] !== null ? (int)$r['rating'] : null,
        'review_text'     => $r['review_text'],
        'language'        => $r['language'],
        'review_time'     => $r['review_time'],
        'sentiment'       => $r['sentiment'],
        'sentiment_score' => $r['sentiment_score'] !== null ? (float)$r['sentiment_score'] : null,
        'metadata'        => $meta,
        'created_at'      => $r['created_at']
    ];
}

// -------------------------------
// 6. Logging
// -------------------------------
logSecurityEvent('ORMCX_GET_RESULTS', 'Consulta de resultados de análisis', [
    'user_id'     => $userId,
    'analysis_id' => $analysisId,
    'reviews'     => count($reviews)
]);

// -------------------------------
// 7. Respuesta final
// -------------------------------
echo json_encode([
    'status'  => 'ok',
    'analysis' => [
        'id'             => (int)$analysis['id'],
        'file_name'      => $analysis['file_name'],
        'original_source'=> $analysis['original_source'],
        'status'         => $analysis['status'],
        'total_reviews'  => $analysis['total_reviews'] !== null ? (int)$analysis['total_reviews'] : null,
        'avg_rating'     => $analysis['avg_rating'] !== null ? (float)$analysis['avg_rating'] : null,
        'metrics'        => $metrics,
        'created_at'     => $analysis['created_at'],
        'updated_at'     => $analysis['updated_at'],
    ],
    'reviews' => $reviews
]);

exit;
