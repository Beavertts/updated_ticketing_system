<?php
/**
 * Guest origin + conversion tracking
 *
 * The users page categorises people into:
 *   - Registered Users: accounts that belong to real users (registered
 *     directly, or guest-origin accounts whose owner has claimed them by
 *     setting a password / logging in).
 *   - Guest Users: guest-origin accounts (created from the public guest
 *     ticket form) whose owner has not claimed them yet.
 *
 * This relies on two new users columns filled from the guest-form flow,
 * so the Users page no longer has to guess from name suffixes.
 *
 * Backfill uses guest_tickets (guest-form submissions) for guest origin
 * and activity_logs (login / password setup) for conversion.
 */

require_once '../config/Config.php';
require_once '../config/Constants.php';
require_once '../config/Database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Guest Origin &amp; Conversion Installation</title>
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

    $check = $conn->query("SHOW COLUMNS FROM users LIKE 'guest_origin'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE users
                     ADD COLUMN guest_origin TINYINT(1) NOT NULL DEFAULT 0 AFTER role");
        echo "<span class='success'>Added `guest_origin` column</span>\n";
    } else {
        echo "<span class='info'>`guest_origin` column already exists</span>\n";
    }

    $check = $conn->query("SHOW COLUMNS FROM users LIKE 'guest_converted_at'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE users
                     ADD COLUMN guest_converted_at DATETIME NULL AFTER guest_origin");
        echo "<span class='success'>Added `guest_converted_at` column</span>\n";
    } else {
        echo "<span class='info'>`guest_converted_at` column already exists</span>\n";
    }

    $conn->exec(
        "UPDATE users u
         JOIN (SELECT DISTINCT email FROM guest_tickets) g ON g.email = u.email
         SET u.guest_origin = 1
         WHERE u.guest_origin = 0"
    );
    echo "<span class='info'>Marked guest-origin users from guest_tickets</span>\n";

    $conn->exec(
        "UPDATE users u
         JOIN (
             SELECT user_id, MIN(created_at) AS first_activity
             FROM activity_logs
             WHERE action IN ('login_success', 'password_reset')
             GROUP BY user_id
         ) a ON a.user_id = u.id
         SET u.guest_converted_at = a.first_activity
         WHERE u.guest_origin = 1 AND (u.guest_converted_at IS NULL OR u.guest_converted_at > a.first_activity)"
    );
    echo "<span class='info'>Marked converted guest-origin users from activity_logs</span>\n";

    echo "<span class='success'>Guest origin tracking is ready</span>\n";
} catch (Exception $e) {
    echo "<span class='error'>Failed: " . htmlspecialchars($e->getMessage()) . "</span>\n";
}
?>
</pre>
</body>
</html>