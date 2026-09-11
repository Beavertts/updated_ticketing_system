# Helpdesk Ticketing System

A comprehensive PHP-based helpdesk ticketing system that allows users to create and manage support tickets with an admin panel for ticket and user management.

## Features

### User Features
- User registration and login
- Create new support tickets
- View all personal tickets with status and priority
- View ticket details and history
- Add replies to tickets
- Close resolved tickets
- Dashboard with pagination support

### Admin Features
- Admin dashboard with statistics
- Manage all tickets (view, update status and priority)
- Manage users (view, delete)
- Ticket analytics
- User management

### Security Features
- Password hashing using PHP's `password_hash()`
- Session-based authentication
- Role-based access control (Admin, Agent, User)
- SQL injection prevention with prepared statements
- Input validation and sanitization

## Project Structure

```
ticketing-system/
├── app/
│   ├── controllers/          # Application controllers
│   │   ├── AuthController.php
│   │   ├── TicketController.php
│   │   └── AdminController.php
│   ├── models/               # Database models
│   │   ├── User.php
│   │   ├── Ticket.php
│   │   └── Reply.php
│   ├── views/                # HTML templates
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   ├── user/
│   │   │   └── dashboard.php
│   │   ├── tickets/
│   │   │   ├── create.php
│   │   │   └── view.php
│   │   └── admin/
│   │       ├── dashboard.php
│   │       ├── tickets.php
│   │       └── users.php
│   └── middleware/           # Middleware classes
│       └── Auth.php
├── config/                   # Configuration files
│   ├── Config.php
│   ├── Constants.php
│   └── Database.php
├── database/                 # Database schema
│   └── schema.sql
├── public/                   # Public files
│   ├── index.php             # Main router
│   ├── css/
│   └── js/
└── README.md
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Setup Steps

1. **Create Database**
   - Log into your MySQL server
   - Run the SQL schema from `database/schema.sql`
   ```bash
   mysql -u root -p ticketing_system < database/schema.sql
   ```

2. **Configure Database Connection**
   - Edit `config/Config.php`
   - Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'ticketing_system');
   ```

3. **Configure URLs**
   - Update `SITE_URL` and `APP_URL` in `config/Config.php`
   - Ensure the `.htaccess` file is in the `public/` directory (if using Apache)

4. **Set Permissions**
   - Create `uploads/` directory (if needed)
   - Ensure proper file permissions

## Usage

### Default Credentials

**Admin:**
- Email: `admin@helpdesk.local`
- Password: `admin123`

**Agent:**
- Email: `agent@helpdesk.local`
- Password: `admin123`

**User:**
- Email: `john@example.com`
- Password: `admin123`

### Login
Navigate to `http://your-domain/ticketing-system/public/login` and enter your credentials.

### Creating a Ticket
1. Log in as a regular user or create a ticket as a guest at http://your-domain/ticketing_system/public/guest
2. Click "Create Ticket"
3. Fill in the form with title, description, category, and priority
4. Submit the form

### Managing Tickets
- **View Ticket:** Click "View" on any ticket to see details and replies
- **Add Reply:** Add your response to a ticket
- **Close Ticket:** If resolved, close the ticket from the ticket view

### Admin Operations
1. Log in as admin
2. Access the admin dashboard
3. Manage tickets and users through the admin panel

## Ticket Status
- **Open:** Newly created ticket
- **In Progress:** Support team is working on it
- **Pending:** Waiting for user response
- **Resolved:** Issue has been fixed
- **Closed:** Ticket is completed and closed

## Ticket Priority
- **Low:** Non-urgent issues
- **Medium:** Standard priority
- **High:** Urgent issues
- **Urgent:** Critical issues requiring immediate attention

## Routing

The application uses a simple routing system. All requests are processed through `public/index.php`.

### Available Routes

**Authentication:**
- `/login` - User login
- `/register` - User registration
- `/logout` - User logout

**User Routes:**
- `/dashboard` - User ticket dashboard
- `/create-ticket` - Create new ticket
- `/ticket?id=ID` - View ticket details
- `/add-reply` - Add reply to ticket
- `/close-ticket` - Close ticket

**Admin Routes:**
- `/admin/dashboard` - Admin dashboard
- `/admin/tickets` - Manage tickets
- `/admin/users` - Manage users
- `/admin-update-ticket` - Update ticket
- `/admin-delete-user` - Delete user

## Security Considerations

1. **Always use HTTPS** in production
2. **Keep credentials secure** - Don't hardcode sensitive info
3. **Regular backups** of database
4. **Update PHP** and MySQL regularly
5. **Use prepared statements** - Already implemented
6. **Validate all inputs** - Always sanitize user input
7. **Use environment variables** for sensitive configuration

## Future Enhancements

- Email notifications for ticket updates ---------- done
- File attachment support                ---------- done
- Ticket search and filtering            ---------- done
- User profile management                ---------- done
- Ticket templates                       ---------- done
- Knowledge base                         ---------- done
- Report generation                      ---------- done
- Multi-language support
- API integration

## Troubleshooting

### Database Connection Error
- Check database credentials in `config/Config.php`
- Ensure MySQL server is running
- Verify database exists and schema is loaded

### Login Issues
- Clear browser cookies/cache
- Check if user account exists
- Verify password is correct

### 404 Errors
- Ensure `.htaccess` is in the `public/` directory (Apache)
- Check URL structure matches the routing rules
- Verify `APP_URL` is configured correctly

## Support
For issues or questions, please refer to the inline code documentation or contact your system administrator.

## License
This project is provided as-is for educational and internal use.

---

**Created:** October 2025
**Version:** 1.0.0
