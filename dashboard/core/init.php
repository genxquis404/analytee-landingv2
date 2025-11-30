<?php
$requiredDirs = [
    __DIR__ . '/../logs',
    __DIR__ . '/../blog/uploads',
];

foreach ($requiredDirs as $dir) {
    if (!is_dir($dir)) {
        if (!@mkdir($dir, 0755, true)) {
            error_log("No se pudo crear directorio: $dir");
        }
    }
}

@chmod(__DIR__ . '/../logs', 0755);
@chmod(__DIR__ . '/../blog/uploads', 0755);
?>
