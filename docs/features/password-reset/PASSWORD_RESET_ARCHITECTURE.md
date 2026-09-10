# Password Reset Architecture Diagram

## System Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                     TICKETING SYSTEM                             │
│                  Password Reset Feature                          │
└─────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────┐
│                          ADMIN PANEL                              │
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐    │
│  │              Users Management Page                      │    │
│  │  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │    │
│  │  │ Agent Name   │  │ Agent Email  │  │ Reset Button │  │    │
│  │  └──────────────┘  └──────────────┘  └──────┬───────┘  │    │
│  │                                                │         │    │
│  │  ┌────────────────────────────────────────────▼─────┐   │    │
│  │  │  PASSWORD RESET MODAL                          │   │    │
│  │  ├─────────────────────────────────────────────────┤   │    │
│  │  │  ┌─────────────────┬─────────────────────┐      │   │    │
│  │  │  │ Manual Password │ Email Reset Link    │      │   │    │
│  │  │  └────────┬────────┴──────────┬──────────┘      │   │    │
│  │  │           │                   │                 │   │    │
│  │  │  METHOD 1 │          METHOD 2  │                │   │    │
│  │  │           ▼                   ▼                 │   │    │
│  │  │  ┌──────────────┐  ┌─────────────────┐        │   │    │
│  │  │  │ Password:    │  │ Send Reset Link │        │   │    │
│  │  │  │ [__________] │  │ via Email       │        │   │    │
│  │  │  │ Confirm:     │  │ [_____________] │        │   │    │
│  │  │  │ [__________] │  │                 │        │   │    │
│  │  │  │ [Set Pwd]    │  │ [Send Link]     │        │   │    │
│  │  │  └──────┬───────┘  └────────┬────────┘        │   │    │
│  │  │         │                   │                 │   │    │
│  │  └─────────┼───────────────────┼─────────────────┘   │    │
│  │            │                   │                     │    │
│  └────────────┼───────────────────┼─────────────────────┘    │
│               ▼                   ▼                           │
└──────────────────────────────────────────────────────────────────┘
               │                   │
       AJAX POST Request   AJAX POST Request
               │                   │
    /admin-reset-  /admin-send-
    agent-password reset-link
               │                   │
               ▼                   ▼
┌──────────────────────────────────────────────────────────────────┐
│                    ADMIN CONTROLLER                               │
│                                                                   │
│  ┌─────────────────────────┬──────────────────────────────┐      │
│  │ resetAgentPassword()    │ sendResetLink()              │      │
│  ├─────────────────────────┼──────────────────────────────┤      │
│  │ 1. Validate user=agent  │ 1. Validate user=agent       │      │
│  │ 2. Hash password        │ 2. Generate token (64-byte)  │      │
│  │ 3. Clear reset_token    │ 3. Set expiry (+24hrs)       │      │
│  │ 4. Update DB            │ 4. Store in reset_token      │      │
│  │ 5. Return success       │ 5. Generate email link       │      │
│  │                         │ 6. Send email via mail()     │      │
│  │    ↓                    │ 7. Return success            │      │
│  │    │                    │    ↓                         │      │
│  │    │                    │    │                         │      │
│  └────┼────────────────────┼────┼─────────────────────────┘      │
│       │                    │    │                                │
│       └────────────┬───────┘    └────────────┬──────────────────┘
│                    │                        │
│                    ▼                        ▼
│            ┌──────────────┐       ┌────────────────┐
│            │ Update User  │       │ Send Email     │
│            │ Password     │       │ with Link      │
│            │ Hash: bcrypt │       │ + Token        │
│            └──────────────┘       └────────┬───────┘
│                                           │
└───────────────────────────────────────────┼──────────────────────┘
                                            │
                                            ▼ EMAIL
        ┌───────────────────────────────────────────────┐
        │           EMAIL MESSAGE SENT                  │
        ├───────────────────────────────────────────────┤
        │  To: agent@example.com                        │
        │  Subject: Password Reset Link                 │
        │                                               │
        │  Click here to reset password:               │
        │  http://.../reset-password                    │
        │            ?token=a7f3b2c9...               │
        │            &id=5                            │
        │                                               │
        │  This link expires in 24 hours               │
        └────────────────────────┬──────────────────────┘
                                 │
                                 ▼ Agent clicks link
        ┌─────────────────────────────────────────────┐
        │     PASSWORD RESET PUBLIC PAGE               │
        │  /reset-password?token=...&id=5             │
        ├─────────────────────────────────────────────┤
        │                                              │
        │ 1. Validate token exists                    │
        │ 2. Validate token matches user ID            │
        │ 3. Check token not expired                   │
        │ 4. Check token not already used              │
        │                                              │
        │ If all valid:                               │
        │ ┌──────────────────────────────────┐        │
        │ │ New Password: [_______________]  │        │
        │ │ Confirm:     [_______________]   │        │
        │ │ [Reset Password Button]          │        │
        │ └────────┬───────────────────────────┘       │
        │          │                                   │
        │          ▼ POST                             │
        │ ┌──────────────────────────────────┐        │
        │ │ ✓ Validation                     │        │
        │ │ ✓ Hash New Password              │        │
        │ │ ✓ Update User.password           │        │
        │ │ ✓ Clear reset_token              │        │
        │ │ ✓ Clear reset_token_expires      │        │
        │ │ ✓ Return Success Message         │        │
        │ └────────┬───────────────────────────┘       │
        │          │                                   │
        │          ▼                                  │
        │ ┌──────────────────────────────────┐        │
        │ │ ✓ Password Reset Successfully!   │        │
        │ │ You can now login with your new  │        │
        │ │ password                         │        │
        │ │ [Back to Login Button]           │        │
        │ └──────────────────────────────────┘        │
        │                                              │
        └──────────────┬───────────────────────────────┘
                       │
                       ▼ Agent logs in
        ┌─────────────────────────────────────────────┐
        │           LOGIN PAGE                        │
        │  Email: agent@example.com                   │
        │  Password: [new_password]                   │
        │  [Login Button]                             │
        │                                              │
        │  ✓ Password verified with bcrypt            │
        │  ✓ Session created                          │
        │  ✓ Redirected to Dashboard                  │
        └─────────────────────────────────────────────┘
