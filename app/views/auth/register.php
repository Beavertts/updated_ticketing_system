<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Helpdesk Ticketing System</title>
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
            min-height: 100vh;
            padding: 20px;
        }

        .register-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }

        .register-container h1 {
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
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
            margin-top: 10px;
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

        .register-footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .register-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        ul {
            padding-left: 20px;
        }

        ul li {
            color: #721c24;
            margin-bottom: 5px;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            .register-container {
                padding: 35px;
                max-width: 420px;
            }

            .register-container h1 {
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

            .form-row {
                gap: 12px;
            }

            .btn {
                padding: 11px;
                font-size: 15px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            body {
                padding: 15px;
                align-items: flex-start;
                padding-top: 40px;
            }

            .register-container {
                padding: 25px;
                max-width: 100%;
                border-radius: 8px;
            }

            .register-container h1 {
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

            .form-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .btn {
                padding: 10px;
                font-size: 14px;
                margin-top: 8px;
            }

            .alert {
                padding: 10px;
                font-size: 12px;
                margin-bottom: 15px;
            }

            .register-footer {
                margin-top: 15px;
                font-size: 12px;
            }

            .register-footer a {
                font-size: 12px;
            }

            ul {
                padding-left: 18px;
            }

            ul li {
                font-size: 12px;
                margin-bottom: 4px;
            }
        }

        @media (max-width: 479px) {
            body {
                padding: 10px;
                align-items: flex-start;
                padding-top: 20px;
            }

            .register-container {
                padding: 15px;
                max-width: 100%;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                margin-top: 15px;
            }

            .register-container h1 {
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

            .form-row {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .btn {
                padding: 10px;
                font-size: 12px;
                margin-top: 6px;
                border-radius: 4px;
            }

            .alert {
                padding: 10px;
                font-size: 11px;
                margin-bottom: 12px;
                border-radius: 4px;
            }

            .register-footer {
                margin-top: 12px;
                font-size: 11px;
            }

            .register-footer a {
                font-size: 11px;
            }

            ul {
                padding-left: 16px;
            }

            ul li {
                font-size: 11px;
                margin-bottom: 3px;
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

            .register-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .btn,
            .register-footer {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>

<body>
    <div class="register-container">
        <h1><?php echo APP_NAME; ?></h1>

        <?php if (isset($success) && !empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo APP_URL; ?>register">
            <div class="form-row">
                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" id="firstname" name="firstname" required value="<?php echo isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" id="lastname" name="lastname" required value="<?php echo isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : ''; ?>">
                </div>
            </div>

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

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <div class="password-wrapper">
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <span class="toggle-password" onclick="togglePassword('confirm_password')">👁️</span>
                </div>
            </div>

            <button type="submit" class="btn">Register</button>
        </form>

        <div class="register-footer">
            Already have an account? <a href="<?php echo APP_URL; ?>login">Login here</a>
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
