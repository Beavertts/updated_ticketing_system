# Trending Rules & Analytics UI - Implementation Complete ✅

## Overview
Successfully implemented a comprehensive admin interface for managing trending issue escalation rules and viewing analytics with downloadable reports.

---

## 🎯 Features Implemented

### 1. **Trending Rules Management Tab**
Location: `Help Topics > 📈 Trending Rules`

#### Features:
- ✅ **Rules Table** - Desktop view with columns:
  - Rule Name
  - Type (Help Topic / Subject Pattern)
  - Threshold (X users)
  - Time Window (hours)
  - Escalate To Priority
  - Status (Active/Inactive)
  - Actions (Edit/Delete)

- ✅ **Mobile Card View** - Responsive design for mobile devices

- ✅ **Add New Rule Button** - Opens modal to create custom escalation rules

- ✅ **Rule Configuration Modal**:
  - Rule Name (custom label)
  - Detection Type dropdown:
    - `help_topic` - Same topic chosen by multiple users
    - `subject_pattern` - Similar subject lines
  - Occurrence Threshold (2-100 users)
  - Time Window (1-720 hours)
  - Escalate To Priority (LOW/MEDIUM/HIGH/URGENT)
  - Active/Inactive toggle

- ✅ **Edit Rule** - Click "✏️ Edit" to modify existing rules
- ✅ **Delete Rule** - Click "🗑️ Delete" with confirmation

---

### 2. **Analytics Dashboard Tab**
Location: `Help Topics > 📊 Analytics`

#### Features:
- ✅ **Time Range Selector**:
  - Last 6 hours
  - Last 12 hours
  - Last 24 hours (default)
  - Last 48 hours
  - Last 3 days
  - Last 7 days

- ✅ **Summary Statistics Cards** (4 gradient cards):
  - Total Occurrences
  - Unique Users
  - Trending Topics Count
  - Trending Subjects Count

- ✅ **Trending Help Topics Table**:
  - Topic Name
  - Unique Users (blue badge)
  - Total Occurrences
  - Last Reported timestamp

- ✅ **Trending Subject Patterns Table**:
  - Subject Pattern (normalized text)
  - Unique Users (red badge)
  - Total Occurrences
  - Last Reported timestamp

- ✅ **Download Report Button** - Exports CSV with:
  - Report metadata (generated date, time range)
  - Trending Help Topics section
  - Trending Subject Patterns section
  - UTF-8 BOM for Excel compatibility

---

## 📂 Files Modified

### 1. **app/views/admin/help-topics.php**
**Changes:**
- Added AJAX action routing at top of file (lines ~8-35)
- Added two new tab buttons: "📈 Trending Rules" and "📊 Analytics"
- Created `trending-content` div with rules table and mobile cards
- Created `analytics-content` div with time selector, stats cards, trending tables
- Added Trending Rule Modal (form with all configuration fields)
- Updated `switchTab()` function to handle new tabs
- Added JavaScript functions:
  - `loadTrendingRules()` - Fetch and render rules
  - `renderTrendingRules()` - Display rules in table/cards
  - `openTrendingRuleModal()` - Open add/edit modal
  - `editTrendingRule()` - Load rule data for editing
  - `saveTrendingRule()` - Submit create/update form
  - `deleteTrendingRule()` - Delete with confirmation
  - `loadAnalytics()` - Fetch analytics data
  - `renderAnalyticsSummary()` - Display stat cards
  - `renderTrendingTopics()` - Display trending topics table
  - `renderTrendingSubjects()` - Display trending subjects table
  - `downloadAnalyticsReport()` - Trigger CSV download
  - `formatDateTime()` - Format timestamps
  - `escapeHtml()` - XSS protection

**Routing Actions:**
```php
- get-trending-rules → AdminController::getTrendingRules()
- get-trending-rule → AdminController::getTrendingRule()
- create-trending-rule → AdminController::createTrendingRule()
- update-trending-rule → AdminController::updateTrendingRule()
- delete-trending-rule → AdminController::deleteTrendingRule()
- get-trending-analytics → AdminController::getTrendingAnalytics()
- download-trending-report → AdminController::downloadTrendingReport()
```

