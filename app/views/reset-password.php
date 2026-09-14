<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - <?php echo APP_NAME ?? 'Ticketing System'; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #999;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .password-requirements {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 5px;
            font-size: 12px;
            color: #666;
            margin-top: 8px;
            line-height: 1.6;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #764ba2;
        }

        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .text-center {
            text-align: center;
            margin-top: 20px;
        }

        .text-center a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .text-center a:hover {
            text-decoration: underline;
        }

        .loading {
            display: none;
            text-align: center;
            color: #667eea;
            margin-top: 10px;
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>

<body>
    <div class="container">
        <h1>Reset Your Password</h1>
        <p class="subtitle">Enter your new password below</p>

        <?php
        // Load configuration
        if (!defined('APP_URL')) {
            require_once($_SERVER['DOCUMENT_ROOT'] . '/ticketing_system/config/Config.php');
            require_once($_SERVER['DOCUMENT_ROOT'] . '/ticketing_system/config/Database.php');
            require_once($_SERVER['DOCUMENT_ROOT'] . '/ticketing_system/app/models/User.php');
        }

        $message = '';
        $messageType = '';
        $showForm = true;
        $token = $_GET['token'] ?? null;
        $userId = $_GET['id'] ?? null;

        if (!$token || !$userId) {
            $message = 'Invalid reset link. Please check your email or contact the administrator.';
            $messageType = 'error';
            $showForm = false;
        } else {
            // Verify token
            $userModel = new User();
            $user = $userModel->findById($userId);

            if (!$user) {
                $message = 'User not found. Please contact the administrator.';
                $messageType = 'error';
                $showForm = false;
            } elseif (empty($user['reset_token']) || $user['reset_token'] !== $token) {
                $message = 'Invalid reset token. The link may have expired or been used already.';
                $messageType = 'error';
                $showForm = false;
            } elseif ($user['reset_token_expires'] && strtotime($user['reset_token_expires']) < time()) {
                $message = 'This password reset link has expired. Please request a new one from your administrator.';
                $messageType = 'error';
                $showForm = false;
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $showForm) {
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                if (!$password || !$confirmPassword) {
                    $message = 'Please enter both password fields.';
                    $messageType = 'error';
                } elseif ($password !== $confirmPassword) {
                    $message = 'Passwords do not match.';
                    $messageType = 'error';
                } elseif (strlen($password) < 6) {
                    $message = 'Password must be at least 6 characters.';
                    $messageType = 'error';
                } else {
                    // Update password and clear reset token
                    $updateData = [
                        'firstname' => $user['firstname'],
                        'lastname' => $user['lastname'],
                        'email' => $user['email'],
                        'password' => $password,
                        'role' => $user['role'],
                        'reset_token' => null,
                        'reset_token_expires' => null
                    ];

                    if ($userModel->update($userId, $updateData)) {
                        $message = 'Password reset successfully! You can now log in with your new password.';
                        $messageType = 'success';
                        $showForm = false;
                    } else {
                        $message = 'Failed to reset password. Please try again.';
                        $messageType = 'error';
                    }
                }
            }
        }
        ?>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($showForm): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your new password" required>
                    <div class="password-requirements">
                        • Minimum 6 characters<br>
                        • Use a mix of uppercase, lowercase, and numbers for better security
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                </div>

                <button type="submit" class="btn">Reset Password</button>
                <div class="loading" id="loading">Resetting password...</div>
            </form>
        <?php endif; ?>

        <div class="text-center">
            <a href="<?php echo APP_URL ?? '/ticketing_system/public/'; ?>login">Back to Login</a>
        </div>
    </div>

    <script>
        document.querySelector('form')?.addEventListener('submit', function() {
            document.getElementById('loading').style.display = 'block';
        });
    </script>
</body>

</html>
