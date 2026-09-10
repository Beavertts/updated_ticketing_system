# Reopen Ticket Functionality - Implementation Guide

## Overview
The reopen functionality allows agents/admins to reopen closed or resolved tickets when additional work is needed.

## Implementation Steps

### Step 1: Add Database Field
Add a `reopened_count` field to track how many times a ticket has been reopened:

```sql
ALTER TABLE tickets ADD COLUMN reopened_count INT DEFAULT 0;
ALTER TABLE tickets ADD COLUMN last_reopened_at TIMESTAMP NULL;
```

### Step 2: Add Reopen Status
Add 'reopened' to ticket statuses in Constants.php:

```php
define('STATUS_REOPENED', 'reopened');
```

### Step 3: Add Reopen Method to Ticket Model

```php
public function reopen($id)
{
    $query = "UPDATE " . $this->table . " 
              SET status = :status, 
                  reopened_count = reopened_count + 1,
                  last_reopened_at = NOW(),
                  updated_at = NOW()
              WHERE id = :id";
    
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':status', $status);
    $status = 'reopened';
    
    return $stmt->execute();
}
```

### Step 4: Add Reopen Controller Method

In AdminController.php:

```php
public function reopenTicket()
{
    Auth::requireAgent();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ticketId = $_POST['ticket_id'] ?? null;
        
        if (!$ticketId) {
            $_SESSION['error'] = 'Invalid ticket';
            header('Location: ' . APP_URL . 'admin/tickets');
            exit;
        }
        
        $ticketModel = new Ticket();
        $ticket = $ticketModel->getById($ticketId);
        
        if (!$ticket) {
            $_SESSION['error'] = 'Ticket not found';
            header('Location: ' . APP_URL . 'admin/tickets');
            exit;
        }
        
        // Log the reopen action
        $activityLog = new ActivityLog();
        $activityLog->create([
            'ticket_id' => $ticketId,
            'user_id' => $_SESSION['user_id'],
            'action' => 'ticket_reopened',
            'description' => 'Ticket #' . $ticketId . ' (' . $ticket['title'] . ') reopened by ' . $_SESSION['user_role'],
            'old_value' => json_encode(['status' => $ticket['status']]),
            'new_value' => json_encode(['status' => 'reopened'])
        ]);
        
        if ($ticketModel->reopen($ticketId)) {
            $_SESSION['success'] = 'Ticket reopened successfully!';
        } else {
            $_SESSION['error'] = 'Failed to reopen ticket';
        }
        
        header('Location: ' . APP_URL . 'admin/tickets');
        exit;
    }
}
```

### Step 5: Add Route in public/index.php

```php
case 'admin-reopen-ticket':
    $controller = new AdminController();
    $controller->reopenTicket();
    break;
```

### Step 6: Update Dashboard Statistics

In AdminController::generateStatisticsData():

```php
// Count reopened tickets
$reopened = count(array_filter($tickets, fn($t) => $t['status'] === 'reopened'));

// In the department stats loop:
if ($ticket['status'] === 'reopened') {
    $departmentStats[$deptId]['reopened']++;
    $topicStats[$category]['reopened']++;
}
```

### Step 7: Add UI Button in Ticket Modal (admin/tickets.php)

In the modal action buttons section:

```javascript
// Add reopen button for closed/resolved tickets
if (ticket.status === 'closed' || ticket.status === 'resolved') {
    html += '<button onclick="reopenTicket(' + escapeHtml(ticket.id) + ')" class="btn-submit" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">🔄 Reopen Ticket</button>';
}
```

And add the JavaScript function:

```javascript
function reopenTicket(ticketId) {
    if (!confirm('Are you sure you want to reopen this ticket?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('ticket_id', ticketId);
    
    fetch('<?php echo APP_URL; ?>admin-reopen-ticket', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert('Ticket reopened successfully!');
        location.reload();
    })
    .catch(error => {
        console.error('Error reopening ticket:', error);
        alert('Error: Failed to reopen ticket');
    });
}
```

### Step 8: Update Activity Log to Show Reopens

The activity log will automatically show reopens because we're logging the action with the ActivityLog model.

## Database Changes Summary

```sql
-- Add tracking fields
ALTER TABLE tickets ADD COLUMN reopened_count INT DEFAULT 0;
ALTER TABLE tickets ADD COLUMN last_reopened_at TIMESTAMP NULL;

-- Create index for performance
CREATE INDEX idx_reopened_count ON tickets(reopened_count);
CREATE INDEX idx_last_reopened ON tickets(last_reopened_at);
```

## Files to Modify

1. **config/Constants.php** - Add STATUS_REOPENED
2. **app/models/Ticket.php** - Add reopen() method
3. **app/controllers/AdminController.php** - Add reopenTicket() method and update generateStatisticsData()
4. **public/index.php** - Add route
5. **app/views/admin/tickets.php** - Add reopen button and JavaScript

## Testing

1. Create and close a ticket
2. Click reopen button
3. Verify status changes to 'reopened'
4. Check activity logs show the reopen action
5. Verify dashboard statistics update
