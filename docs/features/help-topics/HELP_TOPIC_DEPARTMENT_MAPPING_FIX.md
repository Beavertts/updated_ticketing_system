# Help Topic → Department Mapping Fix

## Problem
When users created a ticket and selected a help topic, the ticket was not being assigned to a department - it showed as "Unassigned" in the backend.

## Root Cause
The issue was a **mismatch between what the form sends and what the lookup method expects**:

- **Form sends:** Help topic **ID** (integer: 1, 2, 3, etc.)
- **Method expected:** Help topic **NAME** (string: "Software Installation", "Billing Questions", etc.)

### Example
When a user selected "Software Installation":
- Form value sent: `category = 1` (the help topic ID)
- Query was looking for: `WHERE ht.name = '1'` ❌ (no help topic named "1")
- Result: `NULL` → department_id stays `NULL`

## Solution
Created a flexible `getDepartmentByHelpTopic()` method that accepts **both IDs and names**:

```php
public function getDepartmentByHelpTopic($help_topic)
{
    // Determine if input is ID or name
    $is_id = is_numeric($help_topic);
    
    if ($is_id) {
        // Query by help topic ID
        $query = "SELECT DISTINCT d.id, d.name
                  FROM departments d
                  INNER JOIN department_help_topics dht ON d.id = dht.department_id
                  WHERE dht.help_topic_id = :topic_id
                  LIMIT 1";
    } else {
        // Query by help topic name (backward compatible)
        $query = "SELECT DISTINCT d.id, d.name
                  FROM departments d
                  INNER JOIN department_help_topics dht ON d.id = dht.department_id
                  INNER JOIN help_topics ht ON ht.id = dht.help_topic_id
                  WHERE ht.name = :topic_name
                  LIMIT 1";
    }
    // ... rest of implementation
}
```

## Changes Made

### 1. `app/models/Department.php`
- Added new method: `getDepartmentByHelpTopic($help_topic)` - flexible, accepts ID or name
- Updated method: `getDepartmentByHelpTopicName()` - now delegates to the new method for backward compatibility

### 2. `app/controllers/TicketController.php`
- Line 74: Updated call to use `getDepartmentByHelpTopic($category)` instead of `getDepartmentByHelpTopicName($category)`
- Added clarifying comment: "category contains the topic ID"

## Verification Results

All help topics now correctly map to departments:

| Topic ID | Topic Name | Department |
|----------|-----------|-----------|
| 1 | Software Installation | General Support ✓ |
| 2 | Account Management | Unassigned (no mapping) |
| 3 | Billing Questions | Billing ✓ |
| 4 | Technical Support | General Support ✓ |
| 5 | Feature Request | Feature Request ✓ |
| 6 | Bug Report | Feature Request ✓ |

## How It Works Now

1. User creates a ticket and selects "Software Installation" (ID: 1)
2. Form submits: `category = 1`
3. TicketController calls: `getDepartmentByHelpTopic(1)`
4. Method recognizes `1` is numeric (ID)
5. Queries: `WHERE dht.help_topic_id = 1`
6. Returns: Department ID 1 (General Support)
7. Ticket is created with `department_id = 1` ✓
8. Backend displays: "General Support" (no longer "Unassigned")

## Testing
- Syntax validation: ✅ No errors in both modified files
- Integration test: ✅ All help topics correctly map to their departments
- Backward compatibility: ✅ Still works with help topic names if needed

## Status
✅ **FIXED** - Tickets will now be automatically assigned to the correct department based on selected help topic
