# RBAC (Role-Based Access Control) Implementation Guide

## Overview
This ticketing system now implements a comprehensive Role-Based Access Control (RBAC) system with granular permissions and department-based access control.

## Installation

### Step 1: Run the RBAC Installation Script
Open your browser and navigate to:
```
http://localhost/ticketing-system/public/install-rbac.php
```

This will:
- Create all RBAC tables (roles, permissions, role_permissions, user_roles, department_agents)
- Insert default roles and permissions
- Migrate existing users to the new RBAC system
- Assign department managers automatically

### Step 2: Update Existing Tickets (if needed)
If you have existing tickets without departments:
```
http://localhost/ticketing-system/public/update-ticket-departments.php
```

## Role Hierarchy

### 1. Super Administrator (Level 100)
- **Full system access** - can do everything
- Can manage other admins
- Can access all tickets, users, and departments
- Can manage roles and permissions
- **Use Case:** System owner, primary administrator

### 2. Administrator (Level 80)
- System administrator with most privileges
- Cannot manage roles/permissions or other super admins
- Can manage users, departments, tickets across the system
- **Use Case:** IT managers, senior support staff

### 3. Department Manager (Level 50)
- **Can only manage their assigned department(s)**
- View and assign tickets within their department
- Manage agents in their department
- Edit department settings
- View department reports
- **Use Case:** Team leads, department heads

### 4. Agent (Level 10)
- **Can only view tickets in assigned department(s)**
- Can respond to and close tickets
- Can view department users
- Cannot assign tickets (unless granted in department_agents table)
- **Use Case:** Support agents, helpdesk staff

### 5. User (Level 5)
- Regular customer
- Can create and view own tickets
- **Use Case:** End users, customers

### 6. Guest (Level 1)
- Limited access
- Can create tickets
- **Use Case:** Non-registered users

## Permission System

Permissions are organized by modules:

### Ticket Permissions
- `ticket.view_all` - View all tickets system-wide
- `ticket.view_department` - View tickets in assigned department(s)
- `ticket.view_assigned` - View only assigned tickets
- `ticket.view_own` - View only own tickets
- `ticket.create` - Create new tickets
- `ticket.edit_all` - Edit any ticket
- `ticket.edit_department` - Edit department tickets
- `ticket.edit_assigned` - Edit assigned tickets
- `ticket.delete` - Delete tickets
- `ticket.assign` - Assign tickets to anyone
- `ticket.assign_department` - Assign tickets within department
- `ticket.close` - Close/resolve tickets
- `ticket.reopen` - Reopen closed tickets
- `ticket.change_priority` - Change priority
- `ticket.merge` - Merge duplicate tickets
- `ticket.transfer` - Transfer between departments

### User Management Permissions
- `user.view_all` - View all users
- `user.view_department` - View department users
- `user.create` - Create users
- `user.edit_all` - Edit any user
- `user.edit_department` - Edit department users
- `user.delete` - Delete users
- `user.manage_roles` - Assign roles
- `user.reset_password` - Reset passwords

### Department Permissions
- `department.view_all` - View all departments
- `department.view_own` - View own department
- `department.create` - Create departments
- `department.edit_all` - Edit any department
- `department.edit_own` - Edit own department
- `department.delete` - Delete departments
- `department.assign_agents` - Assign agents
- `department.assign_topics` - Assign help topics

### Report Permissions
- `report.view_all` - System-wide reports
- `report.view_department` - Department reports
- `report.export` - Export reports

### Settings Permissions
- `settings.view` - View settings
- `settings.edit` - Edit settings
- `settings.manage_sla` - Manage SLA policies
- `settings.manage_help_topics` - Manage help topics
- `settings.manage_automations` - Configure automations

### Admin Permissions
- `admin.access` - Access admin panel
- `admin.view_logs` - View system logs
- `admin.manage_roles` - Create/edit roles
- `admin.manage_permissions` - Assign permissions

## Department-Based Access Control

### Department Agents Table
Each agent-department relationship has additional permissions:

```php
- is_manager: Boolean - Is this user a manager of the department?
- can_assign_tickets: Boolean - Can assign tickets to other agents?
- can_close_tickets: Boolean - Can close tickets?
```

### How It Works

