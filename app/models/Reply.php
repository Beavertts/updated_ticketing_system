<?php

/**
 * Reply Model
 */
class Reply
{
    private $db;
    private $table = 'replies';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new reply
     * If ticket is a parent of merged tickets, reply is also sent to all child tickets
     */
    public function create($data)
    {
        // First, create the reply on the main ticket
        $query = "INSERT INTO " . $this->table . "
                  (ticket_id, user_id, message, created_at)
                  VALUES
                  (:ticket_id, :user_id, :message, NOW())";

        $stmt = $this->db->prepare($query);

        // Bind values
        $stmt->bindParam(':ticket_id', $data['ticket_id']);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':message', $data['message']);

        if ($stmt->execute()) {
            $replyId = $this->db->lastInsertId();
            
            // Check if this is the first reply to the ticket
            $checkQuery = "SELECT COUNT(*) as reply_count FROM " . $this->table . " WHERE ticket_id = :ticket_id";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(':ticket_id', $data['ticket_id']);
            $checkStmt->execute();
            $result = $checkStmt->fetch();
            
            // If this is the first reply (count is 1 after insert), update ticket to in_progress
            if ($result['reply_count'] == 1) {
                $updateQuery = "UPDATE tickets 
                               SET status = 'in_progress', 
                                   first_response_at = NOW() 
                               WHERE id = :ticket_id 
                               AND status NOT IN ('closed', 'resolved')
                               AND first_response_at IS NULL";
                $updateStmt = $this->db->prepare($updateQuery);
                $updateStmt->bindParam(':ticket_id', $data['ticket_id']);
                $updateStmt->execute();
            }
            
            // Check if this ticket has merged children
            $ticketModel = new Ticket();
            $mergedTickets = $ticketModel->getMergedTickets($data['ticket_id']);
            
            // If there are merged tickets, copy this reply to all of them
            if (!empty($mergedTickets)) {
                // Get parent ticket info for the internal note
                $parentTicket = $ticketModel->getById($data['ticket_id']);
                
                foreach ($mergedTickets as $mergedTicket) {
                    // Create two replies for each linked ticket:
                    // 1. Internal note showing it came from parent ticket
                    $internalNote = "🔗 [Reply from linked ticket #" . $parentTicket['ticket_number'] . "]";
                    
                    $noteQuery = "INSERT INTO " . $this->table . "
                                  (ticket_id, user_id, message, is_internal_note, created_at)
                                  VALUES
                                  (:ticket_id, :user_id, :message, 1, NOW())";
                    
                    $noteStmt = $this->db->prepare($noteQuery);
                    $noteStmt->bindParam(':ticket_id', $mergedTicket['id']);
                    $noteStmt->bindParam(':user_id', $data['user_id']);
                    $noteStmt->bindParam(':message', $internalNote);
                    $noteStmt->execute();
                    
                    // 2. Actual reply without the prefix (visible to user)
                    $copyQuery = "INSERT INTO " . $this->table . "
                                  (ticket_id, user_id, message, created_at)
                                  VALUES
                                  (:ticket_id, :user_id, :message, NOW())";
                    
                    $copyStmt = $this->db->prepare($copyQuery);
                    $copyStmt->bindParam(':ticket_id', $mergedTicket['id']);
                    $copyStmt->bindParam(':user_id', $data['user_id']);
                    $copyStmt->bindParam(':message', $data['message']);
                    $copyStmt->execute();
                    
                    // Update merged ticket status to in_progress if first reply
                    $checkMergedQuery = "SELECT COUNT(*) as reply_count FROM " . $this->table . " WHERE ticket_id = :ticket_id";
                    $checkMergedStmt = $this->db->prepare($checkMergedQuery);
                    $checkMergedStmt->bindParam(':ticket_id', $mergedTicket['id']);
                    $checkMergedStmt->execute();
                    $mergedResult = $checkMergedStmt->fetch();
                    
                    if ($mergedResult['reply_count'] == 2) { // 2 because we added internal note + actual reply
                        $updateMergedQuery = "UPDATE tickets 
                                             SET status = 'in_progress', 
                                                 first_response_at = NOW() 
                                             WHERE id = :ticket_id 
                                             AND status NOT IN ('closed', 'resolved')
                                             AND first_response_at IS NULL";
                        $updateMergedStmt = $this->db->prepare($updateMergedQuery);
                        $updateMergedStmt->bindParam(':ticket_id', $mergedTicket['id']);
                        $updateMergedStmt->execute();
                    }
                }
            }
            
            return $replyId;
        }
        return false;
    }

    /**
     * Get ticket replies
     * @param int $ticket_id The ticket ID
     * @param bool $includeInternal Whether to include internal notes (default: true for backward compatibility)
     */
    public function getTicketReplies($ticket_id, $includeInternal = true)
    {
        $query = "SELECT r.*, u.firstname, u.lastname, u.role,
                         CONCAT(u.firstname, ' ', u.lastname) as user_name
                  FROM " . $this->table . " r
                  JOIN users u ON r.user_id = u.id
                  WHERE r.ticket_id = :ticket_id";
        
        // Exclude internal notes for regular users
        if (!$includeInternal) {
            $query .= " AND (r.is_internal_note IS NULL OR r.is_internal_note = 0)";
        }
        
        $query .= " ORDER BY r.created_at ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ticket_id', $ticket_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get ticket replies (alias for getTicketReplies)
     * For guest/public access - excludes internal notes by default
     */
    public function getByTicketId($ticket_id, $includeInternal = false)
    {
        return $this->getTicketReplies($ticket_id, $includeInternal);
    }

    /**
     * Get reply by ID
     */
    public function getById($id)
    {
        $query = "SELECT r.*, u.firstname, u.lastname
                  FROM " . $this->table . " r
                  JOIN users u ON r.user_id = u.id
                  WHERE r.id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Update reply
     */
    public function update($id, $message)
    {
        $query = "UPDATE " . $this->table . "
                  SET message = :message,
                      updated_at = NOW()
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Delete reply
     */
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
