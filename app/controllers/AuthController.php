<?php

/**
 * Authentication Controller
 */
class AuthController
{
    /**
     * Show login page
     */
    public function login()
    {
        include '../app/views/auth/login.php';
    }

    /**
     * Process login
     */
    public function handleLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Email and password are required';
                include '../app/views/auth/login.php';
                return;
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $updateData = [];
                if (User::hasGuestNameMarker($user) && User::cleanGuestName($user)) {
                    $updateData['firstname'] = $user['firstname'];
                    $updateData['lastname'] = $user['lastname'];
                }
                if (!empty($user['guest_origin']) && empty($user['guest_converted_at'])) {
                    $updateData['guest_converted_at'] = date('Y-m-d H:i:s');
                }
                if (!empty($updateData)) {
                    $userModel->update($user['id'], $updateData);
                }
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['firstname'] . ' ' . $user['lastname'];
                $_SESSION['firstname'] = $user['firstname'];
                $_SESSION['lastname'] = $user['lastname'];
                $_SESSION['LAST_ACTIVITY'] = time(); // Set initial activity timestamp
                
                // Log successful login
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'ticket_id' => null,
                    'user_id' => $user['id'],
                    'action' => 'login_success',
                    'description' => 'User ' . $user['email'] . ' logged in successfully',
                    'old_value' => null,
                    'new_value' => 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')
                ]);

                // Redirect based on role - all users go to admin dashboard
                if ($user['role'] === ROLE_ADMIN || $user['role'] === ROLE_AGENT) {
                    header('Location: ' . APP_URL . 'admin/dashboard');
                } else {
                    header('Location: ' . APP_URL . 'dashboard');
                }
                exit;
            } else {
                // Log failed login attempt
                $activityLog = new ActivityLog();
                $activityLog->create([
                    'ticket_id' => null,
                    'user_id' => $user ? $user['id'] : null,
                    'action' => 'login_failed',
                    'description' => 'Failed login attempt for email: ' . $email,
                    'old_value' => null,
                    'new_value' => 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')
                ]);
                
                $error = 'Invalid email or password';
                include '../app/views/auth/login.php';
            }
        }
    }

    /**
     * Show registration page
     */
    public function register()
    {
        include '../app/views/auth/register.php';
    }

    public function forgotPassword()
    {
        $message = null;
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Enter a valid email address.';
            } else {
                $userModel = new User();
                $user = $userModel->findByEmail($email);

                // Always show the same result for known and unknown addresses.
                if ($user) {
                    try {
                        $token = $userModel->createPasswordSetupToken($user['id']);
                        $resetLink = APP_URL . 'reset-password?token=' . rawurlencode($token);
                        $expiresAt = date('Y-m-d H:i:s', time() + (24 * 3600));
                        $emailService = new EmailService();
                        $emailService->sendPasswordResetLink(
                            $user['email'],
                            trim($user['firstname'] . ' ' . $user['lastname']),
                            $resetLink,
                            $expiresAt
                        );
                    } catch (Exception $e) {
                        error_log('Failed to send password reset email: ' . $e->getMessage());
                    }
                }

                $message = 'If an account exists for that email, a password reset link has been sent. The link expires in 24 hours.';
            }
        }

        include '../app/views/auth/forgot-password.php';
    }

    /**
     * Process registration
     */
    public function handleRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstname = $_POST['firstname'] ?? '';
            $lastname = $_POST['lastname'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Validation
            $errors = [];

            if (empty($firstname)) {
                $errors[] = 'First name is required';
            }
            if (empty($lastname)) {
                $errors[] = 'Last name is required';
            }
            if (empty($email)) {
                $errors[] = 'Email is required';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
            if (empty($password)) {
                $errors[] = 'Password is required';
            }
            if ($password !== $confirm_password) {
                $errors[] = 'Passwords do not match';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters';
            }

            if (empty($errors)) {
                $userModel = new User();

                if ($userModel->emailExists($email)) {
                    $errors[] = 'Email already registered';
                } else {
                    $data = [
                        'firstname' => $firstname,
                        'lastname' => $lastname,
                        'email' => $email,
                        'password' => $password,
                        'role' => ROLE_USER
                    ];

                    $newUserId = $userModel->create($data);
                    if ($newUserId) {
                        // Log user registration
                        $activityLog = new ActivityLog();
                        $activityLog->create([
                            'ticket_id' => null,
                            'user_id' => $newUserId,
                            'action' => 'user_registered',
                            'description' => 'New user registered: ' . $email,
                            'old_value' => null,
                            'new_value' => $firstname . ' ' . $lastname
                        ]);

                        $_SESSION['registration_success'] = 'Registration successful! Please login with your credentials.';

                        // Show redirect page with loading indicator
                        ?>
                        <!DOCTYPE html>
                        <html lang="en">
                        <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <meta http-equiv="refresh" content="2;url=<?php echo APP_URL; ?>login">
                            <title>Registration Successful</title>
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
                                }
                                .redirect-container {
                                    background: white;
                                    padding: 40px;
                                    border-radius: 10px;
                                    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                                    text-align: center;
                                    max-width: 400px;
                                }
                                .success-icon {
                                    width: 80px;
                                    height: 80px;
                                    background: #28a745;
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin: 0 auto 20px;
                                    animation: scaleIn 0.5s ease;
                                }
                                .success-icon::after {
                                    content: "✓";
                                    color: white;
                                    font-size: 48px;
                                    font-weight: bold;
                                }
                                h2 {
                                    color: #333;
                                    margin-bottom: 15px;
                                }
                                p {
                                    color: #666;
                                    margin-bottom: 30px;
                                }
                                .loading-bar {
                                    width: 100%;
                                    height: 4px;
                                    background: #e0e0e0;
                                    border-radius: 2px;
                                    overflow: hidden;
                                }
                                .loading-progress {
                                    height: 100%;
                                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                    animation: loading 2s ease-in-out;
                                }
                                @keyframes scaleIn {
                                    from {
                                        transform: scale(0);
                                        opacity: 0;
                                    }
                                    to {
                                        transform: scale(1);
                                        opacity: 1;
                                    }
                                }
                                @keyframes loading {
                                    from {
                                        width: 0%;
                                    }
                                    to {
                                        width: 100%;
                                    }
                                }
                            </style>
                        </head>
                        <body>
                            <div class="redirect-container">
                                <div class="success-icon"></div>
                                <h2>Registration Successful!</h2>
                                <p>Redirecting you to the login page...</p>
                                <div class="loading-bar">
                                    <div class="loading-progress"></div>
                                </div>
                            </div>
                        </body>
                        </html>
                        <?php
                        exit;
                    } else {
                        $errors[] = 'Registration failed. Please try again.';
                    }
                }
            }

            include '../app/views/auth/register.php';
        }
    }

    /**
     * Handle logout
     */
    public function logout()
    {
        // Log the logout action if user is set
        if (isset($_SESSION['user_id'])) {
            $activityLog = new ActivityLog();
            $activityLog->create([
                'ticket_id' => null,
                'user_id' => $_SESSION['user_id'],
                'action' => 'logout',
                'description' => 'User logged out',
                'old_value' => null,
                'new_value' => 'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')
            ]);
        }

        session_destroy();
        header('Location: ' . APP_URL . 'login');
        exit;
    }

    /**
     * Show password reset page
     */
    public function showResetPassword()
    {
        include '../app/views/auth/reset-password.php';
    }

    /**
     * Process password reset submission
     */
    public function submitPasswordReset()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $token = $_POST['token'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $isAccountSetup = ($_POST['mode'] ?? '') === 'setup';

        // Validation
        if (empty($token) || empty($newPassword) || empty($confirmPassword)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }

        if (strlen($newPassword) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters long']);
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
            exit;
        }

        try {
            $db = (new Database())->getConnection();

            // Verify token
            $query = "SELECT prt.*, u.id as user_id, u.email 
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
                echo json_encode(['success' => false, 'message' => 'Invalid or expired reset token']);
                exit;
            }

            // Update user password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $userModel = new User();
            $user = $userModel->findById($resetToken['user_id']);
            $updateData = ['password' => $hashedPassword];
            if ($user && User::hasGuestNameMarker($user) && User::cleanGuestName($user)) {
                $updateData['firstname'] = $user['firstname'];
                $updateData['lastname'] = $user['lastname'];
            }
            if ($user && !empty($user['guest_origin']) && empty($user['guest_converted_at'])) {
                $updateData['guest_converted_at'] = date('Y-m-d H:i:s');
            }
            $userModel->update($resetToken['user_id'], $updateData);

            // Mark token as used
            $updateQuery = "UPDATE password_reset_tokens
                           SET used_at = NOW()
                           WHERE token = :token AND used_at IS NULL AND expires_at > NOW()";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bindParam(':token', $token);
            $updateStmt->execute();

            if ($updateStmt->rowCount() !== 1) {
                echo json_encode(['success' => false, 'message' => 'This reset link has already been used or expired']);
                exit;
            }

            // Log activity
            $activityLog = new ActivityLog();
            $activityLog->create([
                'user_id' => $resetToken['user_id'],
                'action' => 'password_reset',
                'description' => 'Password reset completed via email link',
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
            ]);

            echo json_encode([
                'success' => true,
                'message' => $isAccountSetup ? 'Account password created successfully' : 'Password reset successfully'
            ]);
        } catch (Exception $e) {
            error_log("Password reset error: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Failed to reset password: ' . $e->getMessage()
            ]);
        }

        exit;
    }
}