```

---

## Database Schema

```
┌────────────────────────────────────────────┐
│            users TABLE                      │
├────────────────────────────────────────────┤
│ id (PK)                                    │
│ firstname                                  │
│ lastname                                   │
│ email                                      │
│ password          ← bcrypt hashed          │
│ role              ← 'agent' or 'admin'    │
│ student_id                                 │
│ phone                                      │
│ ext                                        │
│ vodafone                                   │
│ created_at                                 │
│ updated_at                                 │
│ reset_token       ← 64-char hex (NEW)     │
│ reset_token_expires ← TIMESTAMP (NEW)     │
│                                            │
│ INDEX: idx_reset_token(reset_token)       │
└────────────────────────────────────────────┘
```

---

## Token Lifecycle

```
CREATION PHASE
──────────────
┌─ Admin clicks "Send Reset Link"
│
├─ random_bytes(32) generated
│
├─ bin2hex() converts to 64-char string
│  Example: a7f3b2c9d8e1f4a6b5c3d2e1f0a9b8c7d6e5f4a3b2c1d0e9f8a7b6c5d4e3f2
│
├─ Current time + 24 hours calculated
│  Example: 2024-01-15 14:30:00
│
├─ Both stored in database
│  reset_token = 'a7f3b2c9...'
│  reset_token_expires = '2024-01-15 14:30:00'
│
└─ Email sent with link containing token


VALIDATION PHASE
────────────────
┌─ Agent clicks email link
│  URL: /reset-password?token=a7f3b2c9...&id=5
│
├─ Token lookup: SELECT * FROM users WHERE id=5
│
├─ Checks performed:
│  ✓ reset_token field is not NULL
│  ✓ reset_token matches URL parameter
│  ✓ reset_token_expires is in future (not expired)
│  ✓ Current timestamp < reset_token_expires
│
├─ If all valid: Show password form
├─ If any check fails: Show error message
│
└─ Token is NOT deleted yet (still one attempt allowed)


REDEMPTION PHASE
────────────────
┌─ Agent submits new password via form
│
├─ Validations:
│  ✓ Password not empty
│  ✓ Password confirmation matches
│  ✓ Password length >= 6 characters
│
├─ Password hashed with bcrypt
│
├─ UPDATE users SET
│    password = '[bcrypt_hash]',
│    reset_token = NULL,           ← CLEARED
│    reset_token_expires = NULL    ← CLEARED
│  WHERE id = 5
│
├─ Token cleared prevents reuse
│
└─ Success message displayed


EXPIRATION PHASE
────────────────
If agent doesn't click link within 24 hours:

┌─ After 24 hours pass
│
├─ reset_token_expires timestamp becomes past
│
├─ If agent clicks old link after expiration:
│  Current timestamp > reset_token_expires
│
├─ Validation fails
│
├─ Error message: "Link expired, request new one"
│
└─ Admin must generate new link
```

---

## Security Model

```
THREAT MITIGATION
──────────────────

