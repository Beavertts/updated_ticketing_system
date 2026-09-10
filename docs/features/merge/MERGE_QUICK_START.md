# Quick Start: Ticket Merge/Link Feature

## What is Ticket Linking?
Link multiple related tickets together so that **one reply sent to the main ticket is automatically sent to ALL linked tickets**. Perfect for updating multiple users about the same issue with a single message!

## Primary Use Case
🎯 **Broadcast replies to multiple tickets** - Reply once, reach many users.

## Who Can Link Tickets?
- ✅ Super Admins (all tickets)
- ✅ Admins (all tickets)  
- ✅ Department Managers (only tickets in their departments)
- ❌ Regular Agents (cannot link)
- ❌ Users (cannot link)

## Quick Steps

### 1. Select Tickets
Go to **Admin → Tickets** and check the boxes next to related tickets (minimum 2 tickets).

### 2. Click "Merge Tickets" Button
The button appears automatically when you select 2+ tickets.

### 3. Choose Parent Ticket
In the popup:
- Select which ticket should be the **main** ticket (where you'll send replies)
- Other tickets will be linked to it
- All tickets stay OPEN
- Optionally add a reason for linking

### 4. Confirm
Click "Link Tickets" and confirm. Done!

## What Happens After Linking?

✅ **Parent Ticket**:
- Shows all linked tickets in a blue box
- When you reply here, reply goes to ALL linked tickets
- Remains open

✅ **Child Tickets (Linked)**:
- Show which parent ticket they're linked to
- Receive copies of all parent ticket replies
- Remain open for individual follow-ups
- Can still receive individual replies

✅ **When You Reply to Parent**:
- Reply is automatically sent to all linked tickets
- Each linked ticket shows: "[Reply from linked ticket #XXX]"
- All users get the same update

## Common Use Cases

### Mass Updates
Multiple users report "System is slow"
→ Link all tickets → Reply once: "Performance issue fixed!"
→ All users see the update in their tickets

### Feature Announcements
5 users request same feature
→ Link all requests → Reply: "Feature now available!"
→ All requesters notified at once

### Incident Communication
10 users report outage
→ Link all tickets → Send status updates to all
→ Keep everyone informed with single replies

## Example Scenario

**Before Link:**
```
Ticket #TKT-001: User A - "Email not working" (open)
Ticket #TKT-005: User B - "Can't send emails" (open)
Ticket #TKT-007: User C - "Email down" (open)
```

**Action:** Select all 3, choose TKT-001 as parent

**After Link:**
```
Ticket #TKT-001 (Parent):
  - Shows: "Linked with #TKT-005, #TKT-007"
  - Status: Open
  - Reply here broadcasts to all

Ticket #TKT-005 (Linked):
  - Shows: "Linked to #TKT-001"
  - Status: Open
  - Receives parent ticket replies

Ticket #TKT-007 (Linked):
  - Shows: "Linked to #TKT-001"
  - Status: Open  
  - Receives parent ticket replies
```

**Agent replies to #TKT-001:**
"Email server has been restarted. Service is restored."

**Result:**
- User A sees reply in #TKT-001 ✅
- User B sees reply in #TKT-005 ✅ (with prefix "[Reply from linked ticket #TKT-001]")
- User C sees reply in #TKT-007 ✅ (with prefix "[Reply from linked ticket #TKT-001]")

## Keyboard Shortcuts

- Select tickets: Click checkboxes
- Select all: Use "Select All" checkbox at top
- Deselect: Click checkbox again or "Select All" to toggle

## Safety Features

🔒 **Transaction Protected**: If merge fails, nothing is changed

🔒 **Permission Checked**: Only authorized users can merge

🔒 **Prevents Re-merge**: Already merged tickets can't be merged again

🔒 **Confirmation Required**: Must confirm before merge completes

## Need Help?

If you encounter issues:
1. Verify you have permission to merge
2. Check that tickets haven't been merged already
3. Ensure all selected tickets are in your departments (for dept managers)
4. Try refreshing the page

For more details, see `TICKET_MERGE_FEATURE.md`
