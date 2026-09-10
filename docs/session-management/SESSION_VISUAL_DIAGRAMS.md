# Session Management - Visual Diagrams

## Session Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                      WEB BROWSER                                │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Cookie Storage                                          │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │ Name: PHPSESSID                                    │  │  │
│  │  │ Value: a3c7d9e2f1b4...                            │  │  │
│  │  │ (Session ID only - not actual data!)              │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  └──────────────────────────────────────────────────────────┘  │
└──────────────────────┬──────────────────────────────────────────┘
                       │ Every HTTP Request
                       │ (Sends PHPSESSID cookie)
                       ↓
┌──────────────────────────────────────────────────────────────────┐
│                    WEB SERVER                                    │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │ public/index.php                                           │ │
│  │ session_start();  ← Retrieves session by ID               │ │
│  └─────────────────┬────────────────────────────────────────┘ │
│                    │                                           │
│  ┌─────────────────▼────────────────────────────────────────┐ │
│  │ Session Storage (/tmp/ or temp/)                          │ │
│  │ ┌────────────────────────────────────────────────────┐   │ │
│  │ │ sess_a3c7d9e2f1b4...                               │   │ │
│  │ │                                                    │   │ │
│  │ │ $_SESSION['user_id'] = 1                           │   │ │
│  │ │ $_SESSION['user_email'] = admin@helpdesk.local    │   │ │
│  │ │ $_SESSION['user_role'] = admin                    │   │ │
│  │ │ $_SESSION['user_name'] = Admin User               │   │ │
│  │ │                                                    │   │ │
│  │ └────────────────────────────────────────────────────┘   │ │
│  └────────────────────────────────────────────────────────────┘ │
│                    │                                            │
│  ┌─────────────────▼────────────────────────────────────────┐ │
│  │ app/middleware/Auth.php                                   │ │
│  │                                                           │ │
│  │ Auth::isLoggedIn()   → Check $_SESSION['user_id']        │ │
│  │ Auth::isAdmin()      → Check $_SESSION['user_role']      │ │
│  │ Auth::requireAdmin() → Validate & Deny if not admin      │ │
│  │                                                           │ │
│  └─────────────────┬────────────────────────────────────────┘ │
│                    │                                           │
│  ┌─────────────────▼────────────────────────────────────────┐ │
│  │ Protected Page/Route                                      │ │
│  │                                                           │ │
│  │ ✓ Access granted if session valid & role correct         │ │
│  │ ✗ Access denied → Redirect to /login                     │ │
│  │                                                           │ │
│  └────────────────────────────────────────────────────────────┘ │
└──────────────────────────────────────────────────────────────────┘
```

---

## Login Process Flow

```
START: User visits /login
    │
    └─→ [Login Form Displayed]
         ├─ Email field
         ├─ Password field
         └─ Submit button
    
    │
    └─→ [User Enters Credentials]
         ├─ Email: admin@helpdesk.local
         └─ Password: ••••••
    
    │
    └─→ [User Clicks Login]
         │
         └─→ POST /login
    
    │
    └─→ [AuthController::handleLogin()]
         │
         ├─→ $userModel->findByEmail('admin@helpdesk.local')
         │   └─ Database Query ✓ Found user
         │
         ├─→ password_verify('password', db_hash)
         │   └─ Comparison ✓ Passwords match
         │
         ├─→ $_SESSION['user_id'] = 1
         ├─→ $_SESSION['user_email'] = 'admin@helpdesk.local'
         ├─→ $_SESSION['user_role'] = 'admin'
         └─→ $_SESSION['user_name'] = 'Admin User'
    
    │
    └─→ [Session Created] ✓
         └─ Session file stored on server
         └─ Session cookie sent to browser
    
    │
    └─→ [Redirect Based on Role]
         ├─ role == 'admin' → Redirect to /admin/dashboard
         ├─ role == 'agent' → Redirect to /admin/dashboard
         └─ role == 'user'  → Redirect to /dashboard
    
    │
    └─→ [Dashboard Loaded]
         └─ Auth::requireAdmin() checks session ✓
         └─ Page displays admin content


FAILURE FLOW:
    
    START: User enters wrong password
    │
    └─→ POST /login
    │
    └─→ password_verify('wrong', db_hash)
        └─ Comparison ✗ Passwords don't match
    
    │
    └─→ $error = 'Invalid email or password'
    
    │
    └─→ [Login Form Redisplayed]
         └─ Error message shown
         └─ No session created
```

---

## Session Persistence

```
REQUEST #1: Load Dashboard
    │
    ├─ Browser sends: Cookie: PHPSESSID=abc123...
    │
    ├─ Server: session_start()
    │  └─ Looks up sess_abc123... file
    │  └─ Loads $_SESSION data
    │
    ├─ Page checks: Auth::isAdmin()
    │  └─ Checks $_SESSION['user_role'] === 'admin' ✓
    │
    └─ Dashboard displayed


