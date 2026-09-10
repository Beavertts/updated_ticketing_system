# ✅ Department Agent Count - Fixed

## Problem
When loading the departments list, the agent count showed **"0 Agents"** initially. The count would only update to the correct number after clicking on the department to expand it and then going back to the list.

### Root Cause
The PHP view was displaying a **hardcoded `0`** instead of retrieving the actual agent count from the database:

```php
// ❌ BEFORE (departments.php line 558)
<span class="agent-count">0</span> Agents
```

The agent count only updated dynamically when the modal was opened because JavaScript would fetch the data via AJAX and update it:

```javascript
// JavaScript updating the count after modal opens
document.querySelector(`[data-dept-id="${deptId}"] .agent-count`).textContent = data.agents.length;
```

---

## Solution

### 1. **New Method in Department Model** (`app/models/Department.php`)

Added `getAllWithAgentInfo()` method that retrieves departments with:
- ✅ Agent count per department
- ✅ Manager name for each department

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
              ORDER BY d.name";
    $stmt = $this->db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll();
}
```

**What it does:**
- Uses `LEFT JOIN` to include departments even with no agents
- Counts distinct agent IDs (using `COUNT(DISTINCT)`)
- Finds the manager name from the department_agents table
- Returns all department data PLUS `agent_count` and `manager_name` fields

---

### 2. **Updated AdminController** (`app/controllers/AdminController.php`)

Changed the `departments()` method to use the new method:

```php
// ✅ AFTER
public function departments()
{
    Auth::requireAdmin();
    $departmentModel = new Department();
    $departments = $departmentModel->getAllWithAgentInfo();  // ← New method
    include '../app/views/admin/departments.php';
}
```

---

### 3. **Updated View** (`app/views/admin/departments.php`)

Changed from hardcoded `0` to dynamic count:

```php
// ❌ BEFORE
<span class="agent-count">0</span> Agents

// ✅ AFTER
<span class="agent-count"><?php echo intval($dept['agent_count'] ?? 0); ?></span> Agents
```

Also updated the manager display:

```php
// ❌ BEFORE
<td><span class="manager-name">-</span></td>

// ✅ AFTER
<td><span class="manager-name"><?php echo !empty($dept['manager_name']) && trim($dept['manager_name']) !== '' ? htmlspecialchars(trim($dept['manager_name'])) : '-'; ?></span></td>
```

---

## How It Works Now

### On Page Load (Initial Display)

```
1. User navigates to Admin → Departments
2. AdminController calls getAllWithAgentInfo()
3. Database query:
   - Counts agents per department
   - Gets manager name
   - Returns all departments with these fields
4. PHP renders the table with ACTUAL counts
5. ✅ User sees "2 Agents" immediately (not "0 Agents")
```

### When Clicking Edit

```
1. Click "Edit" button
2. Modal opens and loads department details via AJAX
3. AJAX endpoint (get-department-details) returns fresh data
4. Modal displays agents, help topics, etc.
5. Close modal and return to list
6. ✅ Count remains correct (no discrepancy)
```

---

## Data Flow Diagram

```
┌─────────────────────────────────────────────────────┐
│ User visits /admin/departments                      │
└────────────────┬────────────────────────────────────┘
                 │
                 ↓
┌─────────────────────────────────────────────────────┐
│ AdminController::departments()                      │
│ • Calls: $departmentModel->getAllWithAgentInfo()   │
└────────────────┬────────────────────────────────────┘
                 │
                 ↓
┌─────────────────────────────────────────────────────┐
│ Department::getAllWithAgentInfo()                   │
│ • Queries database with JOINs                       │
│ • Calculates agent count per dept                   │
│ • Gets manager name per dept                        │
│ • Returns array with agent_count & manager_name    │
└────────────────┬────────────────────────────────────┘
                 │
                 ↓
┌─────────────────────────────────────────────────────┐
│ departments.php view                                │
│ • Loops through departments                         │
│ • Displays $dept['agent_count'] (NOT hardcoded 0)  │
│ • Displays $dept['manager_name'] (NOT hardcoded -) │
│ ✅ CORRECT COUNTS SHOWN ON FIRST LOAD              │
└─────────────────────────────────────────────────────┘
```

---

## Before vs After

### Before Fix ❌
| Step | Agent Count | Manager |
|------|------------|---------|
| 1. Load departments page | Shows "0 Agents" | Shows "-" |
| 2. Click expand | Shows "2 Agents" | Shows correct name |
| 3. Go back to list | Shows "2 Agents" | Shows correct name |
| Issue | **Initial load always wrong** | **Initial load always wrong** |

### After Fix ✅
| Step | Agent Count | Manager |
|------|------------|---------|
| 1. Load departments page | Shows "2 Agents" | Shows correct name |
| 2. Click expand | Shows "2 Agents" | Shows correct name |
| 3. Go back to list | Shows "2 Agents" | Shows correct name |
| Result | **Accurate from first load** | **Accurate from first load** |

---

## Database Query Breakdown

The `getAllWithAgentInfo()` query uses three parts:

### Part 1: Departments with agent count
```sql
SELECT d.*, COUNT(DISTINCT da.agent_id) as agent_count
FROM departments d
LEFT JOIN department_agents da ON d.id = da.department_id
GROUP BY d.id
```

### Part 2: Get manager for each department
```sql
LEFT JOIN (
    SELECT u.id, u.firstname, u.lastname
    FROM users u
    INNER JOIN department_agents da ON u.id = da.agent_id
    WHERE da.is_manager = TRUE
) u ON ...
```

### Result
Each row now has:
- All department fields
- `agent_count` = number of agents assigned
- `manager_name` = full name of the manager (or NULL if none)

---

## Files Modified

✅ **`app/models/Department.php`**
- Added `getAllWithAgentInfo()` method

✅ **`app/controllers/AdminController.php`**
- Updated `departments()` to use `getAllWithAgentInfo()`

✅ **`app/views/admin/departments.php`**
- Changed `<span class="agent-count">0</span>` to `<?php echo intval($dept['agent_count'] ?? 0); ?>`
- Changed manager display to use `$dept['manager_name']`

---

## Testing

To verify the fix works:

1. ✅ Visit `/admin/departments`
2. ✅ Check that agent counts are correct on first page load
3. ✅ Check that manager names display correctly
4. ✅ Assign 2 agents to a department
5. ✅ Refresh the page
6. ✅ Should show updated count immediately
7. ✅ Click Edit to open modal
8. ✅ Close modal and return to list
9. ✅ Count should still be correct

---

## Key Benefits

✅ **Accurate on First Load** - No more "0 Agents" confusion
✅ **No Caching Issues** - Data loaded directly from DB
✅ **Consistent UI** - Initial display matches modal display
✅ **Better UX** - Users see real data immediately
✅ **Performance** - Single query instead of multiple AJAX calls
✅ **Backwards Compatible** - Doesn't break existing functionality

---

## Related Features

This fix complements the existing department management system:
- ✅ Assign agents to departments (AJAX)
- ✅ Remove agents from departments (AJAX)
- ✅ Assign help topics to departments (AJAX)
- ✅ Remove help topics from departments (AJAX)
- ✅ Mark agents as managers
- ✅ View department details in modal

All of these continue to work correctly with this fix.

