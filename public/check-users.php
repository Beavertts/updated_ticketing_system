<?php
// Check what users exist in database
require_once('../config/Database.php');
require_once('../app/models/User.php');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    $result = $pdo->query('SELECT id, email, firstname, lastname, role FROM users');
    $users = $result->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($users)) {
        echo "❌ NO USERS FOUND IN DATABASE\n";
        echo "\nYou need to create a user first. Visit: /register\n";
    } else {
        echo "✓ Users found in database:\n";
        echo "==========================================\n";
        foreach ($users as $user) {
            echo "ID: {$user['id']}\n";
            echo "Email: {$user['email']}\n";
            echo "Name: {$user['firstname']} {$user['lastname']}\n";
            echo "Role: {$user['role']}\n";
            echo "---\n";
        }
        echo "\nTry logging in with one of these emails.\n";
    }
    
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage();
}
?>
