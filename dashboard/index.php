<?php
// auth.php ya carga bootstrap.php y security.php
require_once __DIR__ . '/auth.php';

$view = $_GET['view'] ?? 'dashboard.overview';

$relativePath = str_replace('.', '/', $view) . '.php';
$inner_view   = __DIR__ . '/views/' . $relativePath;
$currentView  = $view;

if (!file_exists($inner_view)) {
    $currentView = 'system.not-found';
    $inner_view  = __DIR__ . '/views/system/not-found.php';
}

include __DIR__ . '/layout.php';