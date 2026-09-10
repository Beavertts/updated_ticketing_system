<?php
/**
 * Install RBAC (Role-Based Access Control) System
 * Run this script once to set up the RBAC tables and data
 */

require_once '../config/Config.php';
require_once '../config/Database.php';
require_once '../config/Constants.php';

echo "<!DOCTYPE html><html><head><title>RBAC Installation</title>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
    .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2 10px rgba(0,0,0,0.1); max-width: 900px; margin: 0 auto; }
    h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
    h2 { color: #555; margin-top: 30px; }
    .success { color: green; background: #d4edda; padding: 10px; border-left: 4px solid green; margin: 10px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-left: 4px solid red; margin: 10px 0; }
    .warning { color: orange; background: #fff3cd; padding: 10px; border-left: 4px solid orange; margin: 10px 0; }
    .info { color: blue; background: #d1ecf1; padding: 10px; border-left: 4px solid blue; margin: 10px 0; }
    table { width: 100%; border-collapse: collapse; margin: 15px 0; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background-color: #4CAF50; color: white; }
    tr:hover { background-color: #f5f5f5; }
    .btn { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
    .btn:hover { background: #45a049; }
    code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
</style></head><body><div class='container'>";

echo "<h1>🔐 RBAC System Installation</h1>";
echo "<p>This will install the Role-Based Access Control system for your ticketing application.</p>";

try {
    $database = new Database();
    $db = $database->connect();
    
    echo "<div class='info'><strong>Step 1:</strong> Reading RBAC schema file...</div>";
    
    $sqlFile = '../database/rbac-schema.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("RBAC schema file not found at: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    echo "<div class='success'>✓ Schema file loaded successfully</div>";
    
    echo "<div class='info'><strong>Step 2:</strong> Executing SQL statements...</div>";
    
    // Execute the entire SQL file at once (MySQL supports multiple statements)
    try {
        // Disable foreign key checks temporarily
        $db->exec("SET FOREIGN_KEY_CHECKS = 0");
        
        // Split by semicolon but keep only non-empty, non-comment statements
        $statements = preg_split('/;(\s*(?:--[^\n]*)?(?:\n|$))/', $sql, -1, PREG_SPLIT_NO_EMPTY);
        
        $executedCount = 0;
        $errors = [];
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            
            // Skip empty statements and comments
            if (empty($statement) || 
                preg_match('/^--/', $statement) || 
                preg_match('/^\/\*/', $statement) ||
                preg_match('/^\s*$/', $statement)) {
                continue;
            }
            
            try {
                $db->exec($statement . ';');
                $executedCount++;
            } catch (PDOException $e) {
                // Some errors are acceptable (like table already exists)
                $errorMsg = $e->getMessage();
                if (!stripos($errorMsg, 'already exists') && 
                    !stripos($errorMsg, 'Duplicate entry')) {
                    $errors[] = [
                        'statement' => substr($statement, 0, 100) . '...',
                        'error' => $errorMsg
                    ];
                }
            }
        }
        
        // Re-enable foreign key checks
        $db->exec("SET FOREIGN_KEY_CHECKS = 1");
        
        echo "<div class='success'>✓ Executed $executedCount SQL statements</div>";
    } catch (PDOException $e) {
        echo "<div class='error'>✗ SQL Execution Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        throw $e;
    }
    
    if (!empty($errors)) {
        echo "<div class='warning'><strong>⚠ Some statements produced warnings:</strong>";
        echo "<ul>";
        foreach (array_slice($errors, 0, 5) as $error) {
            echo "<li><small>" . htmlspecialchars($error['error']) . "</small></li>";
        }
        if (count($errors) > 5) {
            echo "<li><em>... and " . (count($errors) - 5) . " more</em></li>";
        }
        echo "</ul></div>";
    }
    
    echo "<div class='info'><strong>Step 3:</strong> Verifying installation...</div>";
    
    // Check if tables were created
    $tables = ['roles', 'permissions', 'role_permissions', 'user_roles', 'department_agents'];
    $allTablesExist = true;
    
    echo "<table>";
    echo "<tr><th>Table</th><th>Status</th></tr>";
    
    foreach ($tables as $table) {
        try {
            $stmt = $db->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "<tr><td><code>$table</code></td><td style='color:green;'>✓ Created</td></tr>";
            } else {
                echo "<tr><td><code>$table</code></td><td style='color:red;'>✗ Not Found</td></tr>";
                $allTablesExist = false;
            }
        } catch (PDOException $e) {
            echo "<tr><td><code>$table</code></td><td style='color:red;'>✗ Error checking</td></tr>";
            $allTablesExist = false;
        }
    }
    echo "</table>";
    
    if ($allTablesExist) {
        echo "<div class='success'>✓ All RBAC tables created successfully</div>";
    } else {
        echo "<div class='error'>✗ Some tables were not created. Check database permissions.</div>";
    }
    
    echo "<div class='info'><strong>Step 4:</strong> Gathering statistics...</div>";
    
    // Get counts (with error handling)
    $stats = [];
    try {
        $stats['Roles'] = $db->query("SELECT COUNT(*) FROM roles WHERE 1")->fetchColumn();
    } catch (PDOException $e) {
        $stats['Roles'] = 'Error';
    }
    
    try {
        $stats['Permissions'] = $db->query("SELECT COUNT(*) FROM permissions WHERE 1")->fetchColumn();
    } catch (PDOException $e) {
        $stats['Permissions'] = 'Error';
    }
    
    try {
        $stats['Role-Permission Mappings'] = $db->query("SELECT COUNT(*) FROM role_permissions WHERE 1")->fetchColumn();
    } catch (PDOException $e) {
        $stats['Role-Permission Mappings'] = 'Error';
    }
    
    try {
        $stats['User Role Assignments'] = $db->query("SELECT COUNT(*) FROM user_roles WHERE 1")->fetchColumn();
    } catch (PDOException $e) {
        $stats['User Role Assignments'] = 'Error';
    }
    
    try {
        $stats['Department Agents'] = $db->query("SELECT COUNT(*) FROM department_agents WHERE 1")->fetchColumn();
    } catch (PDOException $e) {
        $stats['Department Agents'] = 'Error';
    }
    
    echo "<h2>📊 Installation Summary</h2>";
    echo "<table>";
    echo "<tr><th>Component</th><th>Count</th></tr>";
    foreach ($stats as $name => $count) {
        echo "<tr><td>$name</td><td><strong>$count</strong></td></tr>";
    }
    echo "</table>";
    
    // Show roles
    echo "<h2>👥 Installed Roles</h2>";
    try {
        $roles = $db->query("SELECT name, display_name, description, level FROM roles ORDER BY level DESC")->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($roles)) {
            echo "<table>";
            echo "<tr><th>Role</th><th>Display Name</th><th>Level</th><th>Description</th></tr>";
            foreach ($roles as $role) {
                echo "<tr>";
                echo "<td><code>" . htmlspecialchars($role['name']) . "</code></td>";
                echo "<td>" . htmlspecialchars($role['display_name']) . "</td>";
                echo "<td>" . $role['level'] . "</td>";
                echo "<td>" . htmlspecialchars($role['description']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } catch (PDOException $e) {
        echo "<div class='warning'>Could not load roles: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    // Show permission modules
    echo "<h2>🔑 Permission Modules</h2>";
    try {
        $modules = $db->query("SELECT module, COUNT(*) as count FROM permissions GROUP BY module ORDER BY module")->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($modules)) {
            echo "<table>";
            echo "<tr><th>Module</th><th>Permissions</th></tr>";
            foreach ($modules as $module) {
                echo "<tr><td><strong>" . ucfirst($module['module']) . "</strong></td><td>" . $module['count'] . "</td></tr>";
            }
            echo "</table>";
        }
    } catch (PDOException $e) {
        echo "<div class='warning'>Could not load permission modules: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    // Check user role assignments
    echo "<h2>👤 User Role Assignments</h2>";
    try {
        $userRoles = $db->query("
            SELECT u.email, r.display_name as role, ur.assigned_at
            FROM user_roles ur
            JOIN users u ON ur.user_id = u.id
            JOIN roles r ON ur.role_id = r.id
            ORDER BY r.level DESC, u.email
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($userRoles)) {
            echo "<table>";
            echo "<tr><th>User Email</th><th>Role</th><th>Assigned At</th></tr>";
            foreach ($userRoles as $ur) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($ur['email']) . "</td>";
                echo "<td><strong>" . htmlspecialchars($ur['role']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($ur['assigned_at']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='warning'>No users have been assigned roles yet.</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='warning'>Could not load user roles: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
    echo "<div class='success'><h2>✅ RBAC System Installed Successfully!</h2></div>";
    
    echo "<div class='info'>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Test the new RBAC system by logging in with different user roles</li>";
    echo "<li>Verify that department managers can only see their department's tickets</li>";
    echo "<li>Verify that agents can only see tickets in their assigned departments</li>";
    echo "<li>Check the admin panel for new role management features</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<p><a href='" . APP_URL . "' class='btn'>← Back to Application</a></p>";
    
} catch (Exception $e) {
    echo "<div class='error'><h2>❌ Installation Failed</h2>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Trace:</strong></p><pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
}

echo "</div></body></html>";
?>
