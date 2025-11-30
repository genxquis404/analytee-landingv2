<?php
// =============================================================
// ORM+CX — UPLOAD CSV
// Recibir archivo CSV del usuario y registrar análisis inicial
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
    echo json_encode([
        'status' => 'error',
        'message' => 'No autorizado'
    ]);
    exit;
}

$userId = intval($_SESSION['user_id']);

// -------------------------------
// 2. Solo POST
// -------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Método no permitido'
    ]);
    exit;
}

// -------------------------------
// 3. Validar CSRF
// -------------------------------
$csrf = $_POST['csrf_token'] ?? '';
if (!verifyCSRFToken($csrf)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'CSRF inválido'
    ]);
    exit;
}

// -------------------------------
// 4. Validar archivo
// -------------------------------
if (!isset($_FILES['review_file'])) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'No se proporcionó ningún archivo'
    ]);
    exit;
}

$file = $_FILES['review_file'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al subir el archivo'
    ]);
    exit;
}

// Tamaño máximo 10MB
$maxSize = 10 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'El archivo supera el tamaño máximo permitido (10MB)'
    ]);
    exit;
}

// Validar extensión
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($ext !== 'csv') {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Solo se permiten archivos CSV'
    ]);
    exit;
}

// Validar MIME
$allowedMimes = [
    'text/csv',
    'application/csv',
    'text/plain',
    'application/vnd.ms-excel'
];

if (!in_array($file['type'], $allowedMimes)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Formato de archivo no permitido'
    ]);
    exit;
}

// -------------------------------
// 5. Crear directorio si no existe
// -------------------------------
$uploadDir = __DIR__ . '/../uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// -------------------------------
// 6. Crear nombre seguro
// -------------------------------
$safeName = 'analysis_' . $userId . '_' . time() . '.csv';
$destPath = $uploadDir . $safeName;

// -------------------------------
// 7. Mover archivo
// -------------------------------
if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'No se pudo guardar el archivo en el servidor'
    ]);
    exit;
}

// -------------------------------
// 8. Registrar en BD
// -------------------------------
try {
    $stmt = $pdo->prepare("
        INSERT INTO ormcx_analyses (
            user_id, file_name, file_path, original_source, status
        ) VALUES (
            :user_id, :file_name, :file_path, 'upload', 'uploaded'
        )
    ");

    $stmt->execute([
        ':user_id'   => $userId,
        ':file_name' => $safeName,
        ':file_path' => $destPath
    ]);

    $analysisId = $pdo->lastInsertId();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al registrar análisis en la base de datos'
    ]);
    exit;
}

// -------------------------------
// 9. Logging
// -------------------------------
logSecurityEvent('ORMCX_UPLOAD', 'Archivo CSV subido', [
    'user_id'    => $userId,
    'file_name'  => $safeName,
    'analysis_id'=> $analysisId
]);

// -------------------------------
// 10. Respuesta final
// -------------------------------
echo json_encode([
    'status'      => 'ok',
    'message'     => 'Archivo recibido correctamente',
    'analysis_id' => intval($analysisId),
    'file_name'   => $safeName
]);

exit;
