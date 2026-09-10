# Ticket Anonymization System Setup Guide

## Overview

The Ticket Anonymization System automatically anonymizes personal user data (name, email, phone) from closed tickets after a configurable period to ensure GDPR/privacy compliance.

### Features

- ✅ **Automatic Anonymization**: Configurable daily cron job
- ✅ **Admin Control**: Full UI for managing settings
- ✅ **Reversible**: Original data stored encrypted (can be restored)
- ✅ **Permanent Deletion**: Optional irreversible data deletion
- ✅ **Manual Controls**: Anonymize, prevent, restore individual tickets
- ✅ **Audit Trail**: Complete logging of all anonymization actions
- ✅ **Permission-Based**: Uses RBAC for access control

---

## Installation

### Step 1: Database Migration

Run the SQL migration to create required tables and columns:

```bash
# Using MySQL command line
cd C:\xampp\htdocs\ticketing-system
C:\xampp\mysql\bin\mysql.exe -u root ticketing_system < database\add-anonymization-system.sql

# Or using phpMyAdmin
# 1. Open http://localhost/phpmyadmin
# 2. Select 'ticketing_system' database
# 3. Click 'Import' tab
# 4. Choose file: database/add-anonymization-system.sql
# 5. Click 'Go'
```

#### Verify Installation

Run these queries to confirm setup:

```sql
-- Check if columns were added to tickets table
SHOW COLUMNS FROM tickets LIKE '%anonymiz%';

-- Check if settings table exists
SELECT * FROM anonymization_settings;

-- Check if permissions were created
SELECT * FROM permissions WHERE permission_name LIKE '%anonymize%';

-- Count eligible tickets
SELECT COUNT(*) as eligible_count
FROM tickets
WHERE status IN ('closed', 'resolved')
  AND closed_at < DATE_SUB(NOW(), INTERVAL 10 DAY)
  AND is_anonymized = 0
  AND prevent_anonymization = 0;
```

### Step 2: Add Encryption Key (OPTIONAL)

For better security, add a custom encryption key to your configuration:

Edit `c:\xampp\htdocs\ticketing-system\config\Constants.php`:

```php
<?php
// Add this line
define('ENCRYPTION_KEY', 'YOUR_RANDOM_32_CHARACTER_KEY_HERE');
// Generate a key: openssl rand -base64 32
```

If not set, the system will use a default key (less secure).

---

## Configuration

### Step 3: Configure Settings in Admin UI

1. **Login as Super Admin or Admin**
2. **Navigate to**: http://localhost/ticketing-system/public/index.php?page=anonymization-settings
3. **Configure the following**:

#### Automatic Anonymization Settings

- **Enable auto-anonymization**: Toggle ON to enable automated processing
- **Days after closure**: Set how many days after ticket closure to anonymize (default: 10)
  - Example: If set to 10, tickets closed more than 10 days ago will be anonymized

#### Anonymized User Information

- **Anonymized user name**: Display name for anonymized users (default: "Anonymous User")
- **Anonymized email prefix**: Email format for anonymized users (default: "anonymized@system.local")
  - Note: User ID will be appended automatically for uniqueness (e.g., anonymized@system.local.123)

#### Data Retention & Deletion

- **Allow permanent deletion**: Toggle ON to enable irreversible data deletion
  - ⚠️ **Warning**: When original data is permanently deleted, it cannot be restored
  - Keep OFF unless you have a specific data retention policy requiring complete deletion

4. **Click "Save Settings"**

---

## Automation Setup

### Step 4: Configure Windows Task Scheduler

#### Create the Scheduled Task

1. **Open Task Scheduler**
   - Press `Win + R`, type `taskschd.msc`, press Enter

2. **Create Basic Task**
   - Click **"Create Basic Task"** in the right panel
   - **Name**: `Ticket Anonymization`
   - **Description**: `Automatically anonymize closed tickets for privacy compliance`
   - Click **Next**

3. **Set Trigger**
   - **When**: Daily
   - Click **Next**
   - **Start date**: Today's date
   - **Start time**: `02:00:00` (2:00 AM)
   - **Recur every**: 1 days
   - Click **Next**

