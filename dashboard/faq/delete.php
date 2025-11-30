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

try {
    $stmt = $pdo->prepare('DELETE FROM faqs WHERE id = :id');
    $stmt->execute([':id' => $faqId]);
    
    $_SESSION['success'] = 'FAQ eliminada correctamente';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al eliminar la FAQ';
}

header('Location: index.php');
exit;
?>
