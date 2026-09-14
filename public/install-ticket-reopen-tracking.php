<?php
/**
 * Add ticket reopen tracking columns
 *
 * Ticket::reopen() references reopened_count and last_reopened_at, but the
 * columns were never added to the tickets table, so every reopen UPDATE
 * failed and closed tickets could not actually be re-opened.
 */

require_once '../config/Config.php';
require_once '../config/Constants.php';
require_once '../config/Database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ticket Reopen Tracking Installation</title>
    <style>
        body { font-family: monospace; background: #1e1e1e; color: #d4d4d4; padding: 20px; }
        .success { color: #4ec9b0; }
        .error { color: #f48771; }
        .info { color: #9cdcfe; }
    </style>
</head>
<body>
<pre>
<?php
try {
    $database = new Database();
    $conn = $database->connect();

    $check = $conn->query("SHOW COLUMNS FROM tickets LIKE 'reopened_count'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE tickets
                     ADD COLUMN reopened_count INT NOT NULL DEFAULT 0");
        echo "<span class='success'>Added `reopened_count` column</span>\n";
    } else {
        echo "<span class='info'>`reopened_count` column already exists</span>\n";
    }

    $check = $conn->query("SHOW COLUMNS FROM tickets LIKE 'last_reopened_at'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE tickets
                     ADD COLUMN last_reopened_at DATETIME NULL");
        echo "<span class='success'>Added `last_reopened_at` column</span>\n";
    } else {
        echo "<span class='info'>`last_reopened_at` column already exists</span>\n";
    }

    echo "<span class='success'>Ticket reopen tracking is ready</span>\n";
} catch (Exception $e) {
    echo "<span class='error'>Failed: " . htmlspecialchars($e->getMessage()) . "</span>\n";
}
?>
</pre>
</body>
</html>