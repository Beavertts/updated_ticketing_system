<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../config/Email.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Email Service
 * Handle all email sending functionality
 */
class EmailService
{
    private $mailer;
    private $settings;
    
    public function __construct($customSettings = null)
    {
        $this->mailer = new PHPMailer(true);
        
        // Use custom settings or load from database
        if ($customSettings) {
            $this->settings = $customSettings;
        } else {
            $this->loadSettingsFromDatabase();
        }
        
        $this->configureSMTP();
    }
    
    /**
     * Load email settings from database
     */
    private function loadSettingsFromDatabase()
    {
        try {
            require_once __DIR__ . '/../models/EmailSettings.php';
            $emailSettingsModel = new EmailSettings();
            $this->settings = $emailSettingsModel->getActive();
            
            // Fallback to config file if no database settings
            if (!$this->settings) {
                $this->settings = [
                    'smtp_host' => EmailConfig::SMTP_HOST,
                    'smtp_port' => EmailConfig::SMTP_PORT,
                    'smtp_username' => EmailConfig::SMTP_USERNAME,
                    'smtp_password' => EmailConfig::SMTP_PASSWORD,
                    'smtp_encryption' => EmailConfig::SMTP_ENCRYPTION,
                    'from_email' => EmailConfig::FROM_EMAIL,
                    'from_name' => EmailConfig::FROM_NAME,
                    'reply_to_email' => EmailConfig::REPLY_TO_EMAIL,
                    'reply_to_name' => EmailConfig::REPLY_TO_NAME,
                    'test_mode' => false
                ];
            }
        } catch (\Throwable $e) {
            error_log("Failed to load email settings from database: " . $e->getMessage());
            // Fallback to config file
            $this->settings = [
                'smtp_host' => EmailConfig::SMTP_HOST,
                'smtp_port' => EmailConfig::SMTP_PORT,
                'smtp_username' => EmailConfig::SMTP_USERNAME,
                'smtp_password' => EmailConfig::SMTP_PASSWORD,
                'smtp_encryption' => EmailConfig::SMTP_ENCRYPTION,
                'from_email' => EmailConfig::FROM_EMAIL,
                'from_name' => EmailConfig::FROM_NAME,
                'reply_to_email' => EmailConfig::REPLY_TO_EMAIL,
                'reply_to_name' => EmailConfig::REPLY_TO_NAME,
                'test_mode' => false
            ];
        }
    }
    
    /**
     * Configure SMTP settings
     */
    private function configureSMTP()
    {
        try {
            $isMailHog = stripos($this->settings['provider_name'] ?? '', 'mailhog') !== false
                || ((int) ($this->settings['smtp_port'] ?? 0) === 1025
                    && in_array(strtolower((string) ($this->settings['smtp_host'] ?? '')), ['localhost', '127.0.0.1'], true));

            // Check if in test mode (don't send real emails)
            if (isset($this->settings['test_mode']) && $this->settings['test_mode']) {
                $this->mailer->SMTPDebug = 0;
                error_log("Email service in TEST MODE - emails will not be sent");
            }
            
            // Server settings
            $this->mailer->isSMTP();
            $this->mailer->Host = $this->settings['smtp_host'];
            $this->mailer->Port = $this->settings['smtp_port'];
            
            if (!$isMailHog && !empty($this->settings['smtp_username']) && !empty($this->settings['smtp_password'])) {
                $this->mailer->SMTPAuth = true;
                $this->mailer->Username = $this->settings['smtp_username'];
                $this->mailer->Password = $this->settings['smtp_password'];
            } else {
                $this->mailer->SMTPAuth = false;
            }
            
            if (!$isMailHog && !empty($this->settings['smtp_encryption']) && $this->settings['smtp_encryption'] !== 'none') {
                $this->mailer->SMTPSecure = $this->settings['smtp_encryption'];
            } else {
                $this->mailer->SMTPSecure = false;
            }
            
            // Debug mode
            if (EmailConfig::DEBUG_MODE) {
                $this->mailer->SMTPDebug = 0; // 0 = off, 2 = detailed
            }
            
            // Default sender
            $this->mailer->setFrom($this->settings['from_email'], $this->settings['from_name']);
            
            $replyToEmail = $this->settings['reply_to_email'] ?? $this->settings['from_email'];
            $replyToName = $this->settings['reply_to_name'] ?? $this->settings['from_name'];
            $this->mailer->addReplyTo($replyToEmail, $replyToName);
            
            // HTML email
            $this->mailer->isHTML(true);
            $this->mailer->CharSet = 'UTF-8';
            
        } catch (Exception $e) {
            error_log("Email configuration error: " . $e->getMessage());
        }
    }
    
