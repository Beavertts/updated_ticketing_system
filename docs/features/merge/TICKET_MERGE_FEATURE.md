# Ticket Merge/Link Feature Documentation

## Overview
The ticket merge feature allows administrators and department managers to **link multiple related tickets together**. When tickets are linked, **any reply sent to the main (parent) ticket is automatically sent to all linked tickets**. This is useful for broadcasting updates to multiple tickets about the same issue, keeping all affected users informed with a single reply.

## Key Purpose
**Send one reply to multiple tickets** - Perfect for situations where multiple users report the same issue and you want to update everyone at once.

## Features Implemented

### 1. **Ticket Linking Capabilities**
   - Link 2 or more tickets together with one parent ticket
   - Select which ticket should be the main (parent) ticket
   - Optionally provide a reason for linking
   - **All tickets remain OPEN** after linking

### 2. **Automatic Reply Broadcasting**
   - Reply to parent ticket → automatically sent to all linked child tickets
   - Each linked ticket shows: "[Reply from linked ticket #XXX]" prefix
   - Original message is copied to all linked tickets
   - All users receive the same update

### 3. **Visual Indicators**
   - Parent tickets show list of all linked tickets
   - Child tickets show which parent they're linked to
   - Blue notification box when viewing linked tickets
   - Warning when replying that message will go to multiple tickets

### 4. **Merge History Tracking**
   - Complete audit trail of all links
   - Records who performed the link and when
   - Stores the reason for linking (if provided)
   - Maintains parent-child relationships

### 5. **Access Control**
   - Only Admins, Super Admins, and Department Managers can link tickets
   - Department Managers can only link tickets within their departments
   - Prevents unauthorized ticket linking

### 6. **User Interface**
   - **Merge Button**: Appears when 2+ tickets are selected (checkbox selection)
   - **Merge Modal**: Clean interface for selecting parent ticket and adding link reason
   - **Visual Feedback**: Shows all selected tickets with radio buttons to choose parent
   - **Confirmation Dialog**: Prevents accidental links

## How to Use

### Step 1: Select Tickets to Link
1. Navigate to the **Tickets** page in the admin panel
2. Use checkboxes to select 2 or more related tickets
3. The **"Merge Tickets"** button will appear automatically

### Step 2: Choose Parent Ticket
1. Click the **"Merge Tickets"** button
2. A modal will open showing all selected tickets
3. Select which ticket should be the **parent** (main) ticket by clicking its radio button
4. (Optional) Enter a reason for linking in the text area

### Step 3: Confirm and Complete
1. Click **"Link Tickets"** to proceed
2. Confirm the action in the dialog box
3. The system will:
   - Link all child tickets to the parent
   - Add link notes to all tickets
   - **Keep all tickets OPEN**
   - Create link history record

## Broadcasting Replies

### How It Works
1. Open the parent ticket
2. Add a reply as normal
3. **Your reply is automatically copied to ALL linked tickets**
4. Each user sees the reply in their ticket
5. Reply includes header: "[Reply from linked ticket #XXX]"

### Example Scenario
```
Situation: 5 users report "Email not working"

Step 1: Link all 5 tickets together (choose one as parent)

Step 2: Reply to parent ticket:
"We've identified the email server issue. It will be fixed within 2 hours."

Result: All 5 users immediately see this reply in their respective tickets!
```

## Database Schema

### New Table: `ticket_merges`
```sql
CREATE TABLE ticket_merges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    parent_ticket_id INT NOT NULL,
    child_ticket_id INT NOT NULL,
    merged_by INT NOT NULL,
    merge_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (child_ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (merged_by) REFERENCES users(id) ON DELETE CASCADE
);
```

### Modified Table: `tickets`
- **New Column**: `merged_into` (INT, nullable)
  - References the parent ticket ID if this ticket was merged
  - NULL if ticket has not been merged
  - Used to prevent re-merging already merged tickets

## API Endpoint

### Merge Tickets
- **URL**: `/admin/merge-tickets`
- **Method**: `POST`
- **Access**: Admin, Super Admin, Department Manager
- **Parameters**:
  - `ticket_ids` (string): Comma-separated list of ticket IDs
  - `parent_ticket` (int): ID of the ticket to be the parent
  - `merge_reason` (text, optional): Reason for merging

- **Response** (JSON):
```json
{
  "success": true,
  "message": "Successfully merged X ticket(s) into parent ticket"
}
```

## Business Logic

### What Happens During a Merge

1. **Validation**
   - Verifies at least 2 tickets are selected
   - Confirms parent ticket is in the selection
   - Checks user permissions
   - Validates tickets haven't been merged already

2. **Data Transfer**
   - All replies from child tickets → Parent ticket
   - Reply timestamps are preserved
   - Original authors are maintained

3. **Ticket Updates**
   - Child tickets: Status set to "closed", `merged_into` set to parent ID
   - Parent ticket: `updated_at` timestamp refreshed
   - Merge notes added to ticket histories

