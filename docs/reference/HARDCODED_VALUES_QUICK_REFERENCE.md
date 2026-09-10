# 🔒 Hardcoded Values Remediation - Quick Reference

**Status:** ✅ Complete | **Date:** October 29, 2025

---

## What Was Fixed

All hardcoded ENUM values (strings like 'closed', 'open', 'admin', etc.) have been replaced with centralized constants. This makes the codebase easier to maintain and less error-prone.

---

## Files Changed

| File | Changes | Type |
|------|---------|------|
| `config/Database.php` | Database credentials now use Config constants | Critical |
| `app/controllers/AdminController.php` | 7 status/role replacements | Major |
| `app/models/Department.php` | 1 role query replacement | Minor |
| `app/views/admin/users.php` | 1 role check replacement | Minor |
| `app/views/guest/view-ticket-status.php` | 2 status replacements | Minor |
| `app/views/guest/create-ticket.php` | 4 priority replacements | Minor |

**Total Changes:** 16 instances across 6 files

---

## Constants Reference

### User Roles
```php
ROLE_ADMIN    // 'admin'    - Full system access
ROLE_AGENT    // 'agent'    - Support staff access
ROLE_USER     // 'user'     - Regular user access
```

### Ticket Status
```php
STATUS_OPEN          // 'open'         - Newly created ticket
STATUS_IN_PROGRESS   // 'in_progress'  - Being worked on
STATUS_PENDING       // 'pending'      - Awaiting response
STATUS_RESOLVED      // 'resolved'     - Resolved but open
STATUS_CLOSED        // 'closed'       - Closed/archived
```

### Priority Levels
```php
PRIORITY_LOW      // 'low'      - Low priority
PRIORITY_MEDIUM   // 'medium'   - Standard priority
PRIORITY_HIGH     // 'high'     - High priority
PRIORITY_URGENT   // 'urgent'   - Critical/urgent
```

### Database Configuration
```php
DB_HOST   // 'localhost'
DB_USER   // 'root'
DB_PASS   // ''
DB_NAME   // 'ticketing_system'
```

---

## Code Examples

### ✅ CORRECT - Using Constants

```php
// Checking status
if ($ticket['status'] === STATUS_CLOSED) {
    // Ticket is closed
}

// Checking role
if ($user['role'] === ROLE_AGENT) {
    // User is agent
}

// Setting priority
$data['priority'] = PRIORITY_HIGH;

// Database credentials (automatic via Config)
$host = DB_HOST;    // From Config.php
```

### ❌ WRONG - Hardcoded Values (Don't Do This!)

```php
// BAD - String literal
if ($ticket['status'] === 'closed') {
    // Risk: typo like 'closed' vs 'Close' breaks logic
}

// BAD - Different string
if ($user['role'] === 'agent_account') {
    // Risk: doesn't match database ENUM value
}

// BAD - Hardcoded credentials
private $host = 'localhost';
private $user = 'root';
// Risk: Scattered, hard to change, security issue
```

---

## How to Use in Your Code

### In Controllers
```php
class TicketController {
    public function close() {
        $data = [
            'status' => STATUS_CLOSED,  // ✅ Use constant
            'priority' => PRIORITY_HIGH
        ];
    }
}
```

### In Views
```php
<!-- Check status -->
<?php if ($ticket['status'] === STATUS_CLOSED): ?>
    <p>Ticket is closed</p>
<?php endif; ?>

<!-- Check role -->
<?php if ($user['role'] === ROLE_ADMIN): ?>
    <p>Admin-only content</p>
<?php endif; ?>

<!-- Show priority -->
<select name="priority">
    <option value="<?php echo PRIORITY_LOW; ?>">Low</option>
    <option value="<?php echo PRIORITY_HIGH; ?>">High</option>
</select>
```

### In Models
```php
class Ticket {
    public function create($data) {
        $query = "INSERT INTO tickets (status, priority) VALUES (?, ?)";
        // Constants work in queries too!
        $stmt->execute([STATUS_OPEN, PRIORITY_MEDIUM]);
    }
}
```

### In Middleware
```php
class Auth {
    public static function requireAdmin() {
        if (!self::hasRole(ROLE_ADMIN)) {  // ✅ Use constant
            die('Access Denied');
        }
    }
}
```

---

## Where Constants Are Defined

### Core Constants
**File:** `config/Constants.php`
- User Roles: ROLE_ADMIN, ROLE_AGENT, ROLE_USER
- Status: STATUS_OPEN, STATUS_CLOSED, etc.
- Priority: PRIORITY_LOW, PRIORITY_HIGH, etc.

### Configuration
**File:** `config/Config.php`
- Database: DB_HOST, DB_USER, DB_PASS, DB_NAME
- URLs: APP_URL, SITE_URL
- Application: APP_NAME, APP_VERSION

---

## Verification Checklist

When adding new features or modifying code:

- [ ] Use constants for all role values
- [ ] Use constants for all status values
- [ ] Use constants for all priority values
- [ ] Use DB_HOST, DB_USER, DB_PASS, DB_NAME (not hardcoded)
- [ ] No string literals matching ENUM values
- [ ] Use === for comparisons (strict equality)
- [ ] Run PHP syntax check: `php -l filename.php`

---

## Quick Search

If you see hardcoded values like these in code, **replace them**:

```
'admin'         → ROLE_ADMIN
'agent'         → ROLE_AGENT
'user'          → ROLE_USER
'open'          → STATUS_OPEN
'closed'        → STATUS_CLOSED
'in_progress'   → STATUS_IN_PROGRESS
'pending'       → STATUS_PENDING
'resolved'      → STATUS_RESOLVED
'low'           → PRIORITY_LOW
'medium'        → PRIORITY_MEDIUM
'high'          → PRIORITY_HIGH
'urgent'        → PRIORITY_URGENT
```

---

## Database Connection

The database connection now uses constants automatically:

```php
// Before (hardcoded)
private $host = 'localhost';
private $user = 'root';

// After (uses Config)
$this->host = DB_HOST;    // Defined in config/Config.php
$this->user = DB_USER;
```

To change database credentials, edit `config/Config.php` only - all files use it automatically!

---

## Common Mistakes to Avoid

### ❌ This will break:
```php
if ($ticket['status'] === 'Close') {  // Wrong case!
    // Won't match 'closed'
}
```

### ❌ This is risky:
```php
$status = 'closed';  // Hardcoded - use constant instead
```

### ✅ This is correct:
```php
if ($ticket['status'] === STATUS_CLOSED) {  // Correct!
    // Will match constant value
}
```

---

## Testing Your Changes

After modifying code with constants:

```bash
# Check PHP syntax
php -l path/to/file.php

# Run the application
# Test:
# - Login with different roles (admin, agent, user)
# - Create tickets with different statuses
# - Change ticket priorities
# - Close tickets
```

---

## Support

For questions about constants or hardcoded values:
1. Check `config/Constants.php` for available constants
2. Check `config/Config.php` for configuration values
3. See full audit report: `HARDCODED_VALUES_AUDIT.md`
4. Search code for examples: `grep -r "STATUS_OPEN" app/`

---

**Remember:** Using constants makes your code:
- ✅ Easier to maintain
- ✅ Less error-prone
- ✅ More professional
- ✅ Faster to update

**Always prefer constants over hardcoded strings!**

