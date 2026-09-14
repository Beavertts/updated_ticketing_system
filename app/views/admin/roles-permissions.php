<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roles & Permissions - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/mobile-responsive.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 0 20px;
            margin-bottom: 30px;
            font-size: 20px;
            font-weight: bold;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu a {
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            flex: 1;
            overflow-y: auto;
        }

        .topbar {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .content {
            padding: 30px;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab-button {
            padding: 12px 24px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            color: #666;
            transition: all 0.3s;
        }

        .tab-button:hover {
            color: #667eea;
        }

        .tab-button.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }

        table tr:hover {
            background: #f8f9fa;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #999;
            line-height: 1;
        }

        .modal-close:hover {
            color: #333;
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            padding: 15px 25px;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-help {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        /* Permission Checkboxes */
        .permissions-grid {
            display: grid;
            gap: 20px;
        }

        .permission-module {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            background: #f8f9fa;
        }

        .permission-module-title {
            font-weight: 600;
            color: #667eea;
            margin-bottom: 12px;
            font-size: 16px;
            text-transform: capitalize;
        }

        .permission-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 10px;
        }

        .permission-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .permission-item input[type="checkbox"] {
            margin-top: 3px;
            cursor: pointer;
        }

        .permission-item label {
            cursor: pointer;
            font-size: 14px;
            color: #333;
        }

        .permission-desc {
            font-size: 12px;
            color: #666;
            margin-top: 2px;
        }

        /* Alert Messages */
        .alert {
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* Role Level Indicator */
        .level-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: #666;
        }

        .level-bar {
            width: 100px;
            height: 8px;
            background: #e0e0e0;
            border-radius: 4px;
            overflow: hidden;
        }

        .level-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #ffc107, #dc3545);
            transition: width 0.3s;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        /* Loading Spinner */
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -250px;
                transition: left 0.3s;
                z-index: 999;
                height: 100vh;
            }

            .sidebar.active {
                left: 0;
            }

            .content {
                padding: 15px;
            }

            .tabs {
                flex-wrap: wrap;
            }

            .tab-button {
                flex: 1;
                min-width: 120px;
            }

            .permission-list {
                grid-template-columns: 1fr;
            }

            .modal-content {
                width: 95%;
                max-height: 95vh;
            }

            table {
                font-size: 13px;
            }

            table th,
            table td {
                padding: 8px;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <?php echo APP_NAME; ?>
            </div>
            <ul class="sidebar-menu">
                <li><a href="<?php echo APP_URL; ?>admin/dashboard">Dashboard</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/tickets">All Tickets</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
                <?php if (Auth::hasPermission('department.view_all') || Auth::hasPermission('department.view_own')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
                <?php endif; ?>
                <?php if (Auth::hasPermission('help_topic.view')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <?php if (Auth::isSuperAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/roles-permissions" class="active">Roles & Permissions</a></li>
                <?php endif; ?>
                <?php if (Auth::hasPermission('activity.view_all')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/activity-logs">Activity Logs</a></li>
                <?php endif; ?>
                <?php if (Auth::hasPermission('settings.manage_anonymization')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/anonymization-settings">Anonymization Settings</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <div class="topbar">
                <div class="page-title">Roles & Permissions Management</div>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'Admin'); ?></span>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <!-- Alert Messages -->
                <div id="alertMessage" class="alert"></div>

                <!-- Tabs -->
                <div class="tabs">
                    <button class="tab-button active" onclick="switchTab('roles')">Roles</button>
                    <button class="tab-button" onclick="switchTab('permissions')">Permissions</button>
                </div>

                <!-- Roles Tab -->
                <div id="rolesTab" class="tab-content active">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Manage Roles</div>
                            <button class="btn btn-primary" onclick="openAddRoleModal()">
                                + Add New Role
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table id="rolesTable">
                                <thead>
                                    <tr>
                                        <th>Role Name</th>
                                        <th>Level</th>
                                        <th>Description</th>
                                        <th>Users</th>
                                        <th>Permissions</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($roles)): ?>
                                    <tr>
                                        <td colspan="6" class="empty-state">
                                            <div class="empty-state-icon">📋</div>
                                            <div>No roles found</div>
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($roles as $role): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($role['display_name']); ?></strong>
                                                <br>
                                                <span class="badge badge-info"><?php echo htmlspecialchars($role['name']); ?></span>
                                            </td>
                                            <td>
                                                <div class="level-indicator">
                                                    <span><?php echo $role['level']; ?></span>
                                                    <div class="level-bar">
                                                        <div class="level-fill" style="width: <?php echo min(100, $role['level']); ?>%"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($role['description'] ?? 'No description'); ?></td>
                                            <td>
                                                <?php
                                                $roleModel = new Role();
                                                $userCount = $roleModel->getUserCount($role['id']);
                                                ?>
                                                <span class="badge badge-success"><?php echo $userCount; ?> users</span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-warning" onclick="openPermissionsModal(<?php echo $role['id']; ?>, '<?php echo htmlspecialchars($role['display_name'], ENT_QUOTES); ?>')">
                                                    <?php echo count($role['permissions'] ?? []); ?> permissions
                                                </button>
                                            </td>
                                            <td>
                                                <?php if (!in_array($role['name'], ['super_admin', 'admin', 'agent', 'user'])): ?>
                                                <button class="btn btn-sm btn-primary" onclick='editRole(<?php echo json_encode($role); ?>)'>Edit</button>
                                                <button class="btn btn-sm btn-danger" onclick="deleteRole(<?php echo $role['id']; ?>, '<?php echo htmlspecialchars($role['display_name'], ENT_QUOTES); ?>')">Delete</button>
                                                <?php else: ?>
                                                <span class="badge badge-info">System Role</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Permissions Tab -->
                <div id="permissionsTab" class="tab-content">
                    <!-- Info Panel -->
                    <div class="info-panel" style="display: block !important; margin-bottom: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);">
                        <div style="display: flex; align-items: start; gap: 15px;">
                            <div style="font-size: 32px;">📚</div>
                            <div style="flex: 1;">
                                <h4 style="margin: 0 0 10px 0; color: white; font-size: 18px;">
                                    <strong>Need help deciding which permissions to add?</strong>
                                </h4>
                                <p style="margin: 0 0 12px 0; line-height: 1.6; opacity: 0.95;">
                                    Not sure which permissions exist or what to name them? Check out our comprehensive <strong>Permissions Reference Guide</strong> that lists all available permissions organized by module (Tickets, Users, Departments, Reports, etc.) with naming conventions and best practices.
                                </p>
                                <a href="<?php echo APP_URL; ?>../PERMISSIONS_REFERENCE.md" 
                                   target="_blank" 
                                   style="display: inline-block; background: white; color: #667eea; padding: 8px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: all 0.3s;"
                                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.2)';"
                                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                    📖 View Permissions Reference Guide
                                </a>
                                <span style="margin-left: 10px; opacity: 0.9; font-size: 14px;">
                                    or check the <code style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px; color: white;">PERMISSIONS_REFERENCE.md</code> file in your project root
                                </span>
                            </div>
                        </div>

                        <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.3);">
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <strong style="color: white; font-size: 14px;">📂 Modules you can add permissions under:</strong>
                                <?php
                                $availableModules = [
                                    ['tickets', 'Ticket lifecycle & queue'],
                                    ['users', 'User & agent accounts'],
                                    ['departments', 'Departments & help topics'],
                                    ['admin', 'Admin panel & global controls'],
                                    ['reports', 'Stats, analytics & exports'],
                                    ['settings', 'Email, SLA & system config'],
                                ];
                                foreach ($availableModules as $mod) : ?>
                                    <span title="<?php echo htmlspecialchars($mod[1]); ?>"
                                          style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.35); color: white; padding: 5px 12px; border-radius: 999px; font-size: 12.5px; font-weight: 600;">
                                        <code style="background: rgba(255,255,255,0.22); padding: 1px 6px; border-radius: 4px; color: white;"><?php echo htmlspecialchars($mod[0]); ?></code>
                                        <?php echo htmlspecialchars($mod[1]); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <p style="margin: 12px 0 0 0; color: rgba(255,255,255,0.9); font-size: 13px; line-height: 1.6;">
                                Permissions follow the <code style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px; color: white;">module.action</code> naming convention — e.g. <code style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px; color: white;">ticket.create</code>, <code style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px; color: white;">user.view_all</code>. Pick a module below, then choose an action for the permission you are adding.
                            </p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Manage Permissions</div>
                            <button class="btn btn-primary" onclick="openAddPermissionModal()">
                                + Add New Permission
                            </button>
                        </div>

                        <?php if (empty($permissions)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">🔒</div>
                            <div>No permissions found</div>
                        </div>
                        <?php else: ?>
                            <?php foreach ($permissions as $module => $perms): ?>
                            <div class="permission-module">
                                <div class="permission-module-title">
                                    📦 <?php echo htmlspecialchars(ucfirst($module)); ?> Module
                                </div>
                                <div class="table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Permission Name</th>
                                                <th>Display Name</th>
                                                <th>Description</th>
                                                <th>Roles</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($perms as $perm): ?>
                                            <tr>
                                                <td><code><?php echo htmlspecialchars($perm['name']); ?></code></td>
                                                <td><strong><?php echo htmlspecialchars($perm['display_name']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($perm['description'] ?? 'No description'); ?></td>
                                                <td>
                                                    <?php
                                                    $permModel = new Permission();
                                                    $roleCount = $permModel->getRoleCount($perm['id']);
                                                    ?>
                                                    <span class="badge badge-info"><?php echo $roleCount; ?> roles</span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary" onclick='editPermission(<?php echo json_encode($perm); ?>)'>Edit</button>
                                                    <button class="btn btn-sm btn-danger" onclick="deletePermission(<?php echo $perm['id']; ?>, '<?php echo htmlspecialchars($perm['display_name'], ENT_QUOTES); ?>')">Delete</button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Role Modal -->
    <div id="roleModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="roleModalTitle">Add New Role</h3>
                <button class="modal-close" onclick="closeRoleModal()">&times;</button>
            </div>
            <form id="roleForm" onsubmit="saveRole(event)">
                <div class="modal-body">
                    <input type="hidden" id="roleId" name="role_id">
                    
                    <div class="form-group">
                        <label for="roleName">Role Name (Internal) *</label>
                        <input type="text" id="roleName" name="name" required pattern="[a-z_]+" 
                               placeholder="e.g., custom_role">
                        <div class="form-help">Lowercase letters and underscores only. Cannot be changed after creation.</div>
                    </div>

                    <div class="form-group">
                        <label for="roleDisplayName">Display Name *</label>
                        <input type="text" id="roleDisplayName" name="display_name" required 
                               placeholder="e.g., Custom Role">
                        <div class="form-help">The name users will see</div>
                    </div>

                    <div class="form-group">
                        <label for="roleDescription">Description</label>
                        <textarea id="roleDescription" name="description" 
                                  placeholder="Describe what this role can do..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="roleLevel">Level (0-100) *</label>
                        <input type="number" id="roleLevel" name="level" required min="0" max="100" value="10">
                        <div class="form-help">Higher level = more authority. Super Admin = 100</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeRoleModal()">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Role</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add/Edit Permission Modal -->
    <div id="permissionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="permissionModalTitle">Add New Permission</h3>
                <button class="modal-close" onclick="closePermissionModal()">&times;</button>
            </div>
            <form id="permissionForm" onsubmit="savePermission(event)">
                <div class="modal-body">
                    <input type="hidden" id="permissionId" name="permission_id">
                    
                    <div class="form-group">
                        <label for="permissionName">Permission Name *</label>
                        <input type="text" id="permissionName" name="name" required 
                               pattern="[a-z_]+\.[a-z_]+" 
                               placeholder="e.g., ticket.delete">
                        <div class="form-help">Format: module.action (lowercase, underscores only). Cannot be changed after creation.</div>
                    </div>

                    <div class="form-group">
                        <label for="permissionDisplayName">Display Name *</label>
                        <input type="text" id="permissionDisplayName" name="display_name" required 
                               placeholder="e.g., Delete Tickets">
                    </div>

                    <div class="form-group">
                        <label for="permissionDescription">Description</label>
                        <textarea id="permissionDescription" name="description" 
                                  placeholder="Describe what this permission allows..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="permissionModule">Module *</label>
                        <select id="permissionModule" name="module" required>
                            <option value="">Select Module</option>
                            <option value="tickets">Tickets</option>
                            <option value="users">Users</option>
                            <option value="departments">Departments</option>
                            <option value="admin">Admin</option>
                            <option value="reports">Reports</option>
                            <option value="settings">Settings</option>
                        </select>
                        <div class="form-help">Group this permission under a module</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closePermissionModal()">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Permission</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Assign Permissions Modal -->
    <div id="assignPermissionsModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3 class="modal-title" id="assignPermissionsTitle">Assign Permissions</h3>
                <button class="modal-close" onclick="closeAssignPermissionsModal()">&times;</button>
            </div>
            <form id="assignPermissionsForm" onsubmit="saveRolePermissions(event)">
                <div class="modal-body">
                    <input type="hidden" id="assignRoleId" name="role_id">
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="selectAllPermissions" onclick="toggleAllPermissions(this)">
                            <strong>Select All Permissions</strong>
                        </label>
                    </div>

                    <div id="permissionsCheckboxes" class="permissions-grid">
                        <!-- Will be populated dynamically -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAssignPermissionsModal()">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Permissions</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Assign User Roles Modal -->
    <div id="assignUserRolesModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h3 class="modal-title" id="assignUserRolesTitle">Manage User Roles</h3>
                <button class="modal-close" onclick="closeAssignUserRolesModal()">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="assignUserId" name="user_id">
                
                <div id="userRolesInfo" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                        <div style="font-size: 24px;">👤</div>
                        <div>
                            <div id="userRolesName" style="font-weight: 600; font-size: 16px;"></div>
                            <div id="userRolesEmail" style="font-size: 13px; color: #666;"></div>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <h4 style="margin: 0 0 10px 0; font-size: 14px; color: #666;">Assign Roles to User:</h4>
                    <div id="userRolesCheckboxes" class="permissions-grid" style="grid-template-columns: 1fr;">
                        <!-- Will be populated dynamically -->
                    </div>
                </div>

                <div id="userRolesLoading" style="text-align: center; padding: 40px; display: none;">
                    <div style="font-size: 32px; margin-bottom: 10px;">⏳</div>
                    <div>Loading user roles...</div>
                </div>

                <div id="userRolesError" style="display: none; background: #fee; color: #c00; padding: 12px; border-radius: 5px; margin-top: 10px;"></div>
                <div id="userRolesSuccess" style="display: none; background: #efe; color: #060; padding: 12px; border-radius: 5px; margin-top: 10px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAssignUserRolesModal()">Close</button>
            </div>
        </div>
    </div>

    <script>
        // Tab Switching
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName + 'Tab').classList.add('active');
            event.target.classList.add('active');
        }

        // Alert Message
        function showAlert(message, type = 'success') {
            const alert = document.getElementById('alertMessage');
            alert.className = 'alert alert-' + type + ' show';
            alert.textContent = message;
            setTimeout(() => {
                alert.classList.remove('show');
            }, 5000);
        }

        // Role Management
        let isEditingRole = false;

        function openAddRoleModal() {
            isEditingRole = false;
            document.getElementById('roleModalTitle').textContent = 'Add New Role';
            document.getElementById('roleForm').reset();
            document.getElementById('roleId').value = '';
            document.getElementById('roleName').disabled = false;
            document.getElementById('roleModal').classList.add('active');
        }

        function editRole(role) {
            isEditingRole = true;
            document.getElementById('roleModalTitle').textContent = 'Edit Role';
            document.getElementById('roleId').value = role.id;
            document.getElementById('roleName').value = role.name;
            document.getElementById('roleName').disabled = true; // Can't change name
            document.getElementById('roleDisplayName').value = role.display_name;
            document.getElementById('roleDescription').value = role.description || '';
            document.getElementById('roleLevel').value = role.level;
            document.getElementById('roleModal').classList.add('active');
        }

        function closeRoleModal() {
            document.getElementById('roleModal').classList.remove('active');
        }

        function saveRole(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            const url = isEditingRole ? '<?php echo APP_URL; ?>admin/edit-role' : '<?php echo APP_URL; ?>admin/add-role';

            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    closeRoleModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('Error: ' + error.message, 'error');
            });
        }

        function deleteRole(roleId, roleName) {
            if (!confirm(`Are you sure you want to delete the role "${roleName}"?\n\nThis action cannot be undone.`)) {
                return;
            }

            const formData = new FormData();
            formData.append('role_id', roleId);

            fetch('<?php echo APP_URL; ?>admin/delete-role', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('Error: ' + error.message, 'error');
            });
        }

        // Permission Management
        let isEditingPermission = false;

        function openAddPermissionModal() {
            isEditingPermission = false;
            document.getElementById('permissionModalTitle').textContent = 'Add New Permission';
            document.getElementById('permissionForm').reset();
            document.getElementById('permissionId').value = '';
            document.getElementById('permissionName').disabled = false;
            document.getElementById('permissionModal').classList.add('active');
        }

        function editPermission(permission) {
            isEditingPermission = true;
            document.getElementById('permissionModalTitle').textContent = 'Edit Permission';
            document.getElementById('permissionId').value = permission.id;
            document.getElementById('permissionName').value = permission.name;
            document.getElementById('permissionName').disabled = true; // Can't change name
            document.getElementById('permissionDisplayName').value = permission.display_name;
            document.getElementById('permissionDescription').value = permission.description || '';
            document.getElementById('permissionModule').value = permission.module;
            document.getElementById('permissionModal').classList.add('active');
        }

        function closePermissionModal() {
            document.getElementById('permissionModal').classList.remove('active');
        }

        function savePermission(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            const url = isEditingPermission ? '<?php echo APP_URL; ?>admin/edit-permission' : '<?php echo APP_URL; ?>admin/add-permission';

            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    closePermissionModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('Error: ' + error.message, 'error');
            });
        }

        function deletePermission(permissionId, permissionName) {
            if (!confirm(`Are you sure you want to delete the permission "${permissionName}"?\n\nThis action cannot be undone.`)) {
                return;
            }

            const formData = new FormData();
            formData.append('permission_id', permissionId);

            fetch('<?php echo APP_URL; ?>admin/delete-permission', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('Error: ' + error.message, 'error');
            });
        }

        // Assign Permissions
        const allPermissions = <?php echo json_encode($allPermissions ?? []); ?>;
        const roles = <?php echo json_encode($roles ?? []); ?>;

        function openPermissionsModal(roleId, roleName) {
            document.getElementById('assignPermissionsTitle').textContent = `Assign Permissions to ${roleName}`;
            document.getElementById('assignRoleId').value = roleId;

            // Find role's current permissions
            const role = roles.find(r => r.id == roleId);
            const rolePermissionIds = (role.permissions || []).map(p => p.id);

            // Build permissions checkboxes grouped by module
            const permissionsByModule = {};
            allPermissions.forEach(perm => {
                if (!permissionsByModule[perm.module]) {
                    permissionsByModule[perm.module] = [];
                }
                permissionsByModule[perm.module].push(perm);
            });

            let html = '';
            for (const [module, perms] of Object.entries(permissionsByModule)) {
                html += `
                    <div class="permission-module">
                        <div class="permission-module-title">📦 ${module.charAt(0).toUpperCase() + module.slice(1)}</div>
                        <div class="permission-list">
                `;

                perms.forEach(perm => {
                    const checked = rolePermissionIds.includes(perm.id) ? 'checked' : '';
                    html += `
                        <div class="permission-item">
                            <input type="checkbox" 
                                   id="perm_${perm.id}" 
                                   name="permission_ids[]" 
                                   value="${perm.id}" 
                                   ${checked}
                                   class="permission-checkbox">
                            <label for="perm_${perm.id}">
                                <strong>${perm.display_name}</strong>
                                <div class="permission-desc">${perm.description || ''}</div>
                            </label>
                        </div>
                    `;
                });

                html += `
                        </div>
                    </div>
                `;
            }

            document.getElementById('permissionsCheckboxes').innerHTML = html;
            document.getElementById('assignPermissionsModal').classList.add('active');

            // Update select all checkbox state
            updateSelectAllState();
        }

        function closeAssignPermissionsModal() {
            document.getElementById('assignPermissionsModal').classList.remove('active');
        }

        function toggleAllPermissions(checkbox) {
            const checkboxes = document.querySelectorAll('.permission-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = checkbox.checked;
            });
        }

        function updateSelectAllState() {
            const checkboxes = document.querySelectorAll('.permission-checkbox');
            const selectAll = document.getElementById('selectAllPermissions');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            const someChecked = Array.from(checkboxes).some(cb => cb.checked);

            selectAll.checked = allChecked;
            selectAll.indeterminate = someChecked && !allChecked;
        }

        // Listen for individual checkbox changes to update select all state
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('permission-checkbox')) {
                updateSelectAllState();
            }
        });

        function saveRolePermissions(event) {
            event.preventDefault();
            const formData = new FormData(event.target);

            fetch('<?php echo APP_URL; ?>admin/update-role-permissions', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    closeAssignPermissionsModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('Error: ' + error.message, 'error');
            });
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        }

        // USER ROLES MANAGEMENT FUNCTIONS
        let currentUserData = null;

        function openAssignUserRolesModal(userId, userName, userEmail) {
            currentUserData = { userId, userName, userEmail };
            
            document.getElementById('assignUserId').value = userId;
            document.getElementById('userRolesName').textContent = userName;
            document.getElementById('userRolesEmail').textContent = userEmail;
            document.getElementById('assignUserRolesTitle').textContent = `Manage Roles for ${userName}`;
            
            // Show loading
            document.getElementById('userRolesLoading').style.display = 'block';
            document.getElementById('userRolesCheckboxes').style.display = 'none';
            document.getElementById('userRolesError').style.display = 'none';
            document.getElementById('userRolesSuccess').style.display = 'none';
            
            // Open modal
            document.getElementById('assignUserRolesModal').classList.add('active');
            
            // Fetch user roles
            fetchUserRoles(userId);
        }

        function closeAssignUserRolesModal() {
            document.getElementById('assignUserRolesModal').classList.remove('active');
            currentUserData = null;
            
            // Remove user_id parameter from URL to prevent modal from reopening on refresh
            const url = new URL(window.location);
            url.searchParams.delete('user_id');
            window.history.replaceState({}, '', url);
        }

        function fetchUserRoles(userId) {
            fetch(`<?php echo APP_URL; ?>admin/get-user-roles?user_id=${userId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderUserRoles(data.all_roles, data.user_roles);
                    } else {
                        showUserRolesError('Failed to load user roles');
                    }
                })
                .catch(error => {
                    showUserRolesError('Error: ' + error.message);
                });
        }

        function renderUserRoles(allRoles, userRoles) {
            const userRoleIds = userRoles.map(r => r.id);
            let html = '';

            allRoles.forEach(role => {
                const isAssigned = userRoleIds.includes(role.id);
                const isSystemRole = ['super_admin', 'admin', 'agent', 'user', 'guest'].includes(role.name);
                
                html += `
                    <div style="background: white; padding: 12px; border-radius: 6px; border: 1px solid #ddd; margin-bottom: 8px;">
                        <label style="display: flex; align-items: center; cursor: pointer; margin: 0;">
                            <input type="checkbox" 
                                   id="role_${role.id}" 
                                   value="${role.id}" 
                                   ${isAssigned ? 'checked' : ''}
                                   onchange="toggleUserRole(${role.id}, this.checked)"
                                   style="margin-right: 10px; width: 18px; height: 18px; cursor: pointer;">
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #333;">${role.display_name}</div>
                                <div style="font-size: 12px; color: #666;">
                                    <code style="background: #f0f0f0; padding: 2px 6px; border-radius: 3px;">${role.name}</code>
                                    <span style="margin-left: 8px;">Level: ${role.level}</span>
                                    ${isSystemRole ? '<span style="margin-left: 8px; color: #e67e22;">⚠ System Role</span>' : ''}
                                </div>
                                ${role.description ? `<div style="font-size: 12px; color: #888; margin-top: 4px;">${role.description}</div>` : ''}
                            </div>
                        </label>
                    </div>
                `;
            });

            document.getElementById('userRolesCheckboxes').innerHTML = html;
            document.getElementById('userRolesLoading').style.display = 'none';
            document.getElementById('userRolesCheckboxes').style.display = 'block';
        }

        function toggleUserRole(roleId, isAssigned) {
            const userId = document.getElementById('assignUserId').value;
            const action = isAssigned ? 'assign' : 'remove';
            
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('role_id', roleId);
            formData.append('action', action);

            fetch('<?php echo APP_URL; ?>admin/manage-user-role', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showUserRolesSuccess(data.message);
                    // Optionally refresh the roles list
                    setTimeout(() => {
                        document.getElementById('userRolesSuccess').style.display = 'none';
                    }, 3000);
                } else {
                    showUserRolesError(data.message);
                    // Revert checkbox state
                    document.getElementById(`role_${roleId}`).checked = !isAssigned;
                }
            })
            .catch(error => {
                showUserRolesError('Error: ' + error.message);
                // Revert checkbox state
                document.getElementById(`role_${roleId}`).checked = !isAssigned;
            });
        }

        function showUserRolesError(message) {
            const errorDiv = document.getElementById('userRolesError');
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
            document.getElementById('userRolesLoading').style.display = 'none';
        }

        function showUserRolesSuccess(message) {
            const successDiv = document.getElementById('userRolesSuccess');
            successDiv.textContent = message;
            successDiv.style.display = 'block';
        }

        // Auto-open modal if user_id is in URL
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const userId = urlParams.get('user_id');
            
            if (userId) {
                // Fetch user info first
                fetch(`<?php echo APP_URL; ?>admin/get-user-roles?user_id=${userId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.user_info) {
                            const userName = data.user_info.firstname + ' ' + data.user_info.lastname;
                            const userEmail = data.user_info.email;
                            openAssignUserRolesModal(userId, userName, userEmail);
                        } else {
                            showAlert('User not found', 'error');
                        }
                    })
                    .catch(error => {
                        showAlert('Error loading user: ' + error.message, 'error');
                    });
            }
        });
    </script>
</body>
</html>
