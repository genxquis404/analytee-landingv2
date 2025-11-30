<?php
require_once("../auth.php");
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$question = trim($_POST['question'] ?? '');
$answer = trim($_POST['answer'] ?? '');
$action = $_POST['submit'] ?? 'save_draft';

if (empty($question)) {
    $_SESSION['error'] = 'La pregunta es requerida';
    header('Location: create.php');
    exit;
}

if (empty($answer)) {
    $_SESSION['error'] = 'La respuesta es requerida';
    header('Location: create.php');
    exit;
}

$status = ($action === 'publish') ? 'published' : 'draft';

try {
    $stmt = $pdo->prepare('
        INSERT INTO faqs (question, answer, status)
        VALUES (:question, :answer, :status)
    ');
    $stmt->execute([
        ':question' => $question,
        ':answer' => $answer,
        ':status' => $status
    ]);
    
    $_SESSION['success'] = 'FAQ creada correctamente';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al crear la FAQ';
}

header('Location: index.php');
exit;
?>
