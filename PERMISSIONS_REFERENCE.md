# Permissions Reference Guide

This guide documents every permission that can be defined and assigned in the Helpdesk Ticketing System, along with the modules an administrator can add permissions under and how to name them.

## 1. Naming Convention

Every permission uses the format:

```
module.action
```

- `module` — the feature area the permission applies to (e.g. `tickets`, `users`, `reports`).
- `action` — the specific capability within that module (e.g. `view_all`, `create`, `close`).

Rules:

- **Lowercase** letters and underscores only (no spaces, dashes, or capitals).
- Example valid names: `ticket.create`, `user.view_all`, `admin.access`.
- The **module part must be singular for camel-style actions** (`ticket.*`, `user.*`, `department.*`) but stays consistent with the module options listed below.

## 2. Permission Modules

An administrator can create permissions under the following modules. The module is selected from the dropdown in the **Add New Permission** modal (Permissions tab > "+ Add New Permission").

| Module | Description | Example permission names you can add |
| --- | --- | --- |
| `tickets` | Ticket lifecycle, viewing, assignment, priority, merging. | `ticket.create`, `ticket.view_all`, `ticket.assign`, `ticket.close`, `ticket.delete`, `ticket.reopen`, `ticket.merge`, `ticket.export` |
| `users` | Manage end-users, agents and their accounts. | `user.view_all`, `user.create`, `user.update`, `user.delete`, `user.assign_role` |
| `departments` | Manage departments and help topics. | `department.view_all`, `department.create`, `department.update`, `department.delete`, `department.assign_agent`, `department.assign_topic` |
| `admin` | Access the administration panel and global controls. | `admin.access`, `admin.settings`, `admin.activity_logs`, `admin.anonymization` |
| `reports` | Dashboard statistics, analytics and data exports. | `report.view`, `report.export`, `report.trending`, `report.sla` |
| `settings` | System configuration (email providers, SLA, canned responses). | `settings.email`, `settings.sla`, `settings.canned_response`, `settings.security` |

## 3. Permissions Currently Defined

These are the permissions that exist in the system and can be assigned to any role. An administrator may also add more using the form on the Permissions tab.

| Permission name | Display name | Module | What it allows |
| --- | --- | --- | --- |
| `admin.access` | Access Admin Panel | `admin` | Access the administration panel |
| `ticket.create` | Create Ticket | `tickets` | Create new support tickets |
| `ticket.view_all` | View All Tickets | `tickets` | View tickets across all departments |
| `ticket.close` | Close Tickets | `tickets` | Close or resolve tickets |
| `department.view_all` | View All Departments | `departments` | View all departments |
| `user.view_all` | View All Users | `users` | View all users in the system |

## 4. Recommended Presets by Role

### Super Administrator
Duplicate of the `admin` role pattern — should receive **every** permission in the system.

### Administrator
- `admin.access`
- `ticket.create`, `ticket.view_all`, `ticket.assign`, `ticket.close`, `ticket.reopen`, `ticket.merge`
- `department.view_all`, `department.create`, `department.assign_agent`, `department.assign_topic`
- `user.view_all`, `user.create`, `user.update`
- `report.view`, `report.export`, `report.trending`
- `settings.email`, `settings.sla`

### Agent
- `ticket.create`, `ticket.view_all`, `ticket.close`
- `department.view_all`
- `user.view_all`

### User (regular ticket owner)
- `ticket.create` only (end-users create and follow their own tickets).

## 5. Best Practices

1. Use the `module.action` format consistently so permissions are easy to group and search.
2. Grant the **least privilege** needed for a role — start minimal and add as requirements appear.
3. Use the **Roles** column on the Permissions tab to see how many roles currently use a permission before editing/deleting it.
4. Deleting a permission is a **soft delete** (it is deactivated, not removed) — historical assignments are preserved and can be reactivated later.
5. After saving role permissions in the **Assign Permissions** modal, existing users of that role are affected immediately.

---

*This file lives at the project root (`PERMISSIONS_REFERENCE.md`) and is linked from the Permissions tab in **Roles & Permissions → Permissions → View Permissions Reference Guide**.*