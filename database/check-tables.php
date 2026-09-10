<?php

require_once(__DIR__ . '/../config/Config.php');
require_once(__DIR__ . '/../config/Database.php');

try {
    $db = new Database();
    $pdo = $db->getConnection();
    
    // Check activity_logs table structure
    $result = $pdo->query('SHOW CREATE TABLE activity_logs')->fetch();
    echo "ACTIVITY_LOGS TABLE STRUCTURE:\n";
    echo $result['Create Table'] . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
