<?php
// Simple password reset tool
require_once('../config/Database.php');
require_once('../app/models/User.php');

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (!$email || !$newPassword || !$confirmPassword) {
        $message = 'All fields required';
        $messageType = 'error';
    } elseif ($newPassword !== $confirmPassword) {
        $message = 'Passwords do not match';
        $messageType = 'error';
    } elseif (strlen($newPassword) < 6) {
        $message = 'Password must be at least 6 characters';
        $messageType = 'error';
    } else {
        try {
            $db = new Database();
            $pdo = $db->connect();
            
            // Find user
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                $message = "User not found: $email";
                $messageType = 'error';
            } else {
                // Update password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                
                if ($updateStmt->execute([$hashedPassword, $user['id']])) {
                    $message = "✓ Password updated for {$email}. You can now login!";
                    $messageType = 'success';
                } else {
                    $message = 'Failed to update password';
                    $messageType = 'error';
                }
            }
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}

// List all users
try {
    $db = new Database();
    $pdo = $db->connect();
    $allUsers = $pdo->query('SELECT id, email, firstname, lastname, role FROM users');
    $users = $allUsers->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $users = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Tool</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .container {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        form {
            background: white;
            padding: 20px;
            border-radius: 6px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        button {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: bold;
        }
        button:hover {
            background: #764ba2;
        }
        .message {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .users-list {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
        }
        .user-item {
            padding: 10px;
            background: white;
            margin: 10px 0;
            border-radius: 4px;
            font-size: 14px;
        }
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔑 Password Reset Tool</h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <label for="email">User Email:</label>
            <?php if (!empty($users)): ?>
                <select name="email" id="email" required>
                    <option value="">-- Select a user --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo htmlspecialchars($user['email']); ?>">
                            <?php echo htmlspecialchars($user['email']); ?> 
                            (<?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php else: ?>
                <input type="email" name="email" placeholder="admin@helpdesk.local" required>
            <?php endif; ?>
            
            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" placeholder="Enter new password (min 6 chars)" required>
            
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" placeholder="Confirm password" required>
            
            <button type="submit">Reset Password</button>
        </form>
        
        <div class="users-list">
            <h3>Users in Database:</h3>
            <?php if (empty($users)): ?>
                <p style="color: #666;">No users found</p>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <div class="user-item">
                        <strong><?php echo htmlspecialchars($user['email']); ?></strong>
                        (<?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>, 
                        <?php echo htmlspecialchars($user['role']); ?>)
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
