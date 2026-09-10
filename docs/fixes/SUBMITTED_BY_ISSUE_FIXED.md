# Submitted By Issue - Fixed

## Problem
When viewing a ticket in the admin modal, "Submitted By" showed "Unknown" instead of displaying the actual user's name.

## Root Cause
The display logic was checking `if (ticket.email)` but wasn't properly handling all cases where user name data existed in `ticket.firstname` and `ticket.lastname` fields.

## What Was Fixed

### Updated Display Logic (app/views/admin/tickets.php)

**Before:**
```javascript
if (ticket.email) {
    html += '<div style="color: #555; margin-bottom: 5px;">' + escapeHtml(ticket.email) + '</div>';
} else {
    html += '<div style="color: #555; margin-bottom: 5px;">Unknown</div>';
}
```

**After:**
```javascript
// Show user name if available
let submittedBy = '';
if (ticket.firstname && ticket.firstname.trim()) {
    submittedBy += escapeHtml(ticket.firstname.trim());
}
if (ticket.lastname && ticket.lastname.trim()) {
    if (submittedBy) submittedBy += ' ';
    submittedBy += escapeHtml(ticket.lastname.trim());
}

if (submittedBy) {
    html += '<div style="color: #555; margin-bottom: 5px; font-weight: 500;">' + submittedBy + '</div>';
} else if (ticket.email && ticket.email.trim()) {
    html += '<div style="color: #555; margin-bottom: 5px; font-weight: 500;">' + escapeHtml(ticket.email.trim()) + '</div>';
} else {
    html += '<div style="color: #999; margin-bottom: 5px; font-style: italic;">Unknown User</div>';
}

// Show email if available (below the name)
if (ticket.email && ticket.email.trim() && submittedBy) {
    html += '<div style="color: #777; font-size: 12px;">' + escapeHtml(ticket.email.trim()) + '</div>';
}
```

## How It Now Works

**Display Priority:**
1. **First choice**: Show firstname + lastname (e.g., "Oppong Cedric (Guest)")
2. **Fallback 1**: Show email if name isn't available
3. **Fallback 2**: Show "Unknown User" if nothing is available
4. **Bonus**: Always show email below the name if both exist

## Data Flow Verification

✅ Database: Contains user names (firstname, lastname, email)  
✅ Ticket Model: JOINs with users table to get user data  
✅ Controller: Returns user data in API response  
✅ JavaScript: Now properly displays user name

## Example Result

For ticket #32:
- **Submitted By**: "Oppong Cedric (Guest)"
- **Email**: "cedricoppongampadu@gmail.com" (shown below name in smaller text)

## Files Modified
- `app/views/admin/tickets.php` - Improved display logic for "Submitted By"

## Testing
✅ Verified API returns correct user data  
✅ Verified logic properly handles name concatenation  
✅ Syntax validated - no errors

The ticket modal will now properly display the submitter's name instead of "Unknown"!
