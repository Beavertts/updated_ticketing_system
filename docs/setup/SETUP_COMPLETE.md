# XAMPP Setup - htdocs Location

## ✅ Project Location
**New Path:** `C:\xampp\htdocs\ticketing-system`

## 🚀 Quick Setup (3 Steps)

### Step 1: Start XAMPP Services
1. Open **XAMPP Control Panel**
2. Click **Start** for:
   - Apache
   - MySQL

Wait for both to show "Running"

### Step 2: Create & Import Database

1. Open browser: `http://localhost/phpmyadmin`
2. Click **Databases** tab
3. Create new database:
   - Name: `ticketing_system`
   - Collation: `utf8mb4_unicode_ci`
   - Click **Create**

4. Select the `ticketing_system` database
5. Click **Import** tab
6. Choose file: `C:\xampp\htdocs\ticketing-system\database\schema.sql`
7. Click **Go**

### Step 3: Access the System

Open browser and go to:
```
http://localhost/ticketing-system/public
```

## 🔐 Default Login Credentials

| User Type | Email | Password |
|-----------|-------|----------|
| Admin | admin@helpdesk.local | admin123 |
| User | john@example.com | admin123 |

## 📁 Project Structure

```
C:\xampp\htdocs\ticketing-system\
├── public/
│   ├── index.php (Main entry point)
│   ├── css/
│   ├── js/
│   └── .htaccess
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── middleware/
├── config/
│   ├── Config.php
│   ├── Database.php
│   └── Constants.php
├── database/
│   └── schema.sql
└── README.md
```

## ⚠️ Troubleshooting

### 1. "Cannot connect to database"
- Check MySQL is running in XAMPP Control Panel
- Verify database name is `ticketing_system`
- Confirm you ran the schema import

### 2. "404 Not Found"
- Make sure you're visiting: `http://localhost/ticketing-system/public`
- Verify Apache is running
- Check `.htaccess` is in the `public/` folder

### 3. "Blank page"
- Check Apache error log: `C:\xampp\apache\logs\error.log`
- Verify PHP is enabled
- Clear browser cache (Ctrl+F5)

### 4. Login not working
- Verify database was imported correctly
- Check credentials: `admin@helpdesk.local` / `admin123`
- Clear browser cookies

## 🔗 Useful Links

- **phpMyAdmin:** `http://localhost/phpmyadmin`
- **XAMPP Dashboard:** `http://localhost`
- **Your App:** `http://localhost/ticketing-system/public`

## 📚 Next Steps

- [ ] Test login with default credentials
- [ ] Create a test ticket
- [ ] Test admin dashboard
- [ ] Register a new user account
- [ ] Review features in README.md

---

✅ **All set! Visit** `http://localhost/ticketing-system/public` **to get started!** 🚀
