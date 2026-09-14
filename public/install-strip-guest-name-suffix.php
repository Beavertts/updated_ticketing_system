<?php
/**
 * Remove "(Guest)" name suffix from guest-created user accounts.
 *
 * Guest tickets are created against a real users row whose name is
 * suffixed with "(Guest)" (see GuestController::storeTicket). That suffix
 * is a creation-time artifact and persists after the person completes
 * account setup / logs in, so tickets still show them as "guest".
 *
 * This script strips the marker from every user whose name contains
 * "(Guest)", and AuthController now strips it automatically on login and
 * password setup so future conversions stay clean too.
 */

require_once '../config/Config.php';
require_once '../config/Constants.php';
require_once '../config/Database.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Strip Guest Name Suffix</title>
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

    $stmt = $conn->query(
        "SELECT id, firstname, lastname, email
         FROM users
         WHERE firstname LIKE '%(Guest)%' OR lastname LIKE '%(Guest)%'
         ORDER BY id"
    );
    $users = $stmt->fetchAll();

    $updated = 0;
    $skipped = 0;

    foreach ($users as $user) {
        $firstname = $user['firstname'];
        $lastname = $user['lastname'];

        $newFirstname = trim(preg_replace('/\s*\(Guest\)/', '', $firstname));
        $newLastname = trim(preg_replace('/\s*\(Guest\)/', '', $lastname));

        if ($newFirstname === $firstname && $newLastname === $lastname) {
            $skipped++;
            continue;
        }

        $update = $conn->prepare(
            "UPDATE users SET firstname = :firstname, lastname = :lastname WHERE id = :id"
        );
        $update->execute([
            ':firstname' => $newFirstname,
            ':lastname' => $newLastname,
            ':id' => $user['id']
        ]);

        printf(
            "%-45s -> %s\n",
            $user['email'],
            $newFirstname . ' ' . $newLastname
        );
        $updated++;
    }

    echo "<span class='info'>--</span>\n";
    echo "<span class='success'>" . $updated . " user(s) updated, " . $skipped . " unchanged</span>\n";
} catch (Exception $e) {
    echo "<span class='error'>Failed: " . htmlspecialchars($e->getMessage()) . "</span>\n";
}
?>
</pre>
</body>
</html>