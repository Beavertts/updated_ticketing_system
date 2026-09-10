# Session Management - Quick Reference

## Yes, Sessions Exist! ✓

The ticketing system has **full PHP session management** for logins. Here's what you need to know:

---

## 🔐 What Gets Stored in Session

When you login, this data is stored on the **server**:

```php
$_SESSION['user_id']      // Your user ID (number)
$_SESSION['user_email']   // Your email address
$_SESSION['user_role']    // 'admin', 'agent', or 'user'
$_SESSION['user_name']    // Your full name
```

**Example for Admin:**
```
user_id:    1
user_email: admin@helpdesk.local
user_role:  admin
user_name:  Admin User
```

---

## 🛡️ How Sessions Protect Access

### Admins Can Access:
- ✅ All admin pages (`/admin/...`)
- ✅ User management
- ✅ Ticket management
- ✅ Reports
- ✅ Settings
- ✅ Password reset for agents

### Agents Can Access:
- ✅ Ticket management (`/admin/tickets`)
- ✅ Dashboard
- ✅ (Limited to agent features)

### Regular Users Can Access:
- ✅ Their own dashboard
- ✅ Their own tickets
- ✅ Guest ticket submission

---

## 🔄 How It Works

```
1. USER LOGS IN
   └─ Email + Password validated
   
2. SESSION CREATED
   └─ Server stores: user_id, email, role, name
   
3. SESSION COOKIE SENT
   └─ Browser receives session cookie (not the data, just an ID)
   
4. EVERY REQUEST
   └─ Browser sends session cookie
   └─ Server looks up session data
   └─ Checks role for authorization
   
5. ON LOGOUT
   └─ Session destroyed
   └─ Cookie deleted
```

---

## 🔍 Debug Your Session

Visit: **`http://localhost/ticketing-system/public/debug-session.php`**

This shows:
- ✓ Are you logged in?
- ✓ What's your user ID?
- ✓ What role do you have?
- ✓ Your session ID
- ✓ Full session data

---

## 📋 Session Data Flow (For Developers)

### 1. Login Handler (`AuthController.php`)
```php
// When password is correct:
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['user_name'] = $user['firstname'] . ' ' . $user['lastname'];

// Then redirect based on role
if ($user['role'] === 'admin') {
    header('Location: /admin/dashboard');
}
```

### 2. Route Protection (`Auth.php` middleware)
```php
// Check if logged in
Auth::isLoggedIn()  // Checks if $_SESSION['user_id'] exists

// Check if admin
Auth::isAdmin()     // Checks if $_SESSION['user_role'] === 'admin'

// Require admin to access page
Auth::requireAdmin()  // Dies with error if not admin
```

### 3. Every Protected Page
```php
// In any admin page:
Auth::requireAdmin();  // Must be logged in as admin
// ... rest of code only runs if authenticated
```

---

## ✅ Session Security Features

The system protects sessions with:

✅ **Server-Side Storage** - Data never sent to browser  
✅ **Role-Based Checks** - Every page validates role  
✅ **Password Hashing** - Passwords verified with bcrypt  
✅ **Session ID** - Only ID sent to browser (opaque)  
✅ **Logout** - Destroys entire session  

---

## 📊 Three Roles & Their Permissions

| Role | Login Redirect | Can Do |
|------|----------------|--------|
| **admin** | `/admin/dashboard` | Everything |
| **agent** | `/admin/dashboard` | Manage tickets, view reports |
| **user** | `/dashboard` | View own tickets |

---

## 🚀 Admin Session Features

### For Admins, Sessions Enable:
1. **Ticket Management** - View and manage all tickets
2. **User Management** - Create, edit, delete users
3. **Agent Features** - Reset agent passwords (via session role check)
4. **Reports & Analytics** - Full system visibility

### Enforced by Session Role Check:
```php
// Only admins can see this
Auth::requireAdmin();  // Session must have user_role = 'admin'

// Only agents/admins can see this
Auth::requireAgent();  // Session must have user_role = 'admin' or 'agent'
```

---

## 🔧 Common Session Operations

### Check if You're Logged In
```php
if (Auth::isLoggedIn()) {
    echo "You are logged in!";
}
```

### Get Your Current User Data
```php
$userId = $_SESSION['user_id'];
$email = $_SESSION['user_email'];
$role = $_SESSION['user_role'];     // 'admin', 'agent', or 'user'
$name = $_SESSION['user_name'];
```

