<?php
/**
 * LMS Setup Dashboard
 * Central hub for setup, testing, and documentation
 * Visit: http://localhost/LMS/setup_dashboard.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Setup Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .dashboard { max-width: 1200px; margin: 0 auto; }
        .header { color: white; text-align: center; margin-bottom: 50px; }
        .header h1 { font-size: 48px; font-weight: bold; margin-bottom: 10px; }
        .header p { font-size: 18px; opacity: 0.9; }
        .card-section { margin-bottom: 40px; }
        .card-section h2 { color: white; font-size: 28px; margin-bottom: 20px; }
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            display: flex;
            align-items: flex-start;
            gap: 20px;
        }
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        .info-card-icon {
            font-size: 40px;
            min-width: 50px;
            color: #667eea;
        }
        .info-card h3 { margin: 0 0 10px 0; color: #333; }
        .info-card p { margin: 0; color: #666; font-size: 14px; }
        .info-card .badge { margin-top: 10px; }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-ready { background: #d4edda; color: #155724; }
        .badge-setup { background: #fff3cd; color: #856404; }
        .badge-learn { background: #d1ecf1; color: #0c5460; }
        .row-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 20px; }
        .step-number { 
            display: inline-block;
            width: 40px; 
            height: 40px; 
            line-height: 40px;
            background: #667eea;
            color: white;
            border-radius: 50%;
            text-align: center;
            font-weight: bold;
            margin-right: 10px;
        }
        .quick-links {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .quick-links .list-group-item {
            border: none;
            border-bottom: 1px solid #f0f0f0;
            padding: 15px 0;
        }
        .quick-links .list-group-item:last-child {
            border-bottom: none;
        }
        .quick-links .list-group-item a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .quick-links .list-group-item a:hover {
            color: #764ba2;
        }
        .stats-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .stats-box .number { font-size: 36px; font-weight: bold; color: #667eea; }
        .stats-box .label { color: #666; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>

<div class="dashboard">

    <!-- Header -->
    <div class="header">
        <h1>🚀 LMS Setup Dashboard</h1>
        <p>Your Learning Management System is ready for development!</p>
    </div>

    <!-- Stats -->
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="stats-box">
                <div class="number">11</div>
                <div class="label">New Files Created</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-box">
                <div class="number">5</div>
                <div class="label">API Endpoints</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-box">
                <div class="number">∞</div>
                <div class="label">Possibilities</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-box">
                <div class="number">✓</div>
                <div class="label">Ready to Use</div>
            </div>
        </div>
    </div>

    <!-- Section 1: Get Started -->
    <div class="card-section">
        <h2><i class="bi bi-rocket-takeoff"></i> Quick Start (5 Steps)</h2>
        <div class="row-cards">
            <a href="setup_checklist.php" class="info-card" target="_blank">
                <div class="info-card-icon">✓</div>
                <div class="flex-grow-1">
                    <h3>Setup Checklist</h3>
                    <p>Follow interactive checklist to verify setup. Checks database, files, and connections.</p>
                    <span class="status-badge badge-setup">Setup</span>
                </div>
            </a>

            <a href="test_connection.php" class="info-card" target="_blank">
                <div class="info-card-icon">🔧</div>
                <div class="flex-grow-1">
                    <h3>Test Connection</h3>
                    <p>Diagnostic tool to verify database connection, tables, and sample data.</p>
                    <span class="status-badge badge-setup">Diagnose</span>
                </div>
            </a>

            <a href="api_examples.php" class="info-card" target="_blank">
                <div class="info-card-icon">🧪</div>
                <div class="flex-grow-1">
                    <h3>Try Examples</h3>
                    <p>Interactive page with live API examples. Test login, search, enrollment, etc.</p>
                    <span class="status-badge badge-learn">Learn</span>
                </div>
            </a>

            <a href="index.php" class="info-card" target="_blank">
                <div class="info-card-icon">🏠</div>
                <div class="flex-grow-1">
                    <h3>Your LMS</h3>
                    <p>Main LMS homepage. Browse courses, login, and access your LMS application.</p>
                    <span class="status-badge badge-ready">Ready</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Section 2: Documentation -->
    <div class="card-section">
        <h2><i class="bi bi-book"></i> Documentation</h2>
        <div class="quick-links">
            <div class="list-group-item">
                <a href="javascript:alert('Read START_HERE.md in text editor')">
                    <i class="bi bi-file-text"></i>
                    <span><strong>START_HERE.md</strong> - Begin here! Quick start guide</span>
                </a>
            </div>
            <div class="list-group-item">
                <a href="javascript:alert('Read README.md in text editor')">
                    <i class="bi bi-file-text"></i>
                    <span><strong>README.md</strong> - Overview and quick reference</span>
                </a>
            </div>
            <div class="list-group-item">
                <a href="javascript:alert('Read API_SETUP_GUIDE.md in text editor')">
                    <i class="bi bi-file-text"></i>
                    <span><strong>API_SETUP_GUIDE.md</strong> - Complete API documentation</span>
                </a>
            </div>
            <div class="list-group-item">
                <a href="javascript:alert('Read SETUP_COMPLETE.md in text editor')">
                    <i class="bi bi-file-text"></i>
                    <span><strong>SETUP_COMPLETE.md</strong> - Detailed setup information</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Section 3: What's New -->
    <div class="card-section">
        <h2><i class="bi bi-star"></i> What's New</h2>
        <div class="row-cards">
            <div class="info-card">
                <div class="info-card-icon">📡</div>
                <div class="flex-grow-1">
                    <h3>AJAX API Layer</h3>
                    <p><strong>3 new API endpoints</strong> in <code>ajax/</code> folder:</p>
                    <ul style="margin: 10px 0; padding-left: 20px; font-size: 13px;">
                        <li><code>ajax/auth.php</code> - Login/Register</li>
                        <li><code>ajax/courses.php</code> - Courses</li>
                        <li><code>ajax/user.php</code> - User operations</li>
                    </ul>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-icon">🎯</div>
                <div class="flex-grow-1">
                    <h3>JavaScript Client</h3>
                    <p><strong>Easy-to-use API client</strong> in <code>assets/js/</code>:</p>
                    <ul style="margin: 10px 0; padding-left: 20px; font-size: 13px;">
                        <li>lmsAPI.login(email, password)</li>
                        <li>lmsAPI.getCourses()</li>
                        <li>lmsAPI.enrollCourse(id)</li>
                    </ul>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-icon">🔐</div>
                <div class="flex-grow-1">
                    <h3>Response Helpers</h3>
                    <p><strong>Standardized JSON responses</strong> in <code>includes/</code>:</p>
                    <ul style="margin: 10px 0; padding-left: 20px; font-size: 13px;">
                        <li>Consistent error handling</li>
                        <li>CORS headers enabled</li>
                        <li>Input validation</li>
                    </ul>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-icon">📚</div>
                <div class="flex-grow-1">
                    <h3>Complete Docs</h3>
                    <p><strong>Full documentation included</strong>:</p>
                    <ul style="margin: 10px 0; padding-left: 20px; font-size: 13px;">
                        <li>API reference guide</li>
                        <li>Code examples</li>
                        <li>Setup instructions</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4: API Quick Reference -->
    <div class="card-section">
        <h2><i class="bi bi-lightning"></i> API Quick Reference</h2>
        <div class="quick-links">
            <h5 style="margin-bottom: 15px;">Include in your HTML:</h5>
            <div style="background: #f5f5f5; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <code>&lt;script src="assets/js/lms-client.js"&gt;&lt;/script&gt;</code>
            </div>

            <h5 style="margin: 20px 0 15px 0;">Common API Calls:</h5>
            <div class="list-group-item">
                <code>lmsAPI.getCourses(limit, offset)</code>
                <p style="margin: 5px 0 0 0; color: #999; font-size: 13px;">Get all courses</p>
            </div>
            <div class="list-group-item">
                <code>lmsAPI.searchCourses(query)</code>
                <p style="margin: 5px 0 0 0; color: #999; font-size: 13px;">Search for courses</p>
            </div>
            <div class="list-group-item">
                <code>lmsAPI.login(email, password)</code>
                <p style="margin: 5px 0 0 0; color: #999; font-size: 13px;">User login</p>
            </div>
            <div class="list-group-item">
                <code>lmsAPI.getEnrollments()</code>
                <p style="margin: 5px 0 0 0; color: #999; font-size: 13px;">Get user's courses (requires login)</p>
            </div>
            <div class="list-group-item">
                <code>lmsAPI.enrollCourse(courseId)</code>
                <p style="margin: 5px 0 0 0; color: #999; font-size: 13px;">Enroll in course (requires login)</p>
            </div>
        </div>
    </div>

    <!-- Section 5: Test Credentials -->
    <div class="card-section">
        <h2><i class="bi bi-lock"></i> Test Credentials</h2>
        <div class="quick-links">
            <table class="table table-sm" style="margin: 0;">
                <tr style="background: #f5f5f5;">
                    <th>Role</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Use For</th>
                </tr>
                <tr>
                    <td><span class="badge bg-danger">Admin</span></td>
                    <td><code>admin@lms.local</code></td>
                    <td><code>admin123</code></td>
                    <td>Admin dashboard</td>
                </tr>
                <tr>
                    <td><span class="badge bg-primary">Student</span></td>
                    <td><code>student@lms.local</code></td>
                    <td><code>student123</code></td>
                    <td>Learning & courses</td>
                </tr>
                <tr>
                    <td><span class="badge bg-success">Trainer</span></td>
                    <td><code>trainer@lms.local</code></td>
                    <td><code>trainer123</code></td>
                    <td>Create courses</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div style="text-align: center; color: white; margin-top: 50px; padding-bottom: 40px;">
        <h3>You're All Set! 🎉</h3>
        <p>Your LMS frontend and backend are fully connected.</p>
        <div style="margin-top: 20px;">
            <a href="setup_checklist.php" class="btn btn-light btn-lg me-3" target="_blank">Start Setup</a>
            <a href="api_examples.php" class="btn btn-light btn-lg" target="_blank">Try Examples</a>
        </div>
        <p style="margin-top: 30px; opacity: 0.7;">
            Questions? Check the documentation files or visit <code>api_examples.php</code>
        </p>
    </div>

</div>

</body>
</html>
