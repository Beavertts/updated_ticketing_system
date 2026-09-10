# Agent Notification System

## Overview
The notification system provides real-time alerts to agents and admins when important ticket events occur, such as:
- ✅ New tickets created
- ✅ Tickets reopened by users
- ✅ Ticket status changes
- ✅ Ticket assignments

## Features

### 1. **Notification Bell in Dashboard**
- Located in the top-right corner of the admin/agent dashboard
- Shows unread notification count in a red badge
- Click to toggle notification dropdown
- Real-time badge updates every 30 seconds

### 2. **Notification Dropdown**
- Displays last 10 notifications
- Shows notification title, message, and timestamp
- Unread notifications highlighted in blue with left border
- "Clear All" button to mark all as read
- "Mark all as read" footer button

### 3. **Notification Types**
| Event | Title | Message |
|-------|-------|---------|
| Ticket Created | Ticket Created | New ticket [TKT-XXXXX] created by customer |
| Ticket Reopened | Ticket Reopened | Ticket [TKT-XXXXX] has been reopened by the customer |
| Ticket Closed | Ticket Closed | Ticket [TKT-XXXXX] has been closed |
| Ticket Assigned | Ticket Assigned | You have been assigned ticket [TKT-XXXXX] |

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
    FOREIGN KEY (related_ticket_id) REFERENCES tickets(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read)
);
```

## API Endpoints

### Mark Notification as Read
**POST** `/admin/mark-notification-as-read`

**Body:**
```json
{
    "id": 5
}
```

**Response:**
```json
{
    "success": true,
    "message": "Notification marked as read"
}
```

### Mark All Notifications as Read
**POST** `/admin/mark-all-notifications-as-read`

**Response:**
```json
{
    "success": true,
    "message": "All notifications marked as read"
}
```

### Get Unread Count
**GET** `/admin/get-notifications-count`

**Response:**
```json
{
    "success": true,
    "unread_count": 3
}
```

## UI Components

### Notification Bell
```html
<div class="notification-bell" onclick="toggleNotifications(event)">
    🔔
    <span class="notification-badge">3</span>
</div>
```

### Notification Item
```html
<div class="notification-item unread" onclick="markNotificationRead(id, event)">
    <div class="notification-item-title">Ticket Reopened</div>
    <div class="notification-item-message">Ticket TKT-20251030-0325 has been reopened</div>
    <div class="notification-item-time">Oct 30, 2025 14:32</div>
</div>
```

## JavaScript Functions

### toggleNotifications(event)
Toggles the notification dropdown open/closed

### markNotificationRead(notificationId, event)
Marks a single notification as read
- Removes the 'unread' CSS class
- Updates the badge count
- Makes API call to backend

### markAllNotificationsRead(event)
Marks all notifications as read
- Removes 'unread' class from all items
- Updates badge to show 0
- Makes API call to backend

### clearAllNotifications(event)
Alias for markAllNotificationsRead()

### updateNotificationBadge()
Fetches current unread count and updates badge
- Called every 30 seconds automatically
- Can be called manually when needed

## CSS Styles

### .notification-bell
- Position: relative
- Cursor: pointer
- Font size: 20px
- Contains the bell emoji and badge

### .notification-badge
- Position: absolute (top-right)
- Background: red (#dc3545)
- Width/Height: 24px
- Font size: 12px
- Font weight: bold

### .notification-dropdown
- Position: absolute
- Width: 380px
- Max height: 500px
- Background: white
- Box shadow for depth
- Border radius: 8px

### .notification-item
- Padding: 12px 15px
- Hover background: #f9f9f9
- Unread background: #f0f4ff with blue left border

### .notification-item.unread
- Background: #f0f4ff (light blue)
- Left border: 3px solid #667eea (blue)
- Indicates unread status visually

## Integration Points

### Where Notifications Are Created

1. **New Ticket Created**
   - File: `TicketController.php` - `store()` method
   - Notifies: Assigned agent or department agents

2. **Ticket Reopened**
   - File: `TicketController.php` - `userReopenTicket()` method
   - Notifies: Assigned agent

3. **Ticket Closed**
   - File: `TicketController.php` - `close()` method
   - Notifies: If it's an agent closing it

4. **Ticket Assigned**
   - File: `AdminController.php` - `assignTicket()` method
   - Notifies: Assigned agent

## Usage Flow

### For Agents/Admins:

1. **View Dashboard**
   - Notification bell appears in top-right
   - Badge shows unread count if > 0

2. **Check Notifications**
   - Click bell icon to open dropdown
   - See list of recent notifications
   - Unread items highlighted in blue

3. **Mark as Read**
   - Click individual notification to mark as read
   - Or click "Mark all as read" button

4. **Auto-Refresh**
   - Badge updates automatically every 30 seconds
   - Shows latest unread count

## Implementation Examples

### Create a New Notification
```php
$notificationModel = new Notification();
$notificationModel->create([
    'user_id' => $agentId,
    'type' => 'ticket_reopened',
    'title' => 'Ticket Reopened',
    'message' => 'Ticket ' . $ticket['ticket_number'] . ' has been reopened by the customer',
    'related_ticket_id' => $ticketId
]);
```

### Get Agent Notifications
```php
$notificationModel = new Notification();
$notifications = $notificationModel->getNotifications($userId, 10, 0);
$unreadCount = $notificationModel->countUnread($userId);
```

### Mark Notification as Read
```php
$notificationModel = new Notification();
$notificationModel->markAsRead($notificationId);
```

## Features to Add

- [ ] Email notifications for important events
- [ ] SMS notifications for urgent tickets
- [ ] Notification preferences/settings
- [ ] Notification history page
- [ ] Filter notifications by type
- [ ] Search notifications
- [ ] Notification sounds/alerts
- [ ] Bulk delete notifications
- [ ] Notification categories
- [ ] Real-time WebSocket updates

## Troubleshooting

### Notifications Not Showing
1. Check if notifications table exists: `SHOW TABLES LIKE 'notifications';`
2. Verify Notification model is included in controller
3. Check browser console for JavaScript errors
4. Clear browser cache and refresh

### Badge Not Updating
1. Verify AJAX calls are working (Check Network tab in F12)
2. Confirm endpoint exists: `/admin/get-notifications-count`
3. Check browser console for errors
4. Verify session user_id is set

### Notifications Not Being Created
1. Check if Notification model exists
2. Verify notification creation code in controllers
3. Check database permissions
4. Look at error logs in XAMPP

## Performance Considerations

- **Auto-refresh interval:** 30 seconds (can be adjusted)
- **Notification limit:** Shows last 10 notifications
- **Database indexes:** user_id and is_read indexed for fast queries
- **Dropdown max-height:** 500px with scrolling to avoid layout issues

## Summary

The notification system provides agents and admins with real-time visibility into important ticket events. The dropdown is easily accessible, notifications are visually distinct (unread vs read), and the system auto-updates to stay current without requiring page refresh.
