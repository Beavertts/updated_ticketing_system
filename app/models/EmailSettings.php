<?php

/**
 * EmailSettings Model
 * Manage email configuration settings
 */
class EmailSettings
{
    private $table = 'email_settings';
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * Get active email settings
     */
    public function getActive()
    {
        $query = "SELECT * FROM " . $this->table . " WHERE is_active = 1 LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Get all email settings
     */
    public function getAll()
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY is_active DESC, provider_name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get settings by ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Create new email settings
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (provider_name, smtp_host, smtp_port, smtp_username, smtp_password, 
                   smtp_encryption, from_email, from_name, reply_to_email, reply_to_name, 
                   is_active, test_mode)
                  VALUES
                  (:provider_name, :smtp_host, :smtp_port, :smtp_username, :smtp_password,
                   :smtp_encryption, :from_email, :from_name, :reply_to_email, :reply_to_name,
                   :is_active, :test_mode)";

        $stmt = $this->db->prepare($query);

        // If setting as active, deactivate all others first
        if ($data['is_active']) {
            $this->deactivateAll();
        }

        $stmt->bindParam(':provider_name', $data['provider_name']);
        $stmt->bindParam(':smtp_host', $data['smtp_host']);
        $stmt->bindParam(':smtp_port', $data['smtp_port']);
        $stmt->bindParam(':smtp_username', $data['smtp_username']);
        $stmt->bindParam(':smtp_password', $data['smtp_password']);
        $stmt->bindParam(':smtp_encryption', $data['smtp_encryption']);
        $stmt->bindParam(':from_email', $data['from_email']);
        $stmt->bindParam(':from_name', $data['from_name']);
        $stmt->bindParam(':reply_to_email', $data['reply_to_email']);
        $stmt->bindParam(':reply_to_name', $data['reply_to_name']);
        $stmt->bindParam(':is_active', $data['is_active']);
        $stmt->bindParam(':test_mode', $data['test_mode']);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update email settings
     */
    public function update($id, $data)
    {
        $query = "UPDATE " . $this->table . " SET
                  provider_name = :provider_name,
                  smtp_host = :smtp_host,
                  smtp_port = :smtp_port,
                  smtp_username = :smtp_username,
                  smtp_encryption = :smtp_encryption,
                  from_email = :from_email,
                  from_name = :from_name,
                  reply_to_email = :reply_to_email,
                  reply_to_name = :reply_to_name,
                  is_active = :is_active,
                  test_mode = :test_mode";
        
        // Only update password if provided
        if (!empty($data['smtp_password'])) {
            $query .= ", smtp_password = :smtp_password";
        }
        
        $query .= " WHERE id = :id";

        $stmt = $this->db->prepare($query);

        // If setting as active, deactivate all others first
        if ($data['is_active']) {
            $this->deactivateAll();
        }

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':provider_name', $data['provider_name']);
        $stmt->bindParam(':smtp_host', $data['smtp_host']);
        $stmt->bindParam(':smtp_port', $data['smtp_port']);
        $stmt->bindParam(':smtp_username', $data['smtp_username']);
        $stmt->bindParam(':smtp_encryption', $data['smtp_encryption']);
        $stmt->bindParam(':from_email', $data['from_email']);
        $stmt->bindParam(':from_name', $data['from_name']);
        $stmt->bindParam(':reply_to_email', $data['reply_to_email']);
        $stmt->bindParam(':reply_to_name', $data['reply_to_name']);
        $stmt->bindParam(':is_active', $data['is_active']);
        $stmt->bindParam(':test_mode', $data['test_mode']);
        
        if (!empty($data['smtp_password'])) {
            $stmt->bindParam(':smtp_password', $data['smtp_password']);
        }

        return $stmt->execute();
    }

    /**
     * Activate a specific email setting
     */
    public function activate($id)
    {
        // Deactivate all first
        $this->deactivateAll();

        $query = "UPDATE " . $this->table . " SET is_active = 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Deactivate all email settings
     */
    public function deactivateAll()
    {
        $query = "UPDATE " . $this->table . " SET is_active = 0";
        $stmt = $this->db->prepare($query);
        return $stmt->execute();
    }

    /**
     * Delete email settings
     */
    public function delete($id)
    {
        // Don't allow deleting the active configuration
        $settings = $this->getById($id);
        if ($settings && $settings['is_active']) {
            return false;
        }

        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Test email connection
     */
    public function testConnection($id)
    {
        $settings = $this->getById($id);
        if (!$settings) {
            return ['success' => false, 'message' => 'Settings not found'];
        }

        try {
            // Temporarily use these settings
            $emailService = new EmailService($settings);
            
            // Send test email
            $testTicket = [
                'id' => 0,
                'ticket_number' => 'TEST-' . time(),
                'title' => 'Email Configuration Test',
                'description' => 'This is a test email to verify your SMTP settings are working correctly.',
                'priority' => 'medium',
                'status' => 'open',
                'category' => 'System Test'
            ];
            
            $result = $emailService->sendTicketCreationConfirmation(
                $testTicket,
                $settings['from_email'],
                'Test User'
            );
            
            if ($result) {
                return ['success' => true, 'message' => 'Test email sent successfully!'];
            } else {
                return ['success' => false, 'message' => 'Failed to send test email'];
            }
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
