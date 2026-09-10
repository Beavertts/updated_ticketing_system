# Password Reset Testing Guide

## Pre-Testing Checklist

- [ ] Database migration has been run (visit `/migrate.php`)
- [ ] You're logged in as ADMIN
- [ ] At least 2 agent users exist in system
- [ ] PHP mail() is configured or using Mailhog

---

## Test Scenario 1: Manual Password Reset

### Prerequisites
- ADMIN user logged in
- Agent user exists (e.g., "John Agent" with ID=5)
- Agent's current password known for verification

### Test Steps

**Step 1: Navigate to Users**
```
1. Click: Admin → Users
2. Verify: Table shows all agents and admins
3. Look for: Agent named "John Agent"
```

**Step 2: Open Reset Modal**
```
1. Find "John Agent" row
2. Click: "Reset Password" button
3. Verify: Modal appears with title "Reset Password"
4. Verify: Two tabs visible ("Manual Password", "Send Reset Link via Email")
```

**Step 3: Select Manual Password Method**
```
1. Click tab: "Manual Password"
2. Verify: Form shows "Password" and "Confirm Password" fields
3. Verify: "Set Password" button visible
```

**Step 4: Enter Password**
```
1. In "Password" field, enter: Test@123456
2. In "Confirm Password" field, enter: Test@123456
3. Verify: Both fields filled
4. Click: "Set Password" button
```

**Step 5: Verify Success**
```
1. Verify: Green success message appears
2. Verify: Modal closes automatically
3. Message contains: "Password reset successfully"
```

**Step 6: Test New Password**
```
1. Logout from admin (or use different browser)
2. Navigate to: /login
3. Enter email: john.agent@example.com
4. Enter password: Test@123456
5. Click: Login
6. Verify: Successfully logged in
7. Verify: Redirected to agent dashboard
```

**Expected Result:** ✅ PASS - New password works immediately

**If Failed:**
- Check admin panel for error messages
- Verify User model update() method executed
- Check database: `SELECT password FROM users WHERE id=5`

---

## Test Scenario 2: Email Reset Link (Mock Setup)

### Prerequisites
- ADMIN user logged in
- Agent user exists (e.g., "Jane Agent" with ID=6)
- Mailhog or Mail Debugger installed (for testing)

### Email Testing Setup

#### Option A: Using Mailhog (Recommended)

**Installation:**
```bash
1. Download: https://github.com/mailhog/mailhog/releases
2. Extract: mailhog.exe to folder
3. Run: mailhog.exe
4. Wait: "SMTPd listening on 127.0.0.1:1025"
```

**PHP Configuration:**
```
Edit: C:\xampp\php\php.ini

Find these lines:
SMTP = localhost
smtp_port = 25

Change to:
SMTP = 127.0.0.1
smtp_port = 1025
```

**Access Email Interface:**
```
1. Keep mailhog.exe running
2. Open browser: http://localhost:8025
3. This shows all emails sent
```

#### Option B: Using MailCatcher (Alternative)

```bash
1. Install Ruby
2. Run: gem install mailcatcher
3. Run: mailcatcher
4. Configure PHP to SMTP=127.0.0.1:1025
5. View emails at: http://localhost:1080
```

### Test Steps

**Step 1: Send Reset Link**
```
1. Navigate to: Admin → Users
2. Find: "Jane Agent"
3. Click: "Reset Password"
4. Click tab: "Send Reset Link via Email"
5. Click: "Send Reset Link" button
6. Verify: Green success message
```

**Step 2: Check Email Received**
```
1. Open: http://localhost:8025 (Mailhog)
2. Verify: New email appears in inbox
3. Verify: From: admin@yourdomain.com
4. Verify: To: jane.agent@example.com
5. Verify: Subject: contains "Password Reset"
```

**Step 3: Extract Reset Link**
```
1. Click email in Mailhog
2. Find link format: http://localhost/ticketing-system/public/reset-password?token=XXXXX&id=6
3. Copy the full link
4. Note the token and id
```

**Step 4: Visit Reset Link**
```
1. Paste link in new tab
2. Verify: Password reset page loads
3. Verify: "Reset Your Password" heading visible
4. Verify: Password and Confirm fields visible
5. NO error messages should appear
```

**Step 5: Enter New Password**
```
1. Password field: EmailReset123
2. Confirm Password: EmailReset123
3. Verify: "This link expires in 24 hours" message shown
4. Click: "Reset Password" button
```

**Step 6: Verify Success**
```
1. Verify: Green "Password reset successfully" message
2. Verify: "Back to Login" link appears
3. No password form visible
```

**Step 7: Login with New Password**
```
1. Click: "Back to Login"
2. Email: jane.agent@example.com
3. Password: EmailReset123
4. Click: Login
5. Verify: Successfully logged in as agent
```

**Expected Result:** ✅ PASS - Email reset works end-to-end

