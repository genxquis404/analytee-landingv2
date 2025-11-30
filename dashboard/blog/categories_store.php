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

$name = trim(strip_tags($_POST['name'] ?? ''));
$slug = trim(strip_tags($_POST['slug'] ?? ''));

if (empty($name)) {
    $_SESSION['error'] = 'El nombre de la categoría es requerido';
    header('Location: categories.php');
    exit;
}

if (empty($slug)) {
    $slug = generateSlug($name);
}

$slug = generateSlug($slug);

try {
    $query = "INSERT INTO categories (name, slug, created_at) VALUES (?, ?, NOW())";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$name, $slug]);

    $_SESSION['success'] = 'Categoría creada exitosamente';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al crear la categoría: ' . $e->getMessage();
}

header('Location: categories.php');
exit;
?>
