# Configurable Keyword-Priority System

## Overview
The auto-prioritization system now allows admins to assign specific priority levels to each keyword, giving complete control over ticket prioritization.

## What Changed

### Previous System (Hardcoded)
- Keywords were matched, but priorities were determined by hardcoded urgency lists
- Admins could only add keywords, not control their priority level
- Example: "down" always resulted in URGENT (hardcoded)

### New System (Configurable)
- Each keyword has its own assigned priority level
- Admins have full control: same keyword can have different priorities in different contexts
- Example: "down" can be URGENT or HIGH depending on admin's preference

## How It Works Now

### 1. **Admin Configures Keywords with Priorities**

**Admin → Help Topics → Keyword Rules Tab:**

```
Help Topic: Technical Support
┌─────────────────────────────────────────────────┐
│ Keyword         │ Priority  │ Action            │
├─────────────────────────────────────────────────┤
│ down            │ 🔴 Urgent │ ❌ Remove         │
│ slow            │ 🟠 High   │ ❌ Remove         │
│ question        │ 🟢 Low    │ ❌ Remove         │
│ [new keyword]   │ 🟡 Medium │ ➕ Add           │
└─────────────────────────────────────────────────┘
```

### 2. **User Creates Ticket**
- Title: "Website is down"
- Description: "Cannot access the main page"

### 3. **System Analyzes Content**
- Finds keyword: "down"
- Looks up assigned priority: **URGENT**
- Applies SLA policy for URGENT tickets
- Stores matched keywords for transparency

### 4. **Admin Views Ticket**
```
Priority: [URGENT 🤖 AUTO]
          🔍 Matched: down, cannot access

SLA Policy: Urgent Priority SLA
            ⏱️ Response: 1h | Resolution: 4h
```

## UI Features

### Keyword Management Modal

When adding/editing keywords, admins see:

```
┌──────────────────────────────────────────────────────────┐
│  Edit Keyword Rules for: Technical Support               │
│  ─────────────────────────────────────────────────────── │
│                                                           │
│  Add keywords and assign priority levels. When these     │
│  keywords are found in a ticket, the priority will be    │
│  auto-assigned.                                           │
│                                                           │
│  ┌────────────────────────┬────────────────┬─────────┐  │
│  │ Keyword                │ Priority       │ Action  │  │
│  ├────────────────────────┼────────────────┼─────────┤  │
│  │ down                   │ 🔴 Urgent     │   ❌   │  │
│  │ cannot access          │ 🔴 Urgent     │   ❌   │  │
│  │ slow                   │ 🟠 High       │   ❌   │  │
│  │ error                  │ 🟠 High       │   ❌   │  │
│  │ question               │ 🟢 Low        │   ❌   │  │
│  └────────────────────────┴────────────────┴─────────┘  │
│                                                           │
│  [➕ Add Keyword]                                        │
│                                                           │
│  [Cancel]  [💾 Save]                                     │
└──────────────────────────────────────────────────────────┘
```

### Keyword Display with Color Coding

In the Keyword Rules table, keywords are shown with color-coded badges:

- **🔴 Urgent** - Red background
- **🟠 High** - Orange background  
- **🟡 Medium** - Blue background
- **🟢 Low** - Green background

Example display:
```
┌────────────────────────────────────────────────────────┐
│ Help Topic        │ Keywords                           │
├────────────────────────────────────────────────────────┤
│ Technical Support │ 🔴 down  🔴 critical  🟠 slow     │
│ Account Issues    │ 🟡 password  🟢 question          │
└────────────────────────────────────────────────────────┘
```

## Database Structure

### Before (TEXT Format)
```sql
keywords: "urgent, down, critical, cannot access"
```

### After (JSON Format)
```json
[
  {"keyword": "down", "priority": "urgent"},
  {"keyword": "critical", "priority": "urgent"},
  {"keyword": "slow", "priority": "high"},
  {"keyword": "question", "priority": "low"}
]
```

## Technical Implementation

### Files Modified

1. **Database Schema**
   - `database/enhanced-schema.sql` - Changed keywords column to JSON
   - `database/migration-keyword-priority-mapping.sql` - Migration script

2. **Backend Models**
   - `app/models/HelpTopic.php` - Parse JSON keywords, return arrays
   
3. **Priority Logic**
   - `app/helpers/PriorityHelper.php` - Removed hardcoded urgency lists, use priority from keyword definition
   
4. **Controllers**
   - `app/controllers/AdminController.php` - Validate and save JSON keyword data
   
5. **Admin UI**
   - `app/views/admin/help-topics.php` - New modal with keyword rows and priority dropdowns, color-coded display

### Code Flow

```php
// PriorityHelper.php
foreach ($topic['keywords'] as $keywordObj) {
    $keyword = $keywordObj['keyword'];    // e.g., "down"
    $priority = $keywordObj['priority'];  // e.g., "urgent"
    
    if (strpos($content, $keyword) !== false) {
        $matchedPriorities[] = $priority;  // Use assigned priority
    }
}
```

## Configuration Guide

### Step 1: Add Keywords with Priorities

1. Go to **Admin → Help Topics**
2. Click **"Keyword Rules"** tab
3. Find your help topic, click **"➕ Add"** or **"✏️ Edit"**
4. In the modal:
   - Enter keyword (e.g., "urgent")
   - Select priority from dropdown (🔴 Urgent, 🟠 High, 🟡 Medium, 🟢 Low)
   - Click **"➕ Add Keyword"** for more
   - Click **"💾 Save"**

### Step 2: Test Auto-Prioritization

1. Create a ticket with your keyword in title/description
2. Check that priority matches your configuration
3. Verify SLA policy is applied correctly

### Examples

#### Critical System Issues
```
Keywords:
- "down" → URGENT
- "outage" → URGENT
- "critical" → URGENT
- "cannot access" → URGENT
```

#### Performance Issues
```
Keywords:
- "slow" → HIGH
- "freezing" → HIGH
- "timeout" → HIGH
- "lagging" → HIGH
```

#### General Inquiries
```
Keywords:
- "question" → LOW
- "how to" → LOW
- "information" → LOW
- "guide" → LOW
```

## Benefits

✅ **Full Control** - Assign any priority to any keyword
✅ **Flexibility** - Different topics can use same keywords with different priorities
✅ **Transparency** - Admins see exactly which keywords triggered the priority
✅ **Easy Management** - Visual UI with dropdowns and color coding
✅ **No Code Changes** - All configuration done through admin panel

## Migration Notes

- Existing TEXT keywords were cleared before migration
- Admins need to re-add keywords through the new UI
- Legacy support: Code still handles old comma-separated format if encountered
- All new keywords must be added through the modal with priority levels

## Testing Checklist

- [ ] Add keyword with URGENT priority
- [ ] Create ticket with that keyword
- [ ] Verify priority is set to URGENT
- [ ] Check SLA policy is applied
- [ ] Confirm matched keywords shown in modal
- [ ] Test multiple keywords with different priorities
- [ ] Verify highest priority wins when multiple match
- [ ] Test mobile view of keyword management
- [ ] Verify color-coded badges display correctly