**If Failed:**
- Email not appearing: Check Mailhog running, verify SMTP config
- Password page shows error: Check token format, verify user ID
- Login fails: Verify password was updated in database

---

## Test Scenario 3: Error Handling

### Test Case 3.1: Invalid Token

**Setup:**
```
1. Visit reset page with fake token:
   http://localhost/ticketing-system/public/reset-password?token=invalidddddd&id=5
```

**Expected:**
```
✓ Error message: "Invalid reset token. The link may have expired..."
✓ Password form NOT shown
✓ No password fields visible
```

### Test Case 3.2: Expired Token

**Setup:**
```
1. In phpMyAdmin, find users table
2. Find agent Jane (id=6)
3. Manually set reset_token_expires to past time:
   UPDATE users SET reset_token_expires = '2024-01-01 10:00:00' WHERE id=6;
4. Reset link should still exist
5. Visit the reset link again
```

**Expected:**
```
✓ Error message: "This password reset link has expired..."
✓ Suggestion to request new link
✓ Password form NOT shown
```

### Test Case 3.3: Mismatched Passwords

**Setup:**
```
1. Get valid reset link via email
2. Visit link - password form appears
3. Password: Test123
4. Confirm: Different456
5. Click: "Reset Password"
```

**Expected:**
```
✓ Error message: "Passwords do not match"
✓ Form stays visible for re-entry
✓ No password change in database
```

### Test Case 3.4: Password Too Short

**Setup:**
```
1. Get valid reset link
2. Visit link - password form appears
3. Password: abc (less than 6 chars)
4. Confirm: abc
5. Click: "Reset Password"
```

**Expected:**
```
✓ Error message: "Password must be at least 6 characters"
✓ Form stays visible
✓ No password change
```

### Test Case 3.5: Missing Required Fields

**Setup:**
```
1. Get valid reset link
2. Visit link - password form appears
3. Leave password field blank
4. Confirm: something
5. Click: "Reset Password"
```

**Expected:**
```
✓ Frontend validation: Browser alerts "required"
OR
✓ Backend error: "Please enter both password fields"
✓ Form stays visible
```

### Test Case 3.6: Token Reuse Prevention

**Setup:**
```
1. Get valid reset link via email
2. Visit link, enter password, submit - SUCCESS
3. Database: reset_token = NULL (cleared)
4. Try same link again in another tab
```

**Expected:**
```
✓ Error message: "Invalid reset token. The link may have been..."
✓ Can't use same link twice
✓ Admin must send new link
```

---

## Database Verification Tests

### Test: Check Migration Applied

**SQL Query:**
```sql
DESC users;
```

**Expected Results:**
```
Column Name            | Type              | Null | Key
reset_token           | varchar(64)       | YES  | MUL
reset_token_expires   | timestamp         | YES  |
```

**Verification:**
```sql
SHOW INDEX FROM users WHERE Column_name = 'reset_token';
```

**Expected:**
```
Table: users
Key_name: idx_reset_token
Column_name: reset_token
Seq_in_index: 1
```

### Test: Verify Token Storage

**After sending reset link:**
```sql
SELECT id, email, reset_token, reset_token_expires FROM users WHERE id=6;
```

**Expected Results:**
```
id | email               | reset_token                          | reset_token_expires
6  | jane.agent@...      | a7f3b2c9d8e1f4a6b5c3d2e1f0a9b8c7... | 2024-01-15 14:30:00
```

**Verification:**
- reset_token: 64 characters, hex format
- reset_token_expires: Future timestamp (24+ hours)
- Token not NULL

### Test: Verify Token Cleared After Reset

**After agent resets password:**
```sql
SELECT id, email, reset_token, reset_token_expires FROM users WHERE id=6;
```

**Expected Results:**
```
id | email               | reset_token | reset_token_expires
6  | jane.agent@...      | NULL        | NULL
```

**Verification:**
- Both fields NULL
- Token completely removed
- Can't reuse

### Test: Verify Password Updated

**After password reset:**
```sql
SELECT id, email, password FROM users WHERE id=6 LIMIT 1;
```

**Expected Results:**
```
password field contains: $2y$10$... (bcrypt hash)
```

**Verification:**
- Not plaintext
- Starts with $2y$10$ (bcrypt indicator)
- Different from before

---

## Performance Tests

### Test: Token Lookup Performance

**With 10,000+ users:**
```sql
SELECT * FROM users WHERE reset_token = 'a7f3b2c9...';
```

**Expected:**
```
✓ Completes in < 10ms (with index)
✓ Index ensures fast lookup
```

### Test: Index Usage

```sql
EXPLAIN SELECT * FROM users WHERE reset_token = 'a7f3b2c9...';
```

**Expected:**
```
Type: ref
Key: idx_reset_token
Rows: 1 (or very small number)
```

---

## Security Tests

### Test: Password Hashing

