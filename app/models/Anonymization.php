<?php
/**
 * Anonymization Model
 * Handles ticket anonymization for privacy/GDPR compliance
 */

class Anonymization
{
    private $conn;
    
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    /**
     * Get anonymization settings
     */
    public function getSettings()
    {
        $query = "SELECT setting_key, setting_value FROM anonymization_settings";
        $stmt = $this->conn->query($query);
        $settings = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        return $settings;
    }
    
    /**
     * Get a specific setting
     */
    public function getSetting($key, $default = null)
    {
        $query = "SELECT setting_value FROM anonymization_settings WHERE setting_key = :key";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? $result['setting_value'] : $default;
    }
    
    /**
     * Update a setting
     */
    public function updateSetting($key, $value, $userId = null)
    {
        // Log the update attempt
        error_log("Updating setting: {$key} = {$value}");
        
        // Use INSERT ... ON DUPLICATE KEY UPDATE to ensure the setting exists
        // Note: VALUES() function references the INSERT values in the UPDATE clause
        $query = "INSERT INTO anonymization_settings (setting_key, setting_value, updated_by, updated_at)
                  VALUES (:key, :value, :user_id, NOW())
                  ON DUPLICATE KEY UPDATE 
                      setting_value = VALUES(setting_value),
                      updated_by = VALUES(updated_by),
                      updated_at = NOW()";
        $stmt = $this->conn->prepare($query);
        $result = $stmt->execute([
            'key' => $key,
            'value' => $value,
            'user_id' => $userId
        ]);
        
        if (!$result) {
            error_log("Failed to update setting: {$key} = {$value}");
        } else {
            error_log("Successfully updated setting: {$key} = {$value}");
        }
        
        return $result;
    }
    
