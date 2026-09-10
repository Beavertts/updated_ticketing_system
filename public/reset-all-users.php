<?php
/**
 * Reset All User Passwords
 * 
 * This script resets passwords for ALL users:
 * - admin@helpdesk.local → admin123
 * - agent@helpdesk.local → admin123
 * - john@example.com → admin123
 * 
 * Visit: http://localhost/ticketing-system/public/reset-all-users.php
 */

require_once('../config/Config.php');
require_once('../config/Database.php');

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        throw new Exception("Database connection failed");
    }
    
    $newPassword = 'admin123';
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    
    // Reset all users
    $users = [
        'admin@helpdesk.local' => 'Admin',
        'agent@helpdesk.local' => 'Agent',
        'john@example.com' => 'User'
    ];
    
    echo "<h2>🔄 Resetting All User Passwords</h2>";
    echo "<hr>";
    
    $query = "UPDATE users SET password = :password WHERE email = :email";
    $stmt = $db->prepare($query);
    
    foreach ($users as $email => $type) {
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':email', $email);
        
        if ($stmt->execute()) {
            echo "✅ <strong>$type</strong> ($email) - Password reset to: <strong>admin123</strong><br>";
        } else {
            echo "❌ <strong>$type</strong> ($email) - Failed to reset<br>";
        }
    }
    
    echo "<hr>";
    echo "<h2>📋 Login Credentials</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Role</th><th>Email</th><th>Password</th></tr>";
    echo "<tr><td>Admin</td><td>admin@helpdesk.local</td><td>admin123</td></tr>";
    echo "<tr><td>Agent</td><td>agent@helpdesk.local</td><td>admin123</td></tr>";
    echo "<tr><td>User</td><td>john@example.com</td><td>admin123</td></tr>";
    echo "</table>";
    echo "<br><br>";
    echo "<a href='login'>Go to Login</a>";
    echo "<br><br>";
    echo "⚠️ <strong>Delete this file after using it!</strong>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
