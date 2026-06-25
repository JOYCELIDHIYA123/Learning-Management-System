<?php
/**
 * Test Connection Script
 * Place this in your LMS root and visit: http://localhost/LMS/test_connection.php
 */

require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>body { padding: 20px; }</style>
</head>
<body>
<div class='container'>
<h1>LMS Connection Test</h1>";

// Test 1: Database Connection
echo "<div class='card mb-3'><div class='card-body'>";
echo "<h5 class='card-title'>✓ Database Connection</h5>";

if ($mysqli->connect_error) {
    echo "<p class='text-danger'><strong>FAILED:</strong> " . htmlspecialchars($mysqli->connect_error) . "</p>";
} else {
    echo "<p class='text-success'><strong>SUCCESS</strong> - Connected to: " . DB_NAME . "@" . DB_HOST . "</p>";
}

echo "</div></div>";

// Test 2: Tables
echo "<div class='card mb-3'><div class='card-body'>";
echo "<h5 class='card-title'>✓ Database Tables</h5>";

$tables = ['users', 'courses', 'enrollments', 'lessons', 'progress'];
$result = $mysqli->query("SHOW TABLES");

$existing_tables = [];
while ($row = $result->fetch_row()) {
    $existing_tables[] = $row[0];
}

echo "<p>Required tables: <strong>" . implode(", ", $tables) . "</strong></p>";
echo "<p>Existing tables: <strong>" . (count($existing_tables) > 0 ? implode(", ", $existing_tables) : "NONE") . "</strong></p>";

if (count($existing_tables) >= 5) {
    echo "<p class='text-success'>All tables created ✓</p>";
} else {
    echo "<p class='text-warning'><strong>⚠ Missing tables.</strong> Import database.sql in phpMyAdmin</p>";
}

echo "</div></div>";

// Test 3: Sample Data
echo "<div class='card mb-3'><div class='card-body'>";
echo "<h5 class='card-title'>✓ Sample Data</h5>";

$user_count = $mysqli->query("SELECT COUNT(*) as count FROM users")->fetch_assoc();
$course_count = $mysqli->query("SELECT COUNT(*) as count FROM courses")->fetch_assoc();

echo "<p>Users: <strong>" . $user_count['count'] . "</strong></p>";
echo "<p>Courses: <strong>" . $course_count['count'] . "</strong></p>";

if ($user_count['count'] >= 3 && $course_count['count'] >= 3) {
    echo "<p class='text-success'>Sample data loaded ✓</p>";
} else {
    echo "<p class='text-warning'><strong>⚠ Import database.sql to load sample data</strong></p>";
}

echo "</div></div>";

// Test 4: API Files
echo "<div class='card mb-3'><div class='card-body'>";
echo "<h5 class='card-title'>✓ API Files</h5>";

$api_files = [
    'ajax/auth.php' => 'Authentication',
    'ajax/courses.php' => 'Courses',
    'ajax/user.php' => 'User & Enrollment',
    'includes/api_response.php' => 'Response Helper',
    'assets/js/lms-client.js' => 'JavaScript Client'
];

foreach ($api_files as $file => $label) {
    $path = __DIR__ . '/' . $file;
    $exists = file_exists($path);
    $icon = $exists ? '✓' : '✗';
    $class = $exists ? 'text-success' : 'text-danger';
    echo "<p class='{$class}'>{$icon} {$label}: <code>{$file}</code></p>";
}

echo "</div></div>";

// Test 5: Quick Test
echo "<div class='card mb-3'><div class='card-body'>";
echo "<h5 class='card-title'>✓ Quick Tests</h5>";

// Get sample user
$user = $mysqli->query("SELECT id, name, email, role FROM users LIMIT 1")->fetch_assoc();
echo "<p><strong>Sample User:</strong></p>";
echo "<pre>" . json_encode($user, JSON_PRETTY_PRINT) . "</pre>";

// Get sample course
$course = $mysqli->query("SELECT id, title, price FROM courses LIMIT 1")->fetch_assoc();
echo "<p><strong>Sample Course:</strong></p>";
echo "<pre>" . json_encode($course, JSON_PRETTY_PRINT) . "</pre>";

echo "</div></div>";

echo "</div></body></html>";
?>
