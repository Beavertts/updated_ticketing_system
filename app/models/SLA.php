<?php

/**
 * SLA Model - Service Level Agreement tracking
 * 
 * osTicket-like feature for managing response and resolution times
 */
class SLA
{
    private $db;
    private $table = 'slas';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Get all SLAs
     */
    public function getAll()
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get SLA by ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Get SLA by priority
     */
    public function getByPriority($priority)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE priority = :priority LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':priority', $priority);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Create SLA
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (name, priority, response_time_hours, resolution_time_hours, description, created_at)
                  VALUES
                  (:name, :priority, :response_time, :resolution_time, :description, NOW())";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':priority', $data['priority']);
        $stmt->bindParam(':response_time', $data['response_time_hours']);
        $stmt->bindParam(':resolution_time', $data['resolution_time_hours']);
        $stmt->bindParam(':description', $data['description']);

        return $stmt->execute() ? $this->db->lastInsertId() : false;
    }

    /**
     * Update SLA
     */
    public function update($id, $data)
    {
        try {
            $query = "UPDATE " . $this->table . "
                      SET response_time_hours = :response_time,
                          resolution_time_hours = :resolution_time,
                          updated_at = NOW()
                      WHERE id = :id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':response_time', $data['response_time_hours'], PDO::PARAM_INT);
            $stmt->bindParam(':resolution_time', $data['resolution_time_hours'], PDO::PARAM_INT);

            $result = $stmt->execute();
            
            // Log the query for debugging
            if (!$result) {
                error_log("SLA Update failed. Error Info: " . print_r($stmt->errorInfo(), true));
            } else {
                error_log("SLA Update successful. Rows affected: " . $stmt->rowCount());
            }
            
            return $result;
        } catch (PDOException $e) {
            error_log("PDO Error in SLA::update(): " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Check if ticket meets SLA
     */
    public function checkSLACompliance($ticketId)
    {
        $query = "SELECT t.*, s.response_time_hours, s.resolution_time_hours,
                         TIMESTAMPDIFF(HOUR, t.created_at, NOW()) as hours_since_creation,
                         TIMESTAMPDIFF(HOUR, t.created_at, t.updated_at) as hours_to_first_response
                  FROM tickets t
                  JOIN slas s ON t.priority = s.priority
                  WHERE t.id = :id LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $ticketId);
        $stmt->execute();

        return $stmt->fetch();
    }
}
