<?php

/**
 * Email Configuration
 * Configure SMTP settings for sending emails
 */
class EmailConfig
{
    // SMTP Settings for MailHog (Development)
    const SMTP_HOST = 'localhost';
    const SMTP_PORT = 1025;
    const SMTP_USERNAME = null;
    const SMTP_PASSWORD = null;
    const SMTP_ENCRYPTION = null; // MailHog doesn't use encryption
    
    // Email Settings
    const FROM_EMAIL = 'noreply@ticketing-system.local';
    const FROM_NAME = 'Ticketing System';
    const REPLY_TO_EMAIL = 'support@ticketing-system.local';
    const REPLY_TO_NAME = 'Support Team';
    
    // Email Features
    const ENABLE_EMAIL = true; // Set to false to disable all emails
    const DEBUG_MODE = true; // Show detailed SMTP errors
    
    /**
     * Production SMTP Settings (uncomment and configure for live server)
     */
    /*
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_PORT = 587;
    const SMTP_USERNAME = 'your-email@gmail.com';
    const SMTP_PASSWORD = 'your-app-password';
    const SMTP_ENCRYPTION = 'tls';
    const FROM_EMAIL = 'your-email@gmail.com';
    const FROM_NAME = 'Your Ticketing System';
    */
}
