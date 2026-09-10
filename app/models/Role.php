<?php

/**
 * Role Model - Handles role operations
 */
class Role
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /**
     * Get all active roles
     */
    public function getAll()
    {
        $query = "SELECT * FROM roles WHERE is_active = 1 ORDER BY level DESC, display_name ASC";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get role by ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM roles WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get role by name
     */
    public function getByName($name)
    {
        $query = "SELECT * FROM roles WHERE name = :name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['name' => $name]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get user's roles
     */
    public function getUserRoles($userId)
    {
        $query = "SELECT r.* FROM roles r
                  INNER JOIN user_roles ur ON r.id = ur.role_id
                  WHERE ur.user_id = :user_id AND r.is_active = 1
                  ORDER BY r.level DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get user's highest role (by level)
     */
    public function getUserHighestRole($userId)
    {
        $query = "SELECT r.* FROM roles r
                  INNER JOIN user_roles ur ON r.id = ur.role_id
                  WHERE ur.user_id = :user_id AND r.is_active = 1
                  ORDER BY r.level DESC
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Check if user has specific role
     */
    public function userHasRole($userId, $roleName)
    {
        $query = "SELECT COUNT(*) as count FROM user_roles ur
                  INNER JOIN roles r ON ur.role_id = r.id
                  WHERE ur.user_id = :user_id AND r.name = :role_name AND r.is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'user_id' => $userId,
            'role_name' => $roleName
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /**
     * Check if user has any of the specified roles
     */
    public function userHasAnyRole($userId, $roleNames)
    {
        if (empty($roleNames)) return false;
        
        $placeholders = str_repeat('?,', count($roleNames) - 1) . '?';
        $query = "SELECT COUNT(*) as count FROM user_roles ur
                  INNER JOIN roles r ON ur.role_id = r.id
                  WHERE ur.user_id = ? AND r.name IN ($placeholders) AND r.is_active = 1";
        
        $params = array_merge([$userId], $roleNames);
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /**
     * Assign role to user
     */
    public function assignToUser($userId, $roleId, $assignedBy = null)
    {
        $query = "INSERT INTO user_roles (user_id, role_id, assigned_by) 
                  VALUES (:user_id, :role_id, :assigned_by)
                  ON DUPLICATE KEY UPDATE assigned_by = VALUES(assigned_by)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'user_id' => $userId,
            'role_id' => $roleId,
            'assigned_by' => $assignedBy
        ]);
    }

    /**
     * Remove role from user
     */
    public function removeFromUser($userId, $roleId)
    {
        $query = "DELETE FROM user_roles WHERE user_id = :user_id AND role_id = :role_id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'user_id' => $userId,
            'role_id' => $roleId
        ]);
    }

    /**
     * Get all permissions for a role
     */
    public function getRolePermissions($roleId)
    {
        $query = "SELECT p.* FROM permissions p
                  INNER JOIN role_permissions rp ON p.id = rp.permission_id
                  WHERE rp.role_id = :role_id AND p.is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['role_id' => $roleId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all users with a specific role
     */
    public function getRoleUsers($roleId)
    {
        $query = "SELECT u.* FROM users u
                  INNER JOIN user_roles ur ON u.id = ur.user_id
                  WHERE ur.role_id = :role_id
                  ORDER BY u.firstname, u.lastname";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['role_id' => $roleId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a new role
     */
    public function create($data)
    {
        $query = "INSERT INTO roles (name, display_name, description, level, is_active) 
                  VALUES (:name, :display_name, :description, :level, :is_active)";
        $stmt = $this->conn->prepare($query);
        $success = $stmt->execute([
            'name' => $data['name'],
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'level' => $data['level'] ?? 0,
            'is_active' => $data['is_active'] ?? 1
        ]);
        
        return $success ? $this->conn->lastInsertId() : false;
    }

    /**
     * Update a role
     */
    public function update($id, $data)
    {
        $query = "UPDATE roles SET 
                  display_name = :display_name,
                  description = :description,
                  level = :level,
                  is_active = :is_active,
                  updated_at = CURRENT_TIMESTAMP
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'id' => $id,
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'level' => $data['level'] ?? 0,
            'is_active' => $data['is_active'] ?? 1
        ]);
    }

    /**
     * Delete a role (soft delete by setting is_active = 0)
     */
    public function delete($id)
    {
        $query = "UPDATE roles SET is_active = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Check if user's role level is greater than or equal to required level
     */
    public function userHasMinLevel($userId, $minLevel)
    {
        $query = "SELECT MAX(r.level) as max_level FROM roles r
                  INNER JOIN user_roles ur ON r.id = ur.role_id
                  WHERE ur.user_id = :user_id AND r.is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($result['max_level'] ?? 0) >= $minLevel;
    }

    /**
     * Get all roles with their permissions
     */
    public function getAllWithPermissions()
    {
        $roles = $this->getAll();
        
        foreach ($roles as &$role) {
            $query = "SELECT p.* FROM permissions p
                      INNER JOIN role_permissions rp ON p.id = rp.permission_id
                      WHERE rp.role_id = :role_id AND p.is_active = 1
                      ORDER BY p.module, p.display_name";
            $stmt = $this->conn->prepare($query);
            $stmt->execute(['role_id' => $role['id']]);
            $role['permissions'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $roles;
    }

    /**
     * Find role by ID (alias for getById for consistency)
     */
    public function findById($id)
    {
        return $this->getById($id);
    }

    /**
     * Get count of users assigned to this role
     */
    public function getUserCount($roleId)
    {
        $query = "SELECT COUNT(*) as count FROM user_roles WHERE role_id = :role_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['role_id' => $roleId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    /**
     * Count distinct users assigned one or more of the supplied active roles.
     */
    public function countUsersWithRoles($roleNames)
    {
        if (empty($roleNames)) {
            return 0;
        }

        $placeholders = implode(',', array_fill(0, count($roleNames), '?'));
        $query = "SELECT COUNT(DISTINCT ur.user_id) AS count
                  FROM user_roles ur
                  INNER JOIN roles r ON r.id = ur.role_id
                  WHERE r.name IN ($placeholders) AND r.is_active = 1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute(array_values($roleNames));
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) ($result['count'] ?? 0);
    }

    /**
     * Update role permissions
     * @param int $roleId
     * @param array $permissionIds Array of permission IDs
     * @return bool
     */
    public function updatePermissions($roleId, $permissionIds)
    {
        try {
            // Begin transaction
            $this->conn->beginTransaction();
            
            // Delete existing permissions for this role
            $deleteQuery = "DELETE FROM role_permissions WHERE role_id = :role_id";
            $deleteStmt = $this->conn->prepare($deleteQuery);
            $deleteStmt->execute(['role_id' => $roleId]);
            
            // Insert new permissions
            if (!empty($permissionIds)) {
                $insertQuery = "INSERT INTO role_permissions (role_id, permission_id) VALUES (:role_id, :permission_id)";
                $insertStmt = $this->conn->prepare($insertQuery);
                
                foreach ($permissionIds as $permissionId) {
                    $insertStmt->execute([
                        'role_id' => $roleId,
                        'permission_id' => $permissionId
                    ]);
                }
            }
            
            // Commit transaction
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            // Rollback on error
            $this->conn->rollBack();
            error_log("Error updating role permissions: " . $e->getMessage());
            return false;
        }
    }
}