4. **Set Action**
   - **Action**: Start a program
   - Click **Next**
   - **Program/script**: `C:\xampp\php\php.exe`
   - **Add arguments**: `C:\xampp\htdocs\ticketing-system\app\cron\anonymize-tickets.php`
   - Click **Next**

5. **Finish**
   - Check **"Open the Properties dialog"**
   - Click **Finish**

#### Configure Advanced Settings

In the Properties dialog that opens:

1. **General Tab**
   - Check **"Run whether user is logged on or not"**
   - Check **"Run with highest privileges"**

2. **Conditions Tab**
   - Uncheck **"Start the task only if the computer is on AC power"** (optional)

3. **Settings Tab**
   - Check **"Allow task to be run on demand"**
   - Check **"Run task as soon as possible after a scheduled start is missed"**
   - **If the task is already running**: "Do not start a new instance"

4. **Click OK**
   - Enter Windows password if prompted

---

## Testing

### Step 5: Test the Anonymization System

#### Test Manual Anonymization

1. **Create a test ticket** or use an existing closed ticket
2. **View the ticket** in admin panel
3. **Click "Anonymize Now"** button
4. **Verify**:
   - User name changed to "Anonymous User"
   - Email changed to "anonymized@system.local.XXX"
   - Phone number cleared
   - "🔒 Anonymized" badge appears
   - Anonymization log entry created

#### Test Restore Functionality

1. **On an anonymized ticket**, click **"Restore Original Data"**
2. **Verify**:
   - Original name, email, phone restored
   - Anonymized status cleared
   - Restore action logged

#### Test Prevention Flag

1. **On any ticket**, click **"Prevent Anonymization"**
2. **Verify**:
   - "🛡️ Protected" badge appears
   - Ticket not processed by automated cron job
   - Can be removed by clicking "Allow Anonymization"

#### Test Permanent Deletion

1. **Ensure "Allow permanent deletion" is enabled** in settings
2. **On an anonymized ticket**, click **"Permanently Delete Original Data"**
3. **Verify**:
   - "Restore" button becomes disabled
   - Warning message appears: "Original data permanently deleted"
   - Cannot be undone

#### Test Automated Cron Job

1. **Run manually for testing**:
   ```powershell
   C:\xampp\php\php.exe C:\xampp\htdocs\ticketing-system\app\cron\anonymize-tickets.php
   ```

2. **Check output** - should see:
   ```
   [2025-06-15 14:30:00] Starting automated ticket anonymization
   [2025-06-15 14:30:00] Found X ticket(s) eligible for anonymization
   [2025-06-15 14:30:00] ✓ Successfully anonymized ticket #XXXX
   [2025-06-15 14:30:00] Anonymization complete
   ```

3. **Check logs**:
   - View `logs/anonymization.log` for detailed execution history

4. **Check database**:
   ```sql
   -- View anonymization log
   SELECT * FROM anonymization_log ORDER BY performed_at DESC LIMIT 10;
   
   -- Check last cron run
   SELECT setting_value FROM anonymization_settings WHERE setting_key = 'last_cron_run';
   ```

---

## Usage Guide

### For Administrators

#### View Statistics

Navigate to **Anonymization Settings** to see:
- Total closed tickets
- Anonymized tickets count
- Tickets eligible for anonymization
- Protected tickets count
- Last automated run timestamp

#### Manual Anonymization

