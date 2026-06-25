<?php
/**
 * LMS Diagnostic Tool
 * Visit: http://localhost/LMS/diagnose.php
 * This helps identify what's wrong with your setup
 */
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .pass { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .fail { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .solution { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin: 15px 0; }
        h2 { margin-top: 30px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🔧 LMS Diagnostic Tool</h1>
    <p>This page helps identify issues with your LMS setup.</p>

    <?php
    // TEST 1: PHP Version
    echo "<h2>1. PHP Version</h2>";
    echo "<div class='info'>PHP Version: " . phpversion() . "</div>";
    if (version_compare(phpversion(), '7.0.0', '>=')) {
        echo "<div class='pass'>✓ PHP version is compatible</div>";
    } else {
        echo "<div class='fail'>✗ PHP version too old (need 7.0+)</div>";
    }

    // TEST 2: MySQLi Extension
    echo "<h2>2. MySQLi Extension</h2>";
    if (extension_loaded('mysqli')) {
        echo "<div class='pass'>✓ MySQLi extension loaded</div>";
    } else {
        echo "<div class='fail'>✗ MySQLi extension NOT loaded</div>";
        echo "<div class='solution'>
            <strong>Fix:</strong> Edit C:\\xampp\\php\\php.ini
            <br>Find: ;extension=mysqli
            <br>Change to: extension=mysqli (remove semicolon)
            <br>Restart Apache
        </div>";
    }

    // TEST 3: MySQL Server Connection (no database)
    echo "<h2>3. MySQL Server Connection</h2>";
    $conn_test = @mysqli_connect('localhost', 'root', '');
    if ($conn_test) {
        echo "<div class='pass'>✓ Connected to MySQL Server</div>";
        mysqli_close($conn_test);
    } else {
        echo "<div class='fail'>✗ FAILED to connect to MySQL</div>";
        echo "<div class='solution'>
            <strong>Fix:</strong>
            <ol>
                <li>Open XAMPP Control Panel</li>
                <li>Click START on MySQL</li>
                <li>Wait for GREEN indicator</li>
                <li>Refresh this page</li>
            </ol>
        </div>";
    }

    // TEST 4: Database "lms" Exists
    echo "<h2>4. Database 'lms' Exists</h2>";
    $conn_db = @mysqli_connect('localhost', 'root', '', 'lms');
    if ($conn_db) {
        echo "<div class='pass'>✓ Database 'lms' exists and accessible</div>";
        
        // TEST 5: Tables in Database
        echo "<h2>5. Tables in Database</h2>";
        $result = mysqli_query($conn_db, "SHOW TABLES");
        $count = mysqli_num_rows($result);
        
        if ($count > 0) {
            echo "<div class='pass'>✓ Found $count tables</div>";
            echo "<h4>Tables found:</h4>";
            echo "<ul>";
            
            $tables = [];
            while ($row = mysqli_fetch_array($result)) {
                echo "<li>" . $row[0] . "</li>";
                $tables[] = $row[0];
            }
            echo "</ul>";
            
            // Check for specific required tables
            $required = ['users', 'courses', 'enrollments', 'lessons', 'progress'];
            $missing = array_diff($required, $tables);
            
            if (empty($missing)) {
                echo "<div class='pass'>✓ All required tables exist</div>";
            } else {
                echo "<div class='fail'>✗ Missing tables: " . implode(', ', $missing) . "</div>";
                echo "<div class='solution'>
                    <strong>Fix:</strong> Import database.sql
                    <ol>
                        <li>Open http://localhost/phpmyadmin</li>
                        <li>Select 'lms' database</li>
                        <li>Click 'Import' tab</li>
                        <li>Choose file: database.sql</li>
                        <li>Click Import</li>
                    </ol>
                </div>";
            }
        } else {
            echo "<div class='fail'>✗ No tables in database!</div>";
            echo "<div class='solution'>
                <strong>Fix:</strong> Import database.sql file
                <ol>
                    <li>Open http://localhost/phpmyadmin</li>
                    <li>Select 'lms' database</li>
                    <li>Click 'Import' tab</li>
                    <li>Browse to: C:\\xampp\\htdocs\\LMS\\database.sql</li>
                    <li>Click 'Import' button</li>
                    <li>Wait for 'Import successful' message</li>
                </ol>
            </div>";
        }
        
        // TEST 6: Sample Data
        echo "<h2>6. Sample Data</h2>";
        $user_count = mysqli_fetch_assoc(mysqli_query($conn_db, "SELECT COUNT(*) as count FROM users"));
        $course_count = mysqli_fetch_assoc(mysqli_query($conn_db, "SELECT COUNT(*) as count FROM courses"));
        
        echo "<div class='info'>Users in database: " . $user_count['count'] . "</div>";
        echo "<div class='info'>Courses in database: " . $course_count['count'] . "</div>";
        
        if ($user_count['count'] > 0 && $course_count['count'] > 0) {
            echo "<div class='pass'>✓ Sample data loaded</div>";
        } else {
            echo "<div class='fail'>✗ No sample data</div>";
            echo "<div class='solution'>
                Re-import database.sql to load sample data
            </div>";
        }
        
        mysqli_close($conn_db);
    } else {
        echo "<div class='fail'>✗ Database 'lms' does NOT exist</div>";
        echo "<div class='solution'>
            <strong>Fix:</strong> Create database
            <ol>
                <li>Open http://localhost/phpmyadmin</li>
                <li>Click 'New' on left sidebar</li>
                <li>Type: lms</li>
                <li>Click 'Create'</li>
                <li>Then import database.sql</li>
            </ol>
        </div>";
    }

    // TEST 7: Config File
    echo "<h2>7. Config File Settings</h2>";
    require 'config.php';
    
    echo "<div class='info'>";
    echo "DB_HOST: " . DB_HOST . "<br>";
    echo "DB_USER: " . DB_USER . "<br>";
    echo "DB_PASS: " . (DB_PASS ? "***" : "(empty)") . "<br>";
    echo "DB_NAME: " . DB_NAME . "<br>";
    echo "</div>";
    
    if (DB_HOST == 'localhost' && DB_USER == 'root' && DB_NAME == 'lms') {
        echo "<div class='pass'>✓ Config settings look correct</div>";
    } else {
        echo "<div class='fail'>✗ Config settings may be wrong</div>";
    }

    // TEST 8: Files
    echo "<h2>8. Required Files</h2>";
    $files = [
        'index.php',
        'config.php',
        'database.sql',
        'ajax/auth.php',
        'ajax/courses.php',
        'ajax/user.php',
        'includes/api_response.php',
        'assets/js/lms-client.js'
    ];
    
    foreach ($files as $file) {
        $path = __DIR__ . '/' . $file;
        if (file_exists($path)) {
            echo "<div class='pass'>✓ " . $file . "</div>";
        } else {
            echo "<div class='fail'>✗ " . $file . " NOT FOUND</div>";
        }
    }

    // TEST 9: Can Connect Using config.php
    echo "<h2>9. Test config.php Connection</h2>";
    $test_mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($test_mysqli->connect_error) {
        echo "<div class='fail'>✗ Connection Error: " . $test_mysqli->connect_error . "</div>";
        echo "<div class='solution'>
            Check your config.php settings match XAMPP
        </div>";
    } else {
        echo "<div class='pass'>✓ config.php connection working!</div>";
        $test_mysqli->close();
    }

    // FINAL RESULT
    echo "<h2>📊 Final Status</h2>";
    
    $all_pass = true;
    if (!extension_loaded('mysqli')) $all_pass = false;
    if (!$conn_test) $all_pass = false;
    if (!$conn_db) $all_pass = false;
    if ($count == 0) $all_pass = false;
    
    if ($all_pass) {
        echo "<div class='pass' style='font-size: 18px; font-weight: bold;'>
            ✓ ALL SYSTEMS GO! 🚀
            <br>Your LMS should be working!
            <br>Visit: <a href='http://localhost/LMS/'>http://localhost/LMS/</a>
        </div>";
    } else {
        echo "<div class='fail' style='font-size: 18px; font-weight: bold;'>
            ✗ SOME ISSUES FOUND
            <br>Follow the solutions above to fix
        </div>";
    }

    ?>

</div>

</body>
</html>
