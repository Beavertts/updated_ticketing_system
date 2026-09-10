# Ticketing System - Complete Project Documentation

## 📋 Table of Contents
- [Project Overview](#project-overview)
- [System Architecture](#system-architecture)
- [Core Features](#core-features)
- [Technical Stack](#technical-stack)
- [Installation & Setup](#installation--setup)
- [User Roles & Permissions](#user-roles--permissions)
- [Feature Documentation](#feature-documentation)
- [API Endpoints](#api-endpoints)
- [Database Schema](#database-schema)
- [Security Features](#security-features)
- [Troubleshooting](#troubleshooting)
- [Development Guide](#development-guide)

---

## 🎯 Project Overview

### Description
A comprehensive, enterprise-grade helpdesk ticketing system built with PHP, MySQL, and modern web technologies. Inspired by osTicket but designed with enhanced features, better UX, and GDPR compliance in mind.

### Project Goals
- Provide a robust ticket management system for support teams
- Implement role-based access control (RBAC) with granular permissions
- Ensure GDPR compliance with automatic data anonymization
- Deliver a responsive, mobile-first user interface
- Support advanced features like ticket merging, trending analysis, and auto-prioritization

### Current Version
**v1.0.0** - Production Ready

### Key Stakeholders
- **Developers**: Full-stack development team
- **End Users**: Support agents, administrators, and customers
- **System Admins**: IT staff managing the helpdesk infrastructure

---

## 🏗️ System Architecture

### Technology Stack

#### Backend
- **Language**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Web Server**: Apache 2.4+ with mod_rewrite
- **Session Management**: PHP Sessions with secure configuration

#### Frontend
- **HTML5/CSS3**: Responsive design with mobile-first approach
- **JavaScript**: Vanilla JS for dynamic interactions
- **Rich Text Editor**: TinyMCE 6.x with CDN fallback
- **Charts**: Chart.js for analytics visualization
- **Icons**: Font Awesome 5.x

#### Development Environment
- **Platform**: XAMPP (Cross-platform)
- **PHP Extensions**: PDO, MySQLi, OpenSSL, GD, MBString
- **Composer**: Dependency management (optional)

### Directory Structure
```
ticketing-system/
├── app/
│   ├── controllers/     # MVC Controllers
│   ├── models/          # Database Models
│   ├── middleware/      # Auth & Request Middleware
│   └── views/           # PHP View Templates
│       ├── admin/       # Admin Dashboard Views
│       ├── auth/        # Authentication Views
│       ├── tickets/     # Ticket Management Views
│       └── user/        # End-User Views
├── config/
│   ├── Config.php       # Application Configuration
│   ├── Constants.php    # System Constants
│   └── Database.php     # Database Connection
├── database/
│   ├── schema.sql       # Base Database Schema
│   └── enhanced-schema.sql  # Enhanced Schema with Features
├── public/
│   ├── index.php        # Application Entry Point
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript Files
│   └── uploads/         # User-uploaded Attachments
├── docs/                # Comprehensive Documentation
│   ├── features/        # Feature-specific Documentation
│   ├── guides/          # User & Admin Guides
│   ├── setup/           # Installation Guides
│   └── troubleshooting/ # Common Issues & Fixes
└── vendor/              # Third-party Dependencies
```

### MVC Architecture
```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │ HTTP Request
┌──────▼──────────────┐
│  public/index.php   │ ◄── Entry Point
│  (Router)           │
└──────┬──────────────┘
       │
┌──────▼──────────────┐
│   Controllers       │ ◄── Business Logic
│  (AdminController,  │
│   TicketController) │
└──────┬──────────────┘
       │
┌──────▼──────────────┐
│     Models          │ ◄── Data Layer
│  (Ticket, User,     │
│   Department)       │
└──────┬──────────────┘
       │
┌──────▼──────────────┐
│    Database         │ ◄── MySQL
│  (Persistent Layer) │
└───────────────────── ┘
```

---

## ⭐ Core Features

### 1. **Ticket Management**
- Create, view, update, and delete tickets
- Rich text editor for ticket descriptions and replies
- File attachments support (multiple files per ticket)
- Ticket status tracking (Open, In Progress, Closed, Reopened)
- Priority levels: Low, Medium, High, Urgent
- Ticket assignment to agents and departments
- Automatic ticket numbering (TKT-XXXXXX format)

### 2. **Ticket Merging**
- Merge multiple related tickets into one parent ticket
- Maintain ticket thread history
- Unified view for all merged conversations
- Prevent duplicate work on similar issues
- Unmerge capability for incorrectly merged tickets

### 3. **User Management**
- Multiple user roles: Super Admin, Admin, Agent, User
- User registration with email verification
- Profile management with avatar support
- Password reset with secure token-based system
- User activity tracking

### 4. **Role-Based Access Control (RBAC)**
- Granular permission system (60+ permissions)
- Custom role creation and management
- Department-based permissions
- Permission inheritance and overrides
- Real-time permission checking

**Key Permissions:**
- `ticket.view_all` / `ticket.view_assigned` / `ticket.view_own`
- `ticket.create` / `ticket.edit` / `ticket.delete`
- `user.manage` / `department.manage`
- `admin.manage_roles` / `admin.system_maintenance`
- `settings.edit` / `settings.manage_anonymization`

### 5. **Department Management**
- Organize support teams into departments
- Assign agents and managers to departments
- Department-specific help topics
- Auto-routing based on help topics
- Department statistics and metrics

### 6. **Help Topics & Auto-Routing**
- Categorize tickets by help topic
- Automatic department assignment based on topic
- SLA policy mapping per help topic
- Keywords for intelligent routing
- Trending topic analysis

### 7. **Auto-Priority System**
- Keyword-based priority escalation
- Configurable keyword-to-priority mapping
- Automatic priority updates on ticket creation
- Priority history tracking

### 8. **Trending Issues Detection**
- Real-time trending topic identification
- Configurable threshold for trending detection
- Automatic priority escalation for trending issues
- Analytics dashboard for trending analysis

### 9. **GDPR Compliance & Anonymization**
- Automatic ticket anonymization after closure
- Configurable anonymization delay (e.g., 90 days)
- Manual anonymization for specific tickets
- Data restoration capability (before permanent deletion)
- Prevention flag for sensitive tickets
- Audit trail for all anonymization actions

### 10. **Password Reset**
- Secure token-based password reset
- Email notifications with reset links
- Token expiration (24 hours)
- Password strength requirements
- Reset request throttling

### 11. **Activity Logging**
- Comprehensive audit trail
- User action tracking (create, update, delete)
- IP address tracking
- Deletion logging with data preservation
- Searchable activity logs

### 12. **Notifications System**
- Real-time browser notifications
- Email notifications (configurable)
- Agent notifications for:
  - New ticket assignments
  - Ticket replies
  - Status changes
  - Priority escalations
- Notification badge with unread count
- Mark as read/unread functionality

### 13. **Analytics & Reporting**
- Ticket activity charts (created vs closed)
- Department statistics (opened, assigned, overdue, closed)
- Agent performance metrics
- Help topic analytics
- Response time and resolution time tracking
- Export capabilities (CSV, PDF)

### 14. **Canned Responses**
- Pre-written response templates
- Department-specific canned responses
- Quick insertion into replies
- Category organization
- Search and filter capabilities

### 15. **Mobile-Responsive Design**
- Touch-optimized interface
- Responsive layouts for all screen sizes
- Mobile-specific navigation
- Swipe gestures support
- Optimized for tablets and smartphones

### 16. **Rich Text Editing**
- TinyMCE integration with CDN fallback
- Formatting options (bold, italic, lists, etc.)
- Image insertion
- Link management
- HTML source editing
- Auto-save drafts

### 17. **Ticket Reopen**
- Users can reopen closed tickets
- Agents can reopen for follow-up
- Status change tracking
- Reopened ticket notifications
- Reopen reason tracking

### 18. **SLA Management**
- Service Level Agreement policies
- Response time targets
- Resolution time targets
- SLA violation tracking
- Department and topic-based SLA rules

---

## 💻 Technical Stack

### PHP Libraries & Extensions
```php
Required Extensions:
- pdo_mysql
- mysqli
- session
- json
- mbstring
- openssl
- gd (for image processing)
- fileinfo (for file uploads)
```

### JavaScript Libraries
```javascript
// Core Libraries
- Chart.js v3.9.1 (Analytics Charts)
- TinyMCE v6.8.0 (Rich Text Editor)
- Font Awesome v5.15.4 (Icons)

// Custom Scripts
- tinymce-loader.js (CDN Fallback Handler)
- Vanilla JavaScript (No jQuery dependency)
```

### CSS Framework
- Custom CSS with CSS Grid and Flexbox
- Mobile-first responsive design
- CSS Variables for theming
- No external CSS frameworks (lightweight)

### Security Libraries
- PHP Password Hashing API (password_hash, password_verify)
- Prepared Statements (PDO)
- CSRF Token Protection
- XSS Prevention (htmlspecialchars)

---

## 🚀 Installation & Setup

### Prerequisites
1. **XAMPP** (or LAMP/WAMP/MAMP)
   - Apache 2.4+
   - PHP 7.4+
   - MySQL 5.7+ / MariaDB 10.3+

2. **PHP Extensions**
   - All extensions listed in Technical Stack section

### Quick Start (5 Minutes)

#### Step 1: Download & Extract
```bash
# Extract to XAMPP htdocs
cd c:\xampp\htdocs\
# Extract ticketing-system folder
```

#### Step 2: Database Setup
```bash
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create new database: "ticketing_system"
3. Import: database/enhanced-schema.sql
```

#### Step 3: Configuration
```php
// Edit config/Database.php
private $host = 'localhost';
private $dbName = 'ticketing_system';
private $username = 'root';
private $password = '';

// Edit config/Constants.php
define('APP_URL', '/ticketing-system/public/');
define('APP_NAME', 'Your Helpdesk Name');
```

#### Step 4: Access the System
```
URL: http://localhost/ticketing-system/public/

Default Admin Credentials:
Email: admin@helpdesk.local
Password: admin123
```

### Detailed Setup Guide
See: `docs/setup/XAMPP_SETUP.md`

---

## 👥 User Roles & Permissions

### Default Roles

#### 1. **Super Admin**
- Full system access
- Can delete all data
- Manage all users and permissions
- System maintenance capabilities

**Default Account:**
- Email: admin@helpdesk.local
- Password: admin123 (change immediately!)

#### 2. **Admin**
- Manage tickets, users, departments
- View all tickets and reports
- Cannot delete system data
- Limited to assigned departments (if configured)

#### 3. **Agent**
- View assigned tickets
- Create and reply to tickets
- Limited department access
- Cannot manage users or system settings

#### 4. **User (End User)**
- Create tickets
- View own tickets
- Reply to own tickets
- Cannot access admin dashboard

### Permission Structure

**Ticket Permissions:**
- `ticket.view_all` - View all tickets
- `ticket.view_assigned` - View tickets assigned to user
- `ticket.view_own` - View only tickets created by user
- `ticket.create` - Create new tickets
- `ticket.edit` - Edit ticket details
- `ticket.delete` - Delete tickets
- `ticket.assign` - Assign tickets to agents
- `ticket.close` - Close tickets
- `ticket.reopen` - Reopen closed tickets
- `ticket.merge` - Merge related tickets

**Department Permissions:**
- `department.view_all` - View all departments
- `department.view_own` - View assigned departments only
- `department.create` - Create new departments
- `department.edit` - Edit department details
- `department.delete` - Delete departments
- `department.assign_agents` - Assign agents to departments

**User Management:**
- `user.view` - View user list
- `user.create` - Create new users
- `user.edit` - Edit user details
- `user.delete` - Delete users
- `user.manage_roles` - Assign roles to users

**Admin Permissions:**
- `admin.manage_roles` - Create and edit roles
- `admin.system_maintenance` - Delete system data
- `settings.edit` - Edit system settings
- `settings.manage_anonymization` - Configure GDPR settings
- `activity.view_all` - View all activity logs

---

## 📚 Feature Documentation

### Quick Links

#### Features
- [Anonymization](features/anonymization/) - GDPR compliance & data protection
- [Attachments](features/attachments/) - File upload system
- [Auto-Priority](features/auto-priority/) - Intelligent priority assignment
- [Deletion Logging](features/deletion-logging/) - Audit trail for deletions
- [Help Topics](features/help-topics/) - Ticket categorization & routing
- [Merge](features/merge/) - Ticket merging functionality
- [Notifications](features/notifications/) - Real-time notification system
- [Password Reset](features/password-reset/) - Secure password recovery
- [RBAC](features/rbac/) - Role-based access control
- [Reopen](features/reopen/) - Ticket reopening workflow
- [Rich Text](features/rich-text/) - TinyMCE integration
- [Trending](features/trending/) - Trending issues detection
- [Mobile Responsive](features/mobile-responsive/) - Mobile optimization

#### Guides
- [Quick Start](guides/QUICK_START.md) - Get started in 5 minutes
- [Quick Reference](guides/QUICK_REFERENCE.md) - Common tasks
- [Implementation Summary](guides/IMPLEMENTATION_SUMMARY.md)
- [Start Here](guides/START_HERE.md) - Beginner's guide

#### Setup
- [XAMPP Setup](setup/XAMPP_SETUP.md) - Windows installation
- [XAMPP Implementation Guide](setup/XAMPP_IMPLEMENTATION_GUIDE.md)
- [Setup Complete](setup/SETUP_COMPLETE.md) - Verification checklist

#### Troubleshooting
- [Login Fix](troubleshooting/LOGIN_FIX.md) - Login issues
- [Troubleshoot Login](troubleshooting/TROUBLESHOOT_LOGIN.md)

#### Department Fix
- Department mapping and assignment issues

#### Fixes
- Bug fixes and issue resolutions

#### Implementation
- Implementation guides and checklists

#### Reference
- Technical reference documentation

---

## 🔌 API Endpoints

### Authentication
```
POST /login                 - User login
POST /register              - User registration
GET  /logout                - Logout current user
POST /forgot-password       - Request password reset
POST /reset-password        - Reset password with token
```

### Tickets
```
GET  /admin/tickets         - List all tickets (admin)
GET  /user/tickets          - List user's tickets
POST /ticket/create         - Create new ticket
GET  /ticket/view/{id}      - View ticket details
POST /ticket/reply          - Add reply to ticket
POST /ticket/close          - Close ticket
POST /ticket/reopen         - Reopen ticket
POST /ticket/assign         - Assign ticket to agent
POST /ticket/merge          - Merge tickets
POST /ticket/anonymize      - Anonymize ticket data
```

### Admin
```
GET  /admin/dashboard       - Admin dashboard with stats
GET  /admin/users           - User management
POST /admin/users/create    - Create new user
POST /admin/users/edit      - Edit user details
POST /admin/users/delete    - Delete user
GET  /admin/departments     - Department management
GET  /admin/help-topics     - Help topic management
GET  /admin/roles           - Role & permission management
GET  /admin/activity-logs   - System activity logs
GET  /admin/anonymization   - Anonymization settings
```

### Notifications
```
GET  /admin/notifications           - Get notifications
POST /admin/mark-notification-read  - Mark notification as read
POST /admin/mark-all-read           - Mark all notifications as read
```

### Analytics
```
GET  /admin/analytics/tickets       - Ticket analytics
GET  /admin/analytics/departments   - Department statistics
GET  /admin/analytics/agents        - Agent performance
```

---

## 🗄️ Database Schema

### Core Tables

#### `users`
```sql
- id (PK)
- firstname, lastname
- email (UNIQUE)
- password (hashed)
- role (super_admin, admin, agent, user)
- phone, student_id
- created_at, updated_at
- reset_token, reset_token_expiry
```

#### `tickets`
```sql
- id (PK)
- ticket_number (UNIQUE)
- title, description
- status (open, in_progress, closed, reopened)
- priority (low, medium, high, urgent)
- user_id (FK → users)
- assigned_to (FK → users)
- category, department_id, help_topic_id
- created_at, updated_at
- is_anonymized, anonymized_at, prevent_anonymization
- parent_ticket_id (for merging)
- auto_priority, matched_keywords
- escalated_by_trend, trend_reason
```

#### `departments`
```sql
- id (PK)
- name, description
- is_active
- created_at, updated_at
```

#### `help_topics`
```sql
- id (PK)
- name, description
- department_id (FK → departments)
- priority (default priority)
- is_active
- sla_id (FK → sla_policies)
- keywords (JSON)
- created_at, updated_at
```

#### `replies`
```sql
- id (PK)
- ticket_id (FK → tickets)
- user_id (FK → users)
- message
- is_internal (for agent notes)
- created_at
```

#### `roles`
```sql
- id (PK)
- name, display_name, description
- is_system_role
- created_at, updated_at
```

#### `permissions`
```sql
- id (PK)
- name, display_name, description
- category
- created_at, updated_at
```

#### `role_permissions`
```sql
- role_id (FK → roles)
- permission_id (FK → permissions)
```

#### `user_roles`
```sql
- user_id (FK → users)
- role_id (FK → roles)
- assigned_at
```

### Feature-Specific Tables

#### `anonymization_settings`
```sql
- id (PK)
- setting_key (UNIQUE)
- setting_value
- description
- updated_at, updated_by
```

#### `activity_logs`
```sql
- id (PK)
- user_id (FK → users)
- action (create, update, delete, view)
- entity_type, entity_id
- ip_address
- details (JSON)
- created_at
```

#### `deletion_logs`
```sql
- id (PK)
- entity_type, entity_id
- deleted_by (FK → users)
- deletion_date
- original_data (JSON)
- reason
```

#### `trending_rules`
```sql
- id (PK)
- help_topic_id (FK → help_topics)
- keyword
- min_occurrences
- time_window_hours
- priority_escalation
- is_active
```

#### `sla_policies`
```sql
- id (PK)
- name, description
- response_time_hours
- resolution_time_hours
- is_active
```

---

## 🔒 Security Features

### Authentication & Authorization
1. **Password Security**
   - Bcrypt hashing (PASSWORD_BCRYPT)
   - Minimum password length: 8 characters
   - Password strength enforcement
   - Secure password reset with time-limited tokens

2. **Session Management**
   - Secure session configuration
   - Session regeneration on login
   - Session timeout after inactivity
   - HttpOnly and Secure cookie flags

3. **RBAC Implementation**
   - Granular permission checking
   - Middleware-based auth verification
   - Role inheritance support
   - Real-time permission validation

### Input Validation & Sanitization
1. **SQL Injection Prevention**
   - PDO prepared statements for all queries
   - Parameter binding for user inputs
   - No direct SQL concatenation

2. **XSS Prevention**
   - `htmlspecialchars()` for output escaping
   - Content Security Policy headers
   - TinyMCE XSS protection

3. **CSRF Protection**
   - Token-based CSRF validation
   - Form token verification
   - Token regeneration per request

### File Upload Security
1. **Validation**
   - File type whitelist (MIME type checking)
   - File size limits (configurable)
   - Filename sanitization

2. **Storage**
   - Uploads stored outside web root (recommended)
   - Random filename generation
   - Access control for uploaded files

### Data Protection
1. **GDPR Compliance**
   - Automatic data anonymization
   - Right to be forgotten implementation
   - Data retention policies
   - Audit trails for all data operations

2. **Sensitive Data**
   - Password hashing
   - Secure token storage
   - IP address logging for security

### HTTP Security Headers
```php
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Strict-Transport-Security: max-age=31536000
```

---

## 🐛 Troubleshooting

### Common Issues

#### Login Issues
**Problem:** Cannot log in with correct credentials  
**Solution:**
1. Check `config/Database.php` credentials
2. Verify database connection
3. Clear browser cookies and cache
4. Check error.log in Apache logs folder
5. See: `docs/troubleshooting/LOGIN_FIX.md`

#### File Upload Failures
**Problem:** Attachments not uploading  
**Solution:**
1. Check PHP `upload_max_filesize` in php.ini
2. Check `post_max_size` in php.ini
3. Verify `public/uploads/` directory permissions
4. Ensure `file_uploads = On` in php.ini

#### TinyMCE Not Loading
**Problem:** Rich text editor not appearing  
**Solution:**
1. Check internet connection (CDN requires internet)
2. Verify local TinyMCE files in `public/js/tinymce/`
3. Check browser console for errors
4. See: `docs/features/rich-text/TINYMCE_FALLBACK.md`

#### Permissions Not Working
**Problem:** Users can access restricted areas  
**Solution:**
1. Verify role assignments in database
2. Check permission mappings in `role_permissions` table
3. Clear session data and re-login
4. Review `app/middleware/Auth.php` logic

#### Email Notifications Not Sending
**Problem:** Users not receiving email notifications  
**Solution:**
1. Configure email settings in admin panel
2. Check SMTP credentials
3. Verify firewall allows SMTP traffic
4. Test with local mail server (e.g., MailHog)

### Debug Mode
Enable debug mode in `config/Config.php`:
```php
define('DEBUG_MODE', true);
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**Note:** Disable debug mode in production!

### Error Logs
Check Apache error logs:
```
Windows (XAMPP): c:\xampp\apache\logs\error.log
Linux: /var/log/apache2/error.log
```

---

## 🛠️ Development Guide

### Code Standards

#### PHP
- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Comment complex logic
- Use type hints where possible

```php
// Good
public function getUserById(int $userId): ?User {
    // Implementation
}

// Bad
public function get($id) {
    // Implementation
}
```

#### JavaScript
- Use ES6+ features
- Avoid global variables
- Use const/let instead of var
- Comment functions

```javascript
// Good
const fetchTickets = async (status) => {
    const response = await fetch(`/api/tickets?status=${status}`);
    return await response.json();
};

// Bad
function getTickets(status) {
    // Old-style code
}
```

#### CSS
- Use meaningful class names
- Follow BEM methodology
- Mobile-first approach
- Use CSS variables for theming

```css
/* Good */
.ticket-card__header {
    background: var(--primary-color);
}

/* Bad */
.tc-h {
    background: #667eea;
}
```

### Database Migrations
When modifying database schema:
1. Create migration SQL file in `database/migrations/`
2. Document changes in migration file
3. Test on development environment first
4. Backup production database before applying

### Adding New Features

#### 1. Create Model (if needed)
```php
// app/models/NewFeature.php
class NewFeature {
    private $pdo;
    
    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }
    
    public function getData() {
        // Implementation
    }
}
```

#### 2. Create Controller
```php
// app/controllers/NewFeatureController.php
class NewFeatureController {
    public function index() {
        $model = new NewFeature();
        $data = $model->getData();
        require_once 'app/views/new-feature/index.php';
    }
}
```

#### 3. Add Route
```php
// public/index.php
case 'new-feature':
    $controller = new NewFeatureController();
    $controller->index();
    break;
```

#### 4. Create View
```php
// app/views/new-feature/index.php
<?php include 'app/views/layouts/header.php'; ?>
<!-- Your HTML here -->
<?php include 'app/views/layouts/footer.php'; ?>
```

### Testing
1. **Manual Testing**
   - Test all user roles
   - Test on multiple browsers
   - Test mobile responsiveness
   - Test edge cases

2. **Database Testing**
   - Test with sample data
   - Test constraints and foreign keys
   - Test performance with large datasets

### Version Control
- Use Git for version control
- Branch naming: `feature/feature-name`, `fix/bug-name`
- Commit message format: `[Type] Brief description`
  - Types: Feature, Fix, Refactor, Docs, Style

### Deployment Checklist
- [ ] Set DEBUG_MODE to false
- [ ] Update APP_URL to production URL
- [ ] Change default admin password
- [ ] Configure email SMTP settings
- [ ] Set proper file permissions
- [ ] Enable HTTPS
- [ ] Configure backup strategy
- [ ] Set up monitoring
- [ ] Test all critical features
- [ ] Document custom configurations

---

## 📞 Support & Resources

### Documentation
- **Main Docs**: `/docs/`
- **Features**: `/docs/features/`
- **Guides**: `/docs/guides/`
- **Troubleshooting**: `/docs/troubleshooting/`

### Quick Links
- [GitHub Repository](#) (if applicable)
- [Issue Tracker](#) (if applicable)
- [Community Forum](#) (if applicable)

### Contact
- **Technical Support**: support@yourcompany.com
- **Bug Reports**: bugs@yourcompany.com
- **Feature Requests**: features@yourcompany.com

---

## 📝 License

This project is licensed under the [MIT License](LICENSE).

---

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request with detailed description

---

## 🙏 Acknowledgments

- Inspired by osTicket
- TinyMCE for rich text editing
- Chart.js for analytics
- Font Awesome for icons
- The PHP and MySQL communities

---

## 📊 Project Statistics

- **Lines of Code**: ~50,000+
- **Files**: 100+
- **Database Tables**: 25+
- **Features**: 18 major features
- **Permissions**: 60+ granular permissions
- **Documentation**: 50+ documentation files

---

## 🔄 Changelog

### Version 1.0.0 (Current)
- ✅ Complete RBAC system with 60+ permissions
- ✅ Ticket merging functionality
- ✅ GDPR-compliant anonymization
- ✅ Trending issues detection
- ✅ Auto-priority assignment
- ✅ Mobile-responsive design
- ✅ Rich text editor with CDN fallback
- ✅ Comprehensive activity logging
- ✅ Password reset system
- ✅ Notification system
- ✅ Department management
- ✅ Help topic routing
- ✅ SLA management
- ✅ Analytics dashboard

---

**Last Updated**: November 3, 2025  
**Document Version**: 1.0  
**Maintained By**: Development Team