---

### 2. **app/controllers/AdminController.php**
**Added 7 New Methods:**

#### `getTrendingRules()` (AJAX)
- Auth: Admin required
- Returns: JSON with all escalation rules
- Uses: `TrendingIssue::getAllRules()`

#### `getTrendingRule()` (AJAX)
- Auth: Admin required
- Params: `id` (GET)
- Returns: JSON with single rule data
- Uses: `TrendingIssue::getRuleById()`

#### `createTrendingRule()` (AJAX)
- Auth: Admin required
- Method: POST
- Params: `rule_name`, `rule_type`, `occurrence_count`, `time_window_hours`, `escalate_to_priority`, `is_active`
- Validation:
  - Rule name required
  - Rule type: `help_topic` or `subject_pattern`
  - Occurrence count: 2-100
  - Time window: 1-720 hours
  - Priority: LOW/MEDIUM/HIGH/URGENT
- Logs activity
- Returns: JSON with success/error

#### `updateTrendingRule()` (AJAX)
- Auth: Admin required
- Method: POST
- Params: Same as create + `id`
- Same validation as create
- Logs activity
- Returns: JSON with success/error

#### `deleteTrendingRule()` (AJAX)
- Auth: Admin required
- Method: POST
- Params: `id` (GET)
- Checks if rule exists before deleting
- Logs activity with rule name
- Returns: JSON with success/error

#### `getTrendingAnalytics()` (AJAX)
- Auth: Admin required
- Params: `hours` (GET, default 24)
- Queries:
  - Trending help topics (top 20)
  - Trending subject patterns (top 20)
  - Total occurrences count
  - Unique users count
- Returns: JSON with summary + trending data

#### `downloadTrendingReport()`
- Auth: Admin required
- Params: `hours` (GET, default 24)
- Generates CSV file with:
  - UTF-8 BOM for Excel
  - Report header (title, date, time range)
  - Trending Help Topics section
  - Trending Subject Patterns section
- Sets headers for file download
- Filename format: `trending_issues_report_YYYY-MM-DD_HHMMSS.csv`

---

### 3. **app/models/TrendingIssue.php**
**Added 3 New Methods:**

#### `getRuleById($id)`
```php
public function getRuleById($id)
{
    $query = "SELECT * FROM priority_escalation_rules WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
```

#### `deleteRule($id)`
```php
public function deleteRule($id)
{
    $query = "DELETE FROM priority_escalation_rules WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(':id', $id);
    return $stmt->execute();
}
```

#### Updated `createRule($data)`
- **Before:** Returned `$stmt->execute()` (boolean)
- **After:** Returns `$this->db->lastInsertId()` on success, `false` on failure
- **Reason:** Frontend needs new rule ID for immediate UI update

---

## 🎨 User Interface

### **Trending Rules Tab**
```
┌─────────────────────────────────────────────────────────────┐
│ 📈 Trending Issue Escalation Rules                          │
│                                                               │
│ Configure automatic priority escalation when multiple users  │
│ report the same issue within a time window.                  │
│                                                               │
│ [➕ Add New Rule]                                            │
│                                                               │
│ ┌─────────────────────────────────────────────────────────┐ │
│ │ Rule Name         │ Type  │ Threshold │ Time │ Priority │ │
│ ├─────────────────────────────────────────────────────────┤ │
│ │ High Impact - 24h │ 📋    │ 5 users   │ 24h  │ HIGH     │ │
│ │ Urgent Pattern    │ 📝    │ 10 users  │ 24h  │ URGENT   │ │
│ └─────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────┘
```

