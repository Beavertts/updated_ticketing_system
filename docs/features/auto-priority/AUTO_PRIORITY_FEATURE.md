# Auto-Priority with Keyword Matching & SLA Assignment

## Feature Overview
Tickets that contain keywords defined in the help topic rules will automatically have their priority set and the appropriate SLA policy applied.

## What Was Implemented

### 1. Database Changes
- **Added columns to `tickets` table:**
  - `matched_keywords` (TEXT) - Stores the keywords that triggered auto-prioritization
  - `auto_priority` (BOOLEAN) - Indicates if priority was auto-assigned (vs. manually set by admin)

- **Migration file created:** `database/migration-add-auto-priority.sql`

### 2. Backend Updates

#### PriorityHelper (`app/helpers/PriorityHelper.php`)
- **Updated `suggestPriority()` method:**
  - Now accepts `$returnDetails` parameter
  - Returns array with:
    - `priority` - The suggested priority level
    - `matched_keywords` - Array of keywords that matched
    - `auto_assigned` - Boolean indicating if keywords were matched
  
#### Ticket Model (`app/models/Ticket.php`)
- **Updated `create()` method:**
  - Now accepts `sla_id`, `matched_keywords`, and `auto_priority` fields
  - Automatically stores these values when creating tickets
  
- **Updated `getById()` and `getAll()` methods:**
  - Now includes SLA information (name, response time, resolution time)
  - Includes auto-priority fields in SELECT queries

#### Controllers

**GuestController (`app/controllers/GuestController.php`):**
- Gets detailed priority info including matched keywords
- Fetches SLA policy based on priority
- Stores SLA ID and keyword data with ticket

**TicketController (`app/controllers/TicketController.php`):**
- Auto-prioritizes for regular users (admins can still manually set priority)
- Gets detailed priority info with matched keywords
- Fetches and assigns appropriate SLA policy
- Stores keyword match data

### 3. Frontend Updates

#### Admin Ticket Modal (`app/views/admin/tickets.php`)
- **Priority Display Enhancement:**
  - Shows "🤖 AUTO" badge when priority was auto-assigned
  - Displays matched keywords in red below the priority badge
  - Format: "🔍 Matched: urgent, critical, down"

- **SLA Policy Display:**
  - New meta field showing SLA policy name
  - Shows response and resolution time requirements
  - Format: "⏱️ Response: 1h | Resolution: 4h"

- **Ticket Object Updated:**
  - Now includes `auto_priority`, `matched_keywords`, `sla_name`, `response_time_hours`, `resolution_time_hours`

## How It Works

### Flow for Guest/User Ticket Creation:

1. **User creates ticket** with title and description containing keywords
   
2. **PriorityHelper analyzes content:**
   - Scans title + description for keywords defined in help topics
   - Matches keywords against urgency lists (urgent, high, medium, low)
   - Returns highest priority from matched keywords
   
3. **SLA Policy Assignment:**
   - System fetches SLA policy matching the determined priority
   - Assigns SLA ID to the ticket
   
4. **Ticket Creation:**
   - Ticket saved with:
     - Auto-assigned priority
     - Matched keywords (comma-separated)
     - auto_priority = TRUE
     - sla_id (reference to SLA policy)

5. **Admin Views Ticket:**
   - Opens ticket modal
   - Sees priority badge with "🤖 AUTO" indicator
   - Sees matched keywords: "🔍 Matched: urgent, critical, down"
   - Sees SLA policy: "Urgent Priority SLA" with time limits

### Example Scenario:

**User creates ticket:**
- Title: "System is completely down"
- Description: "Cannot access the portal at all, urgent issue"

**Auto-Prioritization:**
- Matched keywords: "down", "cannot access", "urgent"
- Assigned priority: **URGENT**
- SLA policy: "Urgent Priority SLA" (1h response, 4h resolution)

**Admin sees in modal:**
```
Priority: [URGENT 🤖 AUTO]
          🔍 Matched: down, cannot access, urgent

SLA Policy: Urgent Priority SLA
            ⏱️ Response: 1h | Resolution: 4h
```

## Benefits

✅ **Automated Triage** - Critical tickets automatically escalated
✅ **Consistent Prioritization** - No human error in priority assignment
✅ **SLA Compliance** - Correct response times applied automatically
✅ **Transparency** - Admins see why priority was assigned (matched keywords)
✅ **Flexibility** - Admins can still manually set priority for their own tickets

## Configuration

To add/edit keyword rules:
1. Go to **Admin → Help Topics**
2. Click **"Keyword Rules"** tab
3. Click **"➕ Add"** next to a help topic
4. Enter keywords (comma-separated): `urgent, critical, down, broken`
5. Click **"💾 Save"**

Keywords are case-insensitive and match partial words.

## Database Schema

```sql
-- Tickets table columns
matched_keywords TEXT,          -- "urgent, down, critical"
auto_priority BOOLEAN,          -- TRUE if auto-assigned
sla_id INT,                     -- Foreign key to slas table

-- SLAs table (existing)
id, name, priority, response_time_hours, resolution_time_hours
```

## Files Modified

1. `app/helpers/PriorityHelper.php` - Enhanced to return detailed results
2. `app/models/Ticket.php` - Added SLA and keyword fields
3. `app/controllers/GuestController.php` - Auto-prioritization with SLA
4. `app/controllers/TicketController.php` - Auto-prioritization with SLA
5. `app/views/admin/tickets.php` - Display auto-priority indicator and SLA
6. `database/enhanced-schema.sql` - Updated schema
7. `database/migration-add-auto-priority.sql` - Migration for existing databases

## Testing

1. **Add keywords to help topic:**
   - Admin → Help Topics → Keyword Rules
   - Add keywords: "urgent, critical, down"

2. **Create guest ticket:**
   - Use words: "System is down"
   - Check priority is auto-set to "urgent"

3. **View ticket in admin:**
   - Open ticket modal
   - Verify "🤖 AUTO" badge appears
   - Verify matched keywords shown
   - Verify SLA policy displayed

4. **Admin creates ticket:**
   - Should allow manual priority selection
   - No auto-assignment for admins
