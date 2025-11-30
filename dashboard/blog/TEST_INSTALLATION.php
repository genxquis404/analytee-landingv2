<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

echo "<pre style='background: #f0f0f0; padding: 20px; font-family: monospace;'>\n";
echo "=== Blog Module Installation Test ===\n\n";

$checks = [];

echo "✓ Bootstrap loaded\n";
echo "✓ Auth loaded\n";
echo "✓ Database connection established\n\n";

echo "Checking files...\n";
$files = [
    'models/PostModel.php',
    'models/CategoryModel.php',
    'models/TagModel.php',
    'ajax-handler.php',
    'helpers.php',
    'store.php',
    'update.php',
    'delete.php',
    'api/router.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    $exists = file_exists($path);
    echo ($exists ? '✓' : '✗') . " $file\n";
}

echo "\nChecking database tables...\n";
try {
    $tables = ['posts', 'categories', 'tags', 'posts_tags'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT 1 FROM $table LIMIT 1");
        echo "✓ Table '$table' exists\n";
    }
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
}

echo "\nTesting models...\n";
try {
    require_once __DIR__ . '/models/PostModel.php';
    require_once __DIR__ . '/models/CategoryModel.php';
    require_once __DIR__ . '/models/TagModel.php';
    
    $postModel = new PostModel($pdo);
    $categoryModel = new CategoryModel($pdo);
    $tagModel = new TagModel($pdo);
    
    $posts = $postModel->getAll(10, 0);
    $categories = $categoryModel->getAll();
    $tags = $tagModel->getAll();
    
    echo "✓ PostModel initialized (Found " . count($posts) . " posts)\n";
    echo "✓ CategoryModel initialized (Found " . count($categories) . " categories)\n";
    echo "✓ TagModel initialized (Found " . count($tags) . " tags)\n";
} catch (Exception $e) {
    echo "✗ Model error: " . $e->getMessage() . "\n";
}

echo "\nChecking directories...\n";
$dirs = [
    'uploads' => __DIR__ . '/uploads',
    'models' => __DIR__ . '/models',
    'api' => __DIR__ . '/api',
];

foreach ($dirs as $name => $path) {
    $exists = is_dir($path);
    echo ($exists ? '✓' : '✗') . " Directory: $name\n";
}

echo "\n=== Installation Test Complete ===\n";
echo "\nNext steps:\n";
echo "1. Go to /dashboard/index.php?view=blog.list\n";
echo "2. Create a test category\n";
echo "3. Create a test tag\n";
echo "4. Create a test post\n";
echo "5. Edit and delete the post\n";
echo "</pre>\n";
?>
