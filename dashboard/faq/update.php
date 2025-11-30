<?php
require_once("../auth.php");
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$faqId = intval($_POST['faq_id'] ?? 0);

if (empty($faqId)) {
    $_SESSION['error'] = 'ID de FAQ no especificado';
    header('Location: index.php');
    exit;
}

$question = trim($_POST['question'] ?? '');
$answer = trim($_POST['answer'] ?? '');
$action = $_POST['submit'] ?? 'save_draft';

if (empty($question)) {
    $_SESSION['error'] = 'La pregunta es requerida';
    header("Location: edit.php?id=$faqId");
    exit;
}

if (empty($answer)) {
    $_SESSION['error'] = 'La respuesta es requerida';
    header("Location: edit.php?id=$faqId");
    exit;
}

$status = ($action === 'publish') ? 'published' : 'draft';

try {
    $stmt = $pdo->prepare('
        UPDATE faqs SET
            question = :question,
            answer = :answer,
            status = :status,
            updated_at = NOW()
        WHERE id = :id
    ');
    $stmt->execute([
        ':question' => $question,
        ':answer' => $answer,
        ':status' => $status,
        ':id' => $faqId
    ]);
    
    $_SESSION['success'] = 'FAQ actualizada correctamente';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al actualizar la FAQ';
}

header('Location: index.php');
exit;
?>