REQUEST #2: Navigate to Tickets
    │
    ├─ Browser sends: Cookie: PHPSESSID=abc123...
    │
    ├─ Server: session_start()
    │  └─ Looks up sess_abc123... file
    │  └─ Loads $_SESSION data (same as before)
    │
    ├─ Page checks: Auth::requireAdmin()
    │  └─ Checks $_SESSION['user_role'] === 'admin' ✓
    │
    └─ Tickets page displayed


REQUEST #3: Logout
    │
    ├─ Browser sends: Cookie: PHPSESSID=abc123...
    │
    ├─ Server: session_start()
    │
    ├─ Page calls: session_destroy()
    │  └─ Deletes sess_abc123... file
    │  └─ Clears $_SESSION
    │
    └─ Redirect to /login
       └─ Session destroyed ✓


REQUEST #4: Try to access dashboard
    │
    ├─ Browser sends: Cookie: PHPSESSID=abc123...
    │  (Old cookie - session file is gone)
    │
    ├─ Server: session_start()
    │  └─ Tries to load sess_abc123... file ✗ NOT FOUND
    │  └─ $_SESSION is empty
    │
    ├─ Page checks: Auth::isAdmin()
    │  └─ $_SESSION['user_role'] doesn't exist ✗
    │
    └─ Redirect to /login ✓
       └─ Must login again
```

---

## Role-Based Access Control (RBAC) Matrix

```
┌──────────────────────────────────────────────────────────────────────┐
│                          ACCESS CONTROL MATRIX                       │
├──────────────────┬──────────────┬──────────────┬─────────────────────┤
│ Page/Feature     │ Admin        │ Agent        │ User                │
├──────────────────┼──────────────┼──────────────┼─────────────────────┤
│ /dashboard       │ Redirected   │ Redirected   │ ✓ Yes (own tickets) │
│ /admin/dashboard │ ✓ Yes        │ ✓ Yes        │ ✗ Access Denied     │
│ /admin/users     │ ✓ Yes        │ ✗ Forbidden  │ ✗ Access Denied     │
│ /admin/tickets   │ ✓ Yes        │ ✓ Yes        │ ✗ Access Denied     │
│ /ticket          │ ✓ Yes        │ ✓ Yes        │ ✓ Own tickets only  │
│ Password Reset   │ ✓ Yes        │ ✗ No         │ ✗ No                │
│ Reports          │ ✓ Yes        │ ✓ Limited    │ ✗ No                │
└──────────────────┴──────────────┴──────────────┴─────────────────────┘

Legend:
✓ Yes      = Full access
✗ No       = No access
→ Redirect = Auto-redirect to appropriate dashboard
```

---

## Session Data Lifecycle

```
┌─────────────────────────────────────────────────────────────────────┐
│                       SESSION DATA STATES                           │
└─────────────────────────────────────────────────────────────────────┘

BEFORE LOGIN:
    $_SESSION = [] (empty)
    Auth::isLoggedIn() = false
    Cannot access admin pages

                    ↓↓↓ User logs in ↓↓↓

AFTER LOGIN:
    $_SESSION = {
        'user_id'    => 1,
        'user_email' => 'admin@helpdesk.local',
        'user_role'  => 'admin',
        'user_name'  => 'Admin User'
    }
    Auth::isLoggedIn() = true ✓
    Auth::isAdmin() = true ✓
    Can access: Admin dashboard, users page, etc.

                    ↓↓↓ User clicks logout ↓↓↓

AFTER LOGOUT:
    session_destroy() called
    $_SESSION = [] (cleared)
    Session file deleted from server
    Browser cookie expires
    Auth::isLoggedIn() = false
    Must login again to access protected pages
```

---

## Multi-Request Session Lifecycle

```
TIME ├─────────────────────────────────────────────────────────────→

USER   ├─ Visits /login
 │     │  └─ [Login Form]
 │     │
REQUEST 1 ├─ Submits /login
 │        │  └─ [Session Created] ✓
 │        │  └─ [Redirected to /admin/dashboard]
 │        │
REQUEST 2 ├─ Loads /admin/dashboard
 │        │  └─ [Session Validated] ✓
 │        │  └─ [Dashboard Displayed]
 │        │
REQUEST 3 ├─ Clicks Tickets
 │        │  └─ [Session Validated] ✓
 │        │  └─ [Tickets Page Displayed]
 │        │
REQUEST 4 ├─ Clicks Users
 │        │  └─ [Session Validated] ✓
 │        │  └─ [Auth::requireAdmin() checks role] ✓
 │        │  └─ [Users Page Displayed]
 │        │
REQUEST 5 ├─ Refreshes page
 │        │  └─ [Session Still Valid] ✓
 │        │  └─ [Same Page Reloaded]
 │        │
REQUEST 6 ├─ Clicks Reset Password (Agent)
 │        │  └─ [Session Validated] ✓
 │        │  └─ [Auth::requireAdmin() checks role] ✓
 │        │  └─ [Feature Accessible]
 │        │
REQUEST 7 ├─ Clicks Logout
 │        │  └─ [Session Destroyed] ✗
 │        │  └─ [Redirected to /login]
 │        │
