<?php
echo "=== FAQ System Migration Verification ===\n\n";

$checks = [];

echo "1. Checking modified files exist...\n";
$files = [
    'dashboard/faq/index.php' => 'FAQ List',
    'dashboard/faq/create.php' => 'Create Form',
    'dashboard/faq/store.php' => 'Store (Create Handler)',
    'dashboard/faq/edit.php' => 'Edit Form',
    'dashboard/faq/update.php' => 'Update (Edit Handler)',
    'dashboard/faq/delete.php' => 'Delete Handler',
    'faq_feed.php' => 'Landing Page Feed',
    'dashboard/db.php' => 'Database Connection',
];

foreach ($files as $file => $desc) {
    if (file_exists($file)) {
        echo "✓ $file ($desc)\n";
        $checks[] = true;
    } else {
        echo "✗ MISSING: $file ($desc)\n";
        $checks[] = false;
    }
}

echo "\n2. Checking for PDO usage in modified files...\n";
$pdo_files = [
    'dashboard/faq/index.php',
    'dashboard/faq/store.php',
    'dashboard/faq/edit.php',
    'dashboard/faq/update.php',
    'dashboard/faq/delete.php',
    'faq_feed.php',
];

foreach ($pdo_files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        if (strpos($content, 'require_once') !== false && strpos($content, 'db.php') !== false) {
            if (strpos($content, 'pdo->prepare') !== false || strpos($content, '$pdo')) {
                echo "✓ $file uses PDO\n";
                $checks[] = true;
            } else {
                echo "✗ $file missing PDO queries\n";
                $checks[] = false;
            }
        } else {
            echo "✗ $file missing db.php require\n";
            $checks[] = false;
        }
    }
}

echo "\n3. Checking database connection...\n";
try {
    require_once 'dashboard/db.php';
    echo "✓ Database connection successful\n";
    $checks[] = true;
    
    echo "\n4. Checking if faqs table exists...\n";
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM faqs");
        $count = $stmt->fetchColumn();
        echo "✓ FAQs table exists (" . intval($count) . " records)\n";
        $checks[] = true;
    } catch (PDOException $e) {
        echo "✗ FAQs table not found - Run this SQL:\n";
        echo "   CREATE TABLE IF NOT EXISTS faqs (\n";
        echo "       id INT AUTO_INCREMENT PRIMARY KEY,\n";
        echo "       question TEXT NOT NULL,\n";
        echo "       answer TEXT NOT NULL,\n";
        echo "       status ENUM('published','draft') DEFAULT 'published',\n";
        echo "       created_at DATETIME DEFAULT CURRENT_TIMESTAMP,\n";
        echo "       updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP\n";
        echo "   );\n";
        $checks[] = false;
    }
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    $checks[] = false;
}

echo "\n5. Checking migration files...\n";
if (is_dir('dashboard/migrations') && file_exists('dashboard/migrations/001_create_faqs_table.sql')) {
    echo "✓ Migration files present\n";
    $checks[] = true;
} else {
    echo "✗ Migration directory or SQL file missing\n";
    $checks[] = false;
}

echo "\n" . str_repeat("=", 40) . "\n";
$total = count($checks);
$passed = array_sum($checks);
echo "Results: $passed/$total checks passed\n";

if ($passed === $total) {
    echo "✓ All checks passed! System is ready.\n";
} else {
    echo "✗ Some checks failed. Review the items above.\n";
}
echo str_repeat("=", 40) . "\n";
?>
