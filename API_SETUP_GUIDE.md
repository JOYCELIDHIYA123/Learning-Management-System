# LMS Frontend-Backend Connection Guide

## Quick Setup

Your LMS now has a complete **AJAX API layer** for frontend-backend communication!

### 1. **Database Setup**
```bash
# Open phpMyAdmin
http://localhost/phpmyadmin

# Import database.sql to create tables and sample data
```

### 2. **Start XAMPP**
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**
- Access: `http://localhost/LMS/`

### 3. **Include JavaScript Library**
Add this to your HTML files:
```html
<script src="assets/js/lms-client.js"></script>
```

---

## API Endpoints Overview

### Authentication

#### Login
```javascript
const result = await lmsAPI.login(email, password);
// Returns: { user_id, name, role, redirect }
```

#### Register
```javascript
const result = await lmsAPI.register(name, email, password, role);
// role: 'student' or 'trainer'
```

---

### Courses

#### Get all courses (paginated)
```javascript
const result = await lmsAPI.getCourses(limit = 10, offset = 0);
// Returns: { courses: [], total, limit, offset }
```

#### Search courses
```javascript
const result = await lmsAPI.searchCourses('Web Development');
// Returns: { courses: [] }
```

#### Get course details with lessons
```javascript
const result = await lmsAPI.getCourseDetail(courseId);
// Returns: course object with lessons array
```

---

### User Operations (Requires Login)

#### Get user profile
```javascript
const result = await lmsAPI.getProfile();
// Returns: { id, name, email, role, status, created_at }
```

#### Get user's enrollments
```javascript
const result = await lmsAPI.getEnrollments();
// Returns: { enrollments: [] } with progress tracking
```

#### Get user's wishlist
```javascript
const result = await lmsAPI.getWishlist();
// Returns: { wishlist: [] }
```

#### Enroll in a course
```javascript
const result = await lmsAPI.enrollCourse(courseId);
// Returns: { course_id }
```

#### Toggle wishlist
```javascript
const result = await lmsAPI.toggleWishlist(courseId);
// Returns: { added: true/false }
```

---

## Complete Example: Login & Load Dashboard

```html
<!DOCTYPE html>
<html>
<head>
    <script src="assets/js/lms-client.js"></script>
</head>
<body>

<div id="login-form">
    <input type="email" id="email" placeholder="Email">
    <input type="password" id="password" placeholder="Password">
    <button onclick="handleLogin()">Login</button>
</div>

<div id="dashboard" style="display:none;">
    <h2>My Courses</h2>
    <div id="enrollments"></div>
</div>

<script>
async function handleLogin() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const result = await lmsAPI.login(email, password);
        
        if (result.success) {
            showSuccess('Login successful!');
            
            // Save user info
            sessionStorage.setItem('user', JSON.stringify(result.data));
            
            // Load dashboard
            setTimeout(() => {
                loadDashboard();
            }, 1000);
        }
    } catch (err) {
        showError(err.message);
    }
}

async function loadDashboard() {
    try {
        const result = await lmsAPI.getEnrollments();
        
        if (result.success && result.data.enrollments.length > 0) {
            const html = result.data.enrollments.map(e => `
                <div class="course-card">
                    <h4>${e.title}</h4>
                    <div class="progress">
                        <div class="progress-bar" style="width: ${e.progress}%"></div>
                    </div>
                    <p>${e.progress}% Complete</p>
                </div>
            `).join('');
            
            document.getElementById('enrollments').innerHTML = html;
        }
        
        document.getElementById('login-form').style.display = 'none';
        document.getElementById('dashboard').style.display = 'block';
    } catch (err) {
        showError('Failed to load dashboard');
    }
}
</script>

</body>
</html>
```

---

## Example: Search & Display Courses