### Check Your Role
```php
if (Auth::isAdmin()) {
    // Show admin features
}
```

### Protect a Page
```php
Auth::requireAdmin();  // Must be admin
Auth::requireAgent();  // Must be admin or agent
Auth::requireLogin();  // Must be logged in
```

---

## 📝 Session Lifecycle

```
┌─────────────────────────────────────────────────────────┐
│ LOGIN PAGE (/login)                                     │
│ GET request → Shows login form                          │
└────────────────────┬────────────────────────────────────┘
                     │
                     │ User submits email + password
                     ↓
┌─────────────────────────────────────────────────────────┐
│ LOGIN HANDLER (POST /login)                             │
│ • Verify password with bcrypt                           │
│ • Create session with user data                         │
│ • Redirect to dashboard based on role                   │
└────────────────────┬────────────────────────────────────┘
                     │
         ┌───────────┼───────────┐
         │           │           │
    admin role   agent role  user role
         │           │           │
         ↓           ↓           ↓
      /admin    /admin      /dashboard
     /dashboard /dashboard
         │           │           │
         └───────────┼───────────┘
                     │
                     │ Session persists
                     │ All requests include session
                     ↓
┌─────────────────────────────────────────────────────────┐
│ PROTECTED PAGES                                         │
│ • Check session exists                                  │
│ • Check user role                                       │
│ • Load page if authorized                               │
│ • Redirect to login if not                              │
└────────────────────┬────────────────────────────────────┘
                     │
                     │ User clicks logout
                     ↓
┌─────────────────────────────────────────────────────────┐
│ LOGOUT (/logout)                                        │
│ • Destroy session (session_destroy())                   │
│ • Delete session file from server                       │
│ • Redirect to login                                     │
└─────────────────────────────────────────────────────────┘
```

---

## ⚠️ Potential Session Issues & Solutions

| Issue | Cause | Solution |
|-------|-------|----------|
| "Not logged in" after refresh | Session not saved | Check `/debug-session.php` |
| Can't access admin pages | Not admin role | Check role in session |
| Login won't work | Password hash issue | Use `/reset-user-password.php` |
| Session ID changes | Malicious/unusual | Normal PHP behavior |

---

## 🎯 For Admins

**Your Session Includes:**
- Admin status (role = 'admin')
- Your user ID
- Your email (admin@helpdesk.local)
- Your name

**With Admin Session You Can:**
- ✅ Access all admin pages
- ✅ Reset agent passwords
- ✅ Manage users
- ✅ Manage tickets
- ✅ View reports

**Session Protected By:**
- ✅ Role verification on every page
- ✅ Password verification on login
- ✅ Session cookie on browser
- ✅ Logout destroys session

---

## 🎯 For Agents

**Your Session Includes:**
- Agent status (role = 'agent')
- Your user ID
- Your email
- Your name

**With Agent Session You Can:**
- ✅ Access agent dashboard
- ✅ Manage tickets
- ✅ View reports
- ✗ Cannot manage users
- ✗ Cannot access admin panel

---

## 🔐 Session Files

### Session Storage (Server-Side)
- **Windows:** `C:\xampp\tmp\` or temp directory
- **Linux:** `/tmp/` or `/var/lib/php/sessions/`
- **File Format:** Text files with session data
- **File Name:** `sess_[SESSION_ID]`

### Session Cookie (Browser-Side)
- **Name:** `PHPSESSID` (default)
- **Content:** Session ID only (not actual data)
- **Storage:** Browser memory/cookie storage
- **Sent With:** Every HTTP request to server

---

## 📚 Related Documentation

See also: `SESSION_MANAGEMENT.md` for complete technical details

---

## Quick Links

- **Debug Your Session:** `/debug-session.php`
- **Reset Password:** `/reset-user-password.php`
- **Login:** `/login`
- **Register:** `/register`
- **Admin Dashboard:** `/admin/dashboard` (requires admin session)

---

## ✨ Summary

✅ **Yes, sessions exist and are fully functional**  
✅ **Sessions store user ID, email, role, name**  
✅ **Sessions protect admin/agent access**  
✅ **Roles are checked on every protected page**  
✅ **Sessions are server-side and secure**  
✅ **You can debug your session anytime**  

**Everything is working as intended!** 🎉

