<?php
// ================================================
// METADATA API — ORM+CX
// Obtener metadata oficial de Google Places
// ================================================

// Seguridad y dependencias
require_once __DIR__ . '/../../auth.php';
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bootstrap.php';

// Solo JSON
header('Content-Type: application/json');

// Verificar sesión activa
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'No autorizado'
    ]);
    exit;
}

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Método no permitido'
    ]);
    exit;
}

// Obtener datos
$placeId  = $_POST['place_id'] ?? '';
$csrf     = $_POST['csrf_token'] ?? '';

// Validar CSRF
if (!verifyCSRFToken($csrf)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'CSRF inválido'
    ]);
    exit;
}

// Validar PlaceID
$placeId = trim($placeId);
if ($placeId === '' || !preg_match('/^[A-Za-z0-9_\-]+$/', $placeId)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'PlaceID inválido'
    ]);
    exit;
}

// Verificar API KEY
$apiKey = $_ENV['GOOGLE_PLACES_API_KEY'] ?? '';
if ($apiKey === '') {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'API key de Google Places no configurada'
    ]);
    exit;
}

// Construir URL
$fields = implode(',', [
    'name',
    'rating',
    'user_ratings_total',
    'formatted_address',
    'geometry',
    'website',
    'opening_hours',
    'url',
    'types',
    'photos'
]);

$url = "https://maps.googleapis.com/maps/api/place/details/json?"
     . "place_id=" . urlencode($placeId)
     . "&fields={$fields}"
     . "&key={$apiKey}";

// Petición a Google
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
]);

$response = curl_exec($curl);
$error    = curl_error($curl);
curl_close($curl);

if ($error) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Error de conexión a Google Places'
    ]);
    exit;
}

// Decodificar JSON
$data = json_decode($response, true);
if (!$data || !isset($data['status'])) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Respuesta inválida de Google Places'
    ]);
    exit;
}

// Google reporta error
if ($data['status'] !== 'OK') {
    http_response_code(400);
    echo json_encode([
        'status'  => 'error',
        'message' => $data['error_message'] ?? 'Error en Google Places API'
    ]);
    exit;
}

$r = $data['result'];

// Preparar respuesta limpia
$output = [
    'status'   => 'ok',
    'place_id' => $placeId,
    'result'   => [
        'name'            => $r['name'] ?? null,
        'address'         => $r['formatted_address'] ?? null,
        'rating'          => $r['rating'] ?? null,
        'reviews_total'   => $r['user_ratings_total'] ?? null,
        'website'         => $r['website'] ?? null,
        'google_url'      => $r['url'] ?? null,
        'lat'             => $r['geometry']['location']['lat'] ?? null,
        'lng'             => $r['geometry']['location']['lng'] ?? null,
        'categories'      => $r['types'] ?? [],
        'opening_hours'   => $r['opening_hours']['weekday_text'] ?? [],
        'photos'          => $r['photos'] ?? []
    ]
];

// Log
logSecurityEvent('ORMCX_METADATA', 'Consulta metadata', [
    'user_id'  => $_SESSION['user_id'],
    'place_id' => $placeId
]);

echo json_encode($output);
exit;
