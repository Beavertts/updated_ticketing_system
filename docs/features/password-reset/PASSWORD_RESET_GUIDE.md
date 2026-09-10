# Password Reset Implementation Guide

## Overview
The ticketing system now includes a complete password reset functionality with two methods:
1. **Manual Password Reset** - Admin directly sets password
2. **Email Reset Link** - Admin sends secure reset link via email

## Implementation Components

### 1. Database Migration
**File:** `database/migration-add-reset-token.sql`

The migration adds two columns to the `users` table:
- `reset_token` (VARCHAR 64) - Stores the reset token
- `reset_token_expires` (TIMESTAMP) - Token expiration time

**To apply migration:**
Visit: `http://localhost/ticketing-system/public/migrate.php`

Or manually run SQL:
```sql
ALTER TABLE users ADD COLUMN reset_token VARCHAR(64) DEFAULT NULL AFTER updated_at;
ALTER TABLE users ADD COLUMN reset_token_expires TIMESTAMP NULL AFTER reset_token;
CREATE INDEX idx_reset_token ON users(reset_token);
```

### 2. Admin User Management UI
**File:** `app/views/admin/users.php`

Features:
- "Reset Password" button for each agent user
- Modal with two method tabs:
  - **Manual Reset:** Enter password directly, confirm, and set
  - **Send Reset Link:** Send secure email link

**JavaScript Functions:**
- `submitManualPasswordReset()` - Handles direct password setting
- `submitPasswordResetLink()` - Initiates email-based reset

### 3. Admin Controller Methods
**File:** `app/controllers/AdminController.php`

#### `resetAgentPassword()`
Handles manual password reset via AJAX.

**Request:**
```json
{
  "user_id": 5,
  "password": "newpassword123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Password reset successfully"
}
```

#### `sendResetLink()`
Generates reset token and sends email to agent.

**Request:**
```json
{
  "user_id": 5,
  "admin_email": "admin@example.com"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Reset link sent to agent's email"
}
```

**Behind the scenes:**
- Generates 64-byte hex token
- Sets expiration to 24 hours
- Creates reset link: `{APP_URL}reset-password?token={token}&id={user_id}`
- Sends email via PHP mail()

### 4. Password Reset Page
**File:** `app/views/reset-password.php`

Public page that agents use to reset their password via email link.

**Features:**
- Validates token existence and expiration
- Prevents use of expired tokens
- Prevents token reuse
- Shows error messages for invalid/expired tokens
- Requires password confirmation
- Minimum 6-character validation
- Password security recommendations

**URL Format:**
```
http://localhost/ticketing-system/public/reset-password?token=XXXXX&id=5
```

### 5. Router Setup
**File:** `public/index.php`

Route added for password reset page:
```php
case 'reset-password':
    include('../app/views/reset-password.php');
    break;
```

This is a public route requiring no authentication.

## Workflow

### Method 1: Manual Password Reset

1. **Admin Action:**
   - Navigate to Admin → Users
   - Click "Reset Password" for target agent
   - Select "Manual Password" tab
   - Enter new password (minimum 6 characters)
   - Confirm password
   - Click "Set Password"

2. **Backend:**
   - AdminController::resetAgentPassword()
   - Validates user is an agent
   - Hashes password with PASSWORD_DEFAULT
   - Updates user record
   - Clears any existing reset tokens
   - Returns success response

3. **Result:**
   - Agent receives notification of password change
   - Admin can communicate new password securely
   - Agent logs in with new password

### Method 2: Email Reset Link

1. **Admin Action:**
   - Navigate to Admin → Users
   - Click "Reset Password" for target agent
   - Select "Send Reset Link via Email" tab
   - Click "Send Reset Link"

2. **Backend:**
   - AdminController::sendResetLink()
   - Validates user is an agent
   - Generates 64-byte hex token
   - Sets 24-hour expiration
   - Stores token in users.reset_token
   - Generates reset link with token and user ID
   - Sends email with reset link and instructions

3. **Agent Action:**
   - Receives email with reset link
   - Clicks link (URL contains token & id)
   - Directed to password reset page
   - Enters new password
   - Confirms password
   - Submits form

4. **Reset Page Processing:**
   - Validates token exists in database
   - Validates token matches user ID
   - Validates token hasn't expired
   - If all valid: displays password form
   - If invalid: shows error message
   - On submission: hashes password, updates user, clears token

## Security Considerations

### Token Security
- **64-byte tokens** generated using `random_bytes()` for cryptographic strength
- **Hex-encoded** for safe storage and transmission
- **24-hour expiration** limits attack window
- **Single-use tokens** - cleared after password reset

### Password Security
- **Hashing:** PASSWORD_DEFAULT (bcrypt) for all passwords
- **Minimum 6 characters** validation on frontend and backend
- **Confirmation requirement** to prevent typos
- **No plaintext passwords** in email

