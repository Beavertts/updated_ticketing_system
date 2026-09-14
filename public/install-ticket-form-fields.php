<?php
/**
 * Install Ticket Form Custom Fields
 *
 * Creates the ticket_form_fields table (admin-defined labels + field types
 * for the ticket creation form) and adds a custom_fields column to tickets.
 */

require_once '../config/Config.php';
require_once '../config/Constants.php';
require_once '../config/Database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ticket Form Custom Fields Installation</title>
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

    echo "Creating ticket_form_fields table...\n";

    $sql = "CREATE TABLE IF NOT EXISTS ticket_form_fields (
        id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        label VARCHAR(190) NOT NULL,
        field_type ENUM('text', 'textarea', 'select', 'number', 'date', 'email') NOT NULL DEFAULT 'text',
        options TEXT NULL,
        is_required TINYINT(1) NOT NULL DEFAULT 0,
        sort_order INT(11) NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    )";

    $conn->exec($sql);
    echo "<span class='success'>✓ ticket_form_fields table created</span>\n";

    echo "Adding custom_fields column to tickets...\n";

    $checkColumn = $conn->query("SHOW COLUMNS FROM tickets LIKE 'custom_fields'");
    if ($checkColumn->rowCount() == 0) {
        $conn->exec("ALTER TABLE tickets ADD COLUMN custom_fields LONGTEXT NULL AFTER description");
        echo "<span class='success'>✓ Added `custom_fields` column to tickets</span>\n";
    } else {
        echo "<span class='info'>✓ tickets already has a `custom_fields` column</span>\n";
    }

    echo "\n<span class='success'>✅ Custom fields installation complete!</span>\n";
    echo "<span class='info'>You can now create form labels at: " . APP_URL . "admin/help-topics (🎫 Ticket Form tab)</span>\n";
    $conn = null;

} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n";
    exit(1);
}
?>
</pre>
</body>
</html>