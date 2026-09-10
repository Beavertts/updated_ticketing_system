# Password Reset Feature - Quick Start

## 🚀 Getting Started

### Step 1: Run Database Migration (First Time Only)
```
Visit: http://localhost/ticketing-system/public/migrate.php
```

You should see:
```
✓ Migration 1 completed: ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token...
✓ Migration 2 completed: ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token_expires...
✓ Migration 3 completed: CREATE INDEX IF NOT EXISTS idx_reset_token...
✓ All database migrations completed successfully!
```

### Step 2: Access Admin Users Page
```
1. Login as ADMIN
2. Navigate to: Admin → Users
3. Scroll down to see agents list
4. Look for "Reset Password" button
```

---

## 📋 Feature Testing

### Test Method 1: Manual Password Reset

**What it does:** Admin directly sets a new password

**Steps:**
1. Click "Reset Password" on any agent row
2. Modal opens → Select "Manual Password" tab
3. Enter new password: `Test123456`
4. Confirm password: `Test123456`
5. Click "Set Password"
6. See green success message
7. Agent can now login with `Test123456`

**Test Status:** ✅ Ready to test

---

### Test Method 2: Email Reset Link

**What it does:** Sends agent a secure reset link via email

**Steps:**
1. Click "Reset Password" on any agent row
2. Modal opens → Select "Send Reset Link via Email" tab
3. Click "Send Reset Link"
4. See green success message
5. Check agent's email for reset link
6. Click link in email
7. Enter new password and confirm
8. Click "Reset Password"
9. See success message
10. Agent can login with new password

**Test Status:** ✅ Ready to test (requires email configuration)

---

## 🔧 Email Configuration

### If emails aren't sending:

**Option 1: XAMPP Mail Setup**
```
1. Start XAMPP Control Panel
2. Enable Mail component (if available)
3. Restart Apache
4. Try sending reset link again
```

**Option 2: Use Mailhog (Local Email Testing)**
```
1. Download Mailhog from: https://github.com/mailhog/mailhog
2. Run: mailhog.exe
3. Open: http://localhost:1025 (for SMTP)
4. Visit: http://localhost:8025 (to view emails)
5. Update php.ini: SMTP=127.0.0.1, smtp_port=1025
6. Try sending reset link - email will appear in Mailhog
```

---

## 📊 Database Schema

### Users Table - New Columns
```sql
reset_token VARCHAR(64) DEFAULT NULL
-- Stores the secure reset token

reset_token_expires TIMESTAMP NULL
-- When token expires (24 hours from generation)
```

### Check if migration was applied:
```sql
SHOW COLUMNS FROM users LIKE 'reset_token%';
```

Should show:
```
reset_token         VARCHAR(64)
reset_token_expires TIMESTAMP
```

---

## 🔗 Important URLs

| URL | Purpose |
|-----|---------|
| `http://localhost/ticketing-system/public/login` | Agent login |
| `http://localhost/ticketing-system/public/admin/users` | Admin user management |
| `http://localhost/ticketing-system/public/migrate.php` | Run database migration |
| `http://localhost/ticketing-system/public/reset-password?token=XXX&id=Y` | Password reset page (from email link) |

---

## ✅ Validation Checklist

### Before Going Live:
- [ ] Database migration completed
- [ ] Manual password reset tested
- [ ] Email reset link tested (or marked for future)
- [ ] Password validation works (min 6 chars)
- [ ] Token expiration verified (24 hours)
- [ ] Error messages clear and helpful
- [ ] Email configuration working

### Edge Cases Tested:
- [ ] Invalid token shows error
- [ ] Expired token shows error
- [ ] Mismatched passwords show error
- [ ] Too short password shows error
- [ ] Token can't be reused
- [ ] Password update affects login

---

## 🔐 Security Summary

| Feature | Implementation |
|---------|-----------------|
| **Token Generation** | 64-byte cryptographic random |
| **Token Storage** | Hashed in database, indexed for performance |
| **Token Lifetime** | 24 hours from generation |
| **Password Hashing** | bcrypt (PASSWORD_DEFAULT) |
| **Minimum Password Length** | 6 characters (configurable) |
| **Confirmation Required** | Yes, to prevent typos |
| **One-time Use** | Yes, token cleared after reset |

---

## 📝 Key Files

| File | What It Does |
|------|--------------|
| `app/views/reset-password.php` | Shows password form to agents |
| `app/views/admin/users.php` | Admin modal to trigger reset |
| `app/controllers/AdminController.php` | Backend logic for both methods |
| `app/models/User.php` | Database operations for users |
| `public/migrate.php` | Database migration runner |

---

## 🆘 Troubleshooting

### "Reset Password button not showing"
- ✓ Login as ADMIN (not agent)
- ✓ Go to Admin → Users
- ✓ Ensure you're viewing the users page
- ✓ Refresh page (F5)

### "Modal not opening when clicking Reset Password"
- ✓ Check browser console (F12) for JavaScript errors
- ✓ Ensure JavaScript is enabled
- ✓ Try different browser

### "Email not received"
- ✓ Check database: `SELECT email, reset_token FROM users WHERE id=X`
- ✓ Verify token is set (not NULL)
- ✓ Check PHP mail() configuration
- ✓ Try Mailhog for testing
- ✓ Check spam folder

### "Can't login with new password"
- ✓ Verify password was updated: `SELECT password FROM users WHERE id=X`
- ✓ Check password is correct
- ✓ Clear browser cache
- ✓ Try incognito/private mode

---

## 📞 Support

For issues or questions:
1. Check PASSWORD_RESET_GUIDE.md for detailed documentation
2. Review database schema with: `DESC users;`
3. Check recent error logs in browser console (F12)
4. Verify all files are in correct locations

