<?php
/**
 * Example: Using AJAX API with PHP Sessions
 * This shows how to combine traditional PHP with new AJAX API
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS API Integration Example</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; background: #f8f9fa; }
        .card { margin-bottom: 20px; }
        .code-block { background: #f5f5f5; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .demo-section { margin: 30px 0; }
    </style>
</head>
<body>

<div class="container">
    <h1 class="mb-4">LMS API Integration Examples</h1>

    <!-- Example 1: Course Search -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Example 1: Course Search</h5>
        </div>
        <div class="card-body">
            <input type="text" id="search-input" class="form-control mb-3" placeholder="Search for courses...">
            <div id="search-results"></div>
            
            <div class="code-block mt-3">
                <strong>JavaScript Code:</strong>
                <pre>document.getElementById('search-input').addEventListener('keyup', async (e) => {
    const query = e.target.value;
    if (query.length < 2) return;
    
    const result = await lmsAPI.searchCourses(query);
    if (result.success) {
        // Display results
        console.log(result.data.courses);
    }
});</pre>
            </div>
        </div>
    </div>

    <!-- Example 2: Course Listing -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Example 2: Course Listing</h5>
        </div>
        <div class="card-body">
            <button class="btn btn-sm btn-outline-success mb-3" onclick="loadCourses()">Load Courses</button>
            <div id="courses-list"></div>
            
            <div class="code-block mt-3">
                <strong>JavaScript Code:</strong>
                <pre>async function loadCourses() {
    const result = await lmsAPI.getCourses(10, 0);
    if (result.success) {
        const courses = result.data.courses;
        // Render courses
    }
}</pre>
            </div>
        </div>
    </div>

    <!-- Example 3: Login Form -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Example 3: Login with AJAX</h5>
        </div>
        <div class="card-body">
            <form id="login-form" onsubmit="handleLogin(event)">
                <div class="mb-3">
                    <label class="form-label">Email (use: student@lms.local)</label>
                    <input type="email" id="login-email" class="form-control" value="student@lms.local" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password (use: student123)</label>
                    <input type="password" id="login-password" class="form-control" value="student123" required>
                </div>
                <button type="submit" class="btn btn-info">Login</button>
            </form>
            
            <div class="code-block mt-3">
                <strong>JavaScript Code:</strong>
                <pre>async function handleLogin(e) {
    e.preventDefault();
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    
    const result = await lmsAPI.login(email, password);
    if (result.success) {
        showSuccess('Logged in as ' + result.data.name);
        sessionStorage.setItem('user', JSON.stringify(result.data));
    }
}</pre>
            </div>
        </div>
    </div>

    <!-- Example 4: User Dashboard -->
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Example 4: User Dashboard (After Login)</h5>
        </div>
        <div class="card-body">
            <button class="btn btn-sm btn-outline-warning mb-3" onclick="loadUserDashboard()">Load My Dashboard</button>
            <div id="dashboard-content"></div>
            
            <div class="code-block mt-3">
                <strong>JavaScript Code:</strong>
                <pre>async function loadUserDashboard() {
    try {
        const profile = await lmsAPI.getProfile();
        const enrollments = await lmsAPI.getEnrollments();
        
        if (profile.success && enrollments.success) {
            // Display user data and enrollments
            console.log('User:', profile.data);
            console.log('Enrollments:', enrollments.data.enrollments);
        }
    } catch (err) {
        showError('Must login first: ' + err.message);
    }
}</pre>
            </div>
        </div>
    </div>

    <!-- Example 5: Enrollment -->
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Example 5: Enroll in Course</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Course ID:</label>
                <input type="number" id="enroll-course-id" class="form-control" value="1" min="1">
            </div>
            <button class="btn btn-sm btn-outline-danger" onclick="enrollInCourse()">Enroll Me</button>
            
            <div class="code-block mt-3">
                <strong>JavaScript Code:</strong>
                <pre>async function enrollInCourse() {
    const courseId = parseInt(document.getElementById('enroll-course-id').value);
    
    try {
        const result = await lmsAPI.enrollCourse(courseId);
        if (result.success) {
            showSuccess('Successfully enrolled!');
        }
    } catch (err) {
        showError('Enrollment failed: ' + err.message);
    }
}</pre>
            </div>
        </div>
    </div>

    <!-- Example 6: Wishlist -->
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Example 6: Wishlist Toggle</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Course ID:</label>
                <input type="number" id="wishlist-course-id" class="form-control" value="2" min="1">
            </div>
            <button class="btn btn-sm btn-outline-secondary" onclick="toggleWishlist()">Toggle Wishlist</button>
            
            <div class="code-block mt-3">
                <strong>JavaScript Code:</strong>
                <pre>async function toggleWishlist() {
    const courseId = parseInt(document.getElementById('wishlist-course-id').value);
    
    const result = await lmsAPI.toggleWishlist(courseId);
    if (result.success) {
        const msg = result.data.added ? 'Added to' : 'Removed from';
        showSuccess(msg + ' wishlist');
    }
}</pre>
            </div>
        </div>
    </div>

    <!-- Testing Console -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Console Output</h5>
        </div>
        <div class="card-body">
            <div id="console-output" style="background: #1e1e1e; color: #d4d4d4; padding: 15px; border-radius: 5px; font-family: monospace; max-height: 300px; overflow-y: auto;">
                <p>Open browser Console (F12) to see API responses...</p>
            </div>
            <button class="btn btn-sm btn-outline-dark mt-3" onclick="clearConsole()">Clear Console</button>
        </div>
    </div>

</div>

<!-- Include the LMS API Client -->
<script src="assets/js/lms-client.js"></script>

<script>
// Enhanced console logging
const consoleDiv = document.getElementById('console-output');
const originalLog = console.log;

console.log = function(...args) {
    originalLog.apply(console, args);
    const msg = args.map(arg => 
        typeof arg === 'object' ? JSON.stringify(arg, null, 2) : String(arg)
    ).join(' ');
    consoleDiv.innerHTML += '<p>' + escapeHtml(msg) + '</p>';
    consoleDiv.scrollTop = consoleDiv.scrollHeight;
};

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function clearConsole() {
    consoleDiv.innerHTML = '<p>Console cleared...</p>';
}

// Example functions
async function loadCourses() {
    console.log('📚 Loading courses...');
    const result = await lmsAPI.getCourses(5, 0);
    console.log('Courses:', result.data.courses);
}

async function handleLogin(e) {
    e.preventDefault();
    console.log('🔐 Attempting login...');
    
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    
    try {
        const result = await lmsAPI.login(email, password);
        console.log('✅ Login successful!', result.data);
        sessionStorage.setItem('user', JSON.stringify(result.data));
    } catch (err) {
        console.log('❌ Login failed:', err.message);
    }
}

async function loadUserDashboard() {
    console.log('👤 Loading user dashboard...');
    try {
        const profile = await lmsAPI.getProfile();
        const enrollments = await lmsAPI.getEnrollments();
        
        console.log('User Profile:', profile.data);
        console.log('User Enrollments:', enrollments.data.enrollments);
    } catch (err) {
        console.log('❌ Error:', err.message);
    }
}

async function enrollInCourse() {
    const courseId = parseInt(document.getElementById('enroll-course-id').value);
    console.log('📝 Enrolling in course:', courseId);
    
    try {
        const result = await lmsAPI.enrollCourse(courseId);
        console.log('✅ Enrollment successful!', result.data);
    } catch (err) {
        console.log('❌ Enrollment failed:', err.message);
    }
}

async function toggleWishlist() {
    const courseId = parseInt(document.getElementById('wishlist-course-id').value);
    console.log('❤️ Toggling wishlist for course:', courseId);
    
    try {
        const result = await lmsAPI.toggleWishlist(courseId);
        console.log('✅ Wishlist updated!', result.data);
    } catch (err) {
        console.log('❌ Error:', err.message);
    }
}

// Search courses
document.getElementById('search-input').addEventListener('keyup', async (e) => {
    const query = e.target.value;
    if (query.length < 2) {
        document.getElementById('search-results').innerHTML = '';
        return;
    }
    
    console.log('🔍 Searching:', query);
    const result = await lmsAPI.searchCourses(query);
    
    if (result.success && result.data.courses.length > 0) {
        const html = result.data.courses.map(c => `
            <div class="card mb-2">
                <div class="card-body">
                    <h6>${c.title}</h6>
                    <small class="text-muted">${c.description.substring(0, 80)}...</small>
                </div>
            </div>
        `).join('');
        document.getElementById('search-results').innerHTML = html;
    } else {
        document.getElementById('search-results').innerHTML = '<p class="text-muted">No courses found</p>';
    }
});

console.log('💡 LMS API Example Page Ready!');
console.log('Try the examples above or use lmsAPI in console...');
</script>

</body>
</html>
