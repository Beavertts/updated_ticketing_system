<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Debug</title>
    <style>
        body {
            font-family: monospace;
            background: #1e1e1e;
            color: #00ff00;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #0d0d0d;
            padding: 20px;
            border: 1px solid #333;
            border-radius: 4px;
        }
        h1 { color: #00ff00; }
        .section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #333;
            border-radius: 4px;
            background: #1a1a1a;
        }
        .logged-in { color: #00ff00; }
        .logged-out { color: #ff0000; }
        .value { color: #ffff00; }
        pre {
            background: #0d0d0d;
            padding: 10px;
            border-left: 3px solid #00ff00;
            overflow-x: auto;
        }
        .info { color: #00aaff; }
        .warning { color: #ffaa00; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Session Debug Information</h1>
        
        <div class="section">
            <h2>Session Status</h2>
            <?php if (isset($_SESSION['user_id'])): ?>
                <p class="logged-in">✓ USER IS LOGGED IN</p>
                <p>
                    <strong>User ID:</strong> <span class="value"><?php echo $_SESSION['user_id']; ?></span><br>
                    <strong>Email:</strong> <span class="value"><?php echo $_SESSION['user_email']; ?></span><br>
                    <strong>Name:</strong> <span class="value"><?php echo $_SESSION['user_name']; ?></span><br>
                    <strong>Role:</strong> <span class="value"><?php echo strtoupper($_SESSION['user_role']); ?></span>
                </p>
            <?php else: ?>
                <p class="logged-out">✗ USER IS NOT LOGGED IN</p>
                <p><span class="info">Session exists but no user data. Visit /login to authenticate.</span></p>
            <?php endif; ?>
        </div>
        
        <div class="section">
            <h2>Full Session Data</h2>
            <pre><?php var_dump($_SESSION); ?></pre>
        </div>
        
        <div class="section">
            <h2>Session Info</h2>
            <p>
                <strong>Session ID:</strong> <span class="value"><?php echo session_id(); ?></span><br>
                <strong>Session Name:</strong> <span class="value"><?php echo session_name(); ?></span><br>
                <strong>Status:</strong> <span class="value"><?php echo session_status() === PHP_SESSION_ACTIVE ? 'ACTIVE' : 'INACTIVE'; ?></span><br>
                <strong>Save Path:</strong> <span class="value"><?php echo session_save_path(); ?></span>
            </p>
        </div>
        
        <div class="section">
            <h2>Browser Session Data</h2>
            <pre><?php var_dump($_COOKIE); ?></pre>
        </div>
        
        <div class="section">
            <h2>Quick Links</h2>
            <?php if (isset($_SESSION['user_id'])): ?>
                <p>
                    <a href="http://localhost/ticketing-system/public/logout" style="color: #00ffff;">→ Logout</a><br>
                    <a href="http://localhost/ticketing-system/public/admin/dashboard" style="color: #00ffff;">→ Dashboard</a>
                </p>
            <?php else: ?>
                <p>
                    <a href="http://localhost/ticketing-system/public/login" style="color: #00ffff;">→ Go to Login</a><br>
                    <a href="http://localhost/ticketing-system/public/register" style="color: #00ffff;">→ Register New User</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
