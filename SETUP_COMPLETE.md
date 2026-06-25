# LMS Frontend-Backend Connection Setup ✅

## What I've Done

I've created a complete **AJAX API layer** that connects your frontend (HTML/CSS/JS) with your PHP/MySQL backend. No need to refactor or move files!

### Files Created:

**1. API Response Helper** (`includes/api_response.php`)
- Standardized JSON responses
- Error handling
- Helper functions for validation

**2. API Endpoints:**
- `ajax/auth.php` - Login/Register via AJAX
- `ajax/courses.php` - Get courses, search, filter
- `ajax/user.php` - Profile, enrollments, wishlist

**3. JavaScript Client** (`assets/js/lms-client.js`)
- Easy-to-use API client class
- Auto error handling
- Toast notifications

**4. Documentation** (`API_SETUP_GUIDE.md`)
- Complete usage examples
- All endpoint descriptions
- Code samples for login, search, enrollment

---

## Quick Start (3 Steps)

### Step 1: Setup Database
```bash
1. Open http://localhost/phpmyadmin
2. Import database.sql (create new database 'lms')
3. Verify tables are created
```

### Step 2: Test Connection
```bash
1. Start Apache & MySQL in XAMPP
2. Visit: http://localhost/LMS/test_connection.php
3. Verify all checks pass ✓
```

### Step 3: Use in Your Pages
Add this to your HTML:
```html
<script src="assets/js/lms-client.js"></script>
```

Then use the API:
```javascript
// Login
const result = await lmsAPI.login('student@lms.local', 'student123');

// Get courses
const result = await lmsAPI.getCourses();

// Enroll
await lmsAPI.enrollCourse(courseId);
```

---

## How It Works

```
┌─────────────────────────────────────────────────────┐
│         Browser (Frontend)                          │
│                                                     │
│  ┌─────────────────────────────────────────────┐  │
│  │  HTML Pages + JavaScript                    │  │
│  │  ├─ login.html                              │  │
│  │  ├─ courses.html                            │  │
│  │  └─ lms-client.js (NEW API Client)          │  │
│  └────────────────┬─────────────────────────────┘  │
│                   │ AJAX Requests (JSON)           │
│                   │ /ajax/auth.php                 │
│                   │ /ajax/courses.php              │
│                   │ /ajax/user.php                 │
│                   ▼                                │
└─────────────────────────────────────────────────────┘
        XAMPP / Apache
        ↓
        ┌─────────────────────────────────────────────────────┐
        │         Server (Backend)                            │
        │                                                     │
        │  ┌─────────────────────────────────────────────┐  │
        │  │  PHP API Endpoints (NEW)                    │  │
        │  │  ├─ ajax/auth.php                           │  │
        │  │  ├─ ajax/courses.php                        │  │
        │  │  ├─ ajax/user.php                           │  │
        │  │  └─ includes/api_response.php (helpers)     │  │
        │  └────────────────┬─────────────────────────────┘  │
        │                   │ SQL Queries                    │
        │                   ▼                                │
        │  ┌─────────────────────────────────────────────┐  │
        │  │  MySQL Database (lms)                       │  │
        │  │  ├─ users                                   │  │
        │  │  ├─ courses                                 │  │
        │  │  ├─ enrollments                             │  │
        │  │  └─ ...                                     │  │
        │  └─────────────────────────────────────────────┘  │
        └─────────────────────────────────────────────────────┘
```

---

## API Quick Reference

### Authentication
```javascript
// Login
lmsAPI.login(email, password)
→ { user_id, name, role, redirect }

// Register
lmsAPI.register(name, email, password, role)
→ { email }
```

### Courses
```javascript
// List all courses
lmsAPI.getCourses(limit, offset)
→ { courses[], total, limit, offset }

// Search courses
lmsAPI.searchCourses(query)
→ { courses[] }

// Get course details with lessons
lmsAPI.getCourseDetail(courseId)
→ { course object with lessons[] }
```

### User (Login Required)
```javascript
// Get profile
lmsAPI.getProfile()
→ { id, name, email, role, status, created_at }

// Get enrollments with progress
lmsAPI.getEnrollments()
→ { enrollments[] with progress % }

// Get wishlist
lmsAPI.getWishlist()
→ { wishlist[] }

// Enroll in course
lmsAPI.enrollCourse(courseId)
→ { course_id }

// Toggle wishlist
lmsAPI.toggleWishlist(courseId)
→ { added: true/false }
```

