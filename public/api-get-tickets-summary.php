<?php
// API Endpoint: Get Tickets Summary (for admin auto-refresh)
header('Content-Type: application/json');

require_once('../config/Config.php');
require_once('../config/Constants.php');
require_once('../config/Database.php');
require_once('../app/models/Ticket.php');
require_once('../app/models/Reply.php');
require_once('../app/middleware/Auth.php');
require_once('../app/models/Role.php');
require_once('../app/models/Permission.php');
require_once('../app/models/Department.php');

session_start();

if (!isset($_SESSION['user_id']) || !Auth::isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $db = (new Database())->getConnection();
    // Get total ticket count and latest created/updated timestamp
    $stmt = $db->query("SELECT COUNT(*) as ticket_count, MAX(GREATEST(created_at, updated_at)) as latest_ticket_time FROM tickets");
    $ticketSummary = $stmt->fetch();

    // Get latest reply timestamp
    $stmt2 = $db->query("SELECT MAX(created_at) as latest_reply_time FROM replies");
    $replySummary = $stmt2->fetch();

    echo json_encode([
        'success' => true,
        'ticket_count' => (int)$ticketSummary['ticket_count'],
        'latest_ticket_time' => $ticketSummary['latest_ticket_time'],
        'latest_reply_time' => $replySummary['latest_reply_time']
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
