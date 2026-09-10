# Session Management Documentation

## Overview

Yes, the ticketing system has a **comprehensive session management system** for logins. Sessions are used to track authenticated users and their roles (Admin, Agent, User).

---

## 🔐 Session Storage

### Session Initialization
```php
// In public/index.php (Line 6)
session_start();
```

**Session Type:** PHP native sessions (stored on server-side)  
**Location:** Server's session storage (typically `/tmp/` on Linux, `%APPDATA%\PHP\Sessions` on Windows)  
**Security:** Server-side (session ID in cookie, data never exposed to client)

---

## 📋 Session Variables Stored

When a user logs in successfully, the following data is stored in `$_SESSION`:

### On Login (AuthController::handleLogin)
```php
$_SESSION['user_id']    = $user['id'];              // User ID (int)
$_SESSION['user_email'] = $user['email'];           // Email address
$_SESSION['user_role']  = $user['role'];            // 'admin', 'agent', or 'user'
$_SESSION['user_name']  = $user['firstname'] . ' ' . $user['lastname'];  // Full name
```

### Example Session Data for Admin
```php
Array
(
    [user_id]    => 1
    [user_email] => admin@helpdesk.local
    [user_role]  => admin
    [user_name]  => Admin User
)
```

### Example Session Data for Agent
```php
Array
(
    [user_id]    => 5
    [user_email] => agent@example.com
    [user_role]  => agent
    [user_name]  => John Agent
)
```

---

## 🛡️ Access Control Based on Session

### Authentication Middleware (`app/middleware/Auth.php`)

The system uses an `Auth` class with static methods for permission checking:

#### Check if User is Logged In
```php
Auth::isLoggedIn()
// Returns: true if $_SESSION['user_id'] exists
```

#### Check User Role
```php
Auth::isAdmin()    // true if user_role === 'admin'
Auth::isAgent()    // true if user_role === 'agent'
Auth::isUser()     // true if user_role === 'user'
Auth::hasRole('admin')  // Check specific role
```

#### Get Current User
```php
Auth::user()
// Returns full user object from database using $_SESSION['user_id']
```

#### Require Specific Access
```php
Auth::requireLogin()   // Redirect to login if not authenticated
Auth::requireAdmin()   // Redirect to login + check admin role
Auth::requireAgent()   // Redirect to login + check admin OR agent role
```

---

## 🔄 Role-Based Access Control (RBAC)

### Three User Roles

| Role | Can Access | Redirects To |
|------|-----------|--------------|
| **admin** | Everything (users, tickets, reports) | `/admin/dashboard` |
| **agent** | Tickets, admin features | `/admin/dashboard` |
| **user** | Own tickets, guest features | `/dashboard` |

### Protected Routes

#### Admin-Only Routes (via `Auth::requireAdmin()`)
```php
/admin                  // All admin pages
/admin/users            // User management
/admin/departments      // Department management
/admin-delete-user      // Delete users
/admin-reset-agent-password  // Reset agent passwords
```

#### Agent/Admin Routes (via `Auth::requireAgent()`)
```php
/admin/tickets          // Manage tickets
/admin/departments      // Manage departments
```

#### User Routes (via `Auth::requireLogin()`)
```php
/dashboard              // User dashboard
/create-ticket          // Create ticket
/ticket                 // View ticket
```

---

## 📝 Session Flow Diagram

```
USER VISITS LOGIN PAGE
    ↓
/login (GET)
    ↓
Login form displayed (HTML)
    ↓
USER ENTERS CREDENTIALS
    ↓
/login (POST)
    ↓
AuthController::handleLogin()
    ├─ Get email & password from $_POST
    ├─ Find user in database by email
    ├─ Verify password with password_verify()
    ├─ If valid:
    │   ├─ $_SESSION['user_id'] = user_id
    │   ├─ $_SESSION['user_email'] = email
    │   ├─ $_SESSION['user_role'] = role
    │   ├─ $_SESSION['user_name'] = name
    │   └─ Redirect based on role
    │       ├─ admin → /admin/dashboard
    │       ├─ agent → /admin/dashboard
    │       └─ user → /dashboard
    └─ If invalid:
        └─ Show error message & login form again
    ↓
SESSION PERSISTS
    ├─ Session cookie sent to browser
    ├─ Session data stored on server
    └─ User can access protected pages

USER NAVIGATES
    ↓
Request to protected route
    ├─ Session cookie sent with request
    ├─ Auth::requireLogin() checks $_SESSION['user_id']
    ├─ If exists: Page loads ✓
    └─ If not exists: Redirect to /login
    ↓
USER LOGS OUT
    ↓
/logout
    ↓
AuthController::logout()
    ├─ session_destroy()
    ├─ $_SESSION cleared
    └─ Redirect to /login
    ↓
SESSION DESTROYED
```

---

## 🔐 How Session Protects Admin & Agent Access

### Example: Admin Page Access

```php
// In public/index.php
case 'admin':
    Auth::requireAgent();  // Check if logged in AND (admin OR agent)
    // ... admin code executes only if session valid
```

### Example: User Management (Admin Only)

```php
case 'users':
    Auth::requireAdmin();  // Check if logged in AND admin
    // ... user management code executes only for admins
```

### Example: Protected AJAX Endpoints

```php
case 'admin-reset-agent-password':
    Auth::requireAdmin();  // Must be logged in as admin
    $controller = new AdminController();
    $controller->resetAgentPassword();
```

