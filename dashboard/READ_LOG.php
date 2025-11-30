<?php
$lines = file(__DIR__ . '/security.log');
$last = array_slice($lines, -30);
echo "=== ÚLTIMAS 30 LÍNEAS DE security.log ===\n\n";
echo implode('', $last);
?>
