<?php
/**
 * Simple RBAC Installation - Execute SQL directly
 */

require_once '../config/Config.php';
require_once '../config/Database.php';
require_once '../config/Constants.php';

header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html><html><head><title>RBAC Installation</title>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
    .container { background: white; padding: 20px; border-radius: 5px; max-width: 800px; margin: 0 auto; }
    .success { color: green; padding: 10px; background: #d4edda; margin: 10px 0; }
    .error { color: red; padding: 10px; background: #f8d7da; margin: 10px 0; }
    .info { color: blue; padding: 10px; background: #d1ecf1; margin: 10px 0; }
    pre { background: #f4f4f4; padding: 10px; overflow-x: auto; }
</style></head><body><div class='container'>";

echo "<h1>RBAC System Installation</h1>";

try {
    $database = new Database();
    $db = $database->connect();
    
    echo "<div class='info'>Connected to database: " . DB_NAME . "</div>";
    
    // Disable foreign key checks
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    echo "<div class='info'>Disabled foreign key checks</div>";
    
    // Drop existing tables
    echo "<h2>Step 1: Dropping existing RBAC tables...</h2>";
    $tables = ['user_roles', 'role_permissions', 'department_agents', 'permissions', 'roles'];
    foreach ($tables as $table) {
        try {
            $db->exec("DROP TABLE IF EXISTS $table");
            echo "<div class='success'>✓ Dropped table: $table</div>";
        } catch (PDOException $e) {
            echo "<div class='error'>Warning dropping $table: " . $e->getMessage() . "</div>";
        }
    }
    
    // Create roles table
    echo "<h2>Step 2: Creating RBAC tables...</h2>";
    
    $db->exec("
        CREATE TABLE roles (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(50) UNIQUE NOT NULL,
            display_name VARCHAR(100) NOT NULL,
            description TEXT,
            level INT NOT NULL DEFAULT 0,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_name (name),
            INDEX idx_level (level)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div class='success'>✓ Created table: roles</div>";
    
    // Create permissions table
    $db->exec("
        CREATE TABLE permissions (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) UNIQUE NOT NULL,
            display_name VARCHAR(150) NOT NULL,
            description TEXT,
            module VARCHAR(50) NOT NULL,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_name (name),
            INDEX idx_module (module)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div class='success'>✓ Created table: permissions</div>";
    
    // Create role_permissions table
    $db->exec("
        CREATE TABLE role_permissions (
            id INT PRIMARY KEY AUTO_INCREMENT,
            role_id INT NOT NULL,
            permission_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
            FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
            UNIQUE KEY unique_role_permission (role_id, permission_id),
            INDEX idx_role_id (role_id),
            INDEX idx_permission_id (permission_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div class='success'>✓ Created table: role_permissions</div>";
    
    // Create user_roles table
    $db->exec("
        CREATE TABLE user_roles (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            role_id INT NOT NULL,
            assigned_by INT,
            assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
            FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL,
            UNIQUE KEY unique_user_role (user_id, role_id),
            INDEX idx_user_id (user_id),
            INDEX idx_role_id (role_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div class='success'>✓ Created table: user_roles</div>";
    
    // Create department_agents table
    $db->exec("
        CREATE TABLE department_agents (
            id INT PRIMARY KEY AUTO_INCREMENT,
            department_id INT NOT NULL,
            user_id INT NOT NULL,
            is_manager BOOLEAN DEFAULT FALSE,
            can_assign_tickets BOOLEAN DEFAULT TRUE,
            can_close_tickets BOOLEAN DEFAULT FALSE,
            assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_dept_agent (department_id, user_id),
            INDEX idx_department_id (department_id),
            INDEX idx_user_id (user_id),
            INDEX idx_is_manager (is_manager)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<div class='success'>✓ Created table: department_agents</div>";
    
    // Re-enable foreign key checks
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "<div class='info'>Re-enabled foreign key checks</div>";
    
    // Insert default roles
    echo "<h2>Step 3: Inserting default roles...</h2>";
    $roles = [
        ['super_admin', 'Super Administrator', 'Full system access - can manage everything including other admins', 100],
        ['admin', 'Administrator', 'System administrator - can manage most aspects except super admin functions', 80],
        ['department_manager', 'Department Manager', 'Can manage their assigned department, view department tickets, assign agents', 50],
        ['agent', 'Support Agent', 'Can view and respond to tickets assigned to their department', 10],
        ['user', 'Customer/User', 'Regular user - can create and view their own tickets', 5],
        ['guest', 'Guest User', 'Guest access - limited permissions', 1]
    ];
    
    $stmt = $db->prepare("INSERT INTO roles (name, display_name, description, level) VALUES (?, ?, ?, ?)");
    foreach ($roles as $role) {
        $stmt->execute($role);
        echo "<div class='success'>✓ Created role: {$role[1]}</div>";
    }
    
    // Insert permissions
    echo "<h2>Step 4: Inserting permissions...</h2>";
    $permissions = [
        // Ticket permissions
        ['ticket.view_all', 'View All Tickets', 'View all tickets across all departments', 'tickets'],
        ['ticket.view_department', 'View Department Tickets', 'View tickets in assigned department(s)', 'tickets'],
        ['ticket.view_assigned', 'View Assigned Tickets', 'View only tickets assigned to user', 'tickets'],
        ['ticket.view_own', 'View Own Tickets', 'View only tickets created by user', 'tickets'],
        ['ticket.create', 'Create Ticket', 'Create new support tickets', 'tickets'],
        ['ticket.edit_all', 'Edit All Tickets', 'Edit any ticket in the system', 'tickets'],
        ['ticket.edit_department', 'Edit Department Tickets', 'Edit tickets in assigned department', 'tickets'],
        ['ticket.assign', 'Assign Tickets', 'Assign tickets to agents', 'tickets'],
        ['ticket.close', 'Close Tickets', 'Close/resolve tickets', 'tickets'],
        // User permissions
        ['user.view_all', 'View All Users', 'View all users in the system', 'users'],
        ['user.view_department', 'View Department Users', 'View users in assigned department', 'users'],
        ['user.create', 'Create Users', 'Create new user accounts', 'users'],
        ['user.edit_all', 'Edit All Users', 'Edit any user account', 'users'],
        // Department permissions
        ['department.view_all', 'View All Departments', 'View all departments', 'departments'],
        ['department.view_own', 'View Own Department', 'View assigned department only', 'departments'],
        ['department.edit_own', 'Edit Own Department', 'Edit assigned department settings', 'departments'],
        // Admin permissions
        ['admin.access', 'Access Admin Panel', 'Access the administration panel', 'admin']
    ];
    
    $stmt = $db->prepare("INSERT INTO permissions (name, display_name, description, module) VALUES (?, ?, ?, ?)");
    $permCount = 0;
    foreach ($permissions as $perm) {
        $stmt->execute($perm);
        $permCount++;
    }
    echo "<div class='success'>✓ Created $permCount permissions</div>";
    
    // Assign permissions to roles
    echo "<h2>Step 5: Assigning permissions to roles...</h2>";
    
    // Super Admin gets all permissions
    $db->exec("INSERT INTO role_permissions (role_id, permission_id) SELECT 1, id FROM permissions");
    echo "<div class='success'>✓ Assigned all permissions to Super Administrator</div>";
    
    // Department Manager permissions
    $deptMgrPerms = [
        'ticket.view_department', 'ticket.view_assigned', 'ticket.create',
        'ticket.edit_department', 'ticket.assign', 'ticket.close',
        'user.view_department', 'department.view_own', 'department.edit_own', 'admin.access'
    ];
    foreach ($deptMgrPerms as $perm) {
        $db->exec("INSERT INTO role_permissions (role_id, permission_id) 
                   SELECT 3, id FROM permissions WHERE name = '$perm'");
    }
    echo "<div class='success'>✓ Assigned permissions to Department Manager</div>";
    
    // Agent permissions
    $agentPerms = [
        'ticket.view_department', 'ticket.view_assigned', 'ticket.create',
        'ticket.close', 'user.view_department', 'department.view_own', 'admin.access'
    ];
    foreach ($agentPerms as $perm) {
        $db->exec("INSERT INTO role_permissions (role_id, permission_id) 
                   SELECT 4, id FROM permissions WHERE name = '$perm'");
    }
    echo "<div class='success'>✓ Assigned permissions to Agent</div>";
    
    // User permissions
    $db->exec("INSERT INTO role_permissions (role_id, permission_id) 
               SELECT 5, id FROM permissions WHERE name = 'ticket.view_own'");
    $db->exec("INSERT INTO role_permissions (role_id, permission_id) 
               SELECT 5, id FROM permissions WHERE name = 'ticket.create'");
    echo "<div class='success'>✓ Assigned permissions to User</div>";
    
    // Migrate existing users
    echo "<h2>Step 6: Migrating existing users...</h2>";
    
    // Admins -> Super Admin
    $result = $db->exec("INSERT INTO user_roles (user_id, role_id, assigned_by) 
                         SELECT id, 1, 1 FROM users WHERE role = 'admin'");
    echo "<div class='success'>✓ Migrated admins to Super Admin role ($result users)</div>";
    
    // Agents -> Agent
    $result = $db->exec("INSERT INTO user_roles (user_id, role_id, assigned_by) 
                         SELECT id, 4, 1 FROM users WHERE role = 'agent'");
    echo "<div class='success'>✓ Migrated agents to Agent role ($result users)</div>";
    
    // Users -> User
    $result = $db->exec("INSERT INTO user_roles (user_id, role_id, assigned_by) 
                         SELECT id, 5, 1 FROM users WHERE role = 'user'");
    echo "<div class='success'>✓ Migrated users to User role ($result users)</div>";
    
    // Migrate department managers
    echo "<h2>Step 7: Setting up department managers...</h2>";
    
    // Check if departments table has manager_id column
    $columns = $db->query("SHOW COLUMNS FROM departments LIKE 'manager_id'")->fetchAll();
    
    if (!empty($columns)) {
        // Insert into department_agents
        $result = $db->exec("INSERT INTO department_agents (department_id, user_id, is_manager, can_assign_tickets, can_close_tickets)
                             SELECT id, manager_id, TRUE, TRUE, TRUE
                             FROM departments WHERE manager_id IS NOT NULL");
        echo "<div class='success'>✓ Added department managers to department_agents ($result managers)</div>";
        
        // Upgrade to Department Manager role
        $db->exec("INSERT IGNORE INTO user_roles (user_id, role_id, assigned_by)
                   SELECT DISTINCT manager_id, 3, 1 FROM departments WHERE manager_id IS NOT NULL");
        echo "<div class='success'>✓ Upgraded department managers to Department Manager role</div>";
    } else {
        echo "<div class='info'>ℹ Departments table doesn't have manager_id column - skipping department manager setup</div>";
        echo "<div class='info'>You can manually assign Department Manager role to users later</div>";
    }
    
    // Show summary
    echo "<h2>✅ Installation Complete!</h2>";
    
    $stats = [
        'Roles' => $db->query("SELECT COUNT(*) FROM roles")->fetchColumn(),
        'Permissions' => $db->query("SELECT COUNT(*) FROM permissions")->fetchColumn(),
        'Role-Permission Mappings' => $db->query("SELECT COUNT(*) FROM role_permissions")->fetchColumn(),
        'User Role Assignments' => $db->query("SELECT COUNT(*) FROM user_roles")->fetchColumn(),
        'Department Agents' => $db->query("SELECT COUNT(*) FROM department_agents")->fetchColumn()
    ];
    
    echo "<ul>";
    foreach ($stats as $name => $count) {
        echo "<li><strong>$name:</strong> $count</li>";
    }
    echo "</ul>";
    
    echo "<div class='success'><strong>RBAC system installed successfully!</strong></div>";
    echo "<p><a href='" . APP_URL . "'>Go to Application</a> | <a href='" . APP_URL . "admin/dashboard'>Go to Admin Dashboard</a></p>";
    
} catch (PDOException $e) {
    echo "<div class='error'><h2>❌ Installation Failed</h2>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='error'><h2>❌ Installation Failed</h2>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "</div></body></html>";
?>
