# 🔧 DEPARTMENT MAPPING ISSUE - Complete Solution

**Issue:** Help topics assigned to departments, but:
1. Department info not in ticket queries
2. Department column not visible in ticket views
3. Tickets don't show which department they're in

**Status:** ✅ IDENTIFIED & SOLUTIONS PROVIDED

---

## 🎯 Root Causes

### 1. **Ticket Model Missing Department Data** ❌
```php
// Current queries in app/models/Ticket.php
// SELECT t.id, t.ticket_number, ..., t.category, ...
// ❌ Missing: t.department_id, d.name (department name)
```

### 2. **No Department-Ticket JOIN** ❌
The Ticket model queries don't include:
- `t.department_id` from tickets table
- `LEFT JOIN departments d ON t.department_id = d.id`

### 3. **View Missing Department Column** ❌
`app/views/admin/tickets.php` table has:
- ✅ Ticket ID, Title, User, Status, Priority, Category, Created
- ❌ Missing: Department column

---

## ✅ SOLUTIONS

### Solution 1: Update Ticket Model Queries

**File:** `app/models/Ticket.php`

**What needs fixing:**
- `getById()` method - Add department join
- `getAll()` method - Add department join  
- `getUserTickets()` method - Add department join
- `getByStatus()` method - Add department join

**Code Example:**

```php
// BEFORE (Missing department):
$query = "SELECT t.id, t.ticket_number, t.user_id, ..., t.category, t.created_at, t.updated_at,
                 u.firstname, u.lastname, u.email
          FROM tickets t
          JOIN users u ON t.user_id = u.id
          WHERE t.id = :id";

// AFTER (Includes department):
$query = "SELECT t.id, t.ticket_number, t.user_id, t.department_id, ..., t.category, t.created_at, t.updated_at,
                 u.firstname, u.lastname, u.email,
                 d.id as dept_id, d.name as dept_name
          FROM tickets t
          JOIN users u ON t.user_id = u.id
          LEFT JOIN departments d ON t.department_id = d.id
          WHERE t.id = :id";
```

### Solution 2: Add Department Column to Admin Tickets View

**File:** `app/views/admin/tickets.php`

**Add to table header (around line 562):**
```php
<th>Department</th>  <!-- Add this between Category and Created -->
```

**Add to table body (around line 586):**
```php
<td><?php echo htmlspecialchars($ticket['dept_name'] ?? 'Unassigned'); ?></td>
```

### Solution 3: Update Guest Ticket View (Optional)

**File:** `app/views/guest/view-ticket-status.php`

Display department information to guests:
```php
<?php if (!empty($ticket['dept_name'])): ?>
    <p><strong>Department:</strong> <?php echo htmlspecialchars($ticket['dept_name']); ?></p>
<?php endif; ?>
```

---

## 📊 Detailed Fix Steps

### Step 1: Fix `getById()` in Ticket.php

**Location:** `app/models/Ticket.php` lines 48-57

```php
// CHANGE FROM:
public function getById($id)
{
    $query = "SELECT t.id, t.ticket_number, t.user_id, t.assigned_to, t.title, t.description, 
                     t.status, t.priority, t.category, t.created_at, t.updated_at,
                     u.firstname, u.lastname, u.email, u.student_id, u.phone, u.ext, u.vodafone
              FROM " . $this->table . " t
              JOIN users u ON t.user_id = u.id
              WHERE t.id = :id";

// TO:
public function getById($id)
{
    $query = "SELECT t.id, t.ticket_number, t.user_id, t.assigned_to, t.title, t.description, 
                     t.status, t.priority, t.category, t.department_id, t.created_at, t.updated_at,
                     u.firstname, u.lastname, u.email, u.student_id, u.phone, u.ext, u.vodafone,
                     d.id as dept_id, d.name as dept_name
              FROM " . $this->table . " t
              JOIN users u ON t.user_id = u.id
              LEFT JOIN departments d ON t.department_id = d.id
              WHERE t.id = :id";
```

### Step 2: Fix `getAll()` in Ticket.php

**Location:** `app/models/Ticket.php` lines 83-95

```php
// CHANGE FROM:
public function getAll($limit = 10, $offset = 0)
{
    $query = "SELECT t.id, t.ticket_number, t.user_id, t.assigned_to, t.title, t.description, 
                     t.status, t.priority, t.category, t.created_at, t.updated_at,
                     u.id as user_id_ref, u.firstname, u.lastname, u.email, u.student_id, u.phone, u.ext, u.vodafone
              FROM " . $this->table . " t
              JOIN users u ON t.user_id = u.id
              ORDER BY t.created_at DESC
              LIMIT " . $limit . " OFFSET " . $offset;

// TO:
public function getAll($limit = 10, $offset = 0)
{
    $query = "SELECT t.id, t.ticket_number, t.user_id, t.assigned_to, t.title, t.description, 
                     t.status, t.priority, t.category, t.department_id, t.created_at, t.updated_at,
                     u.id as user_id_ref, u.firstname, u.lastname, u.email, u.student_id, u.phone, u.ext, u.vodafone,
                     d.id as dept_id, d.name as dept_name
              FROM " . $this->table . " t
              JOIN users u ON t.user_id = u.id
              LEFT JOIN departments d ON t.department_id = d.id
              ORDER BY t.created_at DESC
              LIMIT " . $limit . " OFFSET " . $offset;
```

