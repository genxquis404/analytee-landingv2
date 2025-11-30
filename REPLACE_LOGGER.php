<?php
$files = [
    'dashboard/blog/view.php',
    'dashboard/blog/update.php',
    'dashboard/blog/index.php',
    'dashboard/blog/edit.php',
    'dashboard/blog/delete.php',
    'dashboard/blog/create.php',
    'dashboard/db.php',
];

$basePath = __DIR__;

echo "Reemplazando Logger:: por LoggerManager::\n\n";

foreach ($files as $file) {
    $path = $basePath . '/' . $file;
    if (!file_exists($path)) {
        echo "⚠ SKIP (no existe): $file\n";
        continue;
    }
    
    $content = file_get_contents($path);
    $originalContent = $content;
    
    $content = str_replace('Logger::', 'LoggerManager::', $content);
    
    if ($content !== $originalContent) {
        file_put_contents($path, $content);
        $changes = substr_count($content, 'LoggerManager::') - substr_count($originalContent, 'LoggerManager::');
        echo "✓ ACTUALIZADO: $file ($changes cambios)\n";
    } else {
        echo "⊘ SIN CAMBIOS: $file\n";
    }
}

echo "\nCompletado\n";
?>
