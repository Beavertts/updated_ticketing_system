<?php
/**
 * Add first_response_at timestamp to tickets table
 */

require_once __DIR__ . '/../config/Config.php';
require_once __DIR__ . '/../config/Database.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // Read the SQL file
    $sql = file_get_contents(__DIR__ . '/add_first_response_timestamp.sql');
    
    // Execute the migration
    $db->exec($sql);
    
    echo "✅ Migration completed successfully!\n";
    echo "Added first_response_at column to tickets table.\n";
    
} catch (PDOException $e) {
    echo "❌ Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
