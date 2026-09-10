<?php
/**
 * Update ticket departments based on their help topics
 * Run this script once to assign departments to existing tickets
 */

require_once '../config/Config.php';
require_once '../config/Database.php';
require_once '../config/Constants.php';

echo "<h2>Updating Ticket Departments</h2>";
echo "<p>This script will update all tickets to assign them to the correct department based on their help topic.</p>";

try {
    $database = new Database();
    $db = $database->connect();
    
    // Get all tickets with a category but no department
    $stmt = $db->query("
        SELECT id, ticket_number, category, department_id 
        FROM tickets 
        WHERE category IS NOT NULL
    ");
    
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Found " . count($tickets) . " tickets with categories</h3>";
    
    $updated = 0;
    $skipped = 0;
    $notFound = 0;
    
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
    echo "<tr><th>Ticket #</th><th>Category (Help Topic)</th><th>Current Dept ID</th><th>New Dept ID</th><th>Status</th></tr>";
    
    foreach ($tickets as $ticket) {
        // Find the department for this help topic
        $stmt = $db->prepare("
            SELECT dht.department_id 
            FROM help_topics ht
            INNER JOIN department_help_topics dht ON ht.id = dht.help_topic_id
            WHERE ht.name = :category
            LIMIT 1
        ");
        $stmt->execute(['category' => $ticket['category']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<tr>";
        echo "<td>" . htmlspecialchars($ticket['ticket_number']) . "</td>";
        echo "<td>" . htmlspecialchars($ticket['category']) . "</td>";
        echo "<td>" . ($ticket['department_id'] ?? 'NULL') . "</td>";
        
        if ($result && isset($result['department_id'])) {
            $newDeptId = $result['department_id'];
            echo "<td>" . $newDeptId . "</td>";
            
            // Update the ticket
            $updateStmt = $db->prepare("
                UPDATE tickets 
                SET department_id = :dept_id 
                WHERE id = :ticket_id
            ");
            $updateStmt->execute([
                'dept_id' => $newDeptId,
                'ticket_id' => $ticket['id']
            ]);
            
            if ($ticket['department_id'] == $newDeptId) {
                echo "<td style='color: blue;'>Already Correct</td>";
                $skipped++;
            } else {
                echo "<td style='color: green;'>✓ Updated</td>";
                $updated++;
            }
        } else {
            echo "<td>-</td>";
            echo "<td style='color: orange;'>⚠ Help topic not assigned to any department</td>";
            $notFound++;
        }
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<h3>Summary:</h3>";
    echo "<ul>";
    echo "<li><strong style='color: green;'>Updated:</strong> $updated tickets</li>";
    echo "<li><strong style='color: blue;'>Already Correct:</strong> $skipped tickets</li>";
    echo "<li><strong style='color: orange;'>Help Topic Not Assigned:</strong> $notFound tickets (you need to assign these help topics to departments)</li>";
    echo "</ul>";
    
    if ($updated > 0) {
        echo "<p style='color: green; font-weight: bold;'>✓ Successfully updated $updated ticket(s). Your department dashboard should now show the correct counts!</p>";
    }
    
    if ($notFound > 0) {
        echo "<p style='color: orange; font-weight: bold;'>⚠ You have $notFound ticket(s) with help topics that are not assigned to any department. Please assign these help topics to departments in the admin panel.</p>";
    }
    
    echo "<p><a href='" . APP_URL . "admin/dashboard'>← Back to Dashboard</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
