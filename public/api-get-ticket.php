<?php
/**
 * API Endpoint: Get Ticket Details
 * Returns ticket and replies as JSON
 */

// IMPORTANT: session_start() must be called BEFORE any output
// Check if session is already started, if not start it
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set content type
header('Content-Type: application/json');

// Ensure cookies are set for AJAX requests
if (empty($_SESSION)) {
    // Session might be empty on first request from AJAX
    // This is normal - just return unauthorized
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode([
        'success' => false,
        'message' => 'Not logged in'
    ]));
}

// Load configuration
require_once('../config/Config.php');
require_once('../config/Constants.php');
require_once('../config/Database.php');
require_once('../app/models/Ticket.php');
require_once('../app/models/Reply.php');
require_once('../app/middleware/Auth.php');

try {
    $ticketId = $_GET['id'] ?? null;
    
    if (!$ticketId) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Ticket ID required'
        ]));
    }

    $ticketModel = new Ticket();
    $ticket = $ticketModel->getById($ticketId);

    if (!$ticket) {
        http_response_code(404);
        die(json_encode([
            'success' => false,
            'message' => 'Ticket not found'
        ]));
    }

    // Check authorization
    if ($ticket['user_id'] != $_SESSION['user_id'] && !Auth::isAgent() && !Auth::isAdmin()) {
        http_response_code(403);
        die(json_encode([
            'success' => false,
            'message' => 'Access denied'
        ]));
    }

    // Get replies
    $replyModel = new Reply();
    $replies = $replyModel->getTicketReplies($ticketId);

    echo json_encode([
        'success' => true,
        'ticket' => $ticket,
        'replies' => $replies
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
?>