---

## Example: Convert Existing Form to AJAX

### Before (Old way):
```html
<form method="POST" action="login.php">
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
```

### After (New AJAX way):
```html
<form id="login-form" onsubmit="handleLogin(event)">
    <input type="email" id="email" required>
    <input type="password" id="password" required>
    <button type="submit">Login</button>
</form>

<script src="assets/js/lms-client.js"></script>
<script>
async function handleLogin(e) {
    e.preventDefault();
    
    try {
        const result = await lmsAPI.login(
            document.getElementById('email').value,
            document.getElementById('password').value
        );
        
        if (result.success) {
            showSuccess('Login successful!');
            setTimeout(() => {
                window.location.href = result.data.redirect;
            }, 1500);
        }
    } catch (err) {
        showError(err.message);
    }
}
</script>
```

---

## Database Credentials

Located in `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // No password by default in XAMPP
define('DB_NAME', 'lms');
```

Sample User Accounts (from database.sql):
```
Admin:    admin@lms.local / admin123
Student:  student@lms.local / student123
Trainer:  trainer@lms.local / trainer123
```

---

## Testing the API

### Method 1: Browser Console
```javascript
// Open browser Developer Tools (F12)
// Go to Console tab and type:

lmsAPI.getCourses().then(r => console.log(r));
lmsAPI.searchCourses('Web').then(r => console.log(r));
```

### Method 2: Test Page
Visit: `http://localhost/LMS/test_connection.php`
- Shows database connection status
- Lists created tables
- Sample data preview

### Method 3: Direct cURL
```bash
curl "http://localhost/LMS/ajax/courses.php?action=list&limit=5"
```

---

## File Structure

```
LMS/
├── ajax/                          ← NEW AJAX Endpoints
│   ├── auth.php                   ← Login/Register
│   ├── courses.php                ← Course list/search
│   ├── user.php                   ← User operations
│   ├── search_courses.php         (existing)
│   ├── update_progress.php        (existing)
│   └── wishlist_toggle.php        (existing)
│
├── includes/
│   ├── api_response.php           ← NEW Response helpers
│   ├── config.php                 (existing)
│   ├── auth_check.php             (existing)
│   ├── functions.php              (existing)
│   ├── header.php                 (existing)
│   └── footer.php                 (existing)
│
├── assets/
│   └── js/
│       ├── lms-client.js          ← NEW JavaScript Client
│       └── ...
│
├── config.php                     (existing)
├── database.sql                   (existing)
├── index.php                      (existing)
├── login.php                      (existing)
├── register.php                   (existing)
│
├── API_SETUP_GUIDE.md             ← NEW Detailed Guide
├── test_connection.php            ← NEW Connection Test
└── ...
```

---

## Next Steps

1. **Start XAMPP** → Apache + MySQL
2. **Import database.sql** → phpMyAdmin
3. **Test connection** → http://localhost/LMS/test_connection.php
4. **Read guide** → API_SETUP_GUIDE.md
5. **Start using API** → Include lms-client.js and use lmsAPI

---

## Common Issues & Solutions

### ❌ "Cannot POST /ajax/auth.php"
→ Make sure you're using `lmsAPI.login()` from lms-client.js, not direct fetch

### ❌ "Database connection failed"
→ Check if MySQL is running in XAMPP
→ Verify database 'lms' exists
→ Run test_connection.php to diagnose

### ❌ "Not authenticated" on user.php
→ Must call login endpoint first
→ Session must be active

### ❌ API returns empty results
→ Check if sample data is imported (test_connection.php shows this)
→ Verify tables are created correctly

### ❌ CORS errors
→ All CORS headers are set in api_response.php
→ If still failing, check browser console for specific error

---

## Support & Documentation

**Full API documentation:** `API_SETUP_GUIDE.md`

**Connection test page:** `http://localhost/LMS/test_connection.php`

**API files location:** `ajax/` folder

---

**Your LMS is now fully connected! Frontend ↔ Backend ✅**

**Happy coding! 🚀**
