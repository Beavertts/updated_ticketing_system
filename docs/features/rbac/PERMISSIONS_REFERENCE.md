# Permissions Reference Guide

## Overview
This document lists all available permissions that can be created and assigned in the **Roles & Permissions** management page. Use this as a reference when adding new permissions to ensure consistency and proper naming conventions.

---

## Permission Naming Convention

Permissions follow this format: `module.action`

**Examples:**
- `ticket.view_all` - View all tickets system-wide
- `user.create` - Create new users
- `department.edit_own` - Edit own department

---

## Available Permissions by Module

### 1. TICKET PERMISSIONS
**Module Name:** `ticket`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `ticket.view_all` | View all tickets system-wide | Super Admin, Admin |
| `ticket.view_department` | View tickets in assigned department(s) only | Department Manager |
| `ticket.view_assigned` | View only tickets assigned to user | Agent (optional) |
| `ticket.view_own` | View only tickets created by user | User, Guest |
| `ticket.create` | Create new tickets | All roles |
| `ticket.edit_all` | Edit any ticket in the system | Super Admin, Admin |
| `ticket.edit_department` | Edit tickets in assigned department only | Department Manager |
| `ticket.edit_assigned` | Edit only tickets assigned to user | Agent |
| `ticket.edit_own` | Edit only own tickets | User |
| `ticket.delete` | Delete tickets (any) | Super Admin, Admin |
| `ticket.assign` | Assign tickets to any agent system-wide | Super Admin, Admin |
| `ticket.assign_department` | Assign tickets within department only | Department Manager |
| `ticket.close` | Close/resolve tickets | Agent, Department Manager, Admin |
| `ticket.reopen` | Reopen closed tickets | Agent, Department Manager, Admin |
| `ticket.change_priority` | Change ticket priority | Agent, Department Manager, Admin |
| `ticket.merge` | Merge duplicate tickets | Department Manager, Admin |
| `ticket.transfer` | Transfer tickets between departments | Admin, Department Manager |
| `ticket.export` | Export ticket data | Admin, Department Manager |

---

### 2. USER MANAGEMENT PERMISSIONS
**Module Name:** `user`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `user.view_all` | View all users system-wide | Super Admin, Admin |
| `user.view_department` | View users in assigned department only | Department Manager |
| `user.create` | Create new users/staff | Super Admin, Admin |
| `user.edit_all` | Edit any user account | Super Admin, Admin |
| `user.edit_department` | Edit users in assigned department | Department Manager |
| `user.edit_own` | Edit own profile | All roles |
| `user.delete` | Delete user accounts | Super Admin, Admin |
| `user.manage_roles` | Assign/remove roles from users | Super Admin |
| `user.reset_password` | Reset user passwords | Super Admin, Admin |
| `user.suspend` | Suspend/unsuspend user accounts | Super Admin, Admin |
| `user.impersonate` | Login as another user | Super Admin (use carefully) |

---

### 3. DEPARTMENT PERMISSIONS
**Module Name:** `department`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `department.view_all` | View all departments | Super Admin, Admin |
| `department.view_own` | View own assigned department | Department Manager, Agent |
| `department.create` | Create new departments | Super Admin, Admin |
| `department.edit_all` | Edit any department | Super Admin, Admin |
| `department.edit_own` | Edit own department settings | Department Manager |
| `department.delete` | Delete departments | Super Admin, Admin |
| `department.assign_agents` | Assign agents to departments | Super Admin, Admin, Department Manager |
| `department.assign_topics` | Assign help topics to departments | Super Admin, Admin |
| `department.view_stats` | View department statistics | Department Manager, Admin |

---

### 4. REPORT PERMISSIONS
**Module Name:** `report`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `report.view_all` | View system-wide reports | Super Admin, Admin |
| `report.view_department` | View department-specific reports | Department Manager |
| `report.view_own` | View personal performance reports | Agent |
| `report.export` | Export reports to CSV/PDF | Admin, Department Manager |
| `report.schedule` | Schedule automated reports | Admin |
| `report.custom` | Create custom reports | Admin |

---

### 5. SETTINGS PERMISSIONS
**Module Name:** `settings`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `settings.view` | View system settings | Admin, Department Manager |
| `settings.edit` | Edit system settings | Super Admin, Admin |
| `settings.manage_sla` | Manage SLA policies | Super Admin, Admin |
| `settings.manage_help_topics` | Manage help topics | Super Admin, Admin |
| `settings.manage_automations` | Configure automations/workflows | Super Admin, Admin |
| `settings.manage_canned_responses` | Manage canned responses | Admin, Department Manager |
| `settings.manage_email_templates` | Edit email templates | Admin |
| `settings.manage_fields` | Manage custom fields | Admin |

