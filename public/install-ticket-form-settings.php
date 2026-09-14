<?php
/**
 * Install Ticket Form Settings Table and Default Data
 *
 * Adds the `subjects` column to help_topics (predefined subject options per help topic)
 * and creates the ticket_form_settings table that controls the ticket creation form.
 */

require_once '../config/Config.php';
require_once '../config/Constants.php';
require_once '../config/Database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ticket Form Settings Installation</title>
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

    echo "Adding subjects column to help_topics...\n";

    $checkColumn = $conn->query("SHOW COLUMNS FROM help_topics LIKE 'subjects'");
    if ($checkColumn->rowCount() == 0) {
        $conn->exec("ALTER TABLE help_topics ADD COLUMN subjects LONGTEXT NULL AFTER keywords");
        echo "<span class='success'>✓ Added `subjects` column to help_topics</span>\n";
    } else {
        echo "<span class='info'>✓ help_topics already has a `subjects` column</span>\n";
    }

    echo "Creating ticket_form_settings table...\n";

    $sql = "CREATE TABLE IF NOT EXISTS ticket_form_settings (
        id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        subject_type ENUM('text', 'select') NOT NULL DEFAULT 'text',
        show_phone TINYINT(1) NOT NULL DEFAULT 1,
        show_ext TINYINT(1) NOT NULL DEFAULT 1,
        show_student_id TINYINT(1) NOT NULL DEFAULT 1,
        show_vodafone TINYINT(1) NOT NULL DEFAULT 1,
        show_attachments TINYINT(1) NOT NULL DEFAULT 1,
        show_priority TINYINT(1) NOT NULL DEFAULT 1,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    )";

    $conn->exec($sql);
    echo "<span class='success'>✓ ticket_form_settings table created</span>\n";

    $check = $conn->query("SELECT COUNT(*) as count FROM ticket_form_settings");
    $count = $check->fetch(PDO::FETCH_ASSOC)['count'];

    if ($count == 0) {
        echo "Inserting default ticket form settings...\n";
        $conn->exec("INSERT INTO ticket_form_settings (id, subject_type, show_phone, show_ext, show_student_id, show_vodafone, show_attachments, show_priority)
                     VALUES (1, 'text', 1, 1, 1, 1, 1, 1)");
        echo "<span class='success'>✓ Default ticket form settings created (all fields visible, subject = free text)</span>\n";
    } else {
        echo "<span class='info'>✓ Ticket form settings already exist ($count row(s))</span>\n";
    }

    echo "\n<span class='success'>✅ Ticket form settings installation complete!</span>\n";
    echo "<span class='info'>You can now configure the ticket creation form at: " . APP_URL . "admin/help-topics (Ticket Form tab)</span>\n";

} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n";
    exit(1);
}
?>
</pre>
</body>
</html>