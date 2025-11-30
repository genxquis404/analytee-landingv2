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
    header('Location: tags.php');
    exit;
}

$name = trim(strip_tags($_POST['name'] ?? ''));
$slug = trim(strip_tags($_POST['slug'] ?? ''));

if (empty($name)) {
    $_SESSION['error'] = 'El nombre del tag es requerido';
    header('Location: tags.php');
    exit;
}

if (empty($slug)) {
    $slug = generateSlug($name);
}

$slug = generateSlug($slug);

try {
    $query = "INSERT INTO tags (name, slug) VALUES (?, ?)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$name, $slug]);

    $_SESSION['success'] = 'Tag creado exitosamente';
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al crear el tag: ' . $e->getMessage();
}

header('Location: tags.php');
exit;
?>
