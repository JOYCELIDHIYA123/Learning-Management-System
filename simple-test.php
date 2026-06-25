<?php
/**
 * Simple Test Page
 * Visit: http://localhost/LMS/simple-test.php
 */

// Include config
require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>LMS Simple Test</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>body { padding: 20px; }</style>
</head>
<body>
<div class='container'>
    <h1>✓ LMS System Test</h1>";

// Test 1: Connection
echo "<h2>Test 1: Database Connection</h2>";
if ($mysqli->connect_error) {
    echo "<div class='alert alert-danger'>✗ Connection Failed: " . $mysqli->connect_error . "</div>";
} else {
    echo "<div class='alert alert-success'>✓ Connected to database</div>";
}

// Test 2: Get Courses
echo "<h2>Test 2: Get Courses</h2>";
$result = $mysqli->query("SELECT * FROM courses LIMIT 3");
if ($result) {
    $count = $result->num_rows;
    echo "<div class='alert alert-success'>✓ Found $count courses</div>";
    
    echo "<table class='table table-bordered'>";
    echo "<tr><th>ID</th><th>Title</th><th>Price</th></tr>";
    while ($course = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $course['id'] . "</td>";
        echo "<td>" . $course['title'] . "</td>";
        echo "<td>₹" . $course['price'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='alert alert-danger'>✗ Error getting courses: " . $mysqli->error . "</div>";
}

// Test 3: Get Users
echo "<h2>Test 3: Get Users</h2>";
$result = $mysqli->query("SELECT id, name, email, role FROM users LIMIT 3");
if ($result) {
    $count = $result->num_rows;
    echo "<div class='alert alert-success'>✓ Found $count users</div>";
    
    echo "<table class='table table-bordered'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
    while ($user = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='alert alert-danger'>✗ Error getting users: " . $mysqli->error . "</div>";
}

// Test 4: Test API
echo "<h2>Test 4: Test API Client</h2>";
echo "<p>API client should load below:</p>";
echo "<pre><code>&lt;script src='assets/js/lms-client.js'&gt;&lt;/script&gt;
&lt;script&gt;
  lmsAPI.getCourses().then(r =&gt; console.log('Courses:', r));
&lt;/script&gt;</code></pre>";

echo "<div class='alert alert-info'>
    <strong>✓ All tests complete!</strong><br>
    If all above are green: <a href='index.php'>Go to Homepage</a><br>
    If any are red: Copy error message and show me
</div>";

echo "</div></body></html>";
?>