4. **Audit Trail**
   - Record created in `ticket_merges` table
   - Activity log entry created
   - Merge reason stored (if provided)

### Merge Prevention Rules

❌ **Cannot merge tickets that:**
- Have already been merged into another ticket
- User doesn't have access to (department restrictions)
- Are from different departments (for Department Managers)

✅ **Can merge tickets that:**
- Are in open, in_progress, pending, or reopened status
- User has permission to access
- Have not been previously merged

## UI Components

### Files Modified
1. **app/views/admin/tickets.php**
   - Added "Merge Tickets" button
   - Created merge modal with radio selection
   - JavaScript functions for merge workflow

2. **app/controllers/AdminController.php**
   - Added `mergeTickets()` method
   - Permission checks
   - Transaction handling

3. **app/models/Ticket.php**
   - Added `mergeTickets()` method
   - Added `getMergedTickets()` method
   - Added `getMergeInfo()` method
   - Added `canBeMerged()` method
   - Added `searchForMerge()` method

4. **public/index.php**
   - Added route: `admin/merge-tickets`

## Examples

### Example 1: Same Issue, Multiple Users
```
5 users report: "Cannot access the portal"

Tickets:
- #TKT-001: User A - "Portal down"  
- #TKT-002: User B - "Can't login to portal"
- #TKT-003: User C - "Portal not working"
- #TKT-004: User D - "Portal access issue"
- #TKT-005: User E - "Unable to reach portal"

Action: Link all 5 tickets (select #TKT-001 as parent)

Agent replies to #TKT-001:
"The portal server is being restarted. Access will be restored in 10 minutes."

Result:
✅ All 5 users see this reply in their tickets
✅ All 5 tickets remain open
✅ Agent sends ONE reply, reaches 5 users
```

### Example 2: Feature Rollout Announcement
```
Multiple tickets asking about new feature:
- #TKT-100: "When is dark mode available?"
- #TKT-105: "Feature request: dark mode"
- #TKT-110: "Dark theme option?"

Link all 3 tickets, reply once:
"Dark mode is now available! Go to Settings > Appearance > Dark Mode"

All 3 users get the update simultaneously!
```

## Benefits

✅ **Save Time**: Reply once, update multiple users
✅ **Consistency**: Everyone gets the exact same message
✅ **Better Communication**: No user is left out of updates
✅ **Organization**: Related tickets stay linked but independent
✅ **Flexibility**: Tickets remain open for individual follow-ups
✅ **Audit Trail**: Full tracking of link actions
✅ **Secure**: Role-based access control

## Common Use Cases

### 1. **Mass Outage/Incident**
Multiple users report the same system outage
→ Link tickets → Send one status update to all

### 2. **Feature Requests**
Several users request the same feature
→ Link requests → Announce feature release to all requesters

### 3. **Known Issues**
Same bug reported by different users
→ Link tickets → Provide fix/workaround to all affected users

### 4. **Policy Changes**
Multiple inquiries about same policy
→ Link tickets → Send updated policy to all at once

### 5. **Maintenance Windows**
Users report same maintenance-related issue
→ Link tickets → Broadcast maintenance completion status

## Future Enhancements (Possible)

- [ ] Unmerge functionality (split merged tickets)
- [ ] Advanced search for finding similar tickets to merge
- [ ] Automatic duplicate detection
- [ ] Merge suggestions based on ticket content similarity
- [ ] Bulk merge operations with filters
- [ ] Notification to ticket creators when tickets are merged
- [ ] View merged ticket relationships in ticket detail view

## Technical Notes

### Transaction Safety
The merge operation uses database transactions to ensure data integrity. If any step fails, all changes are rolled back.

### Performance
Indexes are created on:
- `ticket_merges.parent_ticket_id`
- `ticket_merges.child_ticket_id`
- `tickets.merged_into`

This ensures fast lookups and maintains query performance as the merge history grows.

### Cascading Deletes
If a ticket is deleted, all associated merge records are automatically removed due to the CASCADE foreign key constraint.

## Troubleshooting

### Issue: Merge button doesn't appear
**Solution**: Ensure you've selected at least 2 tickets using the checkboxes

### Issue: "Unauthorized" error
**Solution**: Only admins and department managers can merge tickets. Regular agents cannot.

### Issue: "Ticket has already been merged" error
**Solution**: One of the selected tickets was previously merged. Tickets can only be merged once.

### Issue: Department manager can't merge tickets
**Solution**: Department managers can only merge tickets within their assigned departments. Verify all selected tickets belong to your departments.

## Migration

To add this feature to an existing installation:

```sql
-- Run the migration file
source /path/to/database/migration-ticket-merges.sql
```

Or manually execute the SQL commands in `database/migration-ticket-merges.sql`

---

**Created**: October 30, 2025  
**Version**: 1.0  
**Compatible With**: Ticketing System v1.x
