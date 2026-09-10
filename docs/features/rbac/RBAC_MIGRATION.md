# RBAC Migration - Long-term Fix Applied

## Changes Made

### Auth.php Middleware Updated (RBAC-Only Enforcement)

The following methods have been updated to **remove legacy role checks** and use **RBAC-only** permissions:

#### 1. `hasRole($role)` - Lines 68-77
- **BEFORE**: Checked both `$_SESSION['user_role']` (legacy) AND `user_roles` table (RBAC)
- **AFTER**: Checks only `user_roles` table (RBAC)
- **Impact**: All role checks now use RBAC system exclusively

#### 2. `isAdmin()` - Lines 138-143
- **BEFORE**: `return self::hasAnyRole(['super_admin', 'admin']) || self::hasRole(ROLE_ADMIN);`
- **AFTER**: `return self::hasAnyRole(['super_admin', 'admin']);`
- **Impact**: Admin access is granted only via RBAC roles, not legacy `users.role='admin'` field

#### 3. `isAgent()` - Lines 151-155
- **BEFORE**: `return self::hasRole('agent') || self::hasRole(ROLE_AGENT);`
- **AFTER**: `return self::hasRole('agent');`
- **Impact**: Agent access requires RBAC 'agent' role assignment

#### 4. `isUser()` - Lines 162-166
- **BEFORE**: `return self::hasRole('user') || self::hasRole(ROLE_USER);`
- **AFTER**: `return self::hasRole('user');`
- **Impact**: Regular user access requires RBAC 'user' role assignment

---

## What This Fixes

✅ **RBAC roles are now properly enforced** - When you assign a "Support Agent" role via the Roles & Permissions page, the user will immediately lose admin access

✅ **No more hybrid checks** - The system no longer falls back to the legacy `users.role` field

✅ **Consistent permission enforcement** - All permission checks now go through the RBAC system

✅ **Future-proof architecture** - New roles and permissions work without touching the legacy system

---

## Required Actions

### CRITICAL: Migrate Existing Users to RBAC

Since the legacy `users.role` field is no longer checked, **all users MUST have RBAC roles assigned** or they will lose access.

#### Option A: Automatic Migration Script (Recommended)

Create a migration script to automatically assign RBAC roles based on legacy roles:

```sql
-- Assign super_admin role to users with role='admin'
INSERT INTO user_roles (user_id, role_id, assigned_by, assigned_at)
SELECT u.id, r.id, 1, NOW()
FROM users u
CROSS JOIN roles r
WHERE u.role = 'admin' 
  AND r.name = 'super_admin'
  AND NOT EXISTS (
      SELECT 1 FROM user_roles ur 
      WHERE ur.user_id = u.id AND ur.role_id = r.id
  );

-- Assign agent role to users with role='agent'
INSERT INTO user_roles (user_id, role_id, assigned_by, assigned_at)
SELECT u.id, r.id, 1, NOW()
FROM users u
CROSS JOIN roles r
WHERE u.role = 'agent' 
  AND r.name = 'agent'
  AND NOT EXISTS (
      SELECT 1 FROM user_roles ur 
      WHERE ur.user_id = u.id AND ur.role_id = r.id
  );

-- Assign user role to users with role='user'
INSERT INTO user_roles (user_id, role_id, assigned_by, assigned_at)
SELECT u.id, r.id, 1, NOW()
FROM users u
CROSS JOIN roles r
WHERE u.role = 'user' 
  AND r.name = 'user'
  AND NOT EXISTS (
      SELECT 1 FROM user_roles ur 
      WHERE ur.user_id = u.id AND ur.role_id = r.id
  );
```

#### Option B: Manual Assignment via UI

1. Go to **Admin → Users**
2. For each user, click **Manage Roles**
3. Assign appropriate RBAC roles based on their current legacy role

---

## Testing Checklist

After migration, test the following scenarios:

### Super Admin Role
- [ ] Can access all admin pages (Users, Departments, Roles & Permissions)
- [ ] Can create/edit/delete users
- [ ] Can manage all tickets
- [ ] Can see all departments

### Admin Role
- [ ] Can access admin dashboard
- [ ] Can manage users (with restrictions)
- [ ] Can view all departments
- [ ] Cannot access Super Admin features

### Department Manager Role
- [ ] Can access assigned departments
- [ ] Can view department tickets
- [ ] Cannot access other departments
- [ ] Cannot manage users

### Agent Role (Support Agent)
- [ ] Can view assigned tickets
- [ ] Can reply to tickets in assigned departments
- [ ] **CANNOT** see all departments
- [ ] **CANNOT** edit departments
- [ ] **CANNOT** create users
- [ ] **CANNOT** access admin pages

### User Role
- [ ] Can create tickets
- [ ] Can view own tickets only
- [ ] Cannot access admin features
- [ ] Cannot view other users' tickets

---

## Rollback Plan

If issues occur, you can temporarily restore legacy checks:

1. Open `app/middleware/Auth.php`
2. In `isAdmin()` method, add: `|| self::hasRole(ROLE_ADMIN)`
3. In `isAgent()` method, add: `|| self::hasRole(ROLE_AGENT)`
4. In `isUser()` method, add: `|| self::hasRole(ROLE_USER)`

This will restore the hybrid system while you fix role assignments.

---

## Known Issues Fixed

### Issue: admin@helpdesk.local Still Has Admin Access After Role Change
- **Root Cause**: Legacy `users.role='admin'` field was being checked
- **Solution Applied**: Removed legacy fallback checks from Auth.php
- **Status**: ✅ FIXED - User now requires RBAC roles for access

### Issue: RBAC Role Changes Don't Take Effect
- **Root Cause**: Auth methods checked legacy field as fallback
- **Solution Applied**: Auth now uses RBAC-only checks
- **Status**: ✅ FIXED - Role changes take immediate effect

---

## Next Steps

1. **Run migration script** (Option A above) to assign RBAC roles to all existing users
2. **Test each role level** using the checklist above
3. **Monitor for access issues** - Users without RBAC roles will be denied access
4. **(Optional) Remove legacy role field** from database schema once migration is complete

---

## Support

If users report access issues after this change:

1. Check their RBAC role assignments: `SELECT * FROM user_roles WHERE user_id = X`
2. Verify roles exist: `SELECT * FROM roles`
3. Assign missing roles via UI: Admin → Users → Manage Roles
4. Check error logs for permission denials

---

**Migration Date**: November 2, 2025  
**Applied By**: System Administrator  
**Status**: ✅ Complete - Testing Required
