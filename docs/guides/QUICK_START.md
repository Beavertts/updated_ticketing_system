# XAMPP Setup Guide - New Location

## Project is now at: `C:\ticketing-system`

## Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Click **Start** for Apache and MySQL

## Step 2: Create Database

Go to `http://localhost/phpmyadmin` and:

1. Click **Databases** tab
2. Create new database:
   - Name: `ticketing_system`
   - Collation: `utf8mb4_unicode_ci`
   - Click **Create**

## Step 3: Import Database Schema

1. In phpMyAdmin, select the `ticketing_system` database
2. Click **Import** tab
3. Choose file: `C:\ticketing-system\database\schema.sql`
4. Click **Go**

## Step 4: Configure Virtual Host

Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf` and add:

```apache
<VirtualHost *:80>
    ServerName ticketing.local
    DocumentRoot "C:\ticketing-system\public"
    <Directory "C:\ticketing-system\public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## Step 5: Update Hosts File

Edit `C:\Windows\System32\drivers\etc\hosts` and add:

```
127.0.0.1 ticketing.local
```

## Step 6: Restart Apache

In XAMPP Control Panel:
- Click **Stop** for Apache
- Click **Start** for Apache

## Step 7: Access the System

Open browser and go to:
```
http://ticketing.local
```

## Default Credentials

```
Admin:    admin@helpdesk.local / admin123
User:     john@example.com / admin123
```

## Quick Troubleshooting

| Problem | Solution |
|---------|----------|
| 404 errors | Restart Apache after hosts file change |
| Can't connect to DB | Check MySQL is running |
| Blank page | Check `C:\xampp\apache\logs\error.log` |
| DNS not resolving | Flush DNS: `ipconfig /flushdns` |

---

✅ All set! Visit `http://ticketing.local` 🚀
