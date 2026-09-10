# User Ticket Reopen Feature

## Overview
Users and guests can now reopen their closed tickets within a **15-day window** after closure. This allows customers to revive conversations without creating duplicate tickets, improving the user experience and maintaining ticket history.

## Features Implemented

### 1. **15-Day Reopen Window**
- Users can only reopen tickets that were closed within the last 15 days
- After 15 days, the reopen option expires and users must create a new ticket
- Countdown timer shows exactly how many days remain until expiry

### 2. **Smart Button Display**
- ✅ **Active Button** (Green) - Shown for closed tickets within 15 days
- ✅ **Disabled Button** - Shown for closed tickets outside 15-day window
- ✅ **Hidden** - Not shown for open or reopened tickets
- Shows remaining days: "Reopen (Expires in 7 days)"

### 3. **User Interface**
Located in two places:
- **User Dashboard** - Reopen button in the tickets table
- **Individual Ticket View** - Prominent reopen button below ticket details

### 4. **Agent Notifications**
- Assigned agent receives notification when user reopens ticket
- Notification includes:
  - Ticket number (e.g., TKT-20251030-0325)
  - Action type: "Ticket Reopened"
  - Link to related ticket

### 5. **Audit Trail**
- All reopen actions logged in `activity_logs` table
- Tracks: who reopened, when, and ticket ID
- Preserves complete ticket history and conversation thread

## Database Schema

### Notifications Table
```sql
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    related_ticket_id INT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (related_ticket_id) REFERENCES tickets(id) ON DELETE SET NULL
);
```

## File Changes

### New Files Created
1. **`app/models/Notification.php`** - Notification model with CRUD operations
2. **`USER_REOPEN_FEATURE.md`** - This documentation file

### Modified Files

#### 1. **`app/models/Ticket.php`**
Added three new methods:
```php
// Check if ticket can be reopened (closed AND within 15 days)
public function canUserReopen($id)

// Get days remaining until reopen expires
public function getDaysUntilExpire($id)

// Reopen the ticket
public function reopen($id)
```

#### 2. **`app/controllers/TicketController.php`**
Added new endpoint:
```php
// User reopen ticket - API endpoint for users to reopen their closed tickets
public function userReopenTicket()
```
- Validates user ownership
- Checks 15-day window
- Creates agent notification
- Logs activity

#### 3. **`public/index.php`**
Added route:
```php
case 'user-reopen-ticket':
    $controller = new TicketController();
    $controller->userReopenTicket();
    break;
```

#### 4. **`app/views/user/dashboard.php`**
- Added reopen button in tickets table
- Shows countdown: "Reopen (Expires in X days)"
- Green button styling with hover effect
- Disabled/grayed out after 15 days
- Added `reopenTicket()` JavaScript function

#### 5. **`app/views/tickets/view.php`**
- Added reopen button below ticket metadata
- Shows expiry countdown or expired message
- Added `reopenTicketFromView()` JavaScript function
- Professional styling with emoji icon

#### 6. **`database/enhanced-schema.sql`**
- Added notifications table definition
- Added to DROP TABLE sequence
- Ready for future schema updates

## API Endpoint

### POST `/user-reopen-ticket`

**Authentication:** Required (users must be logged in)

**Request Body:**
```
POST data:
- id: ticket ID to reopen
```

**Response:**
```json
{
    "success": true,
    "message": "Ticket reopened successfully!",
    "ticket_id": 32
}
```

**Error Responses:**
```json
// Unauthorized
{"success": false, "message": "Unauthorized - this ticket belongs to another user"}

// Not closed or expired
{"success": false, "message": "Reopen window has expired (15 days since closure). Please create a new ticket instead."}

// Not found
{"success": false, "message": "Ticket not found"}
```

## Security Features

✅ **User Verification** - Only ticket owner can reopen  
✅ **Time Limitation** - 15-day window prevents indefinite reopening  
✅ **Status Validation** - Only closed tickets can be reopened  
✅ **Audit Logging** - All actions recorded in activity_logs  
✅ **Authentication** - Requires user login (Auth::requireLogin())  

## User Experience Flow

1. **User views dashboard**
   - Closed tickets show green "Reopen" button
   - Countdown shows: "Reopen (Expires in 5 days)"

