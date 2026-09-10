<?php

class Notification
{
    private $db;
    private $table = 'notifications';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a notification
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (user_id, type, title, message, related_ticket_id, is_read, created_at)
                  VALUES
                  (:user_id, :type, :title, :message, :related_ticket_id, 0, NOW())";

        $stmt = $this->db->prepare($query);

        // Prepare variables
        $user_id = $data['user_id'];
        $type = $data['type'];
        $title = $data['title'];
        $message = $data['message'];
        $related_ticket_id = $data['related_ticket_id'] ?? null;

        // Bind values
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':related_ticket_id', $related_ticket_id);

        return $stmt->execute();
    }

    /**
     * Get unread notifications for a user
     */
    public function getUnreadNotifications($user_id, $limit = 10)
    {
        $query = "SELECT * FROM " . $this->table . "
                  WHERE user_id = :user_id AND is_read = 0
                  ORDER BY created_at DESC
                  LIMIT " . $limit;

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get all notifications for a user
     */
    public function getNotifications($user_id, $limit = 20, $offset = 0)
    {
        $query = "SELECT * FROM " . $this->table . "
                  WHERE user_id = :user_id
                  ORDER BY created_at DESC
                  LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($user_id)
    {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);

        return $stmt->execute();
    }

    /**
     * Count unread notifications for a user
     */
    public function countUnread($user_id)
    {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . "
                  WHERE user_id = :user_id AND is_read = 0";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Delete notification
     */
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