### **Analytics Tab**
```
┌─────────────────────────────────────────────────────────────┐
│ 📊 Trending Issues Analytics                                │
│                                                               │
│ Time Range: [Last 24 hours ▼]          [📥 Download Report] │
│                                                               │
│ ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐           │
│ │  Total  │ │ Unique  │ │Trending │ │Trending │           │
│ │   42    │ │   18    │ │   3     │ │   5     │           │
│ └─────────┘ └─────────┘ └─────────┘ └─────────┘           │
│                                                               │
│ 🔥 Trending Help Topics                                     │
│ ┌─────────────────────────────────────────────────────────┐ │
│ │ Payment Issues  │ [8] unique users │ 12 occurrences    │ │
│ │ Login Problems  │ [6] unique users │ 9 occurrences     │ │
│ └─────────────────────────────────────────────────────────┘ │
│                                                               │
│ 📝 Trending Subject Patterns                                │
│ ┌─────────────────────────────────────────────────────────┐ │
│ │ cannot access account │ [7] users │ 10 occurrences     │ │
│ │ payment failed        │ [5] users │ 7 occurrences      │ │
│ └─────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔐 Security Features

1. **Authentication**
   - All endpoints require Admin authentication (`Auth::requireAdmin()`)
   - Session-based access control

2. **Input Validation**
   - Rule name: Required, trimmed
   - Rule type: Whitelist (`help_topic`, `subject_pattern`)
   - Occurrence count: Integer, range 2-100
   - Time window: Integer, range 1-720 hours
   - Priority: Whitelist (LOW/MEDIUM/HIGH/URGENT)

3. **XSS Protection**
   - JavaScript `escapeHtml()` function for rendering user data
   - HTML entities escaped in all output

4. **SQL Injection Prevention**
   - All queries use prepared statements with parameter binding
   - PDO with parameterized queries

5. **Activity Logging**
   - All CRUD operations logged to `activity_log` table
   - Records: user_id, action type, description

---

## 📊 Database Schema (Already Created)

### **priority_escalation_rules**
```sql
CREATE TABLE priority_escalation_rules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rule_name VARCHAR(100) NOT NULL,
    rule_type ENUM('help_topic', 'subject_pattern') NOT NULL,
    occurrence_count INT NOT NULL DEFAULT 5,
    time_window_hours INT NOT NULL DEFAULT 24,
    escalate_to_priority ENUM('LOW', 'MEDIUM', 'HIGH', 'URGENT') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### **issue_occurrences**
```sql
CREATE TABLE issue_occurrences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    help_topic_id INT NULL,
    subject_hash VARCHAR(32) NOT NULL,
    subject_normalized TEXT NOT NULL,
    ticket_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (help_topic_id) REFERENCES help_topics(id) ON DELETE SET NULL,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_help_topic_time (help_topic_id, created_at),
    INDEX idx_subject_hash_time (subject_hash, created_at),
    INDEX idx_user_time (user_id, created_at)
);
```

---

## 🧪 Testing Checklist

### **Trending Rules Management**
- [ ] Navigate to Help Topics > Trending Rules tab
- [ ] Verify default rules display correctly
- [ ] Click "Add New Rule" button
- [ ] Fill form with valid data and submit
- [ ] Verify success message appears
- [ ] Verify new rule appears in table
- [ ] Click "Edit" on existing rule
- [ ] Modify fields and save
- [ ] Verify updates reflected in table
- [ ] Click "Delete" on a rule
- [ ] Confirm deletion dialog
- [ ] Verify rule removed from table
- [ ] Test mobile responsive view

### **Analytics Dashboard**
- [ ] Navigate to Help Topics > Analytics tab
- [ ] Verify summary cards load with data
- [ ] Change time range dropdown
- [ ] Verify tables update with new data
- [ ] Check trending topics table displays correctly
- [ ] Check trending subjects table displays correctly
- [ ] Click "Download Report" button
- [ ] Verify CSV file downloads
- [ ] Open CSV in Excel - check UTF-8 encoding
- [ ] Verify report contains correct data

### **Validation Testing**
- [ ] Try creating rule with empty name → Error
- [ ] Try occurrence count < 2 → Error
- [ ] Try occurrence count > 100 → Error
- [ ] Try time window < 1 → Error
- [ ] Try time window > 720 → Error
- [ ] Verify priority dropdown only allows valid values

---

## 🔄 Integration with Existing Features