---

### 6. ADMIN PANEL PERMISSIONS
**Module Name:** `admin`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `admin.access` | Access admin panel | Agent, Department Manager, Admin |
| `admin.view_logs` | View system activity logs | Admin |
| `admin.view_dashboard` | Access admin dashboard | Agent, Department Manager, Admin |
| `admin.manage_roles` | Create/edit/delete roles | Super Admin |
| `admin.manage_permissions` | Create/edit/delete permissions | Super Admin |
| `admin.system_maintenance` | Perform maintenance tasks | Super Admin |

---

### 7. SLA (Service Level Agreement) PERMISSIONS
**Module Name:** `sla`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `sla.view` | View SLA policies | Admin, Department Manager |
| `sla.create` | Create new SLA policies | Admin |
| `sla.edit` | Edit SLA policies | Admin |
| `sla.delete` | Delete SLA policies | Admin |
| `sla.assign` | Assign SLA to departments/topics | Admin |

---

### 8. HELP TOPIC PERMISSIONS
**Module Name:** `help_topic`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `help_topic.view` | View help topics | All roles |
| `help_topic.create` | Create new help topics | Admin |
| `help_topic.edit` | Edit help topics | Admin |
| `help_topic.delete` | Delete help topics | Admin |
| `help_topic.assign` | Assign help topics to departments | Admin |

---

### 9. CANNED RESPONSE PERMISSIONS
**Module Name:** `canned_response`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `canned_response.view_all` | View all canned responses | Admin, Department Manager |
| `canned_response.view_department` | View department canned responses | Agent |
| `canned_response.create` | Create canned responses | Admin, Department Manager |
| `canned_response.edit_all` | Edit any canned response | Admin |
| `canned_response.edit_own` | Edit own canned responses | Agent, Department Manager |
| `canned_response.delete` | Delete canned responses | Admin |

---

### 10. ACTIVITY LOG PERMISSIONS
**Module Name:** `activity`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `activity.view_all` | View all system activity logs | Super Admin, Admin |
| `activity.view_department` | View department activity | Department Manager |
| `activity.view_own` | View own activity | All roles |
| `activity.export` | Export activity logs | Admin |
| `activity.delete` | Delete activity logs | Super Admin |

---

### 11. KNOWLEDGE BASE PERMISSIONS (Future)
**Module Name:** `kb`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `kb.view_public` | View public knowledge base articles | All roles |
| `kb.view_internal` | View internal KB articles | Agent, Admin |
| `kb.create` | Create KB articles | Admin, Department Manager |
| `kb.edit_all` | Edit any KB article | Admin |
| `kb.edit_own` | Edit own KB articles | Department Manager |
| `kb.delete` | Delete KB articles | Admin |
| `kb.publish` | Publish/unpublish articles | Admin |

---

### 12. NOTIFICATION PERMISSIONS (Future)
**Module Name:** `notification`

| Permission Name | Description | Typical Roles |
|----------------|-------------|---------------|
| `notification.send` | Send system notifications | Admin |
| `notification.broadcast` | Send broadcast messages | Admin |
| `notification.email` | Send email notifications | Admin |
| `notification.sms` | Send SMS notifications | Admin |

---

## How to Add Permissions

### Step 1: Navigate to Roles & Permissions Page
1. Login as **Super Admin**
2. Go to **Admin Panel** → **Roles & Permissions**
3. Click the **Permissions** tab

### Step 2: Add New Permission
1. Click **"+ Add Permission"** button
2. Fill in the form:
   - **Permission Name:** Use format `module.action` (e.g., `ticket.export`)
   - **Display Name:** Human-readable name (e.g., "Export Tickets")
   - **Description:** Clear description of what this permission allows
   - **Module:** Choose existing module or create new one (e.g., `ticket`, `user`, `department`)

### Step 3: Assign to Roles
1. Go to **Roles** tab
2. Click **"Manage Permissions"** for the desired role
3. Check the new permission(s) you just created
4. Click **"Update Permissions"**

---

## Default Role Assignments

### Super Administrator
- **All permissions** - automatically granted

