<?php
/**
 * Database Migration Runner
 * Run this script once to apply database schema changes
 */

require_once('../config/Database.php');

try {
    $db = new Database();
    $pdo = $db->connect();
    
    echo "<h2>Running Database Migration...</h2>";
    echo "<hr>";
    
    // Migration SQL statements
    $migrations = [
        "ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(64) DEFAULT NULL AFTER updated_at",
        "ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token_expires TIMESTAMP NULL AFTER reset_token",
        "CREATE INDEX IF NOT EXISTS idx_reset_token ON users(reset_token)"
    ];
    
    foreach ($migrations as $index => $sql) {
        try {
            $pdo->exec($sql);
            echo "<p style='color: green;'><strong>✓ Migration " . ($index + 1) . " completed:</strong></p>";
            echo "<p><code>" . htmlspecialchars($sql) . "</code></p>";
        } catch (PDOException $e) {
            // Some queries might fail if columns already exist, which is OK
            if (strpos($e->getMessage(), 'Duplicate') === false && 
                strpos($e->getMessage(), 'already exists') === false) {
                throw $e;
            }
            echo "<p style='color: orange;'><strong>⊙ Migration " . ($index + 1) . " skipped (already applied):</strong></p>";
            echo "<p><code>" . htmlspecialchars($sql) . "</code></p>";
        }
    }
    
    echo "<hr>";
    echo "<p style='color: green; font-weight: bold;'>✓ All database migrations completed successfully!</p>";
    echo "<p style='font-size: 12px; color: #999;'>Password reset functionality is now enabled. You can now use the 'Send Reset Link via Email' feature from the admin user management page.</p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>Migration Error</h2>";
    echo "<p style='color: red;'><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p style='font-size: 12px;'>Please check your database connection and ensure the users table exists.</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Migration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #ddd;
        }
        p {
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <!-- Output will be printed above -->
</body>
</html>
