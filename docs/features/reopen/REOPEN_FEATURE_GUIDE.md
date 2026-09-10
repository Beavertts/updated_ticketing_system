# Reopen Ticket Feature - Quick Reference

## Overview
The ticketing system now supports reopening closed/resolved tickets with full audit trail tracking.

## How Admins Use It

### Step 1: Open Admin Tickets View
Navigate to: `/admin/tickets`

### Step 2: Find a Closed Ticket
- Look for tickets with status "closed" or "resolved"
- Click "View" button to open the ticket modal

### Step 3: Click Reopen Button
- Look for the blue button labeled "🔄 Reopen Ticket"
- This button only appears for closed/resolved tickets

### Step 4: Confirm
- A confirmation dialog will ask: "Are you sure you want to reopen this ticket?"
- Click OK to proceed

### Step 5: Automatic Update
- Page reloads
- Ticket status changes to "reopened"
- Activity log is automatically created
- Dashboard statistics update

## What Gets Tracked

When a ticket is reopened:
1. **Status** changes from 'closed'/'resolved' → 'reopened'
2. **reopened_count** increments by 1
3. **last_reopened_at** timestamp is set to current time
4. **Activity Log** entry created with:
   - Action: "ticket_reopened"
   - Description: "Ticket #X (Title) reopened by [role]"
   - Old Status: previous status
   - New Status: "reopened"

## Dashboard Impact

The admin dashboard now shows:
- **Reopened tickets count** in each department
- **Reopened tickets count** by category/topic
- **Reopened tickets count** per assigned agent

View these stats by scrolling to the statistics tables on the dashboard.

## Database Fields

**New fields on tickets table:**
- `reopened_count` (INT) - How many times the ticket has been reopened
- `last_reopened_at` (TIMESTAMP) - When the ticket was last reopened

**Activity Log entries:**
- Action type: "ticket_reopened"
- Records the state change automatically

## Example Workflow

```
1. Support agent closes ticket #123 "Cannot login"
   Status: closed

2. Customer replies with more info
   Admin sees the reply

3. Admin opens ticket #123
   Sees "🔄 Reopen Ticket" button

4. Admin clicks reopen
   - Confirms action
   - Status → "reopened"
   - reopened_count → 1
   - Activity log created

5. Support agent gets notified
   (via activity/notification system)
   Can now work on ticket again

6. Dashboard shows:
   - 1 reopened ticket
   - Department stats updated
   - Agent assignment tracking updated
```

## Viewing Reopen History

### In Activity Logs
1. Go to: `/admin/activity-logs`
2. Look for action type: "ticket_reopened"
3. Filter to see only reopened tickets

### In Database
```sql
SELECT ticket_id, description, created_at 
FROM activity_logs 
WHERE action = 'ticket_reopened' 
ORDER BY created_at DESC;
```

## Limitations

⚠️ **Current Status**: Reopened tickets stay with "reopened" status
- Next phase: could auto-transition to "open" for new work

⚠️ **SLA**: Not automatically reset
- Next phase: could reset SLA clock when reopened

⚠️ **Notifications**: Not automatically sent
- Next phase: could notify assigned agent

## Troubleshooting

### Button doesn't appear
- ✗ Ticket is not closed or resolved (must be one of these statuses)
- ✗ You don't have admin/agent permissions

### Reopen fails with error
- ✗ Check database has reopened_count and last_reopened_at columns
- ✗ Verify activity_logs table exists with correct schema
- ✗ Check user has correct role (admin or agent)

### Dashboard doesn't show reopened count
- ✗ Verify STATUS_REOPENED constant is defined
- ✗ Check generateStatisticsData() was updated
- ✗ Clear browser cache and refresh dashboard

## Related Features

- **Close Ticket**: Same modal, different button (red "Close Ticket" button)
- **Delete Ticket**: Permanently removes ticket (red icon on table)
- **Activity Logs**: Audit trail of all actions including reopens
- **Dashboard**: Statistics dashboard showing reopened counts