1. **Super Admins** - Have access to ALL departments automatically
2. **Department Managers** - Assigned to specific departments with `is_manager = true`
3. **Agents** - Assigned to specific departments with agent-level permissions
4. **Tickets** - Filtered based on:
   - User's role and permissions
   - Department assignments
   - Ticket ownership

## PHP API Usage

### Check User Roles
```php
// Check single role
if (Auth::isSuperAdmin()) { /* ... */ }
if (Auth::isDepartmentManager()) { /* ... */ }
if (Auth::isAgent()) { /* ... */ }

// Check any role
if (Auth::hasAnyRole(['admin', 'super_admin'])) { /* ... */ }

// Get user's highest role
$role = Auth::getHighestRole();
echo $role['display_name']; // "Department Manager"
```

### Check Permissions
```php
// Check single permission
if (Auth::hasPermission('ticket.view_all')) { /* ... */ }

// Check any permission
if (Auth::hasAnyPermission(['ticket.edit_all', 'ticket.edit_department'])) { /* ... */ }

// Require permission (redirect if not authorized)
Auth::requirePermission('user.create');
```

### Department Access
```php
// Get user's departments
$departments = Auth::getUserDepartments(); // Returns array of department IDs

// Check department access
if (Auth::isInDepartment($deptId)) { /* ... */ }

// Check if manager of department
if (Auth::isDepartmentManagerOf($deptId)) { /* ... */ }

// Check ticket access
if (Auth::canAccessTicket($ticket)) { /* ... */ }
```

### Require Access Level
```php
// Require admin
Auth::requireAdmin();

// Require super admin
Auth::requireSuperAdmin();

// Require department manager
Auth::requireDepartmentManager();

// Require agent
Auth::requireAgent();
```

## Model Usage

### Role Model
```php
$roleModel = new Role();

// Get user's roles
$roles = $roleModel->getUserRoles($userId);

// Check if user has role
if ($roleModel->userHasRole($userId, 'super_admin')) { /* ... */ }

// Assign role to user
$roleModel->assignToUser($userId, $roleId, $assignedBy);

// Remove role from user
$roleModel->removeFromUser($userId, $roleId);
```

### Permission Model
```php
$permModel = new Permission();

// Get user's permissions
$permissions = $permModel->getUserPermissions($userId);

// Check permission
if ($permModel->userHasPermission($userId, 'ticket.view_all')) { /* ... */ }

// Get permissions by module
$ticketPerms = $permModel->getByModule('tickets');
```

### DepartmentAgent Model
```php
$deptAgentModel = new DepartmentAgent();

// Get user's departments
$depts = $deptAgentModel->getUserDepartments($userId);

// Get agents in department
$agents = $deptAgentModel->getDepartmentAgents($deptId);

// Assign agent to department
$deptAgentModel->assignAgent($deptId, $userId, $isManager, $canAssign, $canClose);

// Check if user can assign tickets in department
if ($deptAgentModel->canAssignTickets($userId, $deptId)) { /* ... */ }
```

## Automatic Migrations

The installation script automatically:

1. **Migrates existing users:**
   - Admins → Super Admin role
   - Staff → Agent role (or Department Manager if they manage a department)
   - Users → User role
   - Guests → Guest role

2. **Migrates department managers:**
   - Creates department_agents entries for existing managers
   - Upgrades their role to Department Manager
   - Grants manager permissions

3. **Preserves backward compatibility:**
   - Old `$_SESSION['user_role']` still works
   - Old `Auth::isAdmin()` checks still work
   - Gradual migration to RBAC

## Testing Checklist

After installation, test:

- [ ] Super admin can access all tickets and departments
- [ ] Department manager can only see their department's tickets
- [ ] Department manager can assign tickets within their department
- [ ] Agents can only view tickets in their assigned department
- [ ] Agents cannot access other departments' tickets
- [ ] Regular users can only see their own tickets
- [ ] Ticket counts on dashboards reflect filtered access
- [ ] Permission checks work correctly in UI

## Security Features

1. **Role Hierarchy** - Higher roles can manage lower roles
2. **Department Isolation** - Strict department-based filtering
3. **Permission Checking** - Granular permission system
4. **Backward Compatible** - Doesn't break existing functionality
5. **Super Admin Override** - Super admins bypass all restrictions

## Future Enhancements

Potential additions:
- UI for role/permission management
- Custom roles creation
- Permission inheritance
- Time-based access control
- Audit logging for permission changes
- Multi-department support for tickets
