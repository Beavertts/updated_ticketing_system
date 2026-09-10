<?php

/**
 * Guest Ticket Model - Store complete guest ticket information
 */
class GuestTicket
{
    private $db;
    private $table = 'guest_tickets';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Store guest ticket information
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (ticket_id, email, fullname, phone, ext, student_id, vodafone, category, title, description, priority, created_at)
                  VALUES
                  (:ticket_id, :email, :fullname, :phone, :ext, :student_id, :vodafone, :category, :title, :description, :priority, NOW())";

        $stmt = $this->db->prepare($query);

        // Prepare variables
        $ticket_id = $data['ticket_id'];
        $email = $data['email'];
        $fullname = $data['fullname'];
        $phone = $data['phone'] ?? null;
        $ext = $data['ext'] ?? null;
        $student_id = $data['student_id'] ?? null;
        $vodafone = $data['vodafone'] ?? null;
        $category = $data['category'] ?? null;
        $title = $data['title'];
        $description = $data['description'];
        $priority = $data['priority'];

        // Bind values
        $stmt->bindParam(':ticket_id', $ticket_id);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':ext', $ext);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':vodafone', $vodafone);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':priority', $priority);

        return $stmt->execute();
    }

    /**
     * Get guest ticket by ticket_id
     */
    public function getByTicketId($ticket_id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE ticket_id = :ticket_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ticket_id', $ticket_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Get guest tickets by email
     */
    public function getByEmail($email)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get guest tickets by student_id
     */
    public function getByStudentId($student_id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE student_id = :student_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get all guest tickets (paginated)
     */
    public function getAll($limit = 10, $offset = 0)
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count all guest tickets
     */
    public function count()
    {
        $query = "SELECT COUNT(*) as count FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Update guest ticket
     */
    public function update($ticket_id, $data)
    {
        $query = "UPDATE " . $this->table . " SET ";
        $updates = [];

        foreach ($data as $key => $value) {
            if ($key !== 'ticket_id') {
                $updates[] = $key . " = :" . $key;
            }
        }

        $query .= implode(', ', $updates) . " WHERE ticket_id = :ticket_id";
        
        $stmt = $this->db->prepare($query);
        
        foreach ($data as $key => $value) {
            $stmt->bindParam(':' . $key, $data[$key]);
        }
        $stmt->bindParam(':ticket_id', $ticket_id);

        return $stmt->execute();
    }

    /**
     * Delete guest ticket
     */
    public function delete($ticket_id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE ticket_id = :ticket_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ticket_id', $ticket_id);
        return $stmt->execute();
    }
}
?>
