<?php

/**
 * Permission Model - Handles permission operations and checks
 */
class Permission
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /**
     * Get all active permissions
     */
    public function getAll()
    {
        $query = "SELECT * FROM permissions WHERE is_active = 1 ORDER BY module, display_name";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get permissions grouped by module
     */
    public function getAllGrouped()
    {
        $permissions = $this->getAll();
        $grouped = [];
        foreach ($permissions as $permission) {
            $module = $permission['module'];
            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }
            $grouped[$module][] = $permission;
        }
        return $grouped;
    }

    /**
     * Get permission by ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM permissions WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get permission by name
     */
    public function getByName($name)
    {
        $query = "SELECT * FROM permissions WHERE name = :name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['name' => $name]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all permissions for a user (through their roles)
     */
    public function getUserPermissions($userId)
    {
        $query = "SELECT DISTINCT p.* FROM permissions p
                  INNER JOIN role_permissions rp ON p.id = rp.permission_id
                  INNER JOIN user_roles ur ON rp.role_id = ur.role_id
                  INNER JOIN roles r ON ur.role_id = r.id
                  WHERE ur.user_id = :user_id AND p.is_active = 1 AND r.is_active = 1
                  ORDER BY p.module, p.display_name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Check if user has specific permission
     */
    public function userHasPermission($userId, $permissionName)
    {
        $query = "SELECT COUNT(*) as count FROM permissions p
                  INNER JOIN role_permissions rp ON p.id = rp.permission_id
                  INNER JOIN user_roles ur ON rp.role_id = ur.role_id
                  INNER JOIN roles r ON ur.role_id = r.id
                  WHERE ur.user_id = :user_id 
                  AND p.name = :permission_name 
                  AND p.is_active = 1 
                  AND r.is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'user_id' => $userId,
            'permission_name' => $permissionName
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /**
     * Check if user has any of the specified permissions
     */
    public function userHasAnyPermission($userId, $permissionNames)
    {
        if (empty($permissionNames)) return false;
        
        $placeholders = str_repeat('?,', count($permissionNames) - 1) . '?';
        $query = "SELECT COUNT(*) as count FROM permissions p
                  INNER JOIN role_permissions rp ON p.id = rp.permission_id
                  INNER JOIN user_roles ur ON rp.role_id = ur.role_id
                  INNER JOIN roles r ON ur.role_id = r.id
                  WHERE ur.user_id = ? 
                  AND p.name IN ($placeholders) 
                  AND p.is_active = 1 
                  AND r.is_active = 1";
        
        $params = array_merge([$userId], $permissionNames);
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /**
     * Check if user has all specified permissions
     */
    public function userHasAllPermissions($userId, $permissionNames)
    {
        if (empty($permissionNames)) return false;
        
        foreach ($permissionNames as $permission) {
            if (!$this->userHasPermission($userId, $permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get permissions by module
     */
    public function getByModule($module)
    {
        $query = "SELECT * FROM permissions WHERE module = :module AND is_active = 1 ORDER BY display_name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['module' => $module]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Assign permission to role
     */
    public function assignToRole($permissionId, $roleId)
    {
        $query = "INSERT INTO role_permissions (role_id, permission_id) 
                  VALUES (:role_id, :permission_id)
                  ON DUPLICATE KEY UPDATE role_id = :role_id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'role_id' => $roleId,
            'permission_id' => $permissionId
        ]);
    }

    /**
     * Remove permission from role
     */
    public function removeFromRole($permissionId, $roleId)
    {
        $query = "DELETE FROM role_permissions WHERE role_id = :role_id AND permission_id = :permission_id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'role_id' => $roleId,
            'permission_id' => $permissionId
        ]);
    }

    /**
     * Sync role permissions (replace all permissions for a role)
     */
    public function syncRolePermissions($roleId, $permissionIds)
    {
        // Begin transaction
        $this->conn->beginTransaction();
        
        try {
            // Remove all existing permissions for this role
            $deleteQuery = "DELETE FROM role_permissions WHERE role_id = :role_id";
            $deleteStmt = $this->conn->prepare($deleteQuery);
            $deleteStmt->execute(['role_id' => $roleId]);
            
            // Add new permissions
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
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    /**
     * Create a new permission
     */
    /**
     * Create a new permission
     */
    public function create($data)
    {
        $query = "INSERT INTO permissions (name, display_name, description, module, is_active) 
                  VALUES (:name, :display_name, :description, :module, :is_active)";
        $stmt = $this->conn->prepare($query);
        $success = $stmt->execute([
            'name' => $data['name'],
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'module' => $data['module'],
            'is_active' => $data['is_active'] ?? 1
        ]);
        
        return $success ? $this->conn->lastInsertId() : false;
    }

    /**
     * Update a permission
     */
    public function update($id, $data)
    {
        $query = "UPDATE permissions SET 
                  display_name = :display_name,
                  description = :description,
                  module = :module,
                  is_active = :is_active
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'id' => $id,
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'module' => $data['module'],
            'is_active' => $data['is_active'] ?? 1
        ]);
    }

    /**
     * Delete a permission (soft delete)
     */
    public function delete($id)
    {
        $query = "UPDATE permissions SET is_active = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Get user's permission names as array (for quick checking)
     */
    public function getUserPermissionNames($userId)
    {
        $permissions = $this->getUserPermissions($userId);
        return array_column($permissions, 'name');
    }

    /**
     * Get permissions grouped by module (alias for getAllGrouped)
     */
    public function getAllGroupedByModule()
    {
        return $this->getAllGrouped();
    }

    /**
     * Find permission by ID (alias for getById for consistency)
     */
    public function findById($id)
    {
        return $this->getById($id);
    }

    /**
     * Get count of roles that have this permission
     */
    public function getRoleCount($permissionId)
    {
        $query = "SELECT COUNT(*) as count FROM role_permissions WHERE permission_id = :permission_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['permission_id' => $permissionId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }

    /**
     * Create new permission and return the ID
     */
    public function createAndGetId($data)
    {
        $query = "INSERT INTO permissions (name, display_name, description, module, is_active) 
                  VALUES (:name, :display_name, :description, :module, :is_active)";
        $stmt = $this->conn->prepare($query);
        $success = $stmt->execute([
            'name' => $data['name'],
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'module' => $data['module'],
            'is_active' => $data['is_active'] ?? 1
        ]);
        
        return $success ? $this->conn->lastInsertId() : false;
    }
}
