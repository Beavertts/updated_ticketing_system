# DEPARTMENT FIX - EXACT CODE CHANGES

## Change #1: Add Method to Department Model

**File:** `app/models/Department.php`  
**Location:** After line 29 (after existing `getAll()` method)  
**Action:** INSERT new method

```php
/**
 * Get all departments with agent count and manager info
 * This is used for the departments list view to show accurate counts
 */
public function getAllWithAgentInfo()
{
    $query = "SELECT 
                d.*,
                COUNT(DISTINCT da.agent_id) as agent_count,
                CONCAT(COALESCE(u.firstname, ''), ' ', COALESCE(u.lastname, '')) as manager_name
              FROM " . $this->table . " d
              LEFT JOIN department_agents da ON d.id = da.department_id
              LEFT JOIN (
                SELECT u.id, u.firstname, u.lastname
                FROM users u
                INNER JOIN department_agents da ON u.id = da.agent_id
                WHERE da.is_manager = TRUE
              ) u ON d.id = (
                SELECT department_id FROM department_agents 
                WHERE is_manager = TRUE AND department_id = d.id LIMIT 1
              )
              GROUP BY d.id
              ORDER BY d.name";
    $stmt = $this->db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll();
}
```

---

## Change #2: Update Controller Method

**File:** `app/controllers/AdminController.php`  
**Location:** Line 582 in `departments()` method  
**Action:** REPLACE

```php
// FIND THIS:
$departments = $departmentModel->getAll();

// REPLACE WITH:
$departments = $departmentModel->getAllWithAgentInfo();
```

**Full method after change:**
```php
public function departments()
{
    Auth::requireAdmin();
    $departmentModel = new Department();
    $departments = $departmentModel->getAllWithAgentInfo();
    include '../app/views/admin/departments.php';
}
```

---

## Change #3: Update Agent Count Display

**File:** `app/views/admin/departments.php`  
**Location:** Line 558 (inside foreach loop)  
**Action:** REPLACE

```php
// FIND THIS:
<span class="agent-count">0</span> Agents

// REPLACE WITH:
<span class="agent-count"><?php echo intval($dept['agent_count'] ?? 0); ?></span> Agents
```

---

## Change #4: Update Manager Display

**File:** `app/views/admin/departments.php`  
**Location:** Line 563 (inside foreach loop, same row)  
**Action:** REPLACE

```php
// FIND THIS:
<td><span class="manager-name">-</span></td>

// REPLACE WITH:
<td><span class="manager-name"><?php echo !empty($dept['manager_name']) && trim($dept['manager_name']) !== '' ? htmlspecialchars(trim($dept['manager_name'])) : '-'; ?></span></td>
```

---

## Summary of Changes

| File | Line | Type | Old Value | New Value |
|------|------|------|-----------|-----------|
| Department.php | 32+ | ADD | N/A | `getAllWithAgentInfo()` method |
| AdminController.php | 582 | REPLACE | `getAll()` | `getAllWithAgentInfo()` |
| departments.php | 558 | REPLACE | `0` | `<?php echo intval($dept['agent_count'] ?? 0); ?>` |
| departments.php | 563 | REPLACE | `-` | Manager name from DB |

---

## Verification Checklist

After making changes:

- [ ] All three files have been modified
- [ ] No syntax errors in PHP files
- [ ] No typos in method names
- [ ] Test page load shows correct agent counts
- [ ] Manager names display correctly
- [ ] Click Edit/Expand still works
- [ ] Department assignment still works
- [ ] Agent removal still works

---

## Quick Copy-Paste Reference

### Exact SQL Query to Use
```sql
SELECT 
    d.*,
    COUNT(DISTINCT da.agent_id) as agent_count,
    CONCAT(COALESCE(u.firstname, ''), ' ', COALESCE(u.lastname, '')) as manager_name
FROM departments d
LEFT JOIN department_agents da ON d.id = da.department_id
LEFT JOIN (
    SELECT u.id, u.firstname, u.lastname
    FROM users u
    INNER JOIN department_agents da ON u.id = da.agent_id
    WHERE da.is_manager = TRUE
) u ON d.id = (
    SELECT department_id FROM department_agents 
    WHERE is_manager = TRUE AND department_id = d.id LIMIT 1
)
GROUP BY d.id
ORDER BY d.name
```

### Exact Controller Change
```php
$departments = $departmentModel->getAllWithAgentInfo();
```

### Exact View Change for Agent Count
```php
<?php echo intval($dept['agent_count'] ?? 0); ?>
```

### Exact View Change for Manager Name
```php
<?php echo !empty($dept['manager_name']) && trim($dept['manager_name']) !== '' ? htmlspecialchars(trim($dept['manager_name'])) : '-'; ?>
```

---

## If Something Goes Wrong

### Restore to Working State
If you need to undo, revert the changes:

1. Remove the `getAllWithAgentInfo()` method from Department.php
2. Change `getAllWithAgentInfo()` back to `getAll()` in AdminController.php
3. Change dynamic values back to hardcoded "0" and "-" in departments.php

The old code will still work, you'll just go back to seeing "0 Agents".

### Check for Errors
Run this in your terminal to check for PHP syntax errors:
```bash
php -l app/models/Department.php
php -l app/controllers/AdminController.php
php -l app/views/admin/departments.php
```

All should output: `No syntax errors detected`

---

## Implementation Time

| Task | Time |
|------|------|
| Add method to Department.php | 2 min |
| Update AdminController.php | 30 sec |
| Update departments.php line 1 | 30 sec |
| Update departments.php line 2 | 30 sec |
| Test in browser | 1-2 min |
| **Total** | **~5 minutes** |

---

## Risk Assessment

**Risk Level:** 🟢 **VERY LOW**

- No database changes
- No configuration changes
- Fully backwards compatible
- Non-breaking changes
- Easy to rollback
- Isolated to three files

---

## Before & After Comparison

### Before (❌ Problem)
```
Agent Count Display: 0 Agents (hardcoded)
Manager Display: - (hardcoded)
On Click: Updates via AJAX to correct value
Problem: Initial display always wrong
```

### After (✅ Solution)
```
Agent Count Display: 2 Agents (from database)
Manager Display: John Doe (from database)
On Click: Already has correct value
Solution: Correct from first page load
```