REQUEST 8 ├─ Tries to access dashboard
 │        │  └─ [Session Invalid] ✗
 │        │  └─ [Auth::requireAdmin() fails] ✗
 │        │  └─ [Redirected to /login] ✓
 │        │
 └─────────────────────────────────────────────────────

RESULT: Session successfully managed across 8 requests
        with proper role-based access control
```

---

## Session Protection Layers

```
┌─ LAYER 1: Browser Cookie ─────────────────────────┐
│ • Session ID only (not sensitive data)            │
│ • Sent with every request                         │
│ • Browser maintains cookie automatically           │
│ • Expires when browser closes (default)           │
└────────────────────────────────────────────────────┘
              │
              ↓
┌─ LAYER 2: Server Session Storage ────────────────┐
│ • Actual session data never leaves server         │
│ • Stored in /tmp/ or secure temp directory       │
│ • Only accessible by server process               │
│ • Data: user_id, email, role, name               │
└────────────────────────────────────────────────────┘
              │
              ↓
┌─ LAYER 3: Authentication Middleware ──────────────┐
│ • Every request validates session                 │
│ • Checks if session ID matches server file        │
│ • Verifies session data is consistent             │
│ • Redirects if invalid                            │
└────────────────────────────────────────────────────┘
              │
              ↓
┌─ LAYER 4: Role-Based Access Control ──────────────┐
│ • Each page checks user role                      │
│ • Admin-only pages require role='admin'           │
│ • Agent pages require role='admin' or 'agent'    │
│ • User pages accessible by all authenticated      │
└────────────────────────────────────────────────────┘
              │
              ↓
RESULT: Multi-layered protection ensures
        unauthorized access is prevented
```

---

## Session vs Authentication Comparison

```
┌────────────────────────────────────────────────────────────────────┐
│                    AUTHENTICATION vs SESSION                       │
├────────────────────────────────────────────────────────────────────┤
│                                                                    │
│ AUTHENTICATION (Login):                                           │
│ ├─ Email: admin@helpdesk.local                                   │
│ ├─ Password: ••••••                                              │
│ ├─ Server: Verify password hash matches                          │
│ ├─ Result: User identity confirmed ✓                            │
│ └─ Action: Create session                                        │
│                                                                    │
│ SESSION (Persistent):                                            │
│ ├─ Session ID: abc123def456                                      │
│ ├─ Session Data: {user_id, email, role, name}                   │
│ ├─ Server: Stores in secure temp directory                       │
│ ├─ Result: User remains logged in across requests ✓             │
│ └─ Action: Maintain access until logout                         │
│                                                                    │
│ AUTHORIZATION (Access Control):                                  │
│ ├─ Check: Is user authenticated? (session exists?)               │
│ ├─ Check: Does user have required role?                          │
│ ├─ Result: Access granted or denied                              │
│ └─ Action: Show page or redirect to login                        │
│                                                                    │
└────────────────────────────────────────────────────────────────────┘
```

---

## Session Debug Output

```
When you visit /debug-session.php after login:

┌─────────────────────────────────────────────────┐
│ Session Status                                  │
├─────────────────────────────────────────────────┤
│ ✓ USER IS LOGGED IN                            │
│                                                 │
│ User ID: 1                                      │
│ Email: admin@helpdesk.local                    │
│ Name: Admin User                                │
│ Role: ADMIN                                     │
├─────────────────────────────────────────────────┤
│ Full Session Data                               │
├─────────────────────────────────────────────────┤
│ Array (                                         │
│   [user_id] => 1                               │
│   [user_email] => admin@helpdesk.local        │
│   [user_role] => admin                         │
│   [user_name] => Admin User                    │
│ )                                               │
├─────────────────────────────────────────────────┤
│ Session Info                                    │
├─────────────────────────────────────────────────┤
│ Session ID: a3c7d9e2f1b4c5d6e7f8a9b0c1       │
│ Session Name: PHPSESSID                        │
│ Status: ACTIVE                                  │
│ Save Path: /var/lib/php/sessions               │
└─────────────────────────────────────────────────┘

When not logged in:
┌─────────────────────────────────────────────────┐
│ ✗ USER IS NOT LOGGED IN                        │
│                                                 │
│ Session exists but no user data.               │
│ Visit /login to authenticate.                  │
└─────────────────────────────────────────────────┘
```

---

## Summary

```
SESSIONS IN THIS SYSTEM:
✓ Are created on successful login
✓ Store: user_id, email, role, name
✓ Persist across HTTP requests
✓ Enable role-based access control
✓ Are destroyed on logout
✓ Are validated on every request
✓ Provide secure, server-side authentication
✓ Are protected by multiple security layers

ROLES MANAGED BY SESSION:
• admin   → Full access to all features
• agent   → Access to ticketing & reports
• user    → Access to own tickets only

DEBUG & MONITOR:
• Visit: /debug-session.php to see current session
• Use: Auth::isLoggedIn() to check authentication
• Use: Auth::isAdmin() to check admin role
```

