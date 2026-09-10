# Reopen Ticket Functionality - Complete Implementation

## What Was Implemented

A complete ticket reopen workflow that allows agents and admins to reopen closed or resolved tickets, with full tracking and audit logging.

## Features

✅ **Reopen Closed Tickets** - Agents can reopen tickets with status 'closed' or 'resolved'  
✅ **Track Reopens** - Database tracks the count and timestamp of ticket reopens  
✅ **Activity Logging** - All reopen actions are logged to activity_logs table  
✅ **Dashboard Statistics** - Dashboard now shows reopened ticket counts by department, topic, and agent  
✅ **UI Button** - One-click reopen button in the ticket modal  
✅ **Validation** - System prevents reopening of already open tickets

## Changes Made

### 1. Database Schema (`ticketing_system`)
```sql
ALTER TABLE tickets ADD COLUMN reopened_count INT DEFAULT 0;
ALTER TABLE tickets ADD COLUMN last_reopened_at TIMESTAMP NULL;
CREATE INDEX idx_reopened_count ON tickets(reopened_count);
CREATE INDEX idx_last_reopened ON tickets(last_reopened_at);
```

### 2. Constants (config/Constants.php)
- Added: `define('STATUS_REOPENED', 'reopened');`

### 3. Ticket Model (app/models/Ticket.php)
- Added `reopen($id)` method
  - Changes status to 'reopened'
  - Increments `reopened_count`
  - Updates `last_reopened_at` timestamp
  - Updates `updated_at`

### 4. Admin Controller (app/controllers/AdminController.php)
- Added `reopenTicket()` method
  - Validates ticket exists
  - Checks ticket is closed or resolved
  - Logs the reopen action with ActivityLog
  - Calls Ticket::reopen()
- Updated `generateStatisticsData()` method
  - Counts tickets with STATUS_REOPENED
  - Tracks reopens by department, topic, and agent
  - Added 'reopened' to summary totals

### 5. Router (public/index.php)
- Added route: `case 'admin-reopen-ticket':` routes to AdminController::reopenTicket()

### 6. Admin Tickets View (app/views/admin/tickets.php)
- Added reopen button in ticket modal (blue button with 🔄 icon)
- Button appears only for closed/resolved tickets
- Added `reopenTicket()` JavaScript function
- Button has confirmation dialog before reopen

## How It Works

### User Flow
1. Admin opens a closed/resolved ticket in the admin panel
2. Sees "🔄 Reopen Ticket" button
3. Clicks button
4. Confirms action in dialog
5. System:
   - Creates activity log entry (old_status → new_status)
   - Updates ticket status to 'reopened'
   - Increments reopened_count
   - Sets last_reopened_at
   - Page reloads showing updated ticket

### Dashboard Impact
- Reopened tickets now appear in statistics
- Dashboard shows reopened counts by:
  - Department
  - Topic/Category
  - Assigned Agent
  - Overall summary

## Data Structure

**Activity Log Entry for Reopen:**
```json
{
  "action": "ticket_reopened",
  "description": "Ticket #123 (Bug Report) reopened by admin",
  "old_value": {"status": "closed"},
  "new_value": {"status": "reopened"}
}
```

**Ticket Fields Updated:**
```sql
status = 'reopened'
reopened_count = reopened_count + 1
last_reopened_at = CURRENT_TIMESTAMP
updated_at = CURRENT_TIMESTAMP
```

## Database Queries

View reopened tickets:
```sql
SELECT id, title, reopened_count, last_reopened_at 
FROM tickets 
WHERE status = 'reopened' 
ORDER BY last_reopened_at DESC;
```

View reopen history in activity logs:
```sql
SELECT ticket_id, description, created_at 
FROM activity_logs 
WHERE action = 'ticket_reopened' 
ORDER BY created_at DESC;
```

## File Changes Summary

| File | Changes |
|------|---------|
| `config/Constants.php` | +1 line (STATUS_REOPENED constant) |
| `app/models/Ticket.php` | +16 lines (reopen() method) |
| `app/controllers/AdminController.php` | +65 lines (reopenTicket() method, updated stats) |
| `public/index.php` | +4 lines (new route) |
| `app/views/admin/tickets.php` | +29 lines (button, JS function) |
| `database/enhanced-schema.sql` | +2 lines (field additions documented) |

## Validation

✅ All files syntax validated  
✅ No PHP errors  
✅ Routes properly configured  
✅ Database fields created  

## Testing Checklist

- [ ] Create a test ticket
- [ ] Close the ticket
- [ ] Open admin tickets view
- [ ] Find the closed ticket
- [ ] Verify "Reopen" button appears
- [ ] Click reopen button
- [ ] Confirm action
- [ ] Verify ticket status changed to 'reopened'
- [ ] Check activity log shows the reopen action
- [ ] Check dashboard statistics updated
- [ ] Verify reopened_count incremented in database

## Next Steps (Optional)

1. **Conditional Status Flow**: Allow reopened tickets to transition back to 'closed' again (currently they stay as 'reopened')
2. **SLA Reset**: Reset SLA timer when ticket is reopened
3. **Notification**: Send notification to assigned agent when ticket is reopened
4. **Reason Tracking**: Add a 'reopen_reason' field to capture why ticket was reopened
5. **Max Reopen Limit**: Prevent tickets from being reopened more than X times
