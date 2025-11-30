<?php
$basePath = __DIR__;

$filesToUpdate = [
    'update.php',
    'edit.php',
    'create.php',
];

echo "Refactorizando archivos para usar BlogHelpers\n\n";

foreach ($filesToUpdate as $filename) {
    $path = $basePath . '/' . $filename;
    
    if (!file_exists($path)) {
        echo "⚠ SKIP (no existe): $filename\n";
        continue;
    }
    
    $content = file_get_contents($path);
    $originalContent = $content;
    
    if (strpos($content, 'helpers.php') === false) {
        $lines = explode("\n", $content);
        $insertIdx = 0;
        
        for ($i = 0; $i < count($lines); $i++) {
            if (preg_match('/require_once.*db\.php/', $lines[$i])) {
                $insertIdx = $i + 1;
                break;
            }
        }
        
        if ($insertIdx > 0) {
            array_splice($lines, $insertIdx, 0, 'require_once("helpers.php");');
            $content = implode("\n", $lines);
        }
    }
    
    $content = preg_replace('/function removeDiacritics\([^}]*?\n\s*\}/s', '', $content);
    $content = preg_replace('/function generateSlug\([^}]*?\n\s*\}/s', '', $content);
    $content = preg_replace('/function ensureUniqueSlug\([^}]*?\n\s*\}/s', '', $content);
    
    $content = str_replace('generateSlug(', 'BlogHelpers::generateSlug(', $content);
    $content = str_replace('ensureUniqueSlug(', 'BlogHelpers::ensureUniqueSlug(', $content);
    
    $content = preg_replace('/\n\n+/', "\n\n", $content);
    
    if ($content !== $originalContent) {
        file_put_contents($path, $content);
        echo "✓ REFACTORIZADO: $filename\n";
    } else {
        echo "⊘ SIN CAMBIOS: $filename\n";
    }
}

echo "\nCompletado\n";
?>
