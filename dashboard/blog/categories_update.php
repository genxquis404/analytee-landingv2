<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

function removeDiacritics($string) {
    return str_replace(
        ['á', 'é', 'í', 'ó', 'ú', 'ä', 'ë', 'ï', 'ö', 'ü', 'ñ'],
        ['a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u', 'n'],
        $string
    );
}

function generateSlug($text) {
    $slug = strtolower($text);
    $slug = removeDiacritics($slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: categories.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim(strip_tags($_POST['name'] ?? ''));
$slug = trim(strip_tags($_POST['slug'] ?? ''));

if (empty($id) || empty($name)) {
    $_SESSION['error'] = 'Datos inválidos';
    header('Location: categories.php');
    exit;
}

if (empty($slug)) {
    $slug = generateSlug($name);
}

$slug = generateSlug($slug);

try {
    $query = "UPDATE categories SET name = ?, slug = ? WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$name, $slug, $id]);

    $_SESSION['success'] = 'Categoría actualizada exitosamente';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al actualizar la categoría: ' . $e->getMessage();
}

header('Location: categories.php');
exit;
?>