### Database Security
- **Indexed tokens** for fast lookup performance
- **Nullable fields** to support both reset methods
- **Clear on use** to prevent token reuse

## Testing

### Test Setup
1. Run database migration: `http://localhost/ticketing-system/public/migrate.php`
2. Verify columns added: Check users table in phpMyAdmin

### Test Manual Reset
1. Go to Admin → Users
2. Find an agent user
3. Click "Reset Password"
4. Select "Manual Password" tab
5. Enter password: `TestPassword123`
6. Confirm: `TestPassword123`
7. Click "Set Password"
8. Verify success message
9. Clear session/logout
10. Login as agent with new password

### Test Email Reset Link
1. Go to Admin → Users
2. Find an agent user
3. Click "Reset Password"
4. Select "Send Reset Link via Email" tab
5. Click "Send Reset Link"
6. Verify success message
7. **For testing:** Check mail logs or configure PHP mail() error log
8. Copy token from database: `SELECT reset_token FROM users WHERE id = X`
9. Visit: `http://localhost/ticketing-system/public/reset-password?token=TOKEN&id=X`
10. Verify page shows password form
11. Enter new password and confirm
12. Click "Reset Password"
13. Verify success message
14. Login with new password

### Test Error Cases
1. **Invalid token:** Visit reset-password with fake token
2. **Expired token:** Wait 24+ hours or manually update `reset_token_expires` in database
3. **Mismatched passwords:** Try different password and confirm
4. **Too short password:** Try password less than 6 characters
5. **Token reuse:** Try using same token twice

## Configuration

### Email Settings
Email functionality uses PHP's built-in `mail()` function. To configure:

1. **Windows (XAMPP):**
   - Edit `php.ini` in your PHP directory
   - Configure SMTP and smtp_port settings
   - Or use third-party mail relay

2. **Example mail configuration in AdminController::sendResetLink():**
   ```php
   $subject = "Password Reset Link - " . APP_NAME;
   $headers = "From: " . ADMIN_EMAIL . "\r\n";
   $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
   
   mail($user['email'], $subject, $body, $headers);
   ```

### Customization
- **Change token expiration:** Modify line in `sendResetLink()`
  ```php
  $expiryTime = date('Y-m-d H:i:s', strtotime('+24 hours'));
  // Change to +48 hours, +7 days, etc.
  ```

- **Change password minimum:** Update validation in:
  - Frontend: `app/views/admin/users.php`
  - Backend: `app/controllers/AdminController.php`
  - Reset page: `app/views/reset-password.php`

## Troubleshooting

### Migration fails
- **Issue:** Column already exists error
- **Solution:** Columns may already exist from previous attempt
- **Resolution:** Migration script uses `IF NOT EXISTS` - safe to re-run

### Email not sending
- **Issue:** Reset link sent but agent doesn't receive email
- **Solutions:**
  1. Check PHP mail configuration
  2. Verify SMTP settings in php.ini
  3. Check server spam filter
  4. Enable XAMPP Mail feature
  5. Use SendGrid or similar service for testing

### Token not found/expired
- **Issue:** Reset link doesn't work or shows expired message
- **Solutions:**
  1. Verify 24-hour window hasn't passed
  2. Check database: `SELECT * FROM users WHERE id = X`
  3. Verify reset_token column has value
  4. Check reset_token_expires is in future

### Password update fails
- **Issue:** Password form submits but password doesn't change
- **Solutions:**
  1. Check User model update() method
  2. Verify database connection
  3. Check for PHP errors in console
  4. Verify user ID is correct

## Files Summary

| File | Purpose |
|------|---------|
| `app/views/reset-password.php` | Public password reset page |
| `app/views/admin/users.php` | Admin password reset modal UI |
| `app/controllers/AdminController.php` | Backend password reset logic |
| `app/models/User.php` | User data operations with token support |
| `public/index.php` | Router with reset-password route |
| `public/migrate.php` | Database migration runner |
| `database/migration-add-reset-token.sql` | SQL migration file |

## Next Steps

1. ✅ Run database migration
2. ✅ Test manual password reset
3. ✅ Configure email settings
4. ✅ Test email reset link workflow
5. ✅ Verify token expiration
6. ✅ Test error handling
7. ✅ Document process for admins

## API Reference

### POST /admin-reset-agent-password
Manual password reset via admin panel.

**Parameters:**
- `user_id` (int, required) - Agent user ID
- `password` (string, required) - New password (min 6 chars)

**Response:** `{"success": true/false, "message": "..."}`

### POST /admin-send-reset-link
Send email reset link to agent.

**Parameters:**
- `user_id` (int, required) - Agent user ID

**Response:** `{"success": true/false, "message": "..."}`

### GET /reset-password
Display password reset form.

**Query Parameters:**
- `token` (string, required) - Reset token from email
- `id` (int, required) - User ID

**Response:** HTML form or error message

