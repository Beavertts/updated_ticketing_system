<?php
// Debug login issue for admin@helpdesk.local
require_once('../config/Database.php');
require_once('../app/models/User.php');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    echo "🔍 DEBUGGING LOGIN ISSUE\n";
    echo "========================\n\n";
    
    // Check if user exists
    $email = 'admin@helpdesk.local';
    $result = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $result->execute([$email]);
    $user = $result->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "❌ User not found: $email\n\n";
        echo "Users in database:\n";
        $allUsers = $pdo->query('SELECT id, email, firstname, lastname, role FROM users');
        $allUsers = $allUsers->fetchAll(PDO::FETCH_ASSOC);
        foreach ($allUsers as $u) {
            echo "  - {$u['email']} ({$u['firstname']} {$u['lastname']}, {$u['role']})\n";
        }
    } else {
        echo "✓ User found: {$user['email']}\n";
        echo "  ID: {$user['id']}\n";
        echo "  Name: {$user['firstname']} {$user['lastname']}\n";
        echo "  Role: {$user['role']}\n";
        echo "  Password Hash: {$user['password']}\n\n";
        
        // Test password verification
        $testPassword = 'password123';
        $isValid = password_verify($testPassword, $user['password']);
        
        echo "Password verification test:\n";
        echo "  Testing password: '$testPassword'\n";
        echo "  Result: " . ($isValid ? "✓ VALID" : "❌ INVALID") . "\n\n";
        
        if (!$isValid) {
            echo "⚠️  Password doesn't match!\n";
            echo "Try these troubleshooting steps:\n";
            echo "1. Check for caps lock\n";
            echo "2. Try copying/pasting the password\n";
            echo "3. Reset password via: /reset-password feature\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage();
}
?>
