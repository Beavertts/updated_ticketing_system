# Department Mapping - Quick Reference

## What Was Done

### ✅ Complete Implementation of Department Mapping

The ticketing system now fully displays department information throughout the application.

## Changes Summary

| Component | Change | Status |
|-----------|--------|--------|
| `Ticket.php` - `getById()` | Added department JOIN | ✅ Complete |
| `Ticket.php` - `getUserTickets()` | Added department JOIN | ✅ Complete |
| `Ticket.php` - `getAll()` | Added department JOIN | ✅ Complete |
| `Ticket.php` - `getByStatus()` | Added department JOIN | ✅ Complete |
| `admin/tickets.php` - Header | Added Department column | ✅ Complete |
| `admin/tickets.php` - Body | Added dept_name display | ✅ Complete |
| Syntax Validation | All files checked | ✅ PASSED |

## What Users Will See

### Admin Ticket List Page
- **New Column:** Department now appears between Category and Created columns
- **Display:** Shows the assigned department for each ticket
- **Unassigned Tickets:** Display "Unassigned" if department_id is NULL

## Database Query Pattern

All ticket SELECT queries now include:
```sql
LEFT JOIN departments d ON t.department_id = d.id
```

And SELECT clause includes:
```sql
d.name as dept_name  -- or d.id as dept_id, d.name as dept_name
```

## How It Works

1. **Ticket Creation:**
   - Help Topic → Department mapping determines initial department_id
   - Ticket stores department_id

2. **Ticket Display:**
   - Admin views ticket list
   - Query JOINs departments table
   - Department name displays in table

3. **User Experience:**
   - Users see department handling their ticket
   - Department provides context for support

## Files Modified

```
app/models/Ticket.php (4 methods with department JOINs)
app/views/admin/tickets.php (Department column visible)
```

## Testing Checklist

- [ ] Go to Admin → Manage Tickets
- [ ] Verify "Department" column visible
- [ ] Verify departments display for tickets
- [ ] Verify "Unassigned" shows when applicable
- [ ] Create new ticket - should show department
- [ ] Check database: Departments exist (General Support, Billing, Technical, Feature Request)

## No Breaking Changes

✅ All changes are backward compatible
✅ No database migrations required
✅ Existing functionality preserved
✅ All syntax validated

## Related Files (Previously Fixed)

- `config/Constants.php` - Centralized constants
- `config/Database.php` - Database configuration
- `app/controllers/AdminController.php` - Fixed phantom department bug
- 5 view files - Status/priority/role constants applied

## Query References

### Get All Tickets with Department
```php
// Uses Ticket::getAll()
// Returns array with 'dept_name' key for each ticket
```

### Get User Tickets with Department
```php
// Uses Ticket::getUserTickets($user_id)
// Returns array with 'dept_name' key for each ticket
```

### Get Ticket by ID with Department
```php
// Uses Ticket::getById($id)
// Returns single ticket with 'dept_name' and 'dept_id'
```

### Filter by Status with Department
```php
// Uses Ticket::getByStatus($status)
// Returns array with 'dept_name' for each ticket
```

## Key Data Points

**Database Structure:**
- 4 Departments: General Support, Billing, Technical, Feature Request
- Junction Table: department_help_topics (maps topics to departments)
- Tickets: Contains department_id foreign key

**Null Handling:**
- Tickets with NULL department_id display as "Unassigned"
- Uses PHP null coalescing: `$ticket['dept_name'] ?? 'Unassigned'`

---

**Implementation Status:** ✅ COMPLETE
**Validation Status:** ✅ PASSED
**Ready for:** User Testing