**When to use:**
- Need immediate anonymization (can't wait for cron job)
- One-time compliance requests
- Testing purposes

**How to:**
1. Open ticket details
2. Click **"Anonymize Now"**
3. Confirm action
4. Ticket is immediately anonymized

#### Prevent Anonymization

**When to use:**
- Legal hold requirements
- Ongoing investigations
- VIP customer tickets
- Tickets needed for audit purposes

**How to:**
1. Open ticket details
2. Click **"Prevent Anonymization"**
3. Ticket is flagged and will be skipped by automated processing
4. To remove protection, click **"Allow Anonymization"**

#### Restore Anonymized Data

**When to use:**
- Anonymized ticket needs to be reopened
- Need to contact user again
- Compliance review requires original data

**How to:**
1. Open anonymized ticket
2. Click **"Restore Original Data"**
3. Confirm action
4. Original name, email, phone restored

**⚠️ Cannot restore if original data was permanently deleted**

#### Permanent Deletion

**When to use:**
- "Right to be forgotten" GDPR requests
- Data retention policy requires complete removal
- Want to ensure data cannot be recovered

**How to:**
1. Ensure ticket is already anonymized
2. Click **"Permanently Delete Original Data"**
3. **Read warning carefully** - this is irreversible
4. Confirm action
5. Original data is deleted from database

---

## Monitoring

### Check Logs

View anonymization activity:

```powershell
# View latest log entries
Get-Content C:\xampp\htdocs\ticketing-system\logs\anonymization.log -Tail 50

# Search for errors
Select-String -Path C:\xampp\htdocs\ticketing-system\logs\anonymization.log -Pattern "ERROR|Failed"
```

### Database Queries

```sql
-- Recent anonymization actions
SELECT 
    al.*,
    t.ticket_number,
    CONCAT(u.firstname, ' ', u.lastname) as performed_by_name
FROM anonymization_log al
LEFT JOIN tickets t ON al.ticket_id = t.id
LEFT JOIN users u ON al.performed_by = u.id
ORDER BY al.performed_at DESC
LIMIT 20;

-- Anonymization statistics by month
SELECT 
    DATE_FORMAT(anonymized_at, '%Y-%m') as month,
    COUNT(*) as anonymized_count
FROM tickets
WHERE is_anonymized = 1
GROUP BY month
ORDER BY month DESC;

-- Tickets protected from anonymization
SELECT 
    t.ticket_number,
    t.subject,
    u.firstname,
    u.lastname,
    t.closed_at
FROM tickets t
LEFT JOIN users u ON t.user_id = u.id
WHERE t.prevent_anonymization = 1;
```

---

## Troubleshooting

### Cron Job Not Running

**Problem**: Scheduled task not executing

**Solutions**:
1. Check Task Scheduler → Task History
2. Verify PHP path is correct: `C:\xampp\php\php.exe`
3. Verify script path is correct
4. Run manually to test:
   ```powershell
   C:\xampp\php\php.exe C:\xampp\htdocs\ticketing-system\app\cron\anonymize-tickets.php
   ```
5. Check Windows Event Viewer for errors
6. Ensure XAMPP is running

### No Tickets Being Anonymized

**Problem**: Cron runs but doesn't anonymize any tickets

**Possible Causes**:
1. **Auto-anonymization disabled** - Check settings, toggle ON
2. **No eligible tickets** - Check if tickets are old enough based on day threshold
3. **Tickets have prevention flag** - Check `prevent_anonymization` column
4. **Tickets not closed** - Only closed/resolved tickets are processed

**Check eligibility**:
```sql
SELECT 
    t.ticket_number,
    t.status,
    t.closed_at,
    DATEDIFF(NOW(), t.closed_at) as days_since_closed,
    t.is_anonymized,
    t.prevent_anonymization
FROM tickets t
WHERE t.status IN ('closed', 'resolved')
  AND t.closed_at IS NOT NULL
ORDER BY t.closed_at DESC;
```

### Cannot Restore Tickets

**Problem**: "Restore" button disabled or fails

**Causes**:
1. **Original data permanently deleted** - Cannot be restored (by design)
2. **Encryption key changed** - If ENCRYPTION_KEY was changed, old data cannot be decrypted
3. **Database corruption** - Check `original_user_data` column is not NULL

**Check restoration data**:
```sql
SELECT 
    id,
    ticket_number,
    is_anonymized,
    anonymized_at,
    original_user_data IS NOT NULL as has_backup_data
FROM tickets
WHERE is_anonymized = 1;
```

### Permission Denied Errors

**Problem**: User cannot access anonymization features

**Solution**:
1. Check user has required permissions:
   - `ticket.anonymize` - Anonymize and restore tickets
   - `ticket.prevent_anonymization` - Set prevention flags
   - `settings.manage_anonymization` - Access settings page

2. Assign permissions to role:
   ```sql
   -- For Admin role (ID 2)
   INSERT INTO role_permissions (role_id, permission_id)
   SELECT 2, id FROM permissions 
   WHERE permission_name IN ('ticket.anonymize', 'ticket.prevent_anonymization', 'settings.manage_anonymization')
   ON DUPLICATE KEY UPDATE role_id=role_id;
   ```

---

## Security Considerations

### Data Encryption

- Original user data is stored encrypted using AES-256-CBC
- Encryption key stored in `Constants.php` or uses default
- **Recommendation**: Set a strong custom ENCRYPTION_KEY
- If key is lost/changed, encrypted data cannot be decrypted

### Access Control

- All anonymization features protected by RBAC permissions
- Only authorized admins can anonymize/restore tickets
- All actions logged with user ID and timestamp
- Automated anonymization logs `performed_by = NULL`

### Audit Trail

- Every anonymization action logged in `anonymization_log` table
- Logs include: ticket ID, action, user, timestamp, original data snapshot
- Cannot be deleted through UI (database access required)
- Recommended: Export logs monthly for compliance records

### GDPR Compliance

This system helps with:
- ✅ **Right to be forgotten** - Permanent deletion option
- ✅ **Data minimization** - Automatic removal of unnecessary personal data
- ✅ **Storage limitation** - Configurable retention period
- ✅ **Accountability** - Complete audit trail

**Note**: This is a tool to help with compliance. Consult legal counsel for complete GDPR compliance strategy.

---

## Best Practices

1. **Start with a longer retention period** (e.g., 30-90 days) and adjust based on needs
2. **Enable prevention flags** for tickets that may need reopening
3. **Keep permanent deletion disabled** unless required by policy
4. **Review anonymization logs monthly** for anomalies
5. **Test restore functionality** periodically to ensure encryption is working
6. **Back up database before** enabling automatic anonymization
7. **Document your data retention policy** for compliance audits
8. **Train staff** on when to use prevention flags

---

## Maintenance

### Regular Tasks

- **Weekly**: Review anonymization statistics
- **Monthly**: Export anonymization logs for records
- **Quarterly**: Review and update retention policy settings
- **Yearly**: Audit prevention flags (remove if no longer needed)

### Backup Strategy

```sql
-- Backup anonymization logs before cleanup
CREATE TABLE anonymization_log_archive_2024 AS
SELECT * FROM anonymization_log
WHERE performed_at < '2024-01-01';

-- Backup prevented tickets list
SELECT 
    t.ticket_number,
    t.subject,
    t.prevent_anonymization,
    'Reason: Investigation ongoing' as notes
FROM tickets t
WHERE prevent_anonymization = 1
INTO OUTFILE 'C:/xampp/htdocs/ticketing-system/backups/prevented_tickets_2024.csv'
FIELDS TERMINATED BY ',' 
ENCLOSED BY '"'
LINES TERMINATED BY '\n';
```

---

## Support

### For Issues

1. **Check logs**: `logs/anonymization.log`
2. **Check this guide**: Troubleshooting section
3. **Review database** for data integrity
4. **Test manually** before assuming cron job issue

### Contact

- System Administrator
- Database Team
- Privacy/Legal Team (for compliance questions)

---

## Appendix

### Database Schema Reference

#### Tickets Table (New Columns)
```sql
is_anonymized BOOLEAN DEFAULT FALSE
anonymized_at TIMESTAMP NULL
anonymized_by INT NULL
prevent_anonymization BOOLEAN DEFAULT FALSE
original_user_data TEXT NULL  -- Encrypted JSON
```

#### Anonymization Settings Table
```sql
CREATE TABLE anonymization_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE,
    setting_value TEXT,
    updated_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### Anonymization Log Table
```sql
CREATE TABLE anonymization_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ticket_id INT NOT NULL,
    action ENUM('anonymized', 'restored', 'permanently_deleted', 'prevented', 'un_prevented'),
    performed_by INT NULL,  -- NULL for automated
    performed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    original_data TEXT NULL,
    notes TEXT NULL
);
```

### Permissions Reference

| Permission | Description | Default Roles |
|------------|-------------|---------------|
| `ticket.anonymize` | Anonymize and restore tickets | Super Admin, Admin |
| `ticket.prevent_anonymization` | Set/unset prevention flags | Super Admin, Admin |
| `settings.manage_anonymization` | Access settings page | Super Admin, Admin |

---

**Version**: 1.0  
**Last Updated**: January 2025  
**System**: Ticketing System v2.0