    /**
     * Get tickets eligible for auto-anonymization
     */
    public function getEligibleTickets()
    {
        $days = (int)$this->getSetting('auto_anonymize_days', 10);
        
        $query = "SELECT t.*, 
                         u.firstname, u.lastname, u.email, u.phone,
                         DATEDIFF(NOW(), t.closed_at) as days_since_closed
                  FROM tickets t
                  LEFT JOIN users u ON t.user_id = u.id
                  WHERE t.status IN ('closed', 'resolved')
                    AND t.closed_at IS NOT NULL
                    AND t.closed_at < DATE_SUB(NOW(), INTERVAL :days DAY)
                    AND t.is_anonymized = 0
                    AND t.prevent_anonymization = 0";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['days' => $days]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Anonymize a ticket
     */
    public function anonymizeTicket($ticketId, $userId = null, $permanent = false)
    {
        try {
            $this->conn->beginTransaction();
            
            // Get current ticket data
            $ticketModel = new Ticket();
            $ticket = $ticketModel->getById($ticketId);
            
            if (!$ticket) {
                throw new Exception('Ticket not found');
            }
            
            if ($ticket['is_anonymized']) {
                throw new Exception('Ticket is already anonymized');
            }
            
            // Get user data
            $userModel = new User();
            $user = $userModel->findById($ticket['user_id']);
            
            // Store original data (encrypted)
            $originalData = [
                'user_id' => $ticket['user_id'],
                'firstname' => $user['firstname'] ?? '',
                'lastname' => $user['lastname'] ?? '',
                'email' => $user['email'] ?? '',
                'phone' => $user['phone'] ?? '',
                'student_id' => $user['student_id'] ?? ''
            ];
            
            $encryptedData = $permanent ? null : $this->encryptData($originalData);
            
            // Get anonymized values from settings
            $anonName = $this->getSetting('anonymized_user_name', 'Anonymous User');
            $anonEmail = $this->getSetting('anonymized_user_email', 'anonymized@system.local');
            // Update user data with anonymized values
            $updateUser = "UPDATE users 
                          SET firstname = :firstname,
                              lastname = '',
                              email = :email,
                              phone = NULL,
                              student_id = NULL
                          WHERE id = :user_id";
            $stmt = $this->conn->prepare($updateUser);
            $stmt->execute([
                'firstname' => $anonName,
                'email' => $anonEmail . '.' . $ticket['user_id'], // Make email unique
                'user_id' => $ticket['user_id']
            ]);
            
            // Update ticket
            $updateTicket = "UPDATE tickets 
                            SET is_anonymized = 1,
                                anonymized_at = NOW(),
                                anonymized_by = :anonymized_by,
                                original_user_data = :original_data
                            WHERE id = :ticket_id";
            $stmt = $this->conn->prepare($updateTicket);
            $stmt->execute([
                'anonymized_by' => $userId,
                'original_data' => $encryptedData,
                'ticket_id' => $ticketId
            ]);
            
            // Log the action
            $this->logAction($ticketId, $permanent ? 'permanently_deleted' : 'anonymized', $userId, json_encode($originalData));
            
            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Anonymization error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Restore anonymized ticket data
     */
    public function restoreTicket($ticketId, $userId = null)
    {
        try {
            $this->conn->beginTransaction();
            
            // Get ticket
            $query = "SELECT * FROM tickets WHERE id = :ticket_id AND is_anonymized = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute(['ticket_id' => $ticketId]);
            $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$ticket) {
                throw new Exception('Ticket not found or not anonymized');
            }
            
            if (!$ticket['original_user_data']) {
                throw new Exception('Original data was permanently deleted and cannot be restored');
            }
            
            // Decrypt original data
            $originalData = $this->decryptData($ticket['original_user_data']);
            
            if (!$originalData) {
                throw new Exception('Failed to decrypt original data');
            }
            
            // Restore user data
            $updateUser = "UPDATE users 
                          SET firstname = :firstname,
                              lastname = :lastname,
                              email = :email,
                              phone = :phone,
                              student_id = :student_id
                          WHERE id = :user_id";
            $stmt = $this->conn->prepare($updateUser);
            $stmt->execute([
                'firstname' => $originalData['firstname'] ?? '',
                'lastname' => $originalData['lastname'] ?? '',
                'email' => $originalData['email'] ?? '',
                'phone' => $originalData['phone'] ?? null,
                'student_id' => isset($originalData['student_id']) && $originalData['student_id'] !== '' ? $originalData['student_id'] : null,
                'user_id' => $ticket['user_id']
            ]);
            
            // Update ticket
            $updateTicket = "UPDATE tickets 
                            SET is_anonymized = 0,
                                anonymized_at = NULL,
                                anonymized_by = NULL,
                                original_user_data = NULL
                            WHERE id = :ticket_id";
            $stmt = $this->conn->prepare($updateTicket);
            $stmt->execute(['ticket_id' => $ticketId]);
            
            // Log the action
            $this->logAction($ticketId, 'restored', $userId);
            
            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Restore error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Permanently delete original data
     */
    public function permanentlyDeleteData($ticketId, $userId = null)
    {
        $query = "UPDATE tickets 
                  SET original_user_data = NULL 
                  WHERE id = :ticket_id AND is_anonymized = 1";
        $stmt = $this->conn->prepare($query);
        $result = $stmt->execute(['ticket_id' => $ticketId]);
        
        if ($result) {
            $this->logAction($ticketId, 'permanently_deleted', $userId, 'Original user data permanently deleted');
        }
        
        return $result;
    }
    
    /**
     * Toggle prevent anonymization flag
     */
    public function togglePreventAnonymization($ticketId, $prevent, $userId = null)
    {
        $query = "UPDATE tickets 
                  SET prevent_anonymization = :prevent 
                  WHERE id = :ticket_id";
        $stmt = $this->conn->prepare($query);
        $result = $stmt->execute([
            'prevent' => $prevent ? 1 : 0,
            'ticket_id' => $ticketId
        ]);
        
        if ($result) {
            $action = $prevent ? 'prevented' : 'un_prevented';
            $this->logAction($ticketId, $action, $userId);
        }
        
        return $result;
    }
    
    /**
     * Get anonymization statistics
     */
    public function getStatistics()
    {
        $days = (int)$this->getSetting('auto_anonymize_days', 10);
        
        $query = "SELECT 
                    COUNT(*) as total_closed,
                    SUM(CASE WHEN is_anonymized = 1 THEN 1 ELSE 0 END) as anonymized_count,
                    SUM(CASE WHEN prevent_anonymization = 1 THEN 1 ELSE 0 END) as prevented_count,
                    SUM(CASE WHEN closed_at < DATE_SUB(NOW(), INTERVAL :days DAY) 
                             AND is_anonymized = 0 
                             AND prevent_anonymization = 0 THEN 1 ELSE 0 END) as eligible_count
                  FROM tickets
                  WHERE status IN ('closed', 'resolved')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['days' => $days]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get anonymization log for a ticket
     */
    public function getTicketLog($ticketId)
    {
        $query = "SELECT al.*, u.firstname, u.lastname
                  FROM anonymization_log al
                  LEFT JOIN users u ON al.performed_by = u.id
                  WHERE al.ticket_id = :ticket_id
                  ORDER BY al.performed_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['ticket_id' => $ticketId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Log an anonymization action
     */
    private function logAction($ticketId, $action, $userId = null, $originalData = null, $notes = null)
    {
        $query = "INSERT INTO anonymization_log (ticket_id, action, performed_by, original_data, notes)
                  VALUES (:ticket_id, :action, :user_id, :original_data, :notes)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'ticket_id' => $ticketId,
            'action' => $action,
            'user_id' => $userId,
            'original_data' => $originalData,
            'notes' => $notes
        ]);
    }
    
    /**
     * Encrypt sensitive data
     */
    private function encryptData($data)
    {
        // Simple encryption - in production, use stronger encryption
        $key = defined('ENCRYPTION_KEY') ? ENCRYPTION_KEY : 'default_key_change_this';
        $json = json_encode($data);
        return base64_encode(openssl_encrypt($json, 'AES-256-CBC', $key, 0, substr(md5($key), 0, 16)));
    }
    
    /**
     * Decrypt sensitive data
     */
    private function decryptData($encrypted)
    {
        try {
            $key = defined('ENCRYPTION_KEY') ? ENCRYPTION_KEY : 'default_key_change_this';
            $decrypted = openssl_decrypt(base64_decode($encrypted), 'AES-256-CBC', $key, 0, substr(md5($key), 0, 16));
            return json_decode($decrypted, true);
        } catch (Exception $e) {
            error_log("Decryption error: " . $e->getMessage());
            return null;
        }
    }
}
