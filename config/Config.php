<?php

/**
 * Application Configuration
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ticketing_system');

// Application URLs
define('SITE_URL', 'http://localhost/ticketing_system/');
define('APP_URL', 'http://localhost/ticketing_system/public/');

// Application settings
define('APP_NAME', 'Helpdesk Ticketing System');
define('APP_VERSION', '1.0.0');

// Timezone configuration
date_default_timezone_set('Africa/Accra'); // Ghana timezone (GMT+0)

// Session timeout (in minutes)
define('SESSION_TIMEOUT', 30);

// Upload settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5242880); // 5MB

// Ticket settings
define('TICKET_PER_PAGE', 10);

// Timezone setting
define('APP_TIMEZONE', 'UTC'); // Store all dates in UTC (Universal Time)

// Email settings (for notifications)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'your-email@gmail.com');
define('MAIL_PASS', 'your-password');
define('MAIL_FROM', 'support@helpdesk.local');
define('MAIL_FROM_NAME', 'Helpdesk Support');
