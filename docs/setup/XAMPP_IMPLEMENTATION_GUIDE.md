# 🚀 XAMPP Setup - osTicket-like Features Implementation

## ✅ What's Been Copied to XAMPP

All the following files are now in `C:\xampp\htdocs\ticketing-system\`:

### New Model Files:
- ✅ `app/models/Department.php` - Department management
- ✅ `app/models/SLA.php` - SLA management

### Database Schema:
- ✅ `database/enhanced-schema.sql` - New schema with all features

### Updated Router:
- ✅ `public/index.php` - Fixed routing + new model includes

### Documentation:
- ✅ `OSTICKET_FEATURES.md` - Complete feature guide
- ✅ `IMPLEMENTATION_SUMMARY.md` - Implementation steps
- ✅ `QUICK_REFERENCE.md` - Quick lookup
- ✅ `README.md` - Project overview

---

## 🎯 3 Steps to Implement

### Step 1: Backup Current Database (Optional)

```powershell
# Open Command Prompt as Administrator
cd C:\xampp\mysql\bin
mysqldump -u root ticketing_system > "C:\xampp\htdocs\ticketing-system\database\backup.sql"
```

### Step 2: Import Enhanced Schema

1. **Open phpMyAdmin:**
   ```
   http://localhost/phpmyadmin
   ```

2. **Drop current database:**
   - Click on `ticketing_system` database
   - Click **Drop** button at bottom
   - Click **OK** to confirm

3. **Create new database:**
   - Click **Databases** tab
   - Database name: `ticketing_system`
   - Collation: `utf8mb4_unicode_ci`
   - Click **Create**

4. **Import enhanced schema:**
   - Select `ticketing_system` database (just created)
   - Click **Import** tab
   - Choose file: `C:\xampp\htdocs\ticketing-system\database\enhanced-schema.sql`
   - Click **Go**

   **You should see:**
   ```
   ✅ Import successful
   Database tables created: users, departments, slas, tickets, etc.
   ```

### Step 3: Verify Setup

1. **Restart Apache** (from XAMPP Control Panel):
   - Click **Stop** for Apache
   - Click **Start** for Apache
   - Wait for "Running" status

2. **Test the system:**
   ```
   http://localhost/ticketing-system/public
   ```

3. **Login with default credentials:**
   ```
   Email: admin@helpdesk.local
   Password: admin123
   ```

---

## ✨ What's New

### Departments (Ready to Use)
- Support
- Billing
- Technical
- Feature Request

### SLAs (Automatic)
- Low: 24hrs response, 72hrs resolution
- Medium: 12hrs response, 48hrs resolution
- High: 4hrs response, 24hrs resolution
- Urgent: 1hr response, 4hrs resolution

### Custom Fields (Available)
- Company Name
- Phone Number
- Issue Type
- Affected Systems

---

## 🧪 Test New Features

### 1. Create a Test Ticket
1. Login as user: `john@example.com` / `admin123`
2. Click **Create Ticket**
3. Fill in the form
4. Click **Create Ticket**

### 2. View Your Ticket
1. Click **View** button on the ticket
2. You should see the ticket details
3. Note the activity log at bottom

### 3. Check Departments
1. Login as admin: `admin@helpdesk.local` / `admin123`
2. Go to **Admin Dashboard**
3. You'll see the new departments in the system

### 4. View SLAs
1. Check your ticket - it now has an SLA assigned
2. SLA shown based on priority level
3. Automatic tracking enabled

---

## 📊 Database Changes Made

### New Tables Added:
- `departments` - Team organization
- `slas` - Service Level Agreements
- `custom_fields` - Custom field definitions
- `custom_field_values` - Custom field data
- `automation_rules` - Automation triggers
- `activity_logs` - Audit trail
- `ticket_notes` - Internal notes

### Enhanced Tables:
- `users` - Added `department_id`
- `tickets` - Added: `ticket_number`, `department_id`, `sla_id`, `sla_breached`, `views_count`, `closed_at`
- `replies` - Added `is_internal_note` flag

---

## 🔍 Default Data Loaded

### Users (3):
1. Admin: `admin@helpdesk.local` / `admin123`
2. Agent: `agent@helpdesk.local` / `admin123`
3. User: `john@example.com` / `admin123`

### Departments (4):
1. General Support
2. Billing
3. Technical
4. Feature Request

### SLAs (4):
1. Low Priority SLA
2. Medium Priority SLA
3. High Priority SLA
4. Urgent Priority SLA

### Automation Rules (2):
1. Auto-assign urgent tickets (currently disabled)
2. Set pending response (currently disabled)

---

## 🚨 Troubleshooting

### Issue: "Database connection error"

**Solution:**
1. Verify MySQL is running (XAMPP Control Panel)
2. Check database exists in phpMyAdmin
3. Verify tables were imported (check `users` table)
4. Restart Apache

### Issue: "Cannot import schema"

**Solution:**
1. Make sure database is empty first
2. Drop database and recreate it
3. Try importing again
4. Check MySQL error log

### Issue: "Login not working"

**Solution:**
1. Verify database imported correctly
2. Check users table has 3 records
3. Run `reset-all-users.php` if needed:
   ```
   http://localhost/ticketing-system/public/reset-all-users.php
   ```

### Issue: "500 Internal Server Error"

**Solution:**
1. Check Apache error log: `C:\xampp\apache\logs\error.log`
2. Verify all model files are present
3. Check index.php has new requires
4. Restart Apache

---

## 📋 Post-Implementation Checklist

- [ ] Database backup created (optional)
- [ ] Schema imported successfully
- [ ] Apache restarted
- [ ] Can login as admin
- [ ] Can create ticket
- [ ] Can view ticket (click View button)
- [ ] New departments visible in admin
- [ ] SLA assigned to tickets
- [ ] Activity logs showing changes
- [ ] Delete test files (reset-all-users.php, diagnose.php, etc.)

---

## 📂 XAMPP Folder Structure

```
C:\xampp\htdocs\ticketing-system\
├── public/
│   ├── index.php                    ✅ Updated with new models
│   ├── css/
│   ├── js/
│   ├── .htaccess
│   └── (other files)
├── app/
│   ├── models/
│   │   ├── User.php
│   │   ├── Ticket.php
│   │   ├── Reply.php
│   │   ├── Department.php           ✅ NEW
│   │   └── SLA.php                  ✅ NEW
│   ├── controllers/
│   ├── views/
│   └── middleware/
├── config/
│   ├── Config.php
│   ├── Constants.php
│   └── Database.php
├── database/
│   ├── schema.sql                   (Old - do not use)
│   ├── enhanced-schema.sql          ✅ NEW - USE THIS
│   └── backup.sql                   (Your backup if created)
├── README.md                        ✅ Updated
├── OSTICKET_FEATURES.md             ✅ NEW
├── IMPLEMENTATION_SUMMARY.md        ✅ NEW
├── QUICK_REFERENCE.md               ✅ NEW
├── XAMPP_SETUP.md
├── SETUP_COMPLETE.md
└── (other files)
```

---

## 🎯 Next Steps

### Immediate:
1. ✅ Follow the 3-step setup above
2. ✅ Test login and ticket creation
3. ✅ Explore new features

### Optional:
1. Read `OSTICKET_FEATURES.md` for detailed feature info
2. Customize departments to your needs
3. Adjust SLA times for your organization
4. Create automation rules

### Future:
1. Add email integration (Phase 2)
2. Implement knowledge base (Phase 2)
3. Add reporting features (Phase 3)

---

## ✅ You're All Set!

Everything is now in the XAMPP folder at:
```
C:\xampp\htdocs\ticketing-system\
```

**All changes are isolated to XAMPP - no OneDrive folder changes anymore!** ✨

---

## 🆘 Need Help?

1. **Check the docs:**
   - `OSTICKET_FEATURES.md` - Features explained
   - `QUICK_REFERENCE.md` - Quick lookup
   - `README.md` - Project overview

2. **Check logs:**
   - Apache: `C:\xampp\apache\logs\error.log`
   - MySQL: `C:\xampp\mysql\data\`

3. **Test commands:**
   - View in phpMyAdmin
   - Test in browser

---

**Ready to implement?** Start with Step 1! 🚀
