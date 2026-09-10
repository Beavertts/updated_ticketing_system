<?php

/**
 * ActivityLog Model
 * Handles logging of all ticket-related actions
 */
class ActivityLog
{
    private $table = 'activity_logs';
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * Create an activity log entry
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (ticket_id, user_id, ip_address, action, description, old_value, new_value, created_at)
                  VALUES
                  (:ticket_id, :user_id, :ip_address, :action, :description, :old_value, :new_value, NOW())";

        $stmt = $this->db->prepare($query);

        // Assign values to variables first (required for bindParam with nullable values)
        $ticket_id = $data['ticket_id'] ?? null;
        $user_id = $data['user_id'] ?? null;
        $ip_address = $data['ip_address'] ?? $this->getClientIP();
        $action = $data['action'];
        $description = $data['description'] ?? null;
        $old_value = $data['old_value'] ?? null;
        $new_value = $data['new_value'] ?? null;

        $stmt->bindParam(':ticket_id', $ticket_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':ip_address', $ip_address);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':old_value', $old_value);
        $stmt->bindParam(':new_value', $new_value);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get all activity logs
     */
    public function getAll($limit = 50, $offset = 0)
    {
        $query = "SELECT al.*, u.firstname, u.lastname, u.email, t.ticket_number, t.title
                  FROM " . $this->table . " al
                  LEFT JOIN users u ON al.user_id = u.id
                  LEFT JOIN tickets t ON al.ticket_id = t.id
                  ORDER BY al.created_at DESC
                  LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get activity logs for a specific ticket
     */
    public function getByTicketId($ticket_id, $limit = 50, $offset = 0)
    {
        $query = "SELECT al.*, u.firstname, u.lastname, u.email
                  FROM " . $this->table . " al
                  LEFT JOIN users u ON al.user_id = u.id
                  WHERE al.ticket_id = :ticket_id
                  ORDER BY al.created_at DESC
                  LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ticket_id', $ticket_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get activity logs for a specific user
     */
    public function getByUserId($user_id, $limit = 50, $offset = 0)
    {
        $query = "SELECT al.*, t.ticket_number, t.title
                  FROM " . $this->table . " al
                  LEFT JOIN tickets t ON al.ticket_id = t.id
                  WHERE al.user_id = :user_id
                  ORDER BY al.created_at DESC
                  LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get deletion logs (tickets that were deleted)
     */
    public function getDeletionLogs($limit = 50, $offset = 0)
    {
        $query = "SELECT al.*, u.firstname, u.lastname, u.email
                  FROM " . $this->table . " al
                  LEFT JOIN users u ON al.user_id = u.id
                  WHERE al.action = 'delete' OR al.action = 'ticket_deleted'
                  ORDER BY al.created_at DESC
                  LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Count total activity logs
     */
    public function countTotal()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    /**
     * Count deletion logs
     */
    public function countDeletions()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . 
                 " WHERE action = 'delete' OR action = 'ticket_deleted'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    /**
     * Get client IP address
     * Handles proxies and load balancers
     */
    private function getClientIP()
    {
        // Check for IP from various headers (in order of reliability)
        $ipKeys = [
            'HTTP_CF_CONNECTING_IP',     // Cloudflare
            'HTTP_X_REAL_IP',            // Nginx proxy
            'HTTP_X_FORWARDED_FOR',      // Standard proxy header
            'HTTP_CLIENT_IP',            // ISP proxy
            'REMOTE_ADDR'                // Direct connection
        ];

        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                
                // Handle multiple IPs in X-Forwarded-For (take first one)
                if (strpos($ip, ',') !== false) {
                    $ips = explode(',', $ip);
                    $ip = trim($ips[0]);
                }
                
                // Validate IP address
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
                
                // If validation fails but we have an IP, use it anyway (might be private network)
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        
        return 'Unknown';
    }
}
?>
