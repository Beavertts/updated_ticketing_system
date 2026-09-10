# 🔍 Troubleshooting Guide

## Common Issues & Solutions

| File | Purpose |
|------|---------|
| **TROUBLESHOOT_LOGIN.md** | Login troubleshooting guide |
| **LOGIN_FIX.md** | Login fix documentation |

---

## Troubleshooting Guide

### TROUBLESHOOT_LOGIN.md
**Login issues:**
- Can't login
- Password doesn't work
- Session issues
- Account locked
- Verification steps
- Debug tools
- Solutions

### LOGIN_FIX.md
**Login system fix:**
- What was wrong
- How it was fixed
- Verification
- Prevention
- Best practices

---

## Common Issues

### Issue #1: Can't Login
**Error:** "Invalid email or password"
**Causes:**
- Wrong password
- User doesn't exist
- Database issue
**Solutions:**
1. Reset password via `/reset-user-password.php`
2. Verify user exists via `/check-users.php`
3. Test password via `/debug-login.php`
4. Check database connection

### Issue #2: Session Not Working
**Error:** Session not persisting
**Causes:**
- Session directory permission
- PHP session config
- Cookie blocked
**Solutions:**
1. Check session directory permissions
2. Verify session_start() in index.php
3. Check browser cookies enabled
4. See `/debug-session.php`

### Issue #3: Access Denied
**Error:** Access denied for authenticated user
**Causes:**
- Wrong user role
- Permission issue
- Route configuration
**Solutions:**
1. Check user role via `/debug-session.php`
2. Verify route permissions in Auth.php
3. Check middleware configuration
4. Reset password if needed

### Issue #4: Forgot Password
**Error:** Can't remember password
**Solutions:**
1. Visit `/reset-user-password.php`
2. Select user from dropdown
3. Enter new password
4. Login with new password

---

## Debug Tools

### Available Debug Tools
- `/debug-session.php` - View current session
- `/check-users.php` - List all users
- `/debug-login.php` - Test password verification
- `/reset-user-password.php` - Reset user password

### How to Use
1. Open tool in browser
2. Check output
3. Verify information
4. Take action if needed

---

## Troubleshooting Checklist

### Login Issues
- [ ] User exists in database (check `/check-users.php`)
- [ ] Password is correct (test `/debug-login.php`)
- [ ] Session working (check `/debug-session.php`)
- [ ] User role correct (check `/debug-session.php`)
- [ ] Route permissions correct (check Auth.php)

### Session Issues
- [ ] session_start() in index.php (line 6)
- [ ] Session directory writable
- [ ] Browser cookies enabled
- [ ] Not too many concurrent sessions
- [ ] Session timeout not exceeded

### Access Issues
- [ ] User authenticated (check session)
- [ ] User has correct role
- [ ] Route has correct Auth requirement
- [ ] Middleware working
- [ ] Database tables exist

### Database Issues
- [ ] MySQL running
- [ ] Database created
- [ ] Tables exist
- [ ] Connection string correct
- [ ] User permissions correct

---

## Quick Solutions

**Forgot Password?**
→ Visit: `/reset-user-password.php`

**User not found?**
→ Check: `/check-users.php`

**Password not working?**
→ Test: `/debug-login.php`

**Session not working?**
→ Check: `/debug-session.php`

---

## Prevention Tips

✅ **Strong Passwords** - Use complex passwords  
✅ **Regular Updates** - Keep system updated  
✅ **Backups** - Regular database backups  
✅ **Monitoring** - Monitor failed logins  
✅ **Security** - Use HTTPS in production  

---

## When All Else Fails

1. **Check logs** - Look for error messages
2. **Verify database** - Ensure tables exist
3. **Test connection** - Can PHP connect to DB?
4. **Check file permissions** - Are files readable?
5. **Reset database** - Reimport schema
6. **Restart services** - Restart Apache/MySQL
7. **Contact support** - Include error messages

---

## Related Documentation

- **Session Management:** `../session-management/`
- **Setup Guide:** `../setup/`
- **Features:** `../features/`
- **Department Fix:** `../department-fix/`

---

## Useful Files

### Key System Files
- `config/Database.php` - Database configuration
- `app/middleware/Auth.php` - Session & auth logic
- `public/index.php` - Router & session start
- `app/controllers/AuthController.php` - Login handler

### Debug Files
- `/public/debug-session.php` - Session viewer
- `/public/check-users.php` - User list
- `/public/debug-login.php` - Password tester
- `/public/reset-user-password.php` - Password resetter

---

**Status:** ✅ COMPREHENSIVE  
**Last Updated:** October 29, 2025

