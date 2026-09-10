<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Helpdesk Ticketing System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .login-container h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #666;
            user-select: none;
        }

        .toggle-password:hover {
            color: #333;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.1);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .login-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            body {
                height: auto;
                min-height: 100vh;
                padding: 40px 20px;
                align-items: flex-start;
            }

            .login-container {
                padding: 35px;
                max-width: 380px;
                margin-top: 50px;
            }

            .login-container h1 {
                font-size: 26px;
                margin-bottom: 25px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .form-group label {
                font-size: 13px;
                margin-bottom: 6px;
            }

            .form-group input {
                padding: 11px;
                font-size: 13px;
            }

            .btn {
                padding: 11px;
                font-size: 15px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            body {
                height: auto;
                min-height: 100vh;
                padding: 30px 15px;
                align-items: flex-start;
                padding-top: 60px;
            }

            .login-container {
                padding: 25px;
                max-width: 100%;
                border-radius: 8px;
            }

            .login-container h1 {
                font-size: 24px;
                margin-bottom: 20px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .form-group label {
                font-size: 12px;
                margin-bottom: 5px;
            }

            .form-group input {
                padding: 10px;
                font-size: 13px;
            }

            .btn {
                padding: 10px;
                font-size: 14px;
            }

            .alert {
                padding: 10px;
                font-size: 12px;
                margin-bottom: 15px;
            }

            .login-footer {
                margin-top: 15px;
                font-size: 12px;
            }

            .login-footer a {
                font-size: 12px;
            }
        }

        @media (max-width: 479px) {
            body {
                height: auto;
                min-height: 100vh;
                padding: 15px 10px;
                align-items: flex-start;
                padding-top: 30px;
            }

            .login-container {
                padding: 15px;
                max-width: 100%;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                margin-top: 20px;
            }

            .login-container h1 {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .form-group {
                margin-bottom: 12px;
            }

            .form-group label {
                font-size: 11px;
                margin-bottom: 4px;
            }

            .form-group input {
                padding: 10px;
                font-size: 13px;
                border-radius: 4px;
            }

            .btn {
                padding: 10px;
                font-size: 12px;
                border-radius: 4px;
            }

            .alert {
                padding: 10px;
                font-size: 11px;
                margin-bottom: 12px;
                border-radius: 4px;
            }

            .login-footer {
                margin-top: 12px;
                font-size: 11px;
            }

            .login-footer a {
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .login-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .btn,
            .login-footer {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">
</head>

<body>
    <div class="login-container">
        <h1><?php echo APP_NAME; ?></h1>

        <?php if (isset($_SESSION['registration_success'])): ?>
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['registration_success']); 
                unset($_SESSION['registration_success']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['session_expired'])): ?>
            <div class="alert alert-danger">
                <strong>⏱️ Session Expired:</strong> <?php 
                echo htmlspecialchars($_SESSION['session_expired']); 
                unset($_SESSION['session_expired']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error) && !empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo APP_URL; ?>login">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" required>
                    <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
                </div>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <div class="login-footer">
            <!-- Register link is intentionally disabled for this deployment. To enable, replace the span with an anchor tag. -->
            Don't have an account? <span style="color: #bbb; pointer-events: none; cursor: not-allowed; text-decoration: none;">Register here (Disabled)</span>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = event.target;
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = '👁️‍🗨️';
            } else {
                input.type = 'password';
                icon.textContent = '👁️';
            }
        }
    </script>
</body>

</html>