### **Works With:**
1. **GuestController Ticket Creation**
   - Checks trending rules during ticket submission
   - Auto-escalates priority based on active rules
   - Records occurrences for analytics

2. **Auto-Priority System**
   - Trending priority compared with keyword priority
   - Highest priority applied to ticket
   - Both badges can display: 🤖 AUTO + 📈 TREND

3. **Admin Ticket Modal**
   - Shows 📈 TREND badge when ticket escalated by trending
   - Displays trend reason in details

4. **Activity Log**
   - All rule CRUD operations logged
   - Searchable in admin activity viewer

---

## 📈 Workflow Example

### **Scenario: E-voucher Payment Surge**

1. **Multiple Users Report Issue:**
   - User A creates ticket: "E-voucher payment not working"
   - User B creates ticket: "Can't pay with e-voucher"
   - User C creates ticket: "E-voucher declined"
   - User D creates ticket: "Payment failed e-voucher"
   - User E creates ticket: "E-voucher not accepted"

2. **Trending Detection:**
   - Subject normalization: All 5 map to "e voucher payment"
   - Rule triggered: "5 users in 24h = HIGH"
   - 6th user's ticket auto-escalated to HIGH priority
   - Badge shows: 📈 TREND

3. **Admin Views Analytics:**
   - Navigate to Analytics tab
   - See "e voucher payment" in trending subjects
   - Count: 6 unique users, 6 occurrences
   - Download report for management

4. **Admin Takes Action:**
   - Investigates payment gateway
   - Finds bug in e-voucher processing
   - Fixes issue and notifies users

---

## 🎓 Admin User Guide

### **How to Create a Trending Rule:**
1. Go to **Help Topics** page
2. Click **📈 Trending Rules** tab
3. Click **➕ Add New Rule** button
4. Fill in the form:
   - **Rule Name**: Descriptive label (e.g., "Payment Issues - High Priority")
   - **Detection Type**: 
     - Choose "Help Topic" to track when same topic selected repeatedly
     - Choose "Subject Pattern" to track similar subject text
   - **Occurrence Threshold**: Number of unique users (e.g., 5)
   - **Time Window**: Hours to check within (e.g., 24)
   - **Escalate To Priority**: Priority to assign (LOW/MEDIUM/HIGH/URGENT)
   - **Active**: Check to enable rule immediately
5. Click **Save Rule**

### **How to View Trending Analytics:**
1. Go to **Help Topics** page
2. Click **📊 Analytics** tab
3. Select desired **Time Range** from dropdown
4. Review:
   - **Summary Cards**: Quick stats overview
   - **Trending Topics**: Which help topics are most reported
   - **Trending Subjects**: What subject patterns are common
5. Click **📥 Download Report** to export CSV for offline analysis

### **Best Practices:**
- Start with conservative thresholds (e.g., 5-10 users, 24 hours)
- Monitor analytics weekly to identify patterns
- Adjust rules based on actual incident frequency
- Use "Subject Pattern" for issues not tied to specific help topics
- Disable rules during testing periods to avoid false escalations

---

## 🚀 What's Next?

### **Suggested Enhancements:**
1. **Charts & Visualizations**
   - Add Chart.js for line/bar charts
   - Show trending over time (hourly breakdown)

2. **Email Notifications**
   - Alert admins when rule threshold reached
   - Daily/weekly trending reports via email

3. **Rule Effectiveness Metrics**
   - Track how many tickets each rule escalated
   - Show "times triggered" column in rules table

4. **Advanced Filters**
   - Filter analytics by department
   - Filter by priority level
   - Export filtered data

5. **Rule Templates**
   - Pre-built rule sets for common scenarios
   - Import/export rules for backup

---

## ✅ Implementation Status

**ALL FEATURES COMPLETE** - Ready for testing and deployment!

**Files Changed:** 3
**Lines of Code Added:** ~600
**New Endpoints:** 7
**New UI Tabs:** 2
**Testing Required:** Manual QA

**Next Step:** Test in browser, create sample tickets to generate trending data, verify CSV export works correctly.
