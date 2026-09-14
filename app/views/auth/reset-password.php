<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .reset-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }
        .reset-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .reset-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .reset-header p {
            color: #666;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }
        .strength-bar {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin: 5px 0;
            overflow: hidden;
        }
        .strength-bar-fill {
            height: 100%;
            width: 0;
            transition: width 0.3s, background 0.3s;
        }
        .btn-reset {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn-reset:hover {
            transform: translateY(-2px);
        }
        .btn-reset:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-error {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .back-to-login {
            text-align: center;
            margin-top: 20px;
        }
        .back-to-login a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .back-to-login a:hover {
            text-decoration: underline;
        }
        .requirements {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .requirements ul {
            margin: 10px 0 0 20px;
            padding: 0;
        }
        .requirements li {
            color: #666;
            margin: 5px 0;
        }
        .requirements li.valid {
            color: #2ecc71;
        }
        .icon {
            font-size: 50px;
            color: #667eea;
            margin-bottom: 20px;
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="reset-container">
        <div class="reset-header">
            <i class="fas fa-lock icon"></i>
            <?php $isSetup = ($_GET['mode'] ?? '') === 'setup'; ?>
            <h1><?php echo $isSetup ? 'Create Your Account Password' : 'Reset Your Password'; ?></h1>
            <p><?php echo $isSetup ? 'Set a password to access your ticketing account' : 'Create a new password for your account'; ?></p>
        </div>

        <div id="errorMessage" class="alert alert-error" style="display: none;"></div>
        <div id="successMessage" class="alert alert-success" style="display: none;"></div>

        <?php
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            echo '<div class="alert alert-error">Invalid or missing reset token.</div>';
            echo '<div class="back-to-login"><a href="' . APP_URL . 'login">← Back to Login</a></div>';
        } else {
            // Verify token exists and is not expired
            $db = (new Database())->getConnection();
            $query = "SELECT prt.*, u.email, u.firstname, u.lastname 
                      FROM password_reset_tokens prt
                      JOIN users u ON prt.user_id = u.id
                      WHERE prt.token = :token 
                      AND prt.expires_at > NOW()
                      AND prt.used_at IS NULL";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':token', $token);
            $stmt->execute();
            $resetToken = $stmt->fetch();

            if (!$resetToken) {
                echo '<div class="alert alert-error">';
                echo '<strong>Invalid or Expired Link</strong><br>';
                echo 'This password reset link is either invalid or has expired. Reset links are only valid for 24 hours.';
                echo '</div>';
                echo '<div class="back-to-login"><a href="' . APP_URL . 'login">← Back to Login</a></div>';
            } else {
                ?>
                <div class="alert alert-info">
                    Resetting password for: <strong><?php echo htmlspecialchars($resetToken['email']); ?></strong>
                </div>

                <div class="requirements">
                    <strong>Password Requirements:</strong>
                    <ul id="requirements">
                        <li id="req-length"><i class="fas fa-circle"></i> At least 6 characters</li>
                        <li id="req-match"><i class="fas fa-circle"></i> Passwords must match</li>
                    </ul>
                </div>

                <form id="resetForm">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <?php if ($isSetup): ?>
                    <input type="hidden" name="mode" value="setup">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="new_password" required minlength="6" placeholder="Enter new password">
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-bar-fill" id="strengthBar"></div>
                            </div>
                            <span id="strengthText"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirm_password" required minlength="6" placeholder="Confirm new password">
                    </div>

                    <button type="submit" class="btn-reset" id="submitBtn">
                        <i class="fas fa-check"></i> <?php echo $isSetup ? 'Create Password' : 'Reset Password'; ?>
                    </button>
                </form>

                <div class="back-to-login">
                    <a href="<?php echo APP_URL; ?>login"><i class="fas fa-arrow-left"></i> Back to Login</a>
                </div>
                <?php
            }
        }
        ?>
    </div>

    <script>
        const form = document.getElementById('resetForm');
        const newPassword = document.getElementById('newPassword');
        const confirmPassword = document.getElementById('confirmPassword');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        const errorMessage = document.getElementById('errorMessage');
        const successMessage = document.getElementById('successMessage');

        // Password strength indicator
        if (newPassword) {
            newPassword.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 6) strength++;
                if (password.length >= 10) strength++;
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^a-zA-Z0-9]/.test(password)) strength++;

                const percentage = (strength / 5) * 100;
                strengthBar.style.width = percentage + '%';

                if (strength <= 1) {
                    strengthBar.style.background = '#e74c3c';
                    strengthText.textContent = 'Weak';
                    strengthText.style.color = '#e74c3c';
                } else if (strength <= 3) {
                    strengthBar.style.background = '#f39c12';
                    strengthText.textContent = 'Medium';
                    strengthText.style.color = '#f39c12';
                } else {
                    strengthBar.style.background = '#2ecc71';
                    strengthText.textContent = 'Strong';
                    strengthText.style.color = '#2ecc71';
                }

                checkRequirements();
            });

            confirmPassword.addEventListener('input', checkRequirements);
        }

        function checkRequirements() {
            const pwd = newPassword.value;
            const confirm = confirmPassword.value;

            // Length check
            const lengthReq = document.getElementById('req-length');
            if (pwd.length >= 6) {
                lengthReq.classList.add('valid');
                lengthReq.innerHTML = '<i class="fas fa-check-circle"></i> At least 6 characters';
            } else {
                lengthReq.classList.remove('valid');
                lengthReq.innerHTML = '<i class="fas fa-circle"></i> At least 6 characters';
            }

            // Match check
            const matchReq = document.getElementById('req-match');
            if (pwd && confirm && pwd === confirm) {
                matchReq.classList.add('valid');
                matchReq.innerHTML = '<i class="fas fa-check-circle"></i> Passwords must match';
            } else {
                matchReq.classList.remove('valid');
                matchReq.innerHTML = '<i class="fas fa-circle"></i> Passwords must match';
            }
        }

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const newPwd = newPassword.value;
                const confirmPwd = confirmPassword.value;

                // Validation
                if (newPwd.length < 6) {
                    showError('Password must be at least 6 characters long');
                    return;
                }

                if (newPwd !== confirmPwd) {
                    showError('Passwords do not match');
                    return;
                }

                // Submit form
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resetting...';

                const formData = new FormData(form);

                fetch('<?php echo APP_URL; ?>reset-password-submit', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSuccess('Password reset successfully! Redirecting to login...');
                        setTimeout(() => {
                            window.location.href = '<?php echo APP_URL; ?>login';
                        }, 2000);
                    } else {
                        showError(data.message || 'Failed to reset password');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-check"></i> Reset Password';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('An error occurred. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Reset Password';
                });
            });
        }

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
            successMessage.style.display = 'none';
        }

        function showSuccess(message) {
            successMessage.textContent = message;
            successMessage.style.display = 'block';
            errorMessage.style.display = 'none';
        }
    </script>
</body>
</html>
