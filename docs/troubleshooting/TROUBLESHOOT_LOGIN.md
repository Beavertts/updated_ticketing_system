# 🔧 Admin Login Not Working - Complete Fix

## Step 1: Run Diagnostics

1. Visit: `http://localhost/ticketing-system/public/diagnose.php`

2. Check the results:
   - ✅ If database connection is green - good!
   - ✅ If users are listed - good!
   - ❌ If password verification fails - that's the problem!

## Step 2: Reset Admin Password

1. Visit: `http://localhost/ticketing-system/public/reset-password.php`

2. You should see:
   ```
   ✅ SUCCESS! Admin password has been reset to: admin123
   ```

3. If successful, try logging in again:
   - URL: `http://localhost/ticketing-system/public`
   - Email: `admin@helpdesk.local`
   - Password: `admin123`

## Step 3: Clean Up (IMPORTANT!)

After testing, **DELETE these files for security**:
- `C:\xampp\htdocs\ticketing-system\public\reset-password.php`
- `C:\xampp\htdocs\ticketing-system\public\diagnose.php`

## Still Having Issues?

### Issue: "Cannot connect to database"

**Check these:**
1. Is MySQL running? (Check XAMPP Control Panel)
2. Database exists? (Check phpMyAdmin - should see `ticketing_system`)
3. Tables created? (In phpMyAdmin, open `ticketing_system` and check `users` table)

**Quick fix:**
```
1. Stop Apache and MySQL in XAMPP
2. Delete database in phpMyAdmin
3. Create fresh database: ticketing_system
4. Import fresh schema: database/schema.sql
5. Restart Apache and MySQL
6. Run diagnose.php again
```

### Issue: "Users not found"

Your database might be empty. Re-import the schema:

1. Open `http://localhost/phpmyadmin`
2. Select `ticketing_system` database
3. Click **Import** tab
4. Choose: `C:\xampp\htdocs\ticketing-system\database\schema.sql`
5. Click **Go**

### Issue: "Password verification failed"

Your password hash is corrupted. Reset it:

1. Visit: `http://localhost/ticketing-system/public/reset-password.php`
2. Should show success message
3. Try logging in again

## 📋 Troubleshooting Checklist

- [ ] XAMPP Apache is running
- [ ] XAMPP MySQL is running
- [ ] Database `ticketing_system` exists
- [ ] Users table has 3 records
- [ ] Admin password hash starts with `$2y$10$`
- [ ] Password verification shows SUCCESS
- [ ] Can login with admin@helpdesk.local / admin123
- [ ] Deleted reset-password.php and diagnose.php

## 🚀 Once You're Logged In

1. Create a test ticket
2. Add a reply to the ticket
3. Test admin panel
4. Everything should work!

---

**Need more help?** Check your browser's error console (F12) for JavaScript errors or check Apache error log:
- `C:\xampp\apache\logs\error.log`
