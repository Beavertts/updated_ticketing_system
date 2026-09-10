<?php

/**
 * Authentication Middleware with RBAC Support
 */
class Auth
{
    private static $roleModel = null;
    private static $permissionModel = null;
    private static $departmentAgentModel = null;

    /**
     * Get Role model instance
     */
    private static function getRoleModel()
    {
        if (self::$roleModel === null) {
            self::$roleModel = new Role();
        }
        return self::$roleModel;
    }

    /**
     * Get Permission model instance
     */
    private static function getPermissionModel()
    {
        if (self::$permissionModel === null) {
            self::$permissionModel = new Permission();
        }
        return self::$permissionModel;
    }

    /**
     * Get DepartmentAgent model instance
     */
    private static function getDepartmentAgentModel()
    {
        if (self::$departmentAgentModel === null) {
            self::$departmentAgentModel = new DepartmentAgent();
        }
        return self::$departmentAgentModel;
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get current user
     */
    public static function user()
    {
        if (self::isLoggedIn()) {
            $userModel = new User();
            return $userModel->findById($_SESSION['user_id']);
        }
        return null;
    }

    /**
     * Get current user ID
     */
    public static function userId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Check if user has specific role (RBAC only)
     */
    public static function hasRole($role)
    {
        if (self::isLoggedIn()) {
            // RBAC check only - legacy role field is deprecated
            return self::getRoleModel()->userHasRole(self::userId(), $role);
        }
        return false;
    }

    /**
     * Check if user has any of the specified roles
     */
    public static function hasAnyRole($roles)
    {
        if (!self::isLoggedIn()) return false;
        
        $roleModel = self::getRoleModel();
        return $roleModel->userHasAnyRole(self::userId(), $roles);
    }

    /**
     * Check if user has all of the specified roles
     */
    public static function hasAllRoles($roles)
    {
        if (!self::isLoggedIn()) return false;
        
        foreach ($roles as $role) {
            if (!self::hasRole($role)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get user's highest role
     */
    public static function getHighestRole()
    {
        if (!self::isLoggedIn()) return null;
        
        return self::getRoleModel()->getUserHighestRole(self::userId());
    }

    /**
     * Get all user's roles
     */
    public static function getUserRoles()
    {
        if (!self::isLoggedIn()) return [];
        
        return self::getRoleModel()->getUserRoles(self::userId());
    }

    /**
     * Check if user is super admin
     */
    public static function isSuperAdmin()
    {
        return self::hasRole('super_admin');
    }

    /**
     * Check if user is admin (any level) - RBAC only
     */
    public static function isAdmin()
    {
        return self::hasAnyRole(['super_admin', 'admin']);
    }

    /**
     * Check if user is department manager
     */
    public static function isDepartmentManager()
    {
        return self::hasRole('department_manager');
    }

    /**
     * Check if user is agent - RBAC only
     */
    public static function isAgent()
    {
        return self::hasRole('agent');
    }

    /**
     * Check if user is regular user - RBAC only
     */
    public static function isUser()
    {
        return self::hasRole('user');
    }

    /**
     * Check if user has specific permission
     */
    public static function hasPermission($permission)
    {
        if (!self::isLoggedIn()) return false;
        
        // Super admins have all permissions
        if (self::isSuperAdmin()) return true;
        
        return self::getPermissionModel()->userHasPermission(self::userId(), $permission);
    }

    /**
     * Check if user has any of the specified permissions
     */
    public static function hasAnyPermission($permissions)
    {
        if (!self::isLoggedIn()) return false;
        
        // Super admins have all permissions
        if (self::isSuperAdmin()) return true;
        
        return self::getPermissionModel()->userHasAnyPermission(self::userId(), $permissions);
    }

    /**
     * Check if user has all specified permissions
     */
    public static function hasAllPermissions($permissions)
    {
        if (!self::isLoggedIn()) return false;
        
        // Super admins have all permissions
        if (self::isSuperAdmin()) return true;
        
        return self::getPermissionModel()->userHasAllPermissions(self::userId(), $permissions);
    }

    /**
     * Get user's department IDs
     */
    public static function getUserDepartments()
    {
        if (!self::isLoggedIn()) return [];
        
        return self::getDepartmentAgentModel()->getUserDepartmentIds(self::userId());
    }

    /**
     * Check if user is assigned to department
     */
    public static function isInDepartment($departmentId)
    {
        if (!self::isLoggedIn()) return false;
        
        // Super admins have access to all departments
        if (self::isSuperAdmin()) return true;
        
        return self::getDepartmentAgentModel()->isUserInDepartment(self::userId(), $departmentId);
    }

    /**
     * Check if user is a manager of specific department
     */
    public static function isDepartmentManagerOf($departmentId)
    {
        if (!self::isLoggedIn()) return false;
        
        // Super admins are managers of all departments
        if (self::isSuperAdmin()) return true;
        
        return self::getDepartmentAgentModel()->isUserDepartmentManager(self::userId(), $departmentId);
    }

    /**
     * Check if user can access a ticket based on department and permissions
     */
    public static function canAccessTicket($ticket)
    {
        if (!self::isLoggedIn()) return false;
        
        $userId = self::userId();
        
        // Super admins can access all tickets
        if (self::isSuperAdmin()) return true;
        
        // Users with view_all permission can access all tickets
        if (self::hasPermission('ticket.view_all')) return true;
        
        // Users can always access their own tickets
        if ($ticket['user_id'] == $userId) return true;
        
        // Users assigned to the ticket can access it
        if (isset($ticket['assigned_to']) && $ticket['assigned_to'] == $userId) return true;
        
        // Users with department access can view tickets in their department
        if (isset($ticket['department_id']) && self::isInDepartment($ticket['department_id'])) {
            if (self::hasPermission('ticket.view_department')) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Redirect if not logged in
     */
    public static function requireLogin()
    {
        if (!self::isLoggedIn()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
            header('Location: ' . APP_URL . 'login');
            exit;
        }
    }

    /**
     * Show access denied page with nice modal
     */
    private static function denyAccess($reason = '')
    {
        header('HTTP/1.0 403 Forbidden');
        include '../app/views/errors/access-denied.php';
        exit;
    }

    /**
     * Redirect if not admin
     */
    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            self::denyAccess('Admin privileges required to access this page');
        }
    }

    /**
     * Redirect if not super admin
     */
    public static function requireSuperAdmin()
    {
        self::requireLogin();
        if (!self::isSuperAdmin()) {
            self::denyAccess('Super Administrator privileges required to access this page');
        }
    }

    /**
     * Redirect if not department manager or admin
     */
    public static function requireDepartmentManager()
    {
        self::requireLogin();
        if (!self::isDepartmentManager() && !self::isAdmin()) {
            self::denyAccess('Department Manager privileges required to access this page');
        }
    }

    /**
     * Redirect if not agent or admin
     */
    public static function requireAgent()
    {
        self::requireLogin();
        if (!self::isAgent() && !self::isDepartmentManager() && !self::isAdmin()) {
            self::denyAccess('Support Agent privileges required to access this page');
        }
    }

    /**
     * Require specific permission
     */
    public static function requirePermission($permission)
    {
        self::requireLogin();
        if (!self::hasPermission($permission)) {
            self::denyAccess('Required permission: ' . $permission);
        }
    }

    /**
     * Require any of the specified permissions
     */
    public static function requireAnyPermission($permissions)
    {
        self::requireLogin();
        if (!self::hasAnyPermission($permissions)) {
            self::denyAccess('You need at least one of the required permissions to access this page');
        }
    }

    /**
     * Require all of the specified permissions
     */
    public static function requireAllPermissions($permissions)
    {
        self::requireLogin();
        if (!self::hasAllPermissions($permissions)) {
            self::denyAccess('You need all the required permissions to access this page');
        }
    }

    /**
     * Check if current user can manage another user (based on role hierarchy)
     */
    public static function canManageUser($targetUserId)
    {
        if (!self::isLoggedIn()) return false;
        
        // Super admins can manage anyone
        if (self::isSuperAdmin()) return true;
        
        // Users cannot manage themselves through this check
        if (self::userId() == $targetUserId) return false;
        
        // Get role levels
        $currentUserRole = self::getHighestRole();
        $targetUserRole = self::getRoleModel()->getUserHighestRole($targetUserId);
        
        // Can only manage users with lower role level
        return ($currentUserRole['level'] ?? 0) > ($targetUserRole['level'] ?? 0);
    }
}
