<?php
/**
 * Email Test Page
 * Test email sending with MailHog
 */

session_start();
require_once('../config/Config.php');
require_once('../config/Constants.php');
require_once('../config/Database.php');
require_once('../app/config/Email.php');
require_once('../app/services/EmailService.php');

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailService = new EmailService();
    
    // Test ticket data
    $testTicket = [
        'id' => 999,
        'ticket_number' => 'TKT-TEST-001',
        'title' => 'Test Email Functionality',
        'description' => 'This is a test email to verify MailHog integration is working correctly.',
        'priority' => 'high',
        'status' => 'open',
        'category' => 'Technical Support'
    ];
    
    $testEmail = $_POST['test_email'] ?? 'test@example.com';
    
    // Send test email
    try {
        $result = $emailService->sendTicketCreationConfirmation($testTicket, $testEmail, 'Test User');
        
        if ($result) {
            $success = true;
            $message = '✅ Test email sent successfully! Check MailHog at http://localhost:8025';
        } else {
            $message = '❌ Failed to send email. Check error logs.';
        }
    } catch (Exception $e) {
        $message = '❌ Error: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Test - MailHog</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #999;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .info-box {
            background: #f0f7ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .info-box h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .info-box ul {
            margin-left: 20px;
            color: #666;
            font-size: 14px;
            line-height: 1.8;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }
        input[type="email"]:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .link {
            display: inline-block;
            margin-top: 15px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .link:hover {
            text-decoration: underline;
        }
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status.running { background: #d4edda; color: #155724; }
        .status.stopped { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📧 Email System Test</h1>
        <p class="subtitle">Test email integration with MailHog</p>
        
        <div class="info-box">
            <h3>📌 Before Testing:</h3>
            <ul>
                <li>Make sure MailHog is running: <code>C:\mailhog\mailhog.exe</code></li>
                <li>MailHog SMTP server: <strong>localhost:1025</strong></li>
                <li>MailHog Web UI: <a href="http://localhost:8025" target="_blank">http://localhost:8025</a></li>
            </ul>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
                <?php if ($success): ?>
                    <br><a href="http://localhost:8025" target="_blank" class="link">🔗 Open MailHog Interface</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="test_email">Test Email Address</label>
                <input type="email" id="test_email" name="test_email" value="test@example.com" required>
                <small style="color: #666; font-size: 12px;">Any email address works - MailHog will capture it</small>
            </div>
            
            <button type="submit" class="btn">🚀 Send Test Email</button>
        </form>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center;">
            <a href="<?php echo APP_URL; ?>admin/dashboard" class="link">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
