# XAMPP Setup Guide for Helpdesk Ticketing System

## Step 1: Verify XAMPP Installation
- XAMPP should be installed with Apache and MySQL
- Default XAMPP directory: `C:\xampp`

## Step 2: Start XAMPP Services
1. Open XAMPP Control Panel
2. Click **Start** for:
   - Apache
   - MySQL

Status should show "Running" for both

## Step 3: Create MySQL Database

### Method 1: Using phpMyAdmin (Easiest)
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **Databases** tab
3. Create new database:
   - Name: `ticketing_system`
   - Collation: `utf8mb4_unicode_ci`
   - Click **Create**

### Method 2: Using MySQL Command Line
1. Open Command Prompt or PowerShell
2. Navigate to XAMPP MySQL:
   ```
   cd C:\xampp\mysql\bin
   ```
3. Login to MySQL:
   ```
   mysql -u root -p
   ```
   (Press Enter when prompted for password - default is no password)

4. Create database:
   ```sql
   CREATE DATABASE ticketing_system;
   USE ticketing_system;
   ```

## Step 4: Import Database Schema

### Method 1: phpMyAdmin (Recommended)
1. Go to `http://localhost/phpmyadmin`
2. Select the `ticketing_system` database
3. Click **Import** tab
4. Choose file: `database/schema.sql` from your project
5. Click **Go**

### Method 2: MySQL Command Line
1. Open PowerShell and navigate to your project:
   ```powershell
   cd "C:\Users\UITS\OneDrive - Kwame Nkrumah Uni. of Sci. and Tech\Desktop\VSCODE STUFF\TICKETING SYSTEM HELPDESK"
   ```

2. Import the schema:
   ```powershell
   cd C:\xampp\mysql\bin
   mysql -u root ticketing_system < "C:\Users\UITS\OneDrive - Kwame Nkrumah Uni. of Sci. and Tech\Desktop\VSCODE STUFF\TICKETING SYSTEM HELPDESK\database\schema.sql"
   ```

## Step 5: Set Project Location

Your project is in a custom location (OneDrive), so we need to tell XAMPP where to find it.

### Option A: Create Alias (Recommended)
1. Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Add this at the end:
   ```apache
   <VirtualHost *:80>
       ServerName ticketing.local
       DocumentRoot "C:\Users\UITS\OneDrive - Kwame Nkrumah Uni. of Sci. and Tech\Desktop\VSCODE STUFF\TICKETING SYSTEM HELPDESK\public"
       <Directory "C:\Users\UITS\OneDrive - Kwame Nkrumah Uni. of Sci. and Tech\Desktop\VSCODE STUFF\TICKETING SYSTEM HELPDESK\public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. Edit `C:\Windows\System32\drivers\etc\hosts`
   Add this line at the end:
   ```
   127.0.0.1 ticketing.local
   ```

4. Restart Apache from XAMPP Control Panel

5. Access at: `http://ticketing.local`

### Option B: Copy to XAMPP htdocs
1. Copy your project folder to `C:\xampp\htdocs\ticketing-system`
2. Access at: `http://localhost/ticketing-system/public`

## Step 6: Update Configuration (if needed)

Edit `config/Config.php`:

```php
// If using Option B (htdocs):
define('APP_URL', 'http://localhost/ticketing-system/public/');

// If using Option A (vhost):
define('APP_URL', 'http://ticketing.local/');

// Database settings (default should work):
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // XAMPP default has no password
define('DB_NAME', 'ticketing_system');
```

## Step 7: Access the System

### Option A (Vhost):
```
http://ticketing.local
```

### Option B (htdocs):
```
http://localhost/ticketing-system/public
```

## Step 8: Default Login Credentials

**Admin Account:**
- Email: `admin@helpdesk.local`
- Password: `admin123`

**Test User Account:**
- Email: `john@example.com`
- Password: `admin123`

## Troubleshooting

### 1. "Connection refused" or "Cannot connect to database"
- ✅ Check MySQL is running in XAMPP Control Panel
- ✅ Verify database name: `ticketing_system`
- ✅ Check `config/Config.php` has correct credentials

### 2. "404 Not Found"
- ✅ Check you're accessing the `/public` folder
- ✅ Verify `.htaccess` is in the `public/` folder
- ✅ Ensure mod_rewrite is enabled in Apache

### 3. "No such file or directory"
- ✅ Check the project path doesn't have spaces (yours does - consider Option A vhost)
- ✅ Verify all paths in config are correct

### 4. Pages showing blank or raw PHP
- ✅ Check Apache is running
- ✅ Verify PHP is enabled
- ✅ Check error logs in `C:\xampp\apache\logs\error.log`

### 5. Database import failed
- ✅ Verify database `ticketing_system` exists
- ✅ Check you're using UTF8 collation
- ✅ Try importing again in phpMyAdmin

## Quick Commands

**Open phpMyAdmin:**
```
http://localhost/phpmyadmin
```

**Check Apache/MySQL Status:**
XAMPP Control Panel → View logs

**Restart Services:**
```powershell
# Stop Apache
C:\xampp\apache\bin\httpd -k stop

# Stop MySQL
C:\xampp\mysql\bin\mysqld --remove

# Or just use XAMPP Control Panel buttons
```

## Next Steps (Optional)

- [ ] Verify all user accounts are working
- [ ] Test creating a ticket
- [ ] Test admin panel features
- [ ] Review logs for errors: `C:\xampp\apache\logs\`
- [ ] Set up email notifications (optional)

---

**Need Help?**
- Check XAMPP logs: `C:\xampp\apache\logs\error.log`
- View MySQL logs: `C:\xampp\mysql\data\`
- Check browser console (F12) for JavaScript errors
