<?php
/**
 * SETUP DATABASE - Crea las tablas necesarias si no existen
 * 
 * Uso:
 * 1. Accede a: http://tu-dominio.com/SETUP_DATABASE.php
 * 2. O ejecuta: php SETUP_DATABASE.php desde CLI
 * 3. Verifica los resultados
 * 4. IMPORTANTE: Elimina este archivo después de ejecutar
 */

require_once __DIR__ . '/dashboard/db.php';

// Array de scripts SQL a ejecutar
$sqlScripts = [
    'FAQs Table' => file_get_contents(__DIR__ . '/dashboard/sql/create_faq_table.sql'),
];

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Database Setup</title>
    <style>
        body { font-family: Arial; margin: 2rem; }
        .success { color: green; padding: 1rem; background: #e8f5e9; margin: 1rem 0; border-left: 4px solid green; }
        .error { color: red; padding: 1rem; background: #ffebee; margin: 1rem 0; border-left: 4px solid red; }
        .info { color: blue; padding: 1rem; background: #e3f2fd; margin: 1rem 0; border-left: 4px solid blue; }
        code { background: #f5f5f5; padding: 0.2rem 0.5rem; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>Database Setup Script</h1>";

try {
    foreach ($sqlScripts as $name => $sql) {
        if (empty($sql)) {
            echo "<div class='error'><strong>{$name}:</strong> SQL file is empty or not found</div>";
            continue;
        }

        // Split by semicolon and execute each statement
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            fn($stmt) => !empty($stmt)
        );

        foreach ($statements as $statement) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Check if error is about already existing (OK)
                if (strpos($e->getMessage(), 'already exists') !== false) {
                    echo "<div class='info'><strong>{$name}:</strong> Table already exists (OK)</div>";
                    continue;
                }
                throw $e;
            }
        }

        echo "<div class='success'><strong>{$name}:</strong> Successfully created/updated</div>";
    }

    // Verify tables exist
    echo "<h2>Verification</h2>";
    
    $tables = ['faqs', 'posts', 'categories', 'tags'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM {$table}");
            $stmt->execute();
            $result = $stmt->fetch();
            echo "<div class='info'><code>{$table}</code>: {$result['cnt']} rows</div>";
        } catch (PDOException $e) {
            echo "<div class='error'><code>{$table}</code>: TABLE NOT FOUND</div>";
        }
    }

    echo "<div class='success'><strong>Setup completed successfully!</strong></div>";
    echo "<div class='info'>IMPORTANT: Delete this file (SETUP_DATABASE.php) after running!</div>";

} catch (Exception $e) {
    echo "<div class='error'><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</body></html>";
?>
