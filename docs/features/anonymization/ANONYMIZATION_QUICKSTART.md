# Ticket Anonymization - Quick Start Guide

## 🚀 Quick Installation (5 Minutes)

### Step 1: Import Database (1 minute)
```bash
cd C:\xampp\htdocs\ticketing-system
C:\xampp\mysql\bin\mysql.exe -u root ticketing_system < database\add-anonymization-system.sql
```

### Step 2: Configure Settings (2 minutes)
1. Login as Admin: http://localhost/ticketing-system/public/
2. Go to: http://localhost/ticketing-system/public/index.php?page=anonymization-settings
3. Configure:
   - ✅ Enable auto-anonymization: **ON**
   - ✅ Days after closure: **10** (or your preference)
   - ✅ Anonymized user name: **"Anonymous User"**
   - ✅ Anonymized email: **"anonymized@system.local"**
   - ✅ Allow permanent deletion: **Your choice**
4. Click "💾 Save Settings"

### Step 3: Setup Automation (2 minutes)
1. Press `Win + R`, type `taskschd.msc`, press Enter
2. Click "Create Basic Task"
   - Name: `Ticket Anonymization`
   - Trigger: Daily at 2:00 AM
   - Action: Start a program
   - Program: `C:\xampp\php\php.exe`
   - Arguments: `C:\xampp\htdocs\ticketing-system\app\cron\anonymize-tickets.php`
3. Check "Run whether user is logged on or not"
4. Click OK

### Step 4: Test (1 minute)
```powershell
# Run manually to test
C:\xampp\php\php.exe C:\xampp\htdocs\ticketing-system\app\cron\anonymize-tickets.php

# Check logs
Get-Content C:\xampp\htdocs\ticketing-system\logs\anonymization.log -Tail 20
```

---

## 📋 Quick Usage Guide

### View Anonymization Status
- Open any ticket → See badges at top:
  - 🔒 **Anonymized** - User data has been anonymized
  - 🛡️ **Protected** - Ticket protected from auto-anonymization

### Manual Controls (Admin Only)

| Button | Action | When to Use |
|--------|--------|-------------|
| 🔒 **Anonymize Now** | Immediately anonymize ticket | Need immediate anonymization, can't wait for cron |
| ↩️ **Restore Data** | Restore original user data | Need to reopen ticket, contact user again |
| 🛡️ **Prevent Anonymization** | Protect ticket from auto-processing | Legal hold, ongoing investigation, VIP ticket |
| ✓ **Allow Anonymization** | Remove protection | Investigation complete, can now anonymize |
| 🗑️ **Delete Permanently** | Irreversibly delete original data | "Right to be forgotten" request, compliance policy |

---

## 🎯 Common Scenarios

### Scenario 1: Ticket Needs to Stay Open Longer
**Before it's anonymized:**
1. Open ticket
2. Click "🛡️ Prevent Anonymization"
3. Ticket won't be auto-anonymized

**After it's anonymized:**
1. Open ticket
2. Click "↩️ Restore Data"
3. Original data restored

### Scenario 2: User Requests Data Deletion (GDPR)
1. Open all user's tickets
2. For each ticket:
   - If not anonymized: Click "🔒 Anonymize Now"
   - If already anonymized: Click "🗑️ Delete Permanently"
3. Type "DELETE" to confirm
4. Original data permanently deleted

### Scenario 3: Change Retention Policy
1. Go to anonymization settings page
2. Update "Days after closure" (e.g., 10 → 30)
3. Click Save
4. Future cron runs will use new threshold

---

## 🔍 Quick Checks

### Check What Will Be Anonymized
```sql
SELECT 
    ticket_number,
    subject,
    closed_at,
    DATEDIFF(NOW(), closed_at) as days_since_closed
FROM tickets
WHERE status IN ('closed', 'resolved')
  AND closed_at < DATE_SUB(NOW(), INTERVAL 10 DAY)
  AND is_anonymized = 0
  AND prevent_anonymization = 0;
```

### Check Anonymization History
```sql
SELECT 
    al.*,
    t.ticket_number,
    CONCAT(u.firstname, ' ', u.lastname) as performed_by
FROM anonymization_log al
LEFT JOIN tickets t ON al.ticket_id = t.id
LEFT JOIN users u ON al.performed_by = u.id
ORDER BY al.performed_at DESC
LIMIT 20;
```

### Check Protected Tickets
```sql
SELECT 
    ticket_number,
    subject,
    closed_at
FROM tickets
WHERE prevent_anonymization = 1;
```

---

## ⚠️ Important Notes

### What Gets Anonymized
- ✅ User's first name → "Anonymous"
- ✅ User's last name → ""
- ✅ User's email → "anonymized@system.local.123"
- ✅ User's phone → NULL

### What Does NOT Get Anonymized
- ❌ Ticket subject
- ❌ Ticket description
- ❌ Ticket replies
- ❌ Ticket attachments
- ❌ Agent assignments
- ❌ Department assignments
- ❌ Ticket metadata (dates, status, priority)

### Reversibility
- ✅ **CAN restore** if original data backup exists
- ❌ **CANNOT restore** if permanently deleted
- ⚠️ **CANNOT restore** if encryption key changed

---

## 🆘 Quick Troubleshooting

### Cron Not Running
```powershell
# Check Task Scheduler
# Open: taskschd.msc → Find "Ticket Anonymization" → Right-click → Run

# Check logs for errors
Get-Content C:\xampp\htdocs\ticketing-system\logs\anonymization.log -Tail 50
```

### No Tickets Being Anonymized
**Check settings:**
1. Is auto-anonymization enabled?
2. Are tickets old enough (check days threshold)?

**Check tickets:**
```sql
-- Are there eligible tickets?
SELECT COUNT(*) FROM tickets
WHERE status IN ('closed', 'resolved')
  AND closed_at < DATE_SUB(NOW(), INTERVAL 10 DAY)
  AND is_anonymized = 0
  AND prevent_anonymization = 0;
```

### Permission Errors
**Grant permissions to role:**
```sql
-- For Admin role (role_id = 2)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions 
WHERE permission_name IN (
    'ticket.anonymize',
    'ticket.prevent_anonymization',
    'settings.manage_anonymization'
);
```

---

## 📞 Need More Help?

- **Full Setup Guide**: `ANONYMIZATION_SETUP.md` (detailed 800+ line guide)
- **Implementation Details**: `ANONYMIZATION_IMPLEMENTATION.md` (complete feature list)
- **Database Schema**: `database/add-anonymization-system.sql`

---

## ✅ Checklist

- [ ] Database migration imported
- [ ] Settings configured in UI
- [ ] Windows Task Scheduler created
- [ ] Manual test completed successfully
- [ ] Logs directory exists and writable
- [ ] Admin permissions assigned
- [ ] Staff trained on prevention flags
- [ ] Data retention policy documented

---

**System Status**: ✅ READY FOR USE

**Last Updated**: January 2025
