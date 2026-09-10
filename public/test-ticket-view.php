<?php
/**
 * Test Ticket View Functionality
 */

session_start();

// For testing without login
$_SESSION['user_id'] = 1;
$_SESSION['user_email'] = 'test@example.com';
$_SESSION['user_role'] = 'user';
$_SESSION['user_name'] = 'Test User';

// Load configuration and constants
require_once('../config/Config.php');
require_once('../config/Constants.php');
require_once('../config/Database.php');

// Load models
require_once('../app/models/User.php');
require_once('../app/models/Ticket.php');
require_once('../app/models/Reply.php');

// Load middleware
require_once('../app/middleware/Auth.php');

echo "<h1>🧪 Ticket View Diagnostic</h1>";
echo "<hr>";

try {
    // Test database connection
    $database = new Database();
    $db = $database->getConnection();
    echo "✅ <strong>Database Connection:</strong> SUCCESS<br><br>";

    // Test fetching tickets
    $ticketModel = new Ticket();
    $tickets = $ticketModel->getAll(5);
    
    echo "✅ <strong>Tickets Found:</strong> " . count($tickets) . "<br>";
    
    if (count($tickets) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Title</th><th>Status</th><th>User ID</th><th>Created</th></tr>";
        
        foreach ($tickets as $ticket) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($ticket['id']) . "</td>";
            echo "<td>" . htmlspecialchars($ticket['title']) . "</td>";
            echo "<td>" . htmlspecialchars($ticket['status']) . "</td>";
            echo "<td>" . htmlspecialchars($ticket['user_id']) . "</td>";
            echo "<td>" . htmlspecialchars($ticket['created_at']) . "</td>";
            echo "</tr>";
            
            // Test getting ticket by ID
            $singleTicket = $ticketModel->getById($ticket['id']);
            if ($singleTicket) {
                echo "<tr><td colspan='5' style='background: #f0f0f0;'>";
                echo "✅ Can fetch ticket #" . $ticket['id'] . " by ID<br>";
                echo "Title: " . htmlspecialchars($singleTicket['title']) . "<br>";
                echo "Description: " . htmlspecialchars(substr($singleTicket['description'], 0, 100)) . "...<br>";
                echo "</td></tr>";
            }
        }
        
        echo "</table>";
        
        echo "<br><br>";
        echo "<h2>Test Links</h2>";
        foreach ($tickets as $ticket) {
            echo "<a href='" . APP_URL . "ticket?id=" . $ticket['id'] . "' target='_blank'>";
            echo "View Ticket #" . $ticket['id'];
            echo "</a><br>";
        }
    } else {
        echo "❌ <strong>No tickets found in database!</strong><br>";
        echo "Create a ticket first to test the view functionality.<br>";
    }

} catch (Exception $e) {
    echo "❌ <strong>Error:</strong> " . htmlspecialchars($e->getMessage());
}

?>
