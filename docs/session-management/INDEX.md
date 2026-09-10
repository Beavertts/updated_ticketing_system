# 🔐 Session Management Documentation

## Complete Session Management Guide

| File | Purpose |
|------|---------|
| **SESSION_MANAGEMENT.md** | Complete session guide (50+ pages) |
| **SESSION_QUICK_REFERENCE.md** | Quick reference (10 pages) |
| **SESSION_VISUAL_DIAGRAMS.md** | Visual diagrams (15 pages) |

---

## Session System Overview

✅ **Sessions exist** for admin, agent, and user roles  
✅ **Session storage:** Server-side PHP sessions  
✅ **Session variables:** 4 data items stored  
✅ **Protection:** Multiple security layers  
✅ **RBAC:** Role-based access control  

---

## Files in This Folder

### SESSION_MANAGEMENT.md
**Comprehensive guide covering:**
- Session initialization and storage
- 4 session variables explained
- Role-based access control per role
- Complete session flow
- Protected routes listing
- Session lifecycle
- Security features
- Configuration recommendations
- Best practices

### SESSION_QUICK_REFERENCE.md
**Quick reference covering:**
- Session storage summary
- Permission matrix by role
- Session workflow
- Debug URLs
- Common operations
- Security features
- Troubleshooting

### SESSION_VISUAL_DIAGRAMS.md
**Visual explanations:**
- Session architecture overview
- Login process flow
- Session persistence
- RBAC matrix
- Data lifecycle
- Multi-request timeline
- Protection layers
- Debug output examples

---

## Session Variables (4 total)

```
$_SESSION['user_id']      → Numeric user ID
$_SESSION['user_email']   → User email address
$_SESSION['user_role']    → User role (admin, agent, user)
$_SESSION['user_name']    → Full user name
```

---

## Roles & Permissions

| Role | Dashboard | Tickets | Users | Admin Features |
|------|-----------|---------|-------|-----------------|
| Admin | Yes | Yes | Yes | Full access |
| Agent | Yes | Yes | No | Limited access |
| User | Yes | Own only | No | No access |

---

## Key Components

### Session Creation
- Login → Password verification → Session created
- Sessions stored server-side
- Cookie sent to browser (session ID only)

### Session Validation
- Every request checks session
- Auth middleware validates user
- Role checks performed
- Protected routes enforced

### Session Destruction
- Logout → Session destroyed
- Server file deleted
- Cookie expires
- Access denied after

---

## Debug Tools Available

- `/debug-session.php` - View current session state
- `/check-users.php` - List all users in database
- `/debug-login.php` - Test password verification
- `/reset-user-password.php` - Reset user password

---

## Recommended Reading

**Quick Understanding (10 min):**
1. `SESSION_QUICK_REFERENCE.md`

**Complete Understanding (30 min):**
1. `SESSION_MANAGEMENT.md`
2. `SESSION_VISUAL_DIAGRAMS.md`

**Implementation (40 min):**
1. `SESSION_MANAGEMENT.md` (understand)
2. `SESSION_QUICK_REFERENCE.md` (reference)
3. Use debug tools to verify

---

## Key Files

- `app/middleware/Auth.php` - Session validation logic
- `public/index.php` - Session initialization (session_start)
- `app/controllers/AuthController.php` - Login handler
- `app/models/User.php` - User model

---

## Common Operations

### Check if Logged In
```php
Auth::isLoggedIn()  // Returns true/false
```

### Check if Admin
```php
Auth::isAdmin()  // Returns true/false
```

### Require Admin Access
```php
Auth::requireAdmin()  // Denies if not admin
```

### Get Session Data
```php
$_SESSION['user_id']    // User's numeric ID
$_SESSION['user_email'] // User's email
$_SESSION['user_role']  // User's role
$_SESSION['user_name']  // User's name
```

---

## Security Features

✅ **Server-side storage** - Data never leaves server  
✅ **Session ID only in cookie** - No sensitive data in cookie  
✅ **PHP native sessions** - Built-in security  
✅ **Role-based checks** - Permission validation  
✅ **Protected routes** - Middleware enforcement  
✅ **Session destruction** - Proper cleanup on logout  

---

## Troubleshooting

**Session not working?**
1. Check `session_start()` at index.php line 6
2. Verify `department_agents` table exists
3. Check user role in database
4. Use `/debug-session.php` to verify

**Access denied?**
1. Check user role with `/debug-session.php`
2. Verify route has correct auth requirement
3. Check middleware in Auth.php

**Password issues?**
1. Use `/debug-login.php` to test
2. Use `/reset-user-password.php` to reset
3. Verify password hash in database

---

## Related Documentation

- **Department Fix:** `../department-fix/`
- **Setup:** `../setup/`
- **Troubleshooting:** `../troubleshooting/`

---

**Status:** ✅ COMPREHENSIVE  
**Last Updated:** October 29, 2025

