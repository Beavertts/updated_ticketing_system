# 🔧 Setup & Installation Guide

## System Setup & Installation Documentation

| File | Purpose |
|------|---------|
| **XAMPP_SETUP.md** | XAMPP installation guide |
| **XAMPP_IMPLEMENTATION_GUIDE.md** | Full implementation guide |
| **SETUP_COMPLETE.md** | Setup completion checklist |

---

## Setup Overview

### What You'll Install
- ✅ XAMPP (Apache, MySQL, PHP)
- ✅ Ticketing system
- ✅ Database
- ✅ Configuration files

### What You'll Configure
- ✅ Database connection
- ✅ Application settings
- ✅ File permissions
- ✅ Session directory

---

## File Contents

### XAMPP_SETUP.md
**XAMPP installation**
- Download XAMPP
- Install on Windows/Mac/Linux
- Configure Apache
- Configure MySQL
- Start services
- Verify installation

### XAMPP_IMPLEMENTATION_GUIDE.md
**Full implementation**
- System requirements
- Installation steps
- Database setup
- Application setup
- Configuration
- Verification
- Troubleshooting

### SETUP_COMPLETE.md
**Completion checklist**
- All setup steps
- Verification checklist
- What's working
- Status confirmation

---

## Step-by-Step Setup

### Phase 1: XAMPP Installation
1. Download XAMPP
2. Run installer
3. Select components
4. Choose installation location
5. Complete installation
6. Start Apache & MySQL

### Phase 2: Database Setup
1. Create database
2. Import schema
3. Verify tables
4. Check connections

### Phase 3: Application Setup
1. Clone/download app
2. Copy to htdocs
3. Configure connection
4. Set permissions
5. Run migrations

### Phase 4: Verification
1. Test database connection
2. Test application access
3. Create test user
4. Test login
5. Test features

---

## Requirements

### System Requirements
- Windows 7+, Mac OS X 10.8+, or Linux
- 500MB disk space minimum
- 2GB RAM recommended
- PHP 7.0+
- MySQL 5.5+

### Browser Requirements
- Modern browser (Chrome, Firefox, Safari, Edge)
- JavaScript enabled
- Cookies enabled

---

## Installation Time

- XAMPP installation: 10-15 minutes
- Database setup: 5 minutes
- Application setup: 5 minutes
- Verification: 5 minutes
- **Total:** ~30 minutes

---

## Verification Checklist

- [ ] XAMPP installed and running
- [ ] Apache started successfully
- [ ] MySQL started successfully
- [ ] Database created
- [ ] Tables imported
- [ ] Application accessible via browser
- [ ] Login works
- [ ] Can create tickets
- [ ] Sessions working
- [ ] All features functional

---

## Common Setup Issues

### Issue: Apache won't start
**Solution:**
- Check port 80 availability
- Check Windows firewall
- See `XAMPP_SETUP.md`

### Issue: MySQL won't start
**Solution:**
- Check port 3306 availability
- Check existing MySQL instance
- See `XAMPP_SETUP.md`

### Issue: Database connection fails
**Solution:**
- Verify database credentials
- Check database created
- See `XAMPP_IMPLEMENTATION_GUIDE.md`

### Issue: Application not accessible
**Solution:**
- Check file location
- Check file permissions
- Check Apache configuration
- See `XAMPP_IMPLEMENTATION_GUIDE.md`

---

## Configuration Files

### Key Files to Edit
- `config/Database.php` - Database connection
- `config/Config.php` - Application settings
- `config/Constants.php` - System constants

### Database Configuration
```php
// config/Database.php
'host' => 'localhost',
'db' => 'ticketing_system',
'user' => 'root',
'password' => ''
```

---

## After Setup

Once setup is complete:
1. ✅ XAMPP running with Apache & MySQL
2. ✅ Database created with all tables
3. ✅ Application accessible
4. ✅ User accounts created
5. ✅ All features working

**Ready to use!**

---

## Related Documentation

- **Quick Start:** `../guides/QUICK_START.md`
- **Implementation:** `../guides/IMPLEMENTATION_SUMMARY.md`
- **Troubleshooting:** `../troubleshooting/`

---

**Status:** ✅ READY TO SETUP  
**Last Updated:** October 29, 2025