### Administrator
- All ticket permissions except `ticket.view_assigned`, `ticket.edit_assigned`
- All user permissions except `user.impersonate`
- All department permissions
- All settings permissions
- All admin permissions except `admin.manage_roles`, `admin.manage_permissions`
- All SLA, help topic, canned response permissions

### Department Manager
- `ticket.view_department`, `ticket.edit_department`, `ticket.assign_department`, `ticket.close`, `ticket.reopen`, `ticket.change_priority`
- `user.view_department`, `user.edit_department`
- `department.view_own`, `department.edit_own`, `department.assign_agents`, `department.view_stats`
- `report.view_department`, `report.export`
- `admin.access`, `admin.view_dashboard`
- `canned_response.view_department`, `canned_response.create`, `canned_response.edit_own`

### Agent
- `ticket.view_department`, `ticket.view_assigned`, `ticket.edit_assigned`, `ticket.close`, `ticket.reopen`
- `user.view_department`, `user.edit_own`
- `department.view_own`
- `admin.access`, `admin.view_dashboard`
- `canned_response.view_department`, `canned_response.edit_own`
- `report.view_own`

### User (Regular Customer)
- `ticket.create`, `ticket.view_own`, `ticket.edit_own`
- `user.edit_own`
- `kb.view_public`

---

## Best Practices

### ✅ DO:
- Use consistent naming: `module.action_scope`
- Keep descriptions clear and concise
- Group related permissions by module
- Document any custom permissions you create
- Test permissions after assignment
- Review permissions regularly

### ❌ DON'T:
- Create duplicate permissions with different names
- Use spaces or special characters in permission names
- Give overly broad permissions to low-level roles
- Delete system permissions (mark as deprecated instead)
- Forget to assign new permissions to appropriate roles

---

## Permission Scope Hierarchy

```
_all       > _department    > _assigned    > _own
(System)     (Department)     (Assigned)     (Personal)

Example:
ticket.view_all > ticket.view_department > ticket.view_assigned > ticket.view_own
```

**Rule:** A user with `ticket.view_all` can see everything. A user with `ticket.view_department` can only see their department tickets.

---

## Common Permission Combinations

### For Help Desk Agents:
```
✓ ticket.view_department
✓ ticket.edit_assigned
✓ ticket.close
✓ user.view_department
✓ canned_response.view_department
✓ admin.access
```

### For Department Managers:
```
✓ All Agent permissions, PLUS:
✓ ticket.assign_department
✓ ticket.transfer
✓ user.edit_department
✓ department.edit_own
✓ report.view_department
```

### For System Administrators:
```
✓ All permissions except:
  ✗ admin.manage_roles (Super Admin only)
  ✗ admin.manage_permissions (Super Admin only)
  ✗ user.impersonate (Super Admin only)
```

---

## Testing Permissions

After creating/assigning permissions:

1. **Test with test user:**
   - Create a test user with the role
   - Login as that user
   - Verify they can/cannot access features

2. **Check UI elements:**
   - Buttons should hide if no permission
   - Menu items should hide if no access
   - Forms should validate permissions

3. **Check API/backend:**
   - Direct URL access should be blocked
   - AJAX requests should validate permissions
   - Database queries should filter by permission

---

## Troubleshooting

### Permission not working?
1. Clear browser cache
2. Logout and login again
3. Check role has permission assigned in database
4. Verify `Auth::hasPermission('permission.name')` is called in controller
5. Check `<?php if (Auth::hasPermission('permission.name')): ?>` in views

### User can't see features?
1. Check user's role in Users page
2. Check role has correct permissions in Roles & Permissions page
3. Verify permission exists in Permissions tab
4. Super Admin bypass might be affecting testing

---

## Quick Reference Table

| Action | Permission Required | Alternative Check |
|--------|-------------------|-------------------|
| Access admin panel | `admin.access` | `Auth::isAdmin()` |
| View all tickets | `ticket.view_all` | `Auth::isSuperAdmin()` |
| Create users | `user.create` | `Auth::isAdmin()` |
| Edit roles | `admin.manage_roles` | `Auth::isSuperAdmin()` |
| Delete departments | `department.delete` | `Auth::isAdmin()` |
| View activity logs | `activity.view_all` | `Auth::isAdmin()` |

---

## Support

- **RBAC Guide:** See `RBAC_GUIDE.md` for implementation details
- **Database Schema:** See `database/enhanced-schema.sql`
- **Code Examples:** See `app/middleware/Auth.php`

---

**Last Updated:** November 2, 2025  
**Version:** 1.0
