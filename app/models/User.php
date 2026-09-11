<?php

/**
 * User Model
 */
class User
{
    private $db;
    private $table = 'users';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new user
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (firstname, lastname, email, password, role, student_id, phone, ext, vodafone, created_at)
                  VALUES
                  (:firstname, :lastname, :email, :password, :role, :student_id, :phone, :ext, :vodafone, NOW())";

        $stmt = $this->db->prepare($query);

        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        // Prepare variables
        $firstname = $data['firstname'];
        $lastname = $data['lastname'];
        $email = $data['email'];
        $password = $data['password'];
        $role = $data['role'];
        $student_id = $data['student_id'] ?? null;
        $phone = $data['phone'] ?? null;
        $ext = $data['ext'] ?? null;
        $vodafone = $data['vodafone'] ?? null;

        // Bind values
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':ext', $ext);
        $stmt->bindParam(':vodafone', $vodafone);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Find user by email
     */
    public function findByEmail($email)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Find user by ID
     */
    public function findById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function createPasswordSetupToken($userId, $expiresInHours = 24)
    {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + ((int) $expiresInHours * 3600));

        $delete = $this->db->prepare(
            "DELETE FROM password_reset_tokens WHERE user_id = :user_id AND used_at IS NULL"
        );
        $delete->execute(['user_id' => $userId]);

        $insert = $this->db->prepare(
            "INSERT INTO password_reset_tokens (user_id, token, expires_at, ip_address)
             VALUES (:user_id, :token, :expires_at, :ip_address)"
        );
        $insert->execute([
            'user_id' => $userId,
            'token' => $token,
            'expires_at' => $expiresAt,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
        ]);

        return $token;
    }

    /**
     * Update user
     */
    public function update($id, $data)
    {
        // Build dynamic query based on provided fields
        $fields = [];
        $params = [];
        
        // Only update fields that are provided in $data
        if (isset($data['firstname'])) {
            $fields[] = "firstname = :firstname";
            $params[':firstname'] = $data['firstname'];
        }
        
        if (isset($data['lastname'])) {
            $fields[] = "lastname = :lastname";
            $params[':lastname'] = $data['lastname'];
        }
        
        if (isset($data['email'])) {
            $fields[] = "email = :email";
            $params[':email'] = $data['email'];
        }
        
        if (isset($data['password']) && !empty($data['password'])) {
            $fields[] = "password = :password";
            // Note: Password should already be hashed before calling this method
            $params[':password'] = $data['password'];
        }
        
        if (isset($data['phone'])) {
            $fields[] = "phone = :phone";
            $params[':phone'] = $data['phone'];
        }
        
        if (isset($data['ext'])) {
            $fields[] = "ext = :ext";
            $params[':ext'] = $data['ext'];
        }
        
        if (isset($data['student_id'])) {
            $fields[] = "student_id = :student_id";
            $params[':student_id'] = $data['student_id'];
        }
        
        if (isset($data['vodafone'])) {
            $fields[] = "vodafone = :vodafone";
            $params[':vodafone'] = $data['vodafone'];
        }
        
        if (isset($data['reset_token'])) {
            $fields[] = "reset_token = :reset_token";
            $params[':reset_token'] = $data['reset_token'];
        }

        if (isset($data['reset_token_expires'])) {
            $fields[] = "reset_token_expires = :reset_token_expires";
            $params[':reset_token_expires'] = $data['reset_token_expires'];
        }
        
        // If no fields to update, return false
        if (empty($fields)) {
            return false;
        }
        
        // Build the query
        $query = "UPDATE " . $this->table . " SET " . implode(", ", $fields) . " WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        
        // Bind all parameters
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Get all users with specific role
     */
    public function getByRole($role, $limit = 0, $offset = 0)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE role = :role";

        if ($limit > 0) {
            $query .= " LIMIT " . $limit . " OFFSET " . $offset;
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':role', $role);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get all users
     */
    public function getAll($limit = 0, $offset = 0)
    {
        $query = "SELECT * FROM " . $this->table;

        if ($limit > 0) {
            $query .= " LIMIT " . $limit . " OFFSET " . $offset;
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Check if email exists
     */
    public function emailExists($email)
    {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Get agents assigned to a department
     */
    public function getAgentsByDepartment($department_id)
    {
        $query = "SELECT DISTINCT u.id, u.firstname, u.lastname, u.email
                  FROM " . $this->table . " u
                  INNER JOIN department_agents da ON u.id = da.user_id
                  INNER JOIN user_roles ur ON u.id = ur.user_id
                  INNER JOIN roles r ON ur.role_id = r.id
                  WHERE da.department_id = :department_id 
                  AND r.name IN ('Agent', 'Department Manager', 'Administrator', 'Super Admin')
                  ORDER BY u.firstname, u.lastname";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':department_id', $department_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