Threat: Token guessing
─────────────────────
Mitigation: 64-byte random (2^512 combinations)
          random_bytes() uses OS entropy source
          Hex-encoded for safe transmission


Threat: Token interception in email
────────────────────────────────────
Mitigation: HTTP only (could be upgraded to HTTPS)
          Token tied to specific user ID
          Token expires after 24 hours


Threat: Token reuse
───────────────────
Mitigation: Token cleared immediately after use
          Can't use same token twice
          Must request new link


Threat: Password sniffing in email
──────────────────────────────────
Mitigation: Agent enters own password (not sent)
          No password travels over email
          Only secure link in email


Threat: Rainbow tables / hash cracking
──────────────────────────────────────
Mitigation: Passwords hashed with bcrypt
          PASSWORD_DEFAULT uses latest PHP algorithm
          Salted and iterated for strength


Threat: Brute force password attempts
─────────────────────────────────────
Mitigation: Reset form no rate limiting (can add)
          Database queries indexed for speed
          Could add attempt counter


Threat: Account enumeration
───────────────────────────
Mitigation: Generic error messages
          "Invalid or expired link" for all failures
          Doesn't reveal if token/user valid
```

---

## Component Interaction Matrix

```
Component              │ Creates  │ Validates │ Uses    │ Clears
──────────────────────┼──────────┼───────────┼─────────┼──────────
Admin Button          │    -     │     -     │    -    │    -
AdminController       │ ✓ token  │ user role │ email   │    -
email() function      │    -     │     -     │ token   │    -
reset-password.php    │    -     │ ✓ all     │ form    │ ✓ token
User model            │    -     │     -     │ update  │    -
Database              │    -     │     -     │ store   │    -
```

---

## State Diagram

```
                    ┌─────────────────────┐
                    │  Waiting for Reset  │
                    │   (No token)        │
                    └──────────┬──────────┘
                               │
                    Admin clicks "Send Link"
                               │
                               ▼
                    ┌─────────────────────┐
                    │ Token Generated     │
                    │ & Stored            │
                    │ (Valid 24hrs)       │
                    └──────────┬──────────┘
                               │
              ┌─────────────────┼─────────────────┐
              │                 │                 │
        Agent Clicks    Time Expires          (unused)
        Link (valid)     (24hrs)
              │                 │
              ▼                 ▼
    ┌─────────────────┐ ┌─────────────────┐
    │ Token Validated │ │ Token Expired   │
    │ Password Form   │ │ Error Message   │
    │ Displayed       │ │ Request New     │
    └────────┬────────┘ └────────┬────────┘
             │                   │
    Agent Enters         Admin sends
    New Password         new link
             │                   │
             ▼                   │
    ┌─────────────────┐          │
    │ Password Updated│          │
    │ Token Cleared   │          │
    │ Success Message │          │
    └────────┬────────┘          │
             │                   │
             └───────────┬───────┘
                         │
                         ▼
              ┌──────────────────────┐
              │ Waiting for Reset    │
              │ (Ready for login)    │
              └──────────────────────┘
```

---

## Implementation Checklist

```
✅ FRONTEND
  ├─ ✅ Admin users page modal created
  ├─ ✅ Manual password entry form
  ├─ ✅ Email reset link trigger
  ├─ ✅ Password validation (confirmation, min length)
  ├─ ✅ Success/error message display
  ├─ ✅ Reset password public page created
  ├─ ✅ Token validation display
  └─ ✅ Loading states

✅ BACKEND
  ├─ ✅ resetAgentPassword() method
  ├─ ✅ sendResetLink() method
  ├─ ✅ Token generation logic
  ├─ ✅ Email sending logic
  ├─ ✅ Password hashing (bcrypt)
  ├─ ✅ Token validation logic
  ├─ ✅ Error handling
  └─ ✅ AJAX endpoint routing

✅ DATABASE
  ├─ ✅ Migration script created
  ├─ ✅ New columns defined
  ├─ ✅ Index created
  ├─ ✅ User model updated
  └─ ✅ Data validation

✅ SECURITY
  ├─ ✅ Cryptographic token generation
  ├─ ✅ Token expiration enforcement
  ├─ ✅ Single-use token mechanism
  ├─ ✅ Password hashing verification
  ├─ ✅ Authentication requirement (admin)
  ├─ ✅ Input validation (frontend & backend)
  └─ ✅ Generic error messages

✅ DOCUMENTATION
  ├─ ✅ Implementation guide
  ├─ ✅ Quick start guide
  ├─ ✅ API reference
  ├─ ✅ Troubleshooting guide
  ├─ ✅ Configuration options
  └─ ✅ Security documentation
```

