# Ticket Deletion Logging System

## Overview
The system now tracks all ticket deletions with detailed logging. Admins can view a complete audit trail of deleted tickets, including:
- Who deleted the ticket
- When it was deleted
- What ticket was deleted (ID, number, title)
- Detailed information about the deletion

## Features Implemented

### 1. ActivityLog Model
**File:** `app/models/ActivityLog.php`

Provides methods for logging and retrieving activities:
- `create($data)` - Create a new activity log entry
- `getAll($limit, $offset)` - Get all activity logs with pagination
- `getByTicketId($ticket_id)` - Get logs for specific ticket
- `getByUserId($user_id)` - Get logs for specific user
- `getDeletionLogs($limit, $offset)` - Get deletion logs only
- `countTotal()` - Count total logs
- `countDeletions()` - Count total deletions

### 2. Admin Controller Updates
**File:** `app/controllers/AdminController.php`

#### Updated Methods:
- `deleteTicket()` - Now logs single ticket deletions
- `deleteTickets()` - Now logs bulk ticket deletions
- `activityLogs()` - NEW method to display activity logs

#### Deletion Logging:
When a ticket is deleted, the system logs:
```php
[
    'ticket_id' => $ticketId,
    'user_id' => $_SESSION['user_id'],  // Who deleted it
    'action' => 'ticket_deleted',
    'description' => 'Ticket #19 (pc not working) deleted by admin',
    'old_value' => json_encode([
        'id' => $ticketId,
        'number' => $ticket['ticket_number'],
        'title' => $ticket['title']
    ])
]
```

### 3. Router Updates
**File:** `public/index.php`

- Added `ActivityLog` model loader
- Added `admin/activity-logs` route
- Routes to `AdminController::activityLogs()`

### 4. Activity Logs View
**File:** `app/views/admin/activity-logs.php`

Displays activity logs with two tabs:

#### Tab 1: All Activities
Shows all system activities:
- Action type with color-coded badge
- User who performed the action (name, email)
- Related ticket (number, title)
- Description of what happened
- Timestamp of the action

#### Tab 2: Ticket Deletions
Specialized view for deleted tickets:
- Deleted ticket ID
- Ticket number and title
- Who deleted it (admin/agent name and email)
- When it was deleted
- Full deletion details

## Usage

### Accessing Activity Logs
1. Login as admin
2. Navigate to: `Admin → Activity Logs`
3. View all activities or filter by deletions
4. Use pagination to browse through logs

### What Gets Logged

**Single Ticket Deletion:**
- Admin deletes 1 ticket via "Delete" button
- Logged with full ticket details

**Bulk Ticket Deletion:**
- Admin selects multiple tickets and clicks "Delete Selected"
- Each deletion is logged individually
- Includes ticket ID, number, and title

### Log Information

Each deletion log entry contains:
| Field | Contains |
|-------|----------|
| Ticket ID | Original ticket ID from database |
| Ticket Number | Format: TKT-YYYYMMDD-#### |
| Ticket Title | The ticket's subject/title |
| Deleted By | Admin/Agent name and email |
| Deletion Date | Timestamp when deleted |
| Details | Full description of deletion |

## Database

### activity_logs Table
```sql
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ticket_id INT,
    user_id INT,
    action VARCHAR(100),
    description TEXT,
    old_value VARCHAR(255),
    new_value VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
)
```

## Security & Access Control

- ✅ Only admins can view activity logs
- ✅ Logs are created automatically, cannot be edited
- ✅ User information is recorded for audit trail
- ✅ Timestamps are server-side (cannot be spoofed)
- ✅ Ticket details are stored in case ticket is deleted

## Example Deletion Log Entry

```
Action: ticket_deleted
User: John Admin (john@example.com)
Ticket: #19 (pc not working)
Timestamp: Oct 30, 2025 2:45 PM
Details: Ticket #19 (pc not working) deleted by admin
Info: {"id": 19, "number": "TKT-20251030-3821", "title": "pc not working"}
```

## Benefits

1. **Audit Trail** - Know who deleted what and when
2. **Accountability** - Track which admin/agent deleted a ticket
3. **Recovery Info** - See deleted ticket details if needed
4. **Compliance** - Meet audit requirements
5. **Transparency** - Full visibility into deletions

## Files Modified

1. `app/models/ActivityLog.php` - NEW
2. `app/controllers/AdminController.php` - Added logging, activityLogs() method
3. `public/index.php` - Added ActivityLog model and route
4. `app/views/admin/activity-logs.php` - NEW view

## Testing

To test:
1. Create a ticket
2. Delete it as admin
3. Go to Admin → Activity Logs
4. View the deletion log
5. See all details of the deleted ticket

## Future Enhancements

- Export logs to CSV/PDF
- Filter logs by date range
- Filter logs by user
- Search for specific tickets
- Alert admin when critical tickets are deleted
- Email notifications on ticket deletion

## Status

✅ **IMPLEMENTED** - Ticket deletion logging system is fully functional

Admins can now see exactly what tickets have been deleted, who deleted them, and when they were deleted.