```html
<input type="text" id="search-box" placeholder="Search courses...">
<div id="results"></div>

<script>
document.getElementById('search-box').addEventListener('keyup', async (e) => {
    const query = e.target.value;
    
    if (query.length < 2) return;
    
    try {
        const result = await lmsAPI.searchCourses(query);
        
        if (result.success) {
            const html = result.data.courses.map(course => `
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>${course.title}</h5>
                        <p>${course.description.substring(0, 100)}...</p>
                        <button onclick="enrollCourse(${course.id})">Enroll</button>
                    </div>
                </div>
            `).join('');
            
            document.getElementById('results').innerHTML = html;
        }
    } catch (err) {
        console.error('Search failed:', err);
    }
});

async function enrollCourse(courseId) {
    try {
        const result = await lmsAPI.enrollCourse(courseId);
        showSuccess('Enrolled successfully!');
    } catch (err) {
        showError('Failed to enroll');
    }
}
</script>
```

---

## Error Handling

```javascript
try {
    const result = await lmsAPI.login(email, password);
    
    if (result.success) {
        // Success
        console.log(result.data);
    }
} catch (err) {
    // Handle errors
    if (err.message.includes('Invalid credentials')) {
        showError('Wrong email or password');
    } else if (err.message.includes('authenticated')) {
        window.location.href = 'login.php';
    } else {
        showError('Something went wrong: ' + err.message);
    }
}
```

---

## API Response Format

All endpoints return JSON in this format:

**Success:**
```json
{
    "success": true,
    "message": "Operation successful",
    "data": { /* your data */ }
}
```

**Error:**
```json
{
    "success": false,
    "message": "Error description",
    "data": null
}
```

---

## File Structure

```
LMS/
├── ajax/
│   ├── auth.php           ← Login/Register endpoints
│   ├── courses.php        ← Courses endpoints
│   ├── user.php           ← User/Enrollment endpoints
│   └── search_courses.php (existing)
├── includes/
│   ├── api_response.php   ← API helper functions (NEW)
│   ├── config.php         ← DB config
│   └── ...
├── assets/
│   └── js/
│       ├── lms-client.js  ← JavaScript client (NEW)
│       └── ...
└── ...
```

---

## Session Management

Sessions are automatically managed:
- Login sets `$_SESSION['user_id']`, `$_SESSION['user_role']`, etc.
- Protected endpoints check for `$_SESSION['user_id']`
- Logout clears session

```javascript
// After login
sessionStorage.setItem('user', JSON.stringify(userData));

// To logout
sessionStorage.removeItem('user');
window.location.href = 'logout.php';
```

---

## Testing the Connection

Open browser console and test:

```javascript
// Test 1: Get courses
lmsAPI.getCourses().then(r => console.log(r));

// Test 2: Search
lmsAPI.searchCourses('Web').then(r => console.log(r));

// Test 3: Login (use credentials from database.sql)
lmsAPI.login('student@lms.local', 'student123').then(r => console.log(r));
```

---

## Next Steps

1. ✅ **Created:** AJAX API endpoints in `ajax/` folder
2. ✅ **Created:** JavaScript client library (`lms-client.js`)
3. ✅ **Created:** API response helpers (`api_response.php`)

Now integrate these into your existing HTML pages by:
- Including `lms-client.js` in page `<head>`
- Replacing form submissions with API calls
- Updating page content dynamically

Example conversion:
```html
<!-- OLD: Form submission -->
<form method="POST" action="login.php">
    <input name="email">
    <input name="password">
    <button>Login</button>
</form>

<!-- NEW: AJAX API call -->
<form id="login-form">
    <input id="email">
    <input id="password">
    <button onclick="handleLogin()">Login</button>
</form>

<script>
async function handleLogin() {
    const result = await lmsAPI.login(
        document.getElementById('email').value,
        document.getElementById('password').value
    );
    // Handle result...
}
</script>
```

---

## Troubleshooting

### "Not authenticated" error
→ User must login first before calling protected endpoints (getProfile, getEnrollments, etc.)

### CORS errors
→ API response headers already allow CORS. Check browser console for full error.

### 404 on API calls
→ Make sure you're including the correct base path. API endpoints are at: `/ajax/`

### Session not persisting
→ Make sure config.php includes `session_start()` and database connection is working

---

**Your LMS is now ready for full-stack development!** 🚀
