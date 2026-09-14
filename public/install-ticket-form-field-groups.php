<?php
/**
 * Install Per-Group Ticket Forms
 *
 * Splits the single shared ticket creation form into three independent
 * configurations — one per user group:
 *   - user  (logged-in regular users)
 *   - admin (admins / super admins / department managers)
 *   - guest (public guest form)
 *
 * Changes:
 *   1. ticket_form_settings  gains a field_group column (+ unique key) and
 *      one row per group.
 *   2. ticket_form_fields    gains a field_group column.
 *   3. help_topics           gains subjects_admin + subjects_guest columns
 *      (the existing `subjects` column stays the "user" group's options).
 */

require_once '../config/Config.php';
require_once '../config/Constants.php';
require_once '../config/Database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Per-Group Ticket Form Installation</title>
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

    // ---------------------------------------------------------------
    echo "1) ticket_form_settings -> field_group column\n";
    $check = $conn->query("SHOW COLUMNS FROM ticket_form_settings LIKE 'field_group'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE ticket_form_settings
                     ADD COLUMN field_group ENUM('user','admin','guest') NOT NULL DEFAULT 'user' AFTER id");
        echo "<span class='success'>✓ Added `field_group` column</span>\n";
    } else {
        echo "<span class='info'>✓ `field_group` column already exists</span>\n";
    }

    // Existing row(s) become the "user" group (column default already 'user').
    $conn->exec("UPDATE ticket_form_settings SET field_group = 'user' WHERE field_group = '' OR field_group IS NULL");
    echo "<span class='info'>○ Existing row(s) assigned to the user group</span>\n";

    echo "2) ticket_form_settings -> unique group key + seed admin/guest\n";
    $keys = $conn->query("SHOW INDEX FROM ticket_form_settings WHERE Key_name = 'uq_ticket_form_settings_group'");
    if ($keys->rowCount() == 0) {
        $conn->exec("ALTER TABLE ticket_form_settings
                     ADD UNIQUE KEY uq_ticket_form_settings_group (field_group)");
        echo "<span class='success'>✓ Added unique key on field_group</span>\n";
    } else {
        echo "<span class='info'>✓ Unique key already exists</span>\n";
    }

    foreach (['admin', 'guest'] as $group) {
        $cnt = $conn->query("SELECT COUNT(*) as c FROM ticket_form_settings WHERE field_group = '$group'")->fetch();
        if ((int)$cnt['c'] === 0) {
            $conn->exec("INSERT INTO ticket_form_settings
                            (field_group, subject_type, show_phone, show_ext, show_student_id, show_vodafone, show_attachments, show_priority, updated_at)
                         SELECT '$group', subject_type, show_phone, show_ext, show_student_id, show_vodafone, show_attachments, show_priority, NOW()
                         FROM ticket_form_settings WHERE field_group = 'user' LIMIT 1");
            echo "<span class='success'>✓ Seeded `$group` settings row (copied from user)</span>\n";
        } else {
            echo "<span class='info'>○ `$group` settings row already exists</span>\n";
        }
    }

    // ---------------------------------------------------------------
    echo "3) ticket_form_fields -> field_group column\n";
    $check = $conn->query("SHOW COLUMNS FROM ticket_form_fields LIKE 'field_group'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE ticket_form_fields
                     ADD COLUMN field_group ENUM('user','admin','guest') NOT NULL DEFAULT 'user' AFTER id,
                     ADD KEY idx_tff_group (field_group)");
        echo "<span class='success'>✓ Added `field_group` column + index</span>\n";
    } else {
        echo "<span class='info'>✓ `field_group` column already exists</span>\n";
    }
    $conn->exec("UPDATE ticket_form_fields SET field_group = 'user' WHERE field_group = '' OR field_group IS NULL");
    echo "<span class='info'>○ Existing field(s) assigned to the user group</span>\n";

    // ---------------------------------------------------------------
    echo "4) help_topics -> per-group subject columns\n";
    $check = $conn->query("SHOW COLUMNS FROM help_topics LIKE 'subjects_admin'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE help_topics
                     ADD COLUMN subjects_admin LONGTEXT NULL AFTER subjects,
                     ADD COLUMN subjects_guest LONGTEXT NULL AFTER subjects_admin");
        echo "<span class='success'>✓ Added `subjects_admin` + `subjects_guest` columns</span>\n";
    } else {
        echo "<span class='info'>✓ Per-group subject columns already exist</span>\n";
    }

    $conn->exec("UPDATE help_topics SET subjects_admin = subjects WHERE subjects_admin IS NULL AND subjects IS NOT NULL");
    $conn->exec("UPDATE help_topics SET subjects_guest = subjects WHERE subjects_guest IS NULL AND subjects IS NOT NULL");
    echo "<span class='info'>○ Existing subjects copied to admin/guest groups</span>\n";

    echo "\n<span class='success'>✅ Per-group ticket form installation complete!</span>\n";
    echo "<span class='info'>Configure each group's form at: " . APP_URL . "admin/help-topics?group=user (🎫 Ticket Form tab)</span>\n";
    $conn = null;

} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n";
    exit(1);
}
?>
</pre>
</body>
</html>