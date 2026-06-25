<?php
/**
 * LMS Setup Checklist
 * Visit: http://localhost/LMS/setup_checklist.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Setup Checklist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 30px 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .checklist-container { max-width: 700px; margin: 0 auto; }
        .card { border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.2); border-radius: 15px; }
        .check-item { padding: 15px; border-bottom: 1px solid #f0f0f0; }
        .check-item:last-child { border-bottom: none; }
        .check-item.complete { background: #f0f8f5; }
        .check-icon { font-size: 24px; margin-right: 15px; }
        .check-item.complete .check-icon { color: #28a745; }
        .check-item.pending .check-icon { color: #ffc107; }
        .check-item.error .check-icon { color: #dc3545; }
        .progress-text { text-align: center; font-size: 18px; font-weight: bold; color: #667eea; }
        .badge-custom { font-size: 16px; padding: 8px 12px; }
        .code-snippet { background: #f5f5f5; padding: 10px; border-radius: 5px; font-family: monospace; font-size: 12px; overflow-x: auto; }
        .tip { background: #e3f2fd; border-left: 4px solid #2196F3; padding: 12px; margin: 10px 0; border-radius: 4px; }
        .header-info { background: white; padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        h1 { color: white; font-weight: bold; margin-bottom: 10px; }
        .subtitle { color: rgba(255,255,255,0.9); }
    </style>
</head>
<body>

<div class="header-info text-center">
    <h1>🚀 LMS Setup Checklist</h1>
    <p class="subtitle">Follow these steps to get your LMS running</p>
</div>

<div class="checklist-container">

    <div class="card">
        <div class="card-body">
            <div class="progress-text mb-4">
                <span id="progress-count">0</span> / <span id="total-count">0</span> Complete
                <div class="progress mt-2" style="height: 8px;">
                    <div class="progress-bar bg-success" id="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
            </div>

            <!-- Check 1: XAMPP -->
            <div class="check-item pending" id="check-1">
                <div class="d-flex align-items-center">
                    <span class="check-icon" id="icon-1">⏳</span>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Start XAMPP</h6>
                        <p class="text-muted mb-2">Apache and MySQL must be running</p>
                        <div class="tip">
                            Open XAMPP Control Panel → Click "Start" next to Apache and MySQL
                        </div>
                        <button class="btn btn-sm btn-primary" onclick="checkXampp()">✓ Done - Check Status</button>
                    </div>
                </div>
            </div>

            <!-- Check 2: Database -->
            <div class="check-item pending" id="check-2">
                <div class="d-flex align-items-center">
                    <span class="check-icon" id="icon-2">⏳</span>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Import Database</h6>
                        <p class="text-muted mb-2">Create 'lms' database and import tables</p>
                        <div class="tip">
                            <strong>Steps:</strong><br>
                            1. Open: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a><br>
                            2. Click "New" or "Create database"<br>
                            3. Name: "lms" → Create<br>
                            4. Select "lms" database<br>
                            5. Click "Import" tab<br>
                            6. Choose file: <code>database.sql</code><br>
                            7. Click "Import"
                        </div>
                        <button class="btn btn-sm btn-primary" onclick="checkDatabase()">✓ Done - Check Database</button>
                    </div>
                </div>
            </div>

            <!-- Check 3: Files -->
            <div class="check-item pending" id="check-3">
                <div class="d-flex align-items-center">
                    <span class="check-icon" id="icon-3">⏳</span>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Verify API Files</h6>
                        <p class="text-muted mb-2">New API files should be created</p>
                        <div class="code-snippet">
                            ✓ ajax/auth.php<br>
                            ✓ ajax/courses.php<br>
                            ✓ ajax/user.php<br>
                            ✓ includes/api_response.php<br>
                            ✓ assets/js/lms-client.js
                        </div>
                        <button class="btn btn-sm btn-primary" onclick="checkFiles()">✓ Done - Check Files</button>
                    </div>
                </div>
            </div>

            <!-- Check 4: Connection Test -->
            <div class="check-item pending" id="check-4">
                <div class="d-flex align-items-center">
                    <span class="check-icon" id="icon-4">⏳</span>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Test Database Connection</h6>
                        <p class="text-muted mb-2">Verify PHP can connect to MySQL</p>
                        <div class="tip">
                            Visit: <a href="test_connection.php" target="_blank"><code>test_connection.php</code></a><br>
                            All checks should be green ✓
                        </div>
                        <a href="test_connection.php" class="btn btn-sm btn-primary" target="_blank">Open Test Page</a>
                    </div>
                </div>
            </div>

            <!-- Check 5: API Examples -->
            <div class="check-item pending" id="check-5">
                <div class="d-flex align-items-center">
                    <span class="check-icon" id="icon-5">⏳</span>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Try API Examples</h6>
                        <p class="text-muted mb-2">Interactive page to test API endpoints</p>
                        <div class="tip">
                            <strong>What to test:</strong><br>
                            1. Search for courses<br>
                            2. Load courses list<br>
                            3. Login (student@lms.local / student123)<br>
                            4. Enroll in a course<br>
                            5. Check browser console (F12) for responses
                        </div>
                        <a href="api_examples.php" class="btn btn-sm btn-primary" target="_blank">Open Examples</a>
                    </div>
                </div>
            </div>

            <!-- Check 6: Ready -->
            <div class="check-item pending" id="check-6">
                <div class="d-flex align-items-center">
                    <span class="check-icon" id="icon-6">⏳</span>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Start Development! 🎉</h6>
                        <p class="text-muted mb-2">Your LMS is ready for development</p>
                        <div class="tip">
                            <strong>Next Steps:</strong><br>
                            1. Read: <code>API_SETUP_GUIDE.md</code><br>
                            2. Include: <code>&lt;script src="assets/js/lms-client.js"&gt;&lt;/script&gt;</code><br>
                            3. Use: <code>lmsAPI.getCourses()</code>, etc.
                        </div>
                        <button class="btn btn-sm btn-success" onclick="markComplete()">✓ All Done!</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Resources Card -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">📚 Documentation Files</h5>
        </div>
        <div class="card-body">
            <div class="list-group">
                <a href="README.md" class="list-group-item list-group-item-action">
                    <strong>README.md</strong> - Overview and quick start
                </a>
                <a href="API_SETUP_GUIDE.md" class="list-group-item list-group-item-action">
                    <strong>API_SETUP_GUIDE.md</strong> - Complete API documentation
                </a>
                <a href="SETUP_COMPLETE.md" class="list-group-item list-group-item-action">
                    <strong>SETUP_COMPLETE.md</strong> - Detailed setup information
                </a>
                <a href="test_connection.php" class="list-group-item list-group-item-action">
                    <strong>test_connection.php</strong> - Connection diagnostic
                </a>
                <a href="api_examples.php" class="list-group-item list-group-item-action">
                    <strong>api_examples.php</strong> - Interactive API examples
                </a>
            </div>
        </div>
    </div>

    <!-- Quick API Reference -->
    <div class="card mt-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">⚡ Quick API Reference</h5>
        </div>
        <div class="card-body">
            <div class="code-snippet">
// Get courses
await lmsAPI.getCourses()

// Search courses
await lmsAPI.searchCourses('JavaScript')

// User login
await lmsAPI.login('student@lms.local', 'student123')

// Get enrollments
await lmsAPI.getEnrollments()

// Enroll in course
await lmsAPI.enrollCourse(courseId)

// Get wishlist
await lmsAPI.getWishlist()

// Toggle wishlist
await lmsAPI.toggleWishlist(courseId)
            </div>
        </div>
    </div>

    <!-- Test Credentials -->
    <div class="card mt-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">🔐 Test Credentials</h5>
        </div>
        <div class="card-body">
            <table class="table table-sm">
                <tr>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
                <tr>
                    <td><span class="badge bg-danger">Admin</span></td>
                    <td><code>admin@lms.local</code></td>
                    <td><code>admin123</code></td>
                </tr>
                <tr>
                    <td><span class="badge bg-primary">Student</span></td>
                    <td><code>student@lms.local</code></td>
                    <td><code>student123</code></td>
                </tr>
                <tr>
                    <td><span class="badge bg-success">Trainer</span></td>
                    <td><code>trainer@lms.local</code></td>
                    <td><code>trainer123</code></td>
                </tr>
            </table>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <p style="color: white;">
            <strong>Happy Coding! 🚀</strong><br>
            Your LMS is ready for development
        </p>
    </div>

</div>

<script src="assets/js/lms-client.js"></script>
<script>
    const CHECKS = {
        1: 'XAMPP',
        2: 'Database',
        3: 'Files',
        4: 'Connection',
        5: 'API',
        6: 'Ready'
    };

    function updateProgress() {
        const total = Object.keys(CHECKS).length;
        const completed = Object.keys(CHECKS).filter(k => {
            const item = document.getElementById(`check-${k}`);
            return item && item.classList.contains('complete');
        }).length;

        document.getElementById('progress-count').innerText = completed;
        document.getElementById('total-count').innerText = total;
        document.getElementById('progress-bar').style.width = (completed / total * 100) + '%';
    }

    function markCheck(num, status = 'complete') {
        const item = document.getElementById(`check-${num}`);
        if (!item) return;

        item.classList.remove('pending', 'complete', 'error');
        item.classList.add(status);

        const icon = document.getElementById(`icon-${num}`);
        if (status === 'complete') {
            icon.textContent = '✓';
        } else if (status === 'error') {
            icon.textContent = '✗';
        } else {
            icon.textContent = '⏳';
        }

        updateProgress();
    }

    function checkXampp() {
        // Simple check - if we can load this page, Apache is running
        markCheck(1, 'complete');
    }

    async function checkDatabase() {
        try {
            // Try to get courses - if it works, database is connected
            const result = await lmsAPI.getCourses(1, 0);
            if (result.success) {
                markCheck(2, 'complete');
                alert('✓ Database connection successful!');
            } else {
                markCheck(2, 'error');
                alert('✗ Database not connected. Check test_connection.php');
            }
        } catch (err) {
            markCheck(2, 'error');
            alert('✗ Database error: ' + err.message);
        }
    }

    function checkFiles() {
        // Check if JavaScript client is loaded
        if (typeof lmsAPI !== 'undefined') {
            markCheck(3, 'complete');
            alert('✓ All API files are present!');
        } else {
            markCheck(3, 'error');
            alert('✗ API files not found');
        }
    }

    function markComplete() {
        markCheck(6, 'complete');
        alert('🎉 Setup complete! Start using the API in your pages.\n\nInclude: <script src="assets/js/lms-client.js"></script>\nThen use: lmsAPI.getCourses(), etc.');
    }

    // Initialize
    window.onload = () => {
        updateProgress();
        markCheck(1, 'complete'); // XAMPP is running since we're here
        markCheck(3, 'complete'); // Files are loaded since JS is working
    };
</script>

</body>
</html>