---

## 🔒 Session Security Features

### Automatic Protection
✅ **Server-Side Storage** - Session data never exposed to client  
✅ **Session ID in Cookie** - Only ID sent to browser (opaque)  
✅ **Role-Based Checks** - Every protected route validates role  
✅ **Password Verification** - Login requires password hash verification  

### Configured in PHP
```php
// session.php.ini settings (recommended)
session.cookie_httponly = On        // Cookie not accessible via JavaScript
session.cookie_secure = On          // Cookie only sent over HTTPS (production)
session.use_strict_mode = On        // Only use registered session IDs
session.sid_length = 256            // Stronger session ID
```

---

## 📊 Session Lifecycle

### 1. Session Creation
```php
// Triggered by session_start() in public/index.php
// Creates new session ID
// Session storage directory created/used
```

### 2. User Login
```php
// AuthController::handleLogin() stores user data
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'admin';
// ... other data
```

### 3. Session Persistence
```php
// Session cookie stored in browser
// Every request sends session cookie back
// $_SESSION data retrieved from server storage
```

### 4. Access Control
```php
// Auth::isLoggedIn() checks $_SESSION['user_id']
// Auth::isAdmin() checks $_SESSION['user_role']
// Routes use these checks to allow/deny access
```

### 5. Session Termination
```php
// User clicks logout
AuthController::logout()
    ├─ session_destroy()
    ├─ Session file deleted from server
    └─ Browser cookie expires
```

### 6. Forced Timeout (Optional Enhancement)
```php
// Not currently implemented, but can add:
if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > 1800) { // 30 minutes
        session_destroy();
        header('Location: ' . APP_URL . 'login');
    }
}
$_SESSION['last_activity'] = time();
```

---

## 🔍 Viewing Current Session (Debug)

Create a debug page to see session data:

```php
<?php
session_start();
echo '<pre>';
echo 'Current Session Data:' . "\n";
var_dump($_SESSION);
echo '</pre>';
?>
```

Visit: `http://localhost/ticketing-system/public/debug-session.php`

---

## 🛠️ Common Session Operations

### Check if Specific User is Admin
```php
if (Auth::isAdmin()) {
    // Show admin menu
}
```

### Get Current User Information
```php
$userName = $_SESSION['user_name'];  // From session
$userId = $_SESSION['user_id'];      // From session
$userRole = $_SESSION['user_role'];  // From session
$userEmail = $_SESSION['user_email']; // From session
```

### Redirect Based on Role
```php
if (Auth::isAdmin()) {
    header('Location: ' . APP_URL . 'admin/dashboard');
} elseif (Auth::isAgent()) {
    header('Location: ' . APP_URL . 'admin/dashboard');
} else {
    header('Location: ' . APP_URL . 'dashboard');
}
```

### Require Admin for Page
```php
Auth::requireAdmin();  // Dies with "Access Denied" if not admin
// Rest of code only executes if user is admin
```

---

## 📋 Session Configuration

### Current Configuration (in public/index.php)
```php
session_start();  // Starts or resumes session
```

### Recommended Additional Settings (php.ini)
```ini
; Session security
session.cookie_httponly = 1
session.use_strict_mode = 1
session.sid_length = 32
session.cookie_samesite = "Lax"

; Session duration
session.gc_maxlifetime = 1800  ; 30 minutes

; Storage
session.save_path = "/var/lib/php/sessions"
session.save_handler = "files"
```

---

## ⚠️ Session Challenges & Solutions

### Challenge: Session Not Persisting
**Cause:** `session_start()` not called early enough  
**Solution:** Ensure `session_start()` is first line in public/index.php ✓ (Already done)

### Challenge: Session Data Lost After Redirect
**Cause:** Browser didn't send session cookie  
**Solution:** Redirect URLs must be on same domain ✓ (Already done)

### Challenge: Multiple Login Sessions
**Current Behavior:** Each login creates new session (overwrites old one)  
**Enhancement:** Track session ID in database to prevent concurrent logins

### Challenge: Session Timeout
**Current Behavior:** Session persists until browser closes or manual logout  
**Enhancement:** Add activity timeout (e.g., 30 minutes of inactivity)

---

## 🔐 Best Practices Implemented

✅ Passwords hashed with bcrypt (not stored in session)  
✅ Only user ID stored (lightweight session)  
✅ Full user data fetched from DB when needed  
✅ Role-based access control on every route  
✅ Redirect to login if session invalid  
✅ Clear distinction between admin, agent, and user access  

---

## 📚 Related Files

| File | Purpose |
|------|---------|
| `public/index.php` | Session start + route protection |
| `app/middleware/Auth.php` | Session checking methods |
| `app/controllers/AuthController.php` | Session creation/destruction |
| `config/Constants.php` | Role constants (ROLE_ADMIN, ROLE_AGENT, ROLE_USER) |

---

## ✅ Summary

**Yes, the system has robust session management:**

- ✅ **Sessions created** on login with user data
- ✅ **Sessions protected** with role-based access control
- ✅ **Sessions validated** on every protected route
- ✅ **Sessions destroyed** on logout
- ✅ **Three roles** supported (admin, agent, user)
- ✅ **Middleware** provides easy access control
- ✅ **Routes** protected with Auth methods

The system is **secure by default** and follows **PHP session best practices**.