2. **User clicks reopen**
   - Confirmation dialog appears
   - Prevents accidental clicks

3. **Ticket reopened**
   - Status changes to "reopened" (blue badge)
   - Page auto-refreshes
   - Full conversation history preserved

4. **Agent notified**
   - Notification created in system
   - Shows ticket number and reopen action
   - Can be viewed in notifications center

5. **Activity logged**
   - Entry created in activity_logs table
   - Shows user reopened ticket
   - Maintains audit trail

## Notification Model Methods

```php
// Create notification
create($data)

// Get unread notifications for user
getUnreadNotifications($user_id, $limit = 10)

// Get all notifications for user
getNotifications($user_id, $limit = 20, $offset = 0)

// Mark notification as read
markAsRead($id)

// Mark all notifications as read
markAllAsRead($user_id)

// Count unread notifications
countUnread($user_id)

// Delete notification
delete($id)
```

## Testing Instructions

### Test 1: Reopen a Closed Ticket (Within 15 Days)
1. Create and submit a ticket
2. Close the ticket (via Admin or close-ticket endpoint)
3. Go to user dashboard
4. Verify green "Reopen" button appears with countdown
5. Click "Reopen" button
6. Confirm in dialog
7. Verify ticket status changed to "reopened" (blue badge)
8. Check activity logs for entry

### Test 2: Verify 15-Day Limit
1. Create a test ticket from SQL with `updated_at` set to 16+ days ago
2. Go to dashboard
3. Verify "Reopen (Expired)" button appears and is disabled
4. Try clicking - should not work
5. Verify error message: "Reopen window has expired"

### Test 3: User Ownership Verification
1. Create ticket as User A
2. Close ticket
3. Try to reopen as User B (different user)
4. Verify error: "Unauthorized - this ticket belongs to another user"

### Test 4: Agent Notification
1. Assign ticket to Agent
2. Close ticket
3. User reopens ticket
4. Check notifications for Agent
5. Verify notification created with ticket number and action

### Test 5: Cross-Browser Compatibility
1. Test on Chrome, Firefox, Safari
2. Verify button displays correctly
3. Verify AJAX call works properly
4. Verify page refresh works

## Configuration

### Time Limit
To change the 15-day limit, modify in:
- **`app/models/Ticket.php`** - Line in `canUserReopen()` and `getDaysUntilExpire()`
  ```php
  return $daysAgo <= 15; // Change 15 to desired number of days
  ```

### Button Styling
Customize colors in:
- **`app/views/user/dashboard.php`** - `.btn-reopen` class
- **`app/views/tickets/view.php`** - Inline styles

### Notification Types
Add more notification types in:
- **`userReopenTicket()` method** - Customize title and message

## Future Enhancements

- [ ] Email notifications to agent when ticket is reopened
- [ ] SMS notifications for high-priority tickets
- [ ] Notification center UI for agents to view all notifications
- [ ] Configurable reopen window (admin settings)
- [ ] Reopen reason/comment from user
- [ ] Rate limiting - prevent spam reopens
- [ ] Bulk reopen for multiple tickets
- [ ] Webhook events for integrations
- [ ] Reopen statistics dashboard
- [ ] User preference for notification methods

## Troubleshooting

### Button Not Showing
- Check ticket status is "closed"
- Verify `updated_at` is within last 15 days
- Check browser console for JavaScript errors
- Clear browser cache (Ctrl+Shift+R)

### Reopen Not Working
- Verify user is logged in
- Check browser console for network errors
- Verify route `user-reopen-ticket` exists in index.php
- Check PHP error logs in XAMPP

### Notification Not Created
- Verify assigned_to field is set on ticket
- Check notifications table exists in database
- Verify Notification model is included
- Check agent user ID is valid

## Related Features

- **Activity Logging** - See `ACTIVITY_LOG.md` for audit trail details
- **Ticket Status** - See `README.md` for status types
- **Agent Features** - Admin can also reopen tickets (see admin documentation)

## Summary

The user reopen feature provides a professional, user-friendly way for customers to revive closed tickets within a reasonable timeframe, while maintaining security, audit trails, and agent notifications. The 15-day window balances customer needs with system hygiene.