    /**
     * Send new ticket notification to agents
     */
    public function sendNewTicketNotification($ticket, $agentEmails)
    {
        if (!EmailConfig::ENABLE_EMAIL || empty($agentEmails)) {
            return false;
        }
        
        try {
            $this->mailer->clearAddresses();
            
            foreach ($agentEmails as $email) {
                $this->mailer->addAddress($email);
            }
            
            $this->mailer->Subject = "New Ticket #{$ticket['ticket_number']}: {$ticket['title']}";
            $this->mailer->Body = $this->getNewTicketEmailTemplate($ticket);
            $this->mailer->AltBody = $this->toPlainText($this->mailer->Body);
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Failed to send new ticket notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send ticket assignment notification to agent
     */
    public function sendTicketAssignmentNotification($ticket, $agentEmail, $agentName)
    {
        if (!EmailConfig::ENABLE_EMAIL || empty($agentEmail)) {
            return false;
        }
        
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($agentEmail, $agentName);
            
            $this->mailer->Subject = "Ticket Assigned: #{$ticket['ticket_number']} - {$ticket['title']}";
            $this->mailer->Body = $this->getAssignmentEmailTemplate($ticket, $agentName);
            $this->mailer->AltBody = $this->toPlainText($this->mailer->Body);
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Failed to send assignment notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send reply notification to user
     */
    public function sendReplyNotification($ticket, $userEmail, $userName, $replyMessage)
    {
        if (!EmailConfig::ENABLE_EMAIL || empty($userEmail)) {
            return false;
        }
        
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($userEmail, $userName);
            
            $this->mailer->Subject = "Reply to Ticket #{$ticket['ticket_number']}: {$ticket['title']}";
            $this->mailer->Body = $this->getReplyEmailTemplate($ticket, $userName, $replyMessage);
            $this->mailer->AltBody = $this->toPlainText($this->mailer->Body);
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Failed to send reply notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send status change notification
     */
    public function sendStatusChangeNotification($ticket, $userEmail, $userName, $oldStatus, $newStatus)
    {
        if (!EmailConfig::ENABLE_EMAIL || empty($userEmail)) {
            return false;
        }
        
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($userEmail, $userName);
            
            $this->mailer->Subject = "Ticket #{$ticket['ticket_number']} Status Updated: {$newStatus}";
            $this->mailer->Body = $this->getStatusChangeEmailTemplate($ticket, $userName, $oldStatus, $newStatus);
            $this->mailer->AltBody = $this->toPlainText($this->mailer->Body);
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Failed to send status change notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send ticket creation confirmation to user
     */
    public function sendTicketCreationConfirmation($ticket, $userEmail, $userName, $passwordSetupLink = null)
    {
        if (!EmailConfig::ENABLE_EMAIL || empty($userEmail)) {
            return false;
        }
        
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($userEmail, $userName);
            
            $this->mailer->Subject = "Ticket Created: #{$ticket['ticket_number']} - {$ticket['title']}";
            $this->mailer->Body = $this->getTicketCreationEmailTemplate($ticket, $userName, $passwordSetupLink);
            $this->mailer->AltBody = $this->toPlainText($this->mailer->Body);
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Failed to send ticket creation confirmation: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send ticket closure notification to user
     */
    public function sendTicketClosureNotification($ticket, $userEmail, $userName, $resolution = '')
    {
        if (!EmailConfig::ENABLE_EMAIL || empty($userEmail)) {
            return false;
        }
        
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($userEmail, $userName);
            
            $this->mailer->Subject = "Ticket Closed: #{$ticket['ticket_number']} - {$ticket['title']}";
            $this->mailer->Body = $this->getTicketClosureEmailTemplate($ticket, $userName, $resolution);
            $this->mailer->AltBody = $this->toPlainText($this->mailer->Body);
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Failed to send ticket closure notification: " . $e->getMessage());
            return false;
        }
    }
    
    // ==================== EMAIL TEMPLATES ====================
    
    private function getNewTicketEmailTemplate($ticket)
    {
        $priority = ucfirst($ticket['priority']);
        $priorityColor = $this->getPriorityColor($ticket['priority']);
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .ticket-info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
                .priority-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; color: white; font-weight: bold; background: {$priorityColor}; }
                .button { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; color: #999; font-size: 12px; margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>🎫 New Ticket Received</h2>
                </div>
                <div class='content'>
                    <p>A new support ticket has been created and requires attention.</p>
                    
                    <div class='ticket-info'>
                        <h3>Ticket #{$ticket['ticket_number']}</h3>
                        <p><strong>Subject:</strong> {$ticket['title']}</p>
                        <p><strong>Priority:</strong> <span class='priority-badge'>{$priority}</span></p>
                        <p><strong>Category:</strong> {$ticket['category']}</p>
                        <p><strong>Status:</strong> " . ucfirst($ticket['status']) . "</p>
                        <p><strong>Description:</strong></p>
                        <p style='background: #f5f5f5; padding: 15px; border-left: 4px solid #667eea;'>" . nl2br(htmlspecialchars($ticket['description'])) . "</p>
                    </div>
                    
                    <a href='" . APP_URL . "admin/view-ticket?id={$ticket['id']}' class='button'>View Ticket</a>
                    
                    <div class='footer'>
                        <p>This is an automated message from " . APP_NAME . "</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getAssignmentEmailTemplate($ticket, $agentName)
    {
        $priority = ucfirst($ticket['priority']);
        $priorityColor = $this->getPriorityColor($ticket['priority']);
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .ticket-info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
                .priority-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; color: white; font-weight: bold; background: {$priorityColor}; }
                .button { display: inline-block; padding: 12px 30px; background: #4facfe; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>📋 Ticket Assigned to You</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$agentName}</strong>,</p>
                    <p>A ticket has been assigned to you.</p>
                    
                    <div class='ticket-info'>
                        <h3>Ticket #{$ticket['ticket_number']}</h3>
                        <p><strong>Subject:</strong> {$ticket['title']}</p>
                        <p><strong>Priority:</strong> <span class='priority-badge'>{$priority}</span></p>
                        <p><strong>Description:</strong></p>
                        <p style='background: #f5f5f5; padding: 15px;'>" . nl2br(htmlspecialchars($ticket['description'])) . "</p>
                    </div>
                    
                    <a href='" . APP_URL . "admin/view-ticket?id={$ticket['id']}' class='button'>View & Respond</a>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getReplyEmailTemplate($ticket, $userName, $replyMessage)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .reply-box { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #f5576c; }
                .button { display: inline-block; padding: 12px 30px; background: #f5576c; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>💬 New Reply on Your Ticket</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$userName}</strong>,</p>
                    <p>You have received a new reply on ticket <strong>#{$ticket['ticket_number']}</strong></p>
                    
                    <div class='reply-box'>
                        <p><strong>Subject:</strong> {$ticket['title']}</p>
                        <hr style='border: none; border-top: 1px solid #eee; margin: 15px 0;'>
                        <p><strong>Reply:</strong></p>
                        <p>" . nl2br(htmlspecialchars($replyMessage)) . "</p>
                    </div>
                    
                    <a href='" . APP_URL . "guest/view-ticket-status' class='button'>View Full Conversation</a>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getStatusChangeEmailTemplate($ticket, $userName, $oldStatus, $newStatus)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .status-change { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
                .status-badge { display: inline-block; padding: 8px 20px; border-radius: 20px; font-weight: bold; margin: 0 10px; }
                .button { display: inline-block; padding: 12px 30px; background: #fa709a; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>📊 Ticket Status Updated</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$userName}</strong>,</p>
                    <p>The status of your ticket has been updated.</p>
                    
                    <div class='status-change'>
                        <h3>Ticket #{$ticket['ticket_number']}</h3>
                        <p><strong>{$ticket['title']}</strong></p>
                        <p style='margin: 20px 0;'>
                            <span class='status-badge' style='background: #95a5a6; color: white;'>" . ucfirst($oldStatus) . "</span>
                            →
                            <span class='status-badge' style='background: #27ae60; color: white;'>" . ucfirst($newStatus) . "</span>
                        </p>
                    </div>
                    
                    <a href='" . APP_URL . "guest/view-ticket-status' class='button'>View Ticket</a>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getTicketCreationEmailTemplate($ticket, $userName, $passwordSetupLink = null)
    {
        $ticketNumber = htmlspecialchars((string) ($ticket['ticket_number'] ?? ''), ENT_QUOTES, 'UTF-8');
        $safeUserName = htmlspecialchars((string) $userName, ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars((string) ($ticket['title'] ?? ''), ENT_QUOTES, 'UTF-8');
        $status = htmlspecialchars(ucfirst(str_replace('_', ' ', (string) ($ticket['status'] ?? 'open'))), ENT_QUOTES, 'UTF-8');
        $priorityName = (string) ($ticket['priority'] ?? 'medium');
        $priority = htmlspecialchars(ucfirst($priorityName), ENT_QUOTES, 'UTF-8');
        $priorityColor = htmlspecialchars($this->getPriorityColor($priorityName), ENT_QUOTES, 'UTF-8');
        $accountSetupSection = $passwordSetupLink ? "
                    <div class='account-box'>
                        <h3>Create your helpdesk account</h3>
                        <p>Set a password to sign in and view all your tickets in one place.</p>
                        <a href='" . htmlspecialchars($passwordSetupLink, ENT_QUOTES, 'UTF-8') . "' class='account-button'>Create Account Password</a>
                        <p class='expiry-note'>This secure link expires in 24 hours and can only be used once.</p>
                    </div>
                    " : '';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .ticket-info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
                .priority-badge { display: inline-block; padding: 5px 15px; border-radius: 20px; color: white; font-weight: bold; background: {$priorityColor}; }
                .highlight { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; }
                .button { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .account-box { background: #e8f5f3; padding: 20px; margin: 20px 0; border-left: 4px solid #0f766e; }
                .account-box h3 { color: #115e59; margin: 0 0 8px; }
                .account-button { display: inline-block; padding: 12px 24px; background: #0f766e; color: white; text-decoration: none; font-weight: bold; }
                .expiry-note { color: #64748b; font-size: 12px; margin: 12px 0 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>✅ Ticket Created Successfully</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$safeUserName}</strong>,</p>
                    <p>Your support ticket has been created successfully. Our team will respond as soon as possible.</p>
                    
                    <div class='ticket-info'>
                        <h3>Ticket #{$ticketNumber}</h3>
                        <p><strong>Subject:</strong> {$title}</p>
                        <p><strong>Priority:</strong> <span class='priority-badge'>{$priority}</span></p>
                        <p><strong>Status:</strong> {$status}</p>
                    </div>
                    
                    <div class='highlight'>
                        <strong>📌 Keep this ticket number for your reference:</strong> #{$ticketNumber}
                    </div>

                    {$accountSetupSection}
                    
                    <a href='" . APP_URL . "guest/view-ticket-status' class='button'>Track Your Ticket</a>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getTicketClosureEmailTemplate($ticket, $userName, $resolution)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .ticket-info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #38ef7d; }
                .resolution-box { background: #e8f8f5; padding: 15px; border-radius: 8px; margin: 20px 0; }
                .cta-box { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; border-radius: 8px; margin: 20px 0; text-align: center; }
                .button { display: inline-block; padding: 12px 30px; background: white; color: #667eea; text-decoration: none; border-radius: 5px; margin-top: 15px; font-weight: bold; }
                .secondary-button { display: inline-block; padding: 12px 30px; background: #11998e; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>✅ Ticket Closed</h2>
                </div>
                <div class='content'>
                    <p>Hello <strong>{$userName}</strong>,</p>
                    <p>Your support ticket has been closed by our team.</p>
                    
                    <div class='ticket-info'>
                        <h3>Ticket #{$ticket['ticket_number']}</h3>
                        <p><strong>Subject:</strong> {$ticket['title']}</p>
                        <p><strong>Status:</strong> <span style='color: #11998e; font-weight: bold;'>Closed</span></p>
                    </div>
                    " . (!empty($resolution) ? "
                    <div class='resolution-box'>
                        <h4 style='margin-top: 0; color: #11998e;'>Resolution Notes:</h4>
                        <p>" . nl2br(htmlspecialchars($resolution)) . "</p>
                    </div>
                    " : "") . "
                    
                    <div class='cta-box'>
                        <h3 style='margin-top: 0;'>Need More Help? 🤝</h3>
                        <p>We're always here to assist you! If you have any other questions or need further support, feel free to create a new ticket.</p>
                        <a href='" . APP_URL . "guest/create-ticket' class='button'>Create New Ticket</a>
                    </div>
                    
                    <a href='" . APP_URL . "guest/view-ticket-status' class='secondary-button'>View Ticket History</a>
                    
                    <p style='margin-top: 30px; color: #666; font-size: 14px;'>Thank you for contacting our support team. We appreciate your patience!</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getPriorityColor($priority)
    {
        $colors = [
            'low' => '#2ecc71',
            'medium' => '#f39c12',
            'high' => '#e74c3c',
            'urgent' => '#c0392b'
        ];
        return $colors[strtolower($priority)] ?? '#95a5a6';
    }

    /**
     * Send password reset link email
     */
    public function sendPasswordResetLink($userEmail, $userName, $resetLink, $expiresAt)
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($userEmail, $userName);
            
            $this->mailer->Subject = 'Password Reset Request - ' . APP_NAME;
            $this->mailer->isHTML(true);
            
            $expiresFormatted = date('F j, Y \a\t g:i A', strtotime($expiresAt));
            
            $this->mailer->Body = $this->getPasswordResetTemplate($userName, $resetLink, $expiresFormatted);
            $this->mailer->AltBody = $this->toPlainText($this->mailer->Body);
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Password reset email error: " . $this->mailer->ErrorInfo);
            throw $e;
        }
    }

    private function toPlainText($html)
    {
        $html = preg_replace_callback(
            '/<a\b[^>]*href=[\'\"]([^\'\"]+)[\'\"][^>]*>(.*?)<\/a>/is',
            static function ($match) {
                $label = trim(strip_tags($match[2]));
                $url = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');

                return $label . ":\n" . $url;
            },
            $html
        );
        $text = preg_replace('/<(style|script)\b[^>]*>.*?<\/\1>/is', '', $html);
        $text = strip_tags($text ?? $html);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/\R{3,}/', "\n\n", $text);

        return trim($text);
    }

    /**
     * Password reset email template
     */
    private function getPasswordResetTemplate($userName, $resetLink, $expiresAt)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
                .header h1 { margin: 0; font-size: 28px; }
                .content { padding: 30px; }
                .content h2 { color: #333; margin-top: 0; }
                .reset-button { display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; padding: 15px 40px; border-radius: 5px; font-weight: bold; font-size: 16px; margin: 20px 0; }
                .reset-button:hover { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); }
                .info-box { background: #f8f9fa; border-left: 4px solid #667eea; padding: 15px; margin: 20px 0; border-radius: 4px; }
                .warning { background: #fff3cd; border-left: 4px solid #f39c12; padding: 15px; margin: 20px 0; border-radius: 4px; color: #856404; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 14px; color: #666; }
                .link { word-break: break-all; background: #f1f3f5; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 13px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🔐 Password Reset Request</h1>
                </div>
                <div class='content'>
                    <h2>Hello " . htmlspecialchars($userName) . ",</h2>
                    <p>We received a request to reset your password for your " . APP_NAME . " account. An administrator has initiated this password reset on your behalf.</p>
                    
                    <div class='info-box'>
                        <p><strong>⏰ Link Expires:</strong> " . htmlspecialchars($expiresAt) . "</p>
                    </div>
                    
                    <p>Click the button below to reset your password:</p>
                    
                    <div style='text-align: center;'>
                        <a href='" . htmlspecialchars($resetLink) . "' class='reset-button'>Reset My Password</a>
                    </div>
                    
                    <p style='margin-top: 30px;'>If the button doesn't work, copy and paste this link into your browser:</p>
                    <div class='link'>" . htmlspecialchars($resetLink) . "</div>
                    
                    <div class='warning'>
                        <p style='margin: 0;'><strong>⚠️ Security Notice:</strong></p>
                        <ul style='margin: 10px 0 0 20px; padding: 0;'>
                            <li>This link will expire in 24 hours</li>
                            <li>The link can only be used once</li>
                            <li>If you didn't expect this email, please ignore it or contact your administrator</li>
                        </ul>
                    </div>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                    <p style='margin-top: 10px; font-size: 12px; color: #999;'>This is an automated message, please do not reply to this email.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}
