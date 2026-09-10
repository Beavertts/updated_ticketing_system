# Reopened Status Display - Fixed

## Problem
When tickets were reopened, the status showed nothing instead of displaying "Reopened".

## Root Cause
The database `status` column had an ENUM that did not include 'reopened' as a valid value. The system was trying to set status to 'reopened' but the database was rejecting it.

**Before:**
```sql
status ENUM('open','in_progress','pending','resolved','closed')
```

**After:**
```sql
status ENUM('open','in_progress','pending','resolved','closed','reopened')
```

## What Was Fixed

### 1. Database Schema Update ✅
Updated the `status` column ENUM to accept 'reopened':
```sql
ALTER TABLE tickets MODIFY COLUMN status ENUM('open','in_progress','pending','resolved','closed','reopened') DEFAULT 'open';
```

### 2. Added CSS Styling ✅
Added `.badge-reopened` CSS class to display the status badge in three places:

#### app/views/admin/tickets.php
```css
.badge-reopened {
    background-color: #cfe2ff;  /* Light blue */
    color: #084298;              /* Dark blue text */
}
```

#### app/views/user/dashboard.php
```css
.badge-reopened {
    background-color: #cfe2ff;
    color: #084298;
}
```

#### app/views/tickets/view.php
```css
.badge-reopened {
    background-color: #cfe2ff;
    color: #084298;
}
```

## Result

When a ticket is reopened, it now displays:
- **Status**: "Reopened" (in blue badge with light blue background)
- **In Admin View**: Blue "Reopened" badge in the status column
- **In User View**: Blue "Reopened" badge in their tickets list
- **In Ticket Detail**: Blue "Reopened" badge in the ticket header

## Files Modified

| File | Change |
|------|--------|
| Database | Added 'reopened' to status ENUM |
| app/views/admin/tickets.php | Added .badge-reopened CSS |
| app/views/user/dashboard.php | Added .badge-reopened CSS |
| app/views/tickets/view.php | Added .badge-reopened CSS |

## Testing

✅ Database accepts 'reopened' status  
✅ CSS styling displays correctly  
✅ Test ticket created with closed status  
✅ Test ticket updated to reopened status  
✅ Status displays as "Reopened" with proper styling  

## How It Looks

- **Open Ticket**: Green badge "Open"
- **In Progress**: Yellow badge "In Progress"
- **Resolved**: Green badge "Resolved"
- **Closed**: Gray badge "Closed"
- **Reopened**: Blue badge "Reopened" ← NEW!

## Next Time You Reopen a Ticket

1. Open the admin tickets page
2. Click View on a closed/resolved ticket
3. Click "🔄 Reopen Ticket"
4. Confirm the action
5. Status will now show "Reopened" with a blue badge ✅