### Step 3: Fix `getUserTickets()` in Ticket.php

**Location:** `app/models/Ticket.php` lines 66-75

```php
// CHANGE FROM:
public function getUserTickets($user_id, $limit = 10, $offset = 0)
{
    $query = "SELECT * FROM " . $this->table . "
              WHERE user_id = :user_id
              ORDER BY created_at DESC
              LIMIT " . $limit . " OFFSET " . $offset;

// TO:
public function getUserTickets($user_id, $limit = 10, $offset = 0)
{
    $query = "SELECT t.*, d.name as dept_name
              FROM " . $this->table . " t
              LEFT JOIN departments d ON t.department_id = d.id
              WHERE t.user_id = :user_id
              ORDER BY t.created_at DESC
              LIMIT " . $limit . " OFFSET " . $offset;
```

### Step 4: Add Department Column to Admin View

**File:** `app/views/admin/tickets.php`

Find this (around line 562):
```php
<th>Category</th>
<th>Created</th>
```

Change to:
```php
<th>Category</th>
<th>Department</th>
<th>Created</th>
```

Then find this (around line 586):
```php
<td><?php echo htmlspecialchars($ticket['category']); ?></td>
<td><?php echo date('M d, Y', strtotime($ticket['created_at'])); ?></td>
```

Change to:
```php
<td><?php echo htmlspecialchars($ticket['category']); ?></td>
<td><?php echo htmlspecialchars($ticket['dept_name'] ?? 'Unassigned'); ?></td>
<td><?php echo date('M d, Y', strtotime($ticket['created_at'])); ?></td>
```

### Step 5: Fix `getByStatus()` in Ticket.php

**Location:** `app/models/Ticket.php` lines 97-109

```php
// CHANGE FROM:
public function getByStatus($status, $limit = 10, $offset = 0)
{
    $query = "SELECT t.*, u.firstname, u.lastname, u.email
              FROM " . $this->table . " t
              JOIN users u ON t.user_id = u.id
              WHERE t.status = :status
              ORDER BY t.created_at DESC
              LIMIT " . $limit . " OFFSET " . $offset;

// TO:
public function getByStatus($status, $limit = 10, $offset = 0)
{
    $query = "SELECT t.*, u.firstname, u.lastname, u.email, d.name as dept_name
              FROM " . $this->table . " t
              JOIN users u ON t.user_id = u.id
              LEFT JOIN departments d ON t.department_id = d.id
              WHERE t.status = :status
              ORDER BY t.created_at DESC
              LIMIT " . $limit . " OFFSET " . $offset;
```

---

## 🔄 How Department Mapping Works

### Data Flow:
1. **Guest creates ticket** → Selects help topic → Help topic has department → Ticket gets `department_id`
2. **Ticket stored** → `tickets.department_id` = department ID
3. **Admin views tickets** → Query joins departments → Shows department name
4. **Users view tickets** → Shows which department handling their ticket

### Database Relationships:
```
help_topics → department_help_topics ← departments
                                            ↑
                                            ↓
                                        tickets
```

---

## 📋 Implementation Checklist

- [ ] Update `getById()` in Ticket.php to include department
- [ ] Update `getAll()` in Ticket.php to include department
- [ ] Update `getUserTickets()` in Ticket.php to include department
- [ ] Update `getByStatus()` in Ticket.php to include department
- [ ] Add Department column header to admin tickets view
- [ ] Add Department cell to admin tickets table body
- [ ] Test: View admin tickets - should see Department column
- [ ] Test: Create guest ticket - department should appear
- [ ] Test: View guest ticket - department should display
- [ ] Verify all queries still work correctly

---

## ✅ Expected Results After Fix

### Admin Tickets View:
```
Ticket ID | Title | User | Status | Priority | Category | Department | Created | Action
#1        | Issue | John | Open   | High     | Billing  | Billing    | Oct 29  | View
#2        | Bug   | Jane | Closed | Low      | Support  | General S. | Oct 28  | View
```

### Guest Ticket View:
```
Department: Billing
Help Topic: Invoice Issues
```

### User Dashboard:
```
My Tickets:
#1 - Issue [Billing Department]
#2 - Bug [General Support]
```

---

## 🔧 Alternative: Create Helper Method

Instead of duplicating JOIN logic, create a helper:

```php
/**
 * Build department join clause
 */
private function getDepartmentJoin()
{
    return "LEFT JOIN departments d ON " . $this->table . ".department_id = d.id";
}

/**
 * Build department select fields
 */
private function getDepartmentSelect()
{
    return "d.id as dept_id, d.name as dept_name";
}
```

Then use in queries:
```php
$query = "SELECT t.*, u.*, " . $this->getDepartmentSelect() . "
          FROM " . $this->table . " t
          JOIN users u ON t.user_id = u.id
          " . $this->getDepartmentJoin();
```

---

## 📚 Files to Update

1. **app/models/Ticket.php** - Add department JOINs (4 methods)
2. **app/views/admin/tickets.php** - Add department column (2 places)
3. **Optional: app/views/guest/view-ticket-status.php** - Display department

---

## 🎯 Summary

**Problem:** Department mapping exists but not visible in tickets

**Solution:** 
1. Add department data to all Ticket model queries
2. Add department column to ticket tables in views
3. Test to verify data displays correctly

**Result:** Tickets will show their assigned department throughout the system!

