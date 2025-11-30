<?php
session_start();

echo "Testing session functionality...\n";

// Test 1: Create session
$_SESSION['logged'] = true;
echo "Session created: " . (isset($_SESSION['logged']) ? 'true' : 'false') . "\n";

// Test 2: Check session exists
echo "Session exists: " . (isset($_SESSION['logged']) ? 'true' : 'false') . "\n";

// Test 3: Destroy session
session_destroy();
echo "Session destroyed: " . (isset($_SESSION['logged']) ? 'true' : 'false') . "\n";

// Test 4: Verify session is gone
echo "Session after destroy: " . (isset($_SESSION['logged']) ? 'true' : 'false') . "\n";
?>