**Verify bcrypt:**
```php
<?php
$password = 'EmailReset123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// In database, should be different
// Login: password_verify('EmailReset123', $storedHash) === true
?>
```

**Expected:**
- Hash different each time (salt added)
- 60-character bcrypt hash
- password_verify() returns true with correct password

### Test: Token Randomness

**Check 5 generated tokens:**
```sql
SELECT reset_token FROM users 
WHERE reset_token IS NOT NULL 
LIMIT 5;
```

**Expected:**
- All unique
- All 64 characters
- No pattern
- Hex format (0-9, a-f)

### Test: Permission Check

**As non-admin, try to reset password:**
```
1. Login as AGENT (not admin)
2. Try to access: /admin-reset-agent-password (via form)
3. Try to access: /admin-send-reset-link (via form)
```

**Expected:**
```
✓ Access denied
✓ Redirected to login
✓ Error message shown
```

---

## End-to-End Test Scenarios

### Scenario A: Complete Happy Path (Manual)
```
1. Admin logs in
2. Admin → Users
3. Click "Reset Password"
4. Select "Manual Password"
5. Enter: Password123, Confirm: Password123
6. Click "Set Password"
7. Success message
8. Agent logs in with Password123
9. ✓ PASS
```

### Scenario B: Complete Happy Path (Email)
```
1. Admin logs in
2. Admin → Users
3. Click "Reset Password"
4. Select "Send Reset Link via Email"
5. Click "Send Reset Link"
6. Success message
7. Check email in Mailhog
8. Copy link from email
9. Visit link in new tab
10. Password form appears
11. Enter: EmailReset456, Confirm: EmailReset456
12. Click "Reset Password"
13. Success message
14. Agent logs in with EmailReset456
15. ✓ PASS
```

### Scenario C: Admin Resets Multiple Agents
```
1. Admin logs in
2. Reset Jane's password (manual)
3. Reset John's password (email)
4. Reset Bob's password (manual)
5. Reset Alice's password (email)
6. All 4 can login with new passwords
7. ✓ PASS
```

### Scenario D: Error Recovery
```
1. Admin sends reset link
2. Agent misses 24-hour window
3. Token expires
4. Agent tries old link - gets error
5. Admin sends new link
6. Agent immediately uses new link
7. Success
8. ✓ PASS
```

---

## Test Report Template

```
TEST EXECUTION REPORT
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Date: ___________
Tester: ___________
Environment: Local XAMPP

TEST RESULTS
─────────────
[ ] Test Scenario 1: Manual Reset         ✓ PASS / ✗ FAIL
[ ] Test Scenario 2: Email Reset          ✓ PASS / ✗ FAIL
[ ] Test Case 3.1: Invalid Token          ✓ PASS / ✗ FAIL
[ ] Test Case 3.2: Expired Token          ✓ PASS / ✗ FAIL
[ ] Test Case 3.3: Mismatched Passwords   ✓ PASS / ✗ FAIL
[ ] Test Case 3.4: Password Too Short     ✓ PASS / ✗ FAIL
[ ] Test Case 3.5: Missing Fields         ✓ PASS / ✗ FAIL
[ ] Test Case 3.6: Token Reuse            ✓ PASS / ✗ FAIL
[ ] Database Migration Verified           ✓ PASS / ✗ FAIL
[ ] Token Stored Correctly                ✓ PASS / ✗ FAIL
[ ] Token Cleared After Reset             ✓ PASS / ✗ FAIL
[ ] Password Updated                      ✓ PASS / ✗ FAIL
[ ] Token Lookup Performance              ✓ PASS / ✗ FAIL
[ ] Permission Check                      ✓ PASS / ✗ FAIL

ISSUES FOUND
─────────────
1. [Description]
2. [Description]
3. [Description]

NOTES
─────────────
[Additional observations]

SIGN-OFF
─────────────
Tester Signature: __________  Date: __________
All tests passed: ☐ YES    ☐ NO
Ready for production: ☐ YES    ☐ NO
```

---

## Regression Tests

Run these after each code change:

```
☐ Login still works
☐ Admin panel loads
☐ Users page loads
☐ Reset password button visible
☐ Modal opens
☐ Manual reset still works
☐ Email reset still works
☐ Error messages display
☐ Success messages display
☐ Database operations complete
☐ No JavaScript errors in console
```

---

## Common Issues & Resolutions

| Issue | Cause | Resolution |
|-------|-------|-----------|
| Reset button not appearing | Logged in as agent | Login as ADMIN |
| Modal won't open | JavaScript error | Check browser console F12 |
| Email not received | SMTP not configured | Set up Mailhog or configure SMTP |
| Token validation fails | Token format wrong | Verify 64-char hex format |
| Password not updating | DB connection issue | Check database connection |
| Link shows expired immediately | Server time wrong | Check server/DB time sync |
| Can reuse token | Token not cleared | Check update query |

