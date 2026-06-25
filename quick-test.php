<?php
// ABSOLUTE MINIMAL TEST
echo "<!DOCTYPE html>
<html>
<head>
    <title>PHP Test</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .pass { background: #90EE90; padding: 20px; border-radius: 5px; margin: 10px 0; }
        .fail { background: #FFB6C6; padding: 20px; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🔧 PHP Execution Test</h1>";

// Test 1: PHP Working
echo "<div class='pass'>✓ PHP is executing (you see this)</div>";

// Test 2: Can include config
echo "<p>Testing config.php...</p>";
if (@include_once 'config.php') {
    echo "<div class='pass'>✓ config.php loaded</div>";
} else {
    echo "<div class='fail'>✗ config.php NOT found</div>";
}

// Test 3: Can connect to database
echo "<p>Testing database connection...</p>";
$test = @new mysqli('localhost', 'root', '', 'lms');
if ($test && !$test->connect_error) {
    echo "<div class='pass'>✓ Database connected</div>";
    
    // Test query
    $r = $test->query("SELECT COUNT(*) as c FROM courses");
    if ($r) {
        $row = $r->fetch_assoc();
        echo "<div class='pass'>✓ Courses table accessible - found " . $row['c'] . " courses</div>";
    }
    $test->close();
} else {
    echo "<div class='fail'>✗ Database connection FAILED</div>";
}

// Test 4: Can include header
echo "<p>Testing includes/header.php...</p>";
if (file_exists('includes/header.php')) {
    echo "<div class='pass'>✓ includes/header.php exists</div>";
} else {
    echo "<div class='fail'>✗ includes/header.php NOT found</div>";
}

// Test 5: Can include footer
echo "<p>Testing includes/footer.php...</p>";
if (file_exists('includes/footer.php')) {
    echo "<div class='pass'>✓ includes/footer.php exists</div>";
} else {
    echo "<div class='fail'>✗ includes/footer.php NOT found</div>";
}

// Test 6: JavaScript client
echo "<p>Testing assets/js/lms-client.js...</p>";
if (file_exists('assets/js/lms-client.js')) {
    echo "<div class='pass'>✓ assets/js/lms-client.js exists</div>";
} else {
    echo "<div class='fail'>✗ assets/js/lms-client.js NOT found</div>";
}

echo "<h2>Summary</h2>";
echo "<p>If all above are GREEN, the problem is in index.php itself.</p>";
echo "<p><a href='index.php' style='font-size: 18px;'>← Go back to index.php</a></p>";
echo "</body></html>";
?>
