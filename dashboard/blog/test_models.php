<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once __DIR__ . '/../bootstrap.php';
    require_once __DIR__ . '/../db.php';
    require_once __DIR__ . '/models/PostModel.php';
    require_once __DIR__ . '/models/CategoryModel.php';
    require_once __DIR__ . '/models/TagModel.php';
    
    $postModel = new PostModel($pdo);
    $categoryModel = new CategoryModel($pdo);
    $tagModel = new TagModel($pdo);
    
    echo "SUCCESS: All models loaded!\n";
    echo "Post Model: OK\n";
    echo "Category Model: OK\n";
    echo "Tag Model: OK\n";
    
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
