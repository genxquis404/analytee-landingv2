<?php
// =============================================================
// ORM+CX — ANALIZADOR PRINCIPAL
// Procesa el CSV del análisis, genera métricas,
// inserta reseñas en BD y obtiene insights con OpenAI
// =============================================================

require_once __DIR__ . '/../../auth.php';
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bootstrap.php';

header('Content-Type: application/json');

// -------------------------------
// 1. Verificar sesión
// -------------------------------
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}
$userId = intval($_SESSION['user_id']);

// -------------------------------
// 2. Solo POST
// -------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
    exit;
}

// -------------------------------
// 3. Validar CSRF
// -------------------------------
$csrf = $_POST['csrf_token'] ?? '';
if (!verifyCSRFToken($csrf)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'CSRF inválido']);
    exit;
}

// -------------------------------
// 4. Validar ID del análisis
// -------------------------------
$analysisId = intval($_POST['analysis_id'] ?? 0);

if ($analysisId <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ID de análisis inválido']);
    exit;
}

// Obtener registro del análisis
$stmt = $pdo->prepare("SELECT * FROM ormcx_analyses WHERE id = :id AND user_id = :uid LIMIT 1");
$stmt->execute([
    ':id'  => $analysisId,
    ':uid' => $userId
]);
$analysis = $stmt->fetch();

if (!$analysis) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Análisis no encontrado']);
    exit;
}

$csvPath = $analysis['file_path'];

if (!file_exists($csvPath)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Archivo CSV no encontrado en servidor']);
    exit;
}

// -------------------------------
// 5. Cambiar estado → processing
// -------------------------------
$pdo->prepare("UPDATE ormcx_analyses SET status = 'processing' WHERE id = :id")
    ->execute([':id' => $analysisId]);

// -------------------------------
// 6. Leer CSV y parsear reseñas
// -------------------------------
$reviews = [];
if (($handle = fopen($csvPath, "r")) !== false) {
    $headers = fgetcsv($handle, 0, ",");
    $headers = array_map('trim', $headers);

    while (($row = fgetcsv($handle, 0, ",")) !== false) {
        $record = array_combine($headers, $row);

        if (!isset($record['review_text']) || trim($record['review_text']) === "") {
            continue;
        }

        $reviews[] = [
            'text'   => trim($record['review_text']),
            'rating' => intval($record['rating'] ?? 0),
            'time'   => $record['time'] ?? null,
            'author' => $record['reviewer_name'] ?? 'Cliente'
        ];
    }

    fclose($handle);
}

// -------------------------------
// 7. Insertar reseñas en BD
// -------------------------------

$insertStmt = $pdo->prepare("
    INSERT INTO ormcx_reviews (
        analysis_id,
        review_text,
        rating,
        review_time,
        author_name
    ) VALUES (
        :aid, :text, :rating, :time, :author
    )
");

foreach ($reviews as $r) {
    $insertStmt->execute([
        ':aid'    => $analysisId,
        ':text'   => $r['text'],
        ':rating' => $r['rating'],
        ':time'   => $r['time'],
        ':author' => $r['author']
    ]);
}

// -------------------------------
// 8. Calcular métricas iniciales
// -------------------------------
$totalReviews = count($reviews);
$ratingsOnly  = array_column($reviews, 'rating');

$avgRating = $totalReviews > 0
    ? round(array_sum($ratingsOnly) / $totalReviews, 2)
    : null;

// -------------------------------
// 9. Obtener prompt maestro
// -------------------------------
$promptFile = __DIR__ . '/../data/prompt.json';
$promptText = "";

if (file_exists($promptFile)) {
    $promptJson = json_decode(file_get_contents($promptFile), true);
    $promptText = $promptJson['prompt'] ?? "";
}

// -------------------------------
// 10. Preparar input para OpenAI
// -------------------------------
$openaiApiKey = $_ENV['OPENAI_API_KEY'] ?? '';
if ($openaiApiKey === '') {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Falta OPENAI_API_KEY']);
    exit;
}

$joinedReviews = "";
foreach ($reviews as $r) {
    $joinedReviews .= "- Rating: {$r['rating']} | {$r['text']}\n";
}

$payload = [
    "model" => "gpt-5.1",
    "input" => $promptText . "\n\nRESEÑAS:\n" . $joinedReviews
];

// -------------------------------
// 11. Llamada a OpenAI
// -------------------------------
$ch = curl_init("https://api.openai.com/v1/responses");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        "Content-Type: application/json",
        "Authorization: Bearer {$openaiApiKey}"
    ],
    CURLOPT_POSTFIELDS     => json_encode($payload),
]);

$aiResponse = curl_exec($ch);
$aiError    = curl_error($ch);
curl_close($ch);

if ($aiError || !$aiResponse) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Error al contactar con OpenAI']);
    exit;
}

$aiDecoded = json_decode($aiResponse, true);
$finalInsights = $aiDecoded['output'] ?? "Sin análisis AI";

// -------------------------------
// 12. Guardar métricas + insights
// -------------------------------
$pdo->prepare("
    UPDATE ormcx_analyses 
    SET 
        total_reviews = :total,
        avg_rating    = :avg,
        metrics       = :metrics,
        status        = 'completed'
    WHERE id = :id
")->execute([
    ':total'   => $totalReviews,
    ':avg'     => $avgRating,
    ':metrics' => json_encode([
        'summary' => $finalInsights,
        'total_reviews' => $totalReviews,
        'avg_rating' => $avgRating
    ], JSON_UNESCAPED_UNICODE),
    ':id'      => $analysisId
]);

// -------------------------------
// 13. Logging
// -------------------------------
logSecurityEvent('ORMCX_ANALYZE', 'Análisis completado', [
    'analysis_id' => $analysisId,
    'reviews'     => $totalReviews
]);

// -------------------------------
// 14. Respuesta final
// -------------------------------
echo json_encode([
    'status' => 'ok',
    'message' => 'Análisis completado',
    'analysis_id' => $analysisId,
    'total_reviews' => $totalReviews,
    'avg_rating' => $avgRating,
    'insights' => $finalInsights
]);

exit;
