<?php

/**
 * DepartmentAgent Model - Handles agent-department assignments
 */
class DepartmentAgent
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /**
     * Get all departments assigned to a user
     * Super Admins automatically get all departments with full permissions
     */
    public function getUserDepartments($userId)
    {
        // Check if user is Super Admin
        $roleModel = new Role();
        $userRoles = $roleModel->getUserRoles($userId);
        $isSuperAdmin = false;
        
        foreach ($userRoles as $role) {
            if ($role['name'] === 'super_admin') {
                $isSuperAdmin = true;
                break;
            }
        }
        
        // Super Admins get ALL departments with full permissions
        if ($isSuperAdmin) {
            $query = "SELECT d.*, 
                      1 as is_manager, 
                      1 as can_assign_tickets, 
                      1 as can_close_tickets
                      FROM departments d
                      WHERE d.is_active = 1
                      ORDER BY d.name";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        // Regular users get only their assigned departments
        $query = "SELECT d.*, da.is_manager, da.can_assign_tickets, da.can_close_tickets
                  FROM departments d
                  INNER JOIN department_agents da ON d.id = da.department_id
                  WHERE da.user_id = :user_id
                  ORDER BY d.name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get department IDs for a user (as array for quick checking)
     */
    public function getUserDepartmentIds($userId)
    {
        $departments = $this->getUserDepartments($userId);
        return array_column($departments, 'id');
    }

    /**
     * Get all agents in a department
     */
    public function getDepartmentAgents($departmentId)
    {
        $query = "SELECT u.*, da.is_manager, da.can_assign_tickets, da.can_close_tickets, da.assigned_at
                  FROM users u
                  INNER JOIN department_agents da ON u.id = da.user_id
                  WHERE da.department_id = :department_id
                  ORDER BY da.is_manager DESC, u.firstname, u.lastname";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['department_id' => $departmentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Check if user is assigned to department
     * Super Admins are automatically assigned to all departments
     */
    public function isUserInDepartment($userId, $departmentId)
    {
        // Check if user is Super Admin
        $roleModel = new Role();
        $userRoles = $roleModel->getUserRoles($userId);
        
        foreach ($userRoles as $role) {
            if ($role['name'] === 'super_admin') {
                return true; // Super Admins have access to all departments
            }
        }
        
        // Check explicit assignment
        $query = "SELECT COUNT(*) as count FROM department_agents 
                  WHERE user_id = :user_id AND department_id = :department_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'user_id' => $userId,
            'department_id' => $departmentId
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    /**
     * Check if user is a manager of department
     * Super Admins are automatically managers of all departments
     */
    public function isUserDepartmentManager($userId, $departmentId)
    {
        // Check if user is Super Admin
        $roleModel = new Role();
        $userRoles = $roleModel->getUserRoles($userId);
        
        foreach ($userRoles as $role) {
            if ($role['name'] === 'super_admin') {
                return true; // Super Admins are managers of all departments
            }
        }
        
        // Check explicit manager status
        $query = "SELECT is_manager FROM department_agents 
                  WHERE user_id = :user_id AND department_id = :department_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'user_id' => $userId,
            'department_id' => $departmentId
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result && $result['is_manager'] == 1;
    }

    /**
     * Get departments where user is a manager
     */
    public function getUserManagedDepartments($userId)
    {
        $query = "SELECT d.* FROM departments d
                  INNER JOIN department_agents da ON d.id = da.department_id
                  WHERE da.user_id = :user_id AND da.is_manager = 1
                  ORDER BY d.name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Assign user to department
     */
    public function assignAgent($departmentId, $userId, $isManager = false, $canAssign = true, $canClose = false)
    {
        $query = "INSERT INTO department_agents 
                  (department_id, user_id, is_manager, can_assign_tickets, can_close_tickets) 
                  VALUES (:department_id, :user_id, :is_manager, :can_assign, :can_close)
                  ON DUPLICATE KEY UPDATE 
                  is_manager = VALUES(is_manager),
                  can_assign_tickets = VALUES(can_assign_tickets),
                  can_close_tickets = VALUES(can_close_tickets)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'department_id' => $departmentId,
            'user_id' => $userId,
            'is_manager' => $isManager ? 1 : 0,
            'can_assign' => $canAssign ? 1 : 0,
            'can_close' => $canClose ? 1 : 0
        ]);
    }

    /**
     * Remove user from department
     */
    public function removeAgent($departmentId, $userId)
    {
        $query = "DELETE FROM department_agents WHERE department_id = :department_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'department_id' => $departmentId,
            'user_id' => $userId
        ]);
    }

    /**
     * Update agent permissions in department
     */
    public function updateAgentPermissions($departmentId, $userId, $isManager, $canAssign, $canClose)
    {
        $query = "UPDATE department_agents SET 
                  is_manager = :is_manager,
                  can_assign_tickets = :can_assign,
                  can_close_tickets = :can_close
                  WHERE department_id = :department_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'department_id' => $departmentId,
            'user_id' => $userId,
            'is_manager' => $isManager ? 1 : 0,
            'can_assign' => $canAssign ? 1 : 0,
            'can_close' => $canClose ? 1 : 0
        ]);
    }

    /**
     * Get agent's permissions in a specific department
     */
    public function getAgentPermissions($userId, $departmentId)
    {
        $query = "SELECT is_manager, can_assign_tickets, can_close_tickets 
                  FROM department_agents 
                  WHERE user_id = :user_id AND department_id = :department_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'user_id' => $userId,
            'department_id' => $departmentId
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Check if user can assign tickets in department
     * Super Admins can assign tickets in all departments
     */
    public function canAssignTickets($userId, $departmentId)
    {
        // Check if user is Super Admin
        $roleModel = new Role();
        $userRoles = $roleModel->getUserRoles($userId);
        
        foreach ($userRoles as $role) {
            if ($role['name'] === 'super_admin') {
                return true; // Super Admins can assign tickets everywhere
            }
        }
        
        $perms = $this->getAgentPermissions($userId, $departmentId);
        return $perms && $perms['can_assign_tickets'] == 1;
    }

    /**
     * Check if user can close tickets in department
     * Super Admins can close tickets in all departments
     */
    public function canCloseTickets($userId, $departmentId)
    {
        // Check if user is Super Admin
        $roleModel = new Role();
        $userRoles = $roleModel->getUserRoles($userId);
        
        foreach ($userRoles as $role) {
            if ($role['name'] === 'super_admin') {
                return true; // Super Admins can close tickets everywhere
            }
        }
        
        $perms = $this->getAgentPermissions($userId, $departmentId);
        return $perms && $perms['can_close_tickets'] == 1;
    }

    /**
     * Get count of agents in department
     */
    public function getDepartmentAgentCount($departmentId)
    {
        $query = "SELECT COUNT(*) as count FROM department_agents WHERE department_id = :department_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['department_id' => $departmentId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    /**
     * Get all department-agent assignments
     */
    public function getAll()
    {
        $query = "SELECT da.*, u.firstname, u.lastname, u.email, d.name as department_name
                  FROM department_agents da
                  INNER JOIN users u ON da.user_id = u.id
                  INNER JOIN departments d ON da.department_id = d.id
                  ORDER BY d.name, u.firstname, u.lastname";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
