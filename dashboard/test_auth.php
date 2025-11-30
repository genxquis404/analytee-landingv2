<?php
require_once 'auth.php';
echo 'Auth check: ' . (isset($_SESSION['logged']) ? 'LOGGED_IN' : 'NOT_LOGGED_IN') . PHP_EOL;
?>