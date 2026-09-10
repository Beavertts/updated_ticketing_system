<?php
/**
 * Install SLA Table and Default Data
 */

require_once '../config/Config.php';
require_once '../config/Constants.php';
require_once '../config/Database.php';

// Set content type
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>SLA Installation</title>
    <style>
        body { font-family: monospace; background: #1e1e1e; color: #d4d4d4; padding: 20px; }
        .success { color: #4ec9b0; }
        .error { color: #f48771; }
        .info { color: #9cdcfe; }
        pre { background: #252526; padding: 15px; border-radius: 5px; border-left: 3px solid #007acc; }
    </style>
</head>
<body>
<pre>
<?php
try {
    $database = new Database();
    $conn = $database->connect();
    
    echo "Creating SLA table...\n";
    
    // Create SLAs table
    $sql = "CREATE TABLE IF NOT EXISTS slas (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        priority ENUM('low', 'medium', 'high', 'urgent') UNIQUE NOT NULL,
        response_time_hours INT NOT NULL,
        resolution_time_hours INT NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $conn->exec($sql);
    echo "<span class='success'>✓ SLA table created</span>\n";
    
    // Check if SLAs already exist
    $check = $conn->query("SELECT COUNT(*) as count FROM slas");
    $count = $check->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($count == 0) {
        echo "Inserting default SLA policies...\n";
        
        // Insert default SLAs
        $sql = "INSERT INTO slas (name, priority, response_time_hours, resolution_time_hours, description) VALUES
                ('Low Priority SLA', 'low', 24, 72, 'Standard support for non-urgent issues'),
                ('Medium Priority SLA', 'medium', 12, 48, 'Standard support for regular issues'),
                ('High Priority SLA', 'high', 4, 24, 'Expedited support for high-priority issues'),
                ('Urgent Priority SLA', 'urgent', 1, 4, 'Immediate support for critical issues')";
        
        $conn->exec($sql);
        echo "<span class='success'>✓ Default SLA policies created</span>\n";
    } else {
        echo "<span class='info'>✓ SLA policies already exist ($count policies)</span>\n";
    }
    
    // Add sla_id column to tickets if it doesn't exist
    echo "Checking tickets table...\n";
    
    $checkColumn = $conn->query("SHOW COLUMNS FROM tickets LIKE 'sla_id'");
    if ($checkColumn->rowCount() == 0) {
        $conn->exec("ALTER TABLE tickets ADD COLUMN sla_id INT NULL AFTER department_id");
        $conn->exec("ALTER TABLE tickets ADD COLUMN sla_breached BOOLEAN DEFAULT FALSE AFTER sla_id");
        $conn->exec("ALTER TABLE tickets ADD COLUMN closed_at TIMESTAMP NULL AFTER updated_at");
        echo "<span class='success'>✓ Added SLA columns to tickets table</span>\n";
    } else {
        echo "<span class='info'>✓ Tickets table already has SLA columns</span>\n";
    }
    
    // Display current SLAs
    echo "\n<span class='info'>=== Current SLA Policies ===</span>\n";
    $slas = $conn->query("SELECT * FROM slas ORDER BY FIELD(priority, 'urgent', 'high', 'medium', 'low')");
    foreach ($slas as $sla) {
        echo sprintf("%-20s | Response: %2dh | Resolution: %2dh\n", 
            $sla['name'], 
            $sla['response_time_hours'], 
            $sla['resolution_time_hours']
        );
    }
    
    echo "\n<span class='success'>✅ SLA system installation complete!</span>\n";
    echo "<span class='info'>You can now access SLA management at: " . APP_URL . "admin/help-topics (SLA tab)</span>\n";
    
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n";
    exit(1);
}
?>
</pre>
</body>
</html>
