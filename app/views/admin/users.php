<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/mobile-responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            background: rgba(255, 255, 255, 0.2);
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .top-bar h1 {
            font-size: 24px;
            color: #333;
        }

        /* User Category Tabs */
        .user-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            border-bottom: 2px solid #e0e0e0;
        }

        .user-tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            color: #666;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .user-tab:hover {
            color: #667eea;
        }

        .user-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .user-tab-count {
            display: inline-block;
            margin-left: 8px;
            padding: 2px 8px;
            background: #e0e0e0;
            border-radius: 12px;
            font-size: 11px;
            color: #666;
        }

        .user-tab.active .user-tab-count {
            background: #667eea;
            color: white;
        }

        .user-category-section {
            display: none;
        }

        .user-category-section.active {
            display: block;
        }

        .category-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .category-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .category-description {
            color: #999;
            font-size: 13px;
            margin-top: 5px;
        }

        .content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
            background: #cfe2ff;
            color: #084298;
        }

        .badge-admin {
            background: #f8d7da;
            color: #842029;
        }

        .badge-agent {
            background: #fff3cd;
            color: #664d03;
        }

        .btn-small {
            display: inline-block;
            padding: 6px 12px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-small:hover {
            background: #764ba2;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #c82333;
        }

        .pagination {
            margin-top: 30px;
            text-align: center;
        }

        .pagination a {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 5px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 3px;
            transition: all 0.3s;
        }

        .pagination a.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* Desktop: Show tables, hide mobile cards */
        .users-table {
            display: table;
            width: 100%;
        }
        
        .users-mobile {
            display: none;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            .sidebar {
                width: 200px;
                padding: 20px 0;
            }

            .sidebar-brand {
                font-size: 16px;
                padding: 0 15px;
                margin-bottom: 20px;
            }

            .sidebar-menu a {
                padding: 12px 15px;
                font-size: 13px;
            }

            .top-bar {
                padding: 15px 20px;
            }

            .top-bar h1 {
                font-size: 20px;
            }

            .content {
                padding: 20px;
            }

            .section {
                padding: 20px;
            }

            table {
                font-size: 13px;
            }

            th,
            td {
                padding: 10px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px 0;
                height: auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .sidebar-brand {
                padding: 0 15px;
                margin-bottom: 0;
                font-size: 16px;
            }

            .sidebar-menu {
                display: flex;
                flex-direction: row;
                flex: 1;
                margin-left: 20px;
            }

            .sidebar-menu li {
                border-bottom: none;
                border-right: 1px solid rgba(255, 255, 255, 0.1);
            }

            .sidebar-menu li:last-child {
                border-right: none;
            }

            .sidebar-menu a {
                padding: 12px 12px;
                font-size: 12px;
            }

            .top-bar {
                padding: 15px;
                flex-direction: column;
                gap: 10px;
            }

            .top-bar h1 {
                font-size: 18px;
            }

            .content {
                padding: 15px;
            }

            .section {
                padding: 15px;
            }

            table {
                font-size: 12px;
                display: block;
                overflow-x: auto;
            }

            th,
            td {
                padding: 8px;
            }

            .btn-small {
                padding: 5px 10px;
                font-size: 11px;
            }

            .badge {
                padding: 4px 8px;
                font-size: 10px;
            }
            
            /* Mobile: Hide tables, show cards */
            .users-table {
                display: none !important;
            }
            
            .users-mobile {
                display: block !important;
            }
        }

        @media (max-width: 479px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 12px 0;
                height: auto;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }

            .sidebar-brand {
                width: 100%;
                padding: 10px;
                margin-bottom: 0;
                font-size: 14px;
                text-align: center;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .sidebar-menu {
                width: 100%;
                display: flex;
                flex-direction: row;
            }

            .sidebar-menu li {
                flex: 1;
                border-right: 1px solid rgba(255, 255, 255, 0.1);
                border-bottom: none;
            }

            .sidebar-menu li:last-child {
                border-right: none;
            }

            .sidebar-menu a {
                padding: 10px 8px;
                font-size: 11px;
                text-align: center;
            }

            .top-bar {
                padding: 12px;
                flex-direction: column;
                gap: 8px;
            }

            .top-bar h1 {
                font-size: 16px;
            }

            .content {
                padding: 12px;
            }

            .section {
                padding: 12px;
            }

            table {
                font-size: 11px;
                display: block;
                overflow-x: auto;
                border: 1px solid #ddd;
            }

            th,
            td {
                padding: 6px;
            }

            th {
                font-size: 10px;
            }

            .btn-small {
                padding: 4px 8px;
                font-size: 10px;
            }

            .badge {
                padding: 3px 6px;
                font-size: 9px;
            }
            
            /* Mobile: Hide tables, show cards */
            .users-table {
                display: none !important;
            }
            
            .users-mobile {
                display: block !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        @media print {
            .sidebar,
            .top-bar {
                display: none;
            }

            .content {
                padding: 0;
            }

            .section {
                page-break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">
</head>

<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
        ☰
    </button>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" onclick="toggleMobileMenu()"></div>

    <div class="container">
        <div class="sidebar" id="mobileSidebar">
            <div class="sidebar-brand"><?php echo APP_NAME; ?></div>
            <ul class="sidebar-menu">
                <li><a href="<?php echo APP_URL; ?>admin/dashboard">Dashboard</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/tickets">All Tickets</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/users" class="active">Users</a></li>
                <?php if (Auth::isAdmin() || Auth::isDepartmentManager()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
                <?php endif; ?>
                <?php if (Auth::isAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <?php if (Auth::isSuperAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/roles-permissions">Roles & Permissions</a></li>
                <?php endif; ?>
                <?php if (Auth::isAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/activity-logs">Activity Logs</a></li>
                <?php endif; ?>
                <?php if (Auth::hasPermission('settings.manage_anonymization')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/anonymization-settings">Anonymization Settings</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <h1>All Users</h1>
                <a href="<?php echo APP_URL; ?>logout" class="logout" style="color: #667eea; text-decoration: none; font-weight: 600;">Logout</a>
            </div>

            <div class="content">
                <!-- Info Card -->
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="margin: 0 0 8px 0; font-size: 18px;">👥 User Management</h3>
                        <p style="margin: 0; font-size: 14px; opacity: 0.9;">Add, edit, and manage user accounts. For role and permission assignments, visit <strong>Roles & Permissions</strong> page.</p>
                    </div>
                    <?php if (Auth::isSuperAdmin()): ?>
                    <a href="<?php echo APP_URL; ?>admin/roles-permissions" style="background: white; color: #667eea; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; white-space: nowrap; margin-left: 20px;">
                        <i class="fas fa-shield-alt"></i> Manage Roles & Permissions
                    </a>
                    <?php endif; ?>
                </div>

                <?php if ($success = getSessionMessage('success')): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <?php
                // Categorize users
                $staffUsers = array_filter($users, fn($u) => $u['role'] === ROLE_ADMIN || $u['role'] === ROLE_AGENT);
                $clientUsers = array_filter($users, fn($u) => $u['role'] === ROLE_USER);
                $guestUsers = array_filter($users, fn($u) => $u['role'] === 'guest');
                ?>

                <!-- User Category Tabs -->
                <div class="user-tabs">
                    <button class="user-tab active" onclick="showUserCategory('staff')">
                        👥 Staff (Agents & Admins)
                        <span class="user-tab-count"><?php echo count($staffUsers); ?></span>
                    </button>
                    <button class="user-tab" onclick="showUserCategory('clients')">
                        👤 Registered Users
                        <span class="user-tab-count"><?php echo count($clientUsers); ?></span>
                    </button>
                    <button class="user-tab" onclick="showUserCategory('guests')">
                        🎭 Guest Users
                        <span class="user-tab-count"><?php echo count($guestUsers); ?></span>
                    </button>
                </div>

                <!-- Staff Users Section -->
                <div id="staff-section" class="user-category-section active section">
                    <div class="category-header">
                        <div>
                            <h2 class="category-title">👥 Staff Members</h2>
                            <p class="category-description">Agents and administrators who manage support tickets</p>
                        </div>
                        <button onclick="openAddStaffModal()" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-plus"></i> Add Staff Member
                        </button>
                    </div>
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($staffUsers) > 0): ?>
                                <?php foreach ($staffUsers as $user): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></strong>
                                            <br>
                                            <span style="font-size: 12px; color: #666;">
                                                <?php 
                                                $roleModel = new Role();
                                                $userRoles = $roleModel->getUserRoles($user['id']);
                                                if (count($userRoles) > 0) {
                                                    $roleNames = array_map(function($r) { return $r['display_name']; }, $userRoles);
                                                    echo implode(', ', $roleNames);
                                                } else {
                                                    echo 'No roles';
                                                }
                                                ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <span class="badge badge-success">Active</span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                                <?php 
                                                // Only show reset password button if:
                                                // 1. User is not a super admin, OR
                                                // 2. Current user IS a super admin (super admins can reset super admin passwords)
                                                $canResetPassword = ($user['role'] !== 'super_admin') || Auth::isSuperAdmin();
                                                ?>
                                                <?php if (Auth::isSuperAdmin()): ?>
                                                    <a href="<?php echo APP_URL; ?>admin/roles-permissions?user_id=<?php echo $user['id']; ?>" class="btn-small" style="background: #9b59b6; color: white; border: none; padding: 6px 12px; border-radius: 3px; font-size: 12px; font-weight: 600; cursor: pointer; margin-right: 5px; text-decoration: none; display: inline-block;">
                                                        <i class="fas fa-shield-alt"></i> Manage Roles
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($canResetPassword): ?>
                                                    <button onclick="openPasswordResetModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['email']); ?>')" class="btn-small" style="background: #3498db; color: white; border: none; padding: 6px 12px; border-radius: 3px; font-size: 12px; font-weight: 600; cursor: pointer; margin-right: 5px;">
                                                        <i class="fas fa-key"></i> Reset Password
                                                    </button>
                                                <?php endif; ?>
                                                <form method="POST" action="<?php echo APP_URL; ?>admin-delete-user" style="display: inline;">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn-small btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: #999;">Current User</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px; color: #999;">
                                        No staff members found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <!-- Mobile Cards View for Staff -->
                    <div class="users-mobile">
                        <?php if (count($staffUsers) > 0): ?>
                            <?php foreach ($staffUsers as $user): ?>
                                <div class="user-card">
                                    <div class="user-card-header">
                                        <div class="user-avatar">
                                            <?php echo strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)); ?>
                                        </div>
                                        <div class="user-card-info">
                                            <div class="user-name"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                    
                                    <div class="user-card-body">
                                        <div class="user-meta-item">
                                            <span class="user-meta-label">Roles</span>
                                            <span>
                                                <?php 
                                                $roleModel = new Role();
                                                $userRoles = $roleModel->getUserRoles($user['id']);
                                                if (count($userRoles) > 0) {
                                                    foreach ($userRoles as $index => $role) {
                                                        echo '<span class="badge badge-' . htmlspecialchars($role['name']) . '" style="margin-right: 4px; margin-bottom: 4px;">' . htmlspecialchars($role['display_name']) . '</span>';
                                                    }
                                                } else {
                                                    echo '<span class="badge badge-secondary">No roles assigned</span>';
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        
                                        <div class="user-meta-item">
                                            <span class="user-meta-label">Status</span>
                                            <span class="badge badge-success">Active</span>
                                        </div>
                                        
                                        <div class="user-meta-item">
                                            <span class="user-meta-label">Joined</span>
                                            <span><?php echo date('M d, Y', strtotime($user['created_at'])); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="user-card-actions">
                                        <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                            <?php 
                                            // Only show reset password button if:
                                            // 1. User is not a super admin, OR
                                            // 2. Current user IS a super admin (super admins can reset super admin passwords)
                                            $canResetPassword = ($user['role'] !== 'super_admin') || Auth::isSuperAdmin();
                                            ?>
                                            <?php if (Auth::isSuperAdmin()): ?>
                                                <a href="<?php echo APP_URL; ?>admin/roles-permissions?user_id=<?php echo $user['id']; ?>" class="btn-small" style="background: #9b59b6; color: white; border: none; padding: 8px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; width: 100%; margin-bottom: 8px; text-decoration: none; display: block; text-align: center;">
                                                    <i class="fas fa-shield-alt"></i> Manage Roles
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($canResetPassword): ?>
                                                <button onclick="openPasswordResetModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['email']); ?>')" class="btn-small" style="background: #3498db; color: white; border: none; padding: 8px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; width: 100%; margin-bottom: 8px;">
                                                    <i class="fas fa-key"></i> Reset Password
                                                </button>
                                            <?php endif; ?>
                                            <form method="POST" action="<?php echo APP_URL; ?>admin-delete-user" style="width: 100%;">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')" class="btn-small" style="background: #e74c3c; color: white; border: none; padding: 8px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; cursor: pointer; width: 100%;">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color: #999; text-align: center; padding: 40px;">No staff members found</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Registered Client Users Section -->
                <div id="clients-section" class="user-category-section section">
                    <div class="category-header">
                        <div>
                            <h2 class="category-title">👤 Registered Users</h2>
                            <p class="category-description">Users who have created accounts to submit and track tickets</p>
                        </div>
                    </div>
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Student ID</th>
                                <th>Phone</th>
                                <th>Account Status</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($clientUsers) > 0): ?>
                                <?php foreach ($clientUsers as $user): ?>
                                    <?php
                                    // Check if user has a guest password (starts with 'guest_')
                                    $isGuestAccount = strpos($user['password'] ?? '', '$2y$') === 0 && strlen($user['password']) > 60;
                                    // Guest passwords are hashed but we can detect them by checking if they were created via guest form
                                    // We'll assume any user without a reset_token and old password is a potential guest
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['student_id'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if (strpos($user['firstname'], '(Guest)') !== false || strpos($user['lastname'], '(Guest)') !== false): ?>
                                                <span class="badge" style="background: #ff9800; color: white;">Guest Created</span>
                                            <?php else: ?>
                                                <span class="badge" style="background: #4caf50; color: white;">Registered</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <?php if (strpos($user['firstname'], '(Guest)') !== false || strpos($user['lastname'], '(Guest)') !== false): ?>
                                                <button onclick="sendWelcomeEmail(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['email']); ?>')" class="btn-small" style="background: #4caf50; color: white; border: none; padding: 6px 12px; border-radius: 3px; font-size: 12px; font-weight: 600; cursor: pointer; margin-right: 5px;">
                                                    📧 Send Login Link
                                                </button>
                                            <?php endif; ?>
                                            <?php if (Auth::isSuperAdmin()): ?>
                                            <form method="POST" action="<?php echo APP_URL; ?>admin-delete-user" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                            </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px; color: #999;">
                                        No registered users found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <!-- Mobile Cards for Registered Users -->
                    <div class="users-mobile">
                        <?php if (count($clientUsers) > 0): ?>
                            <?php foreach ($clientUsers as $user): ?>
                                <?php
                                $isGuestCreated = strpos($user['firstname'], '(Guest)') !== false || strpos($user['lastname'], '(Guest)') !== false;
                                $initials = strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1));
                                ?>
                                <div class="user-card">
                                    <div class="user-card-header">
                                        <div class="user-avatar"><?php echo $initials; ?></div>
                                        <div class="user-card-info">
                                            <div class="user-name"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                    
                                    <div class="user-card-body">
                                        <div class="user-meta-item">
                                            <div class="user-meta-label">Student ID</div>
                                            <div><?php echo htmlspecialchars($user['student_id'] ?? 'N/A'); ?></div>
                                        </div>
                                        
                                        <div class="user-meta-item">
                                            <div class="user-meta-label">Phone</div>
                                            <div><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></div>
                                        </div>
                                        
                                        <div class="user-meta-item">
                                            <div class="user-meta-label">Account Status</div>
                                            <div class="badges-container">
                                                <?php if ($isGuestCreated): ?>
                                                    <span class="badge" style="background: #ff9800; color: white;">Guest Created</span>
                                                <?php else: ?>
                                                    <span class="badge" style="background: #4caf50; color: white;">Registered</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="user-meta-item">
                                            <div class="user-meta-label">Joined</div>
                                            <div><?php echo date('M d, Y', strtotime($user['created_at'])); ?></div>
                                        </div>
                                    </div>
                                    
                                    <div class="user-card-actions">
                                        <?php if ($isGuestCreated): ?>
                                            <button onclick="sendWelcomeEmail(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['email']); ?>')" 
                                                    class="btn btn-primary" style="width: 100%; justify-content: center;">
                                                <i class="fas fa-envelope"></i> Send Login Link
                                            </button>
                                        <?php endif; ?>
                                        
                                        <?php if (Auth::isSuperAdmin()): ?>
                                            <form method="POST" action="<?php echo APP_URL; ?>admin-delete-user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;" 
                                                        onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <i class="fas fa-trash"></i> Delete User
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: #999;">
                                No registered users found
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Guest Users Section -->
                <div id="guests-section" class="user-category-section section">
                    <div class="category-header">
                        <div>
                            <h2 class="category-title">🎭 Guest Users</h2>
                            <p class="category-description">Users who submitted tickets without creating an account</p>
                        </div>
                    </div>
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Last Activity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($guestUsers) > 0): ?>
                                <?php foreach ($guestUsers as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <?php if (Auth::isSuperAdmin()): ?>
                                            <form method="POST" action="<?php echo APP_URL; ?>admin-delete-user" style="display: inline;">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this guest user?')">Delete</button>
                                            </form>
                                            <?php else: ?>
                                            <span style="color: #999;">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 40px; color: #999;">
                                        No guest users found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <!-- Mobile Cards for Guest Users -->
                    <div class="users-mobile">
                        <?php if (count($guestUsers) > 0): ?>
                            <?php foreach ($guestUsers as $user): ?>
                                <?php
                                $initials = strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1));
                                ?>
                                <div class="user-card" style="border-left-color: #ff9800;">
                                    <div class="user-card-header">
                                        <div class="user-avatar" style="background: linear-gradient(135deg, #ff9800 0%, #ff5722 100%);">
                                            <?php echo $initials; ?>
                                        </div>
                                        <div class="user-card-info">
                                            <div class="user-name"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></div>
                                            <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                    
                                    <div class="user-card-body">
                                        <div class="user-meta-item">
                                            <div class="user-meta-label">Account Type</div>
                                            <div class="badges-container">
                                                <span class="badge" style="background: #ff9800; color: white;">Guest User</span>
                                            </div>
                                        </div>
                                        
                                        <div class="user-meta-item">
                                            <div class="user-meta-label">Last Activity</div>
                                            <div><?php echo date('M d, Y', strtotime($user['created_at'])); ?></div>
                                        </div>
                                    </div>
                                    
                                    <?php if (Auth::isSuperAdmin()): ?>
                                    <div class="user-card-actions">
                                        <form method="POST" action="<?php echo APP_URL; ?>admin-delete-user">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;" 
                                                    onclick="return confirm('Are you sure you want to delete this guest user?')">
                                                <i class="fas fa-trash"></i> Delete User
                                            </button>
                                        </form>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: #999;">
                                No guest users found
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Password Reset Modal -->
    <div id="passwordResetModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); animation: fadeIn 0.3s;">
        <div style="background-color: white; margin: 5% auto; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="color: #333; margin: 0;">Reset Agent Password</h2>
                <span onclick="closePasswordResetModal()" style="font-size: 28px; font-weight: bold; cursor: pointer; color: #999;">&times;</span>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Agent Email:</label>
                <input type="text" id="agentEmail" readonly style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; background: #f9f9f9; color: #666;">
            </div>

            <div style="margin-bottom: 20px;">
                <h4 style="color: #333; margin: 0 0 15px 0;">Choose Reset Method:</h4>
                
                <div style="margin-bottom: 15px;">
                    <input type="radio" id="methodSetPassword" name="resetMethod" value="set-password" checked onchange="toggleResetMethod()">
                    <label for="methodSetPassword" style="font-weight: 600; cursor: pointer;">Set Password Manually</label>
                    <div style="margin-top: 10px; margin-left: 25px; padding: 10px; background: #f0f0f0; border-radius: 5px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">New Password:</label>
                        <input type="password" id="newPassword" placeholder="Enter new password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 8px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Confirm Password:</label>
                        <input type="password" id="confirmPassword" placeholder="Confirm password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>

                <div>
                    <input type="radio" id="methodSendLink" name="resetMethod" value="send-link" onchange="toggleResetMethod()">
                    <label for="methodSendLink" style="font-weight: 600; cursor: pointer;">Send Reset Link via Email</label>
                    <div style="margin-top: 10px; margin-left: 25px; padding: 10px; background: #f0f0f0; border-radius: 5px; display: none;" id="emailMethodDiv">
                        <p style="color: #666; margin: 0;">A password reset link will be sent to the agent's email address. The link will be valid for 24 hours.</p>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button onclick="closePasswordResetModal()" style="background: #ddd; color: #333; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">Cancel</button>
                <button onclick="submitPasswordReset()" style="background: #667eea; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">Submit</button>
            </div>
        </div>
    </div>

    <!-- Add Staff Member Modal -->
    <div id="addStaffModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); animation: fadeIn 0.3s;">
        <div style="background-color: white; margin: 5% auto; padding: 30px; border-radius: 10px; width: 90%; max-width: 600px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3); max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="color: #333; margin: 0;">Add Staff Member</h2>
                <span onclick="closeAddStaffModal()" style="font-size: 28px; font-weight: bold; cursor: pointer; color: #999;">&times;</span>
            </div>

            <form id="addStaffForm" onsubmit="submitAddStaff(event)">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">First Name <span style="color: red;">*</span></label>
                        <input type="text" name="firstname" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Last Name <span style="color: red;">*</span></label>
                        <input type="text" name="lastname" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Email Address <span style="color: red;">*</span></label>
                    <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <!-- Note: Role assignment is handled in Roles & Permissions page -->
                <div style="background: #f0f4ff; padding: 12px; border-radius: 5px; margin-bottom: 15px; border-left: 4px solid #667eea;">
                    <p style="margin: 0; font-size: 13px; color: #555;">
                        <strong>ℹ️ Note:</strong> User will be created with default 'Agent' role. 
                        You can assign specific roles and permissions from the <strong>Roles & Permissions</strong> page.
                    </p>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Password <span style="color: red;">*</span></label>
                    <input type="password" name="password" required minlength="6" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <small style="color: #666; font-size: 12px;">Minimum 6 characters</small>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Confirm Password <span style="color: red;">*</span></label>
                    <input type="password" name="confirm_password" required minlength="6" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeAddStaffModal()" style="background: #ddd; color: #333; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">Cancel</button>
                    <button type="submit" style="background: #667eea; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">Add Staff Member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Manage Roles & Permissions Modal - MOVED TO admin/roles-permissions page -->
    <!-- 
    <div id="manageRolesModal" style="display: none;">
        This functionality has been moved to the Roles & Permissions page.
        User management page now focuses only on user CRUD operations.
    </div>
    -->

    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>

    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.querySelector('.mobile-overlay');
            const hamburger = document.querySelector('.mobile-menu-toggle');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            hamburger.classList.toggle('menu-open');
        }
        
        // Close mobile menu when clicking a link
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        toggleMobileMenu();
                    }
                });
            });
        });
        
        // Tab Switching Function
        function showUserCategory(category) {
            // Hide all sections
            document.querySelectorAll('.user-category-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.user-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(category + '-section').classList.add('active');
            
            // Add active class to clicked tab
            event.target.closest('.user-tab').classList.add('active');
        }

        // Send Welcome Email with Password Setup Link
        function sendWelcomeEmail(userId, email) {
            if (!confirm('Send a welcome email with password setup link to:\n' + email + '?\n\nThis will allow them to create a password and log in.')) {
                return;
            }

            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('email', email);

            fetch('<?php echo APP_URL; ?>admin/send-welcome-email', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Welcome email sent successfully!\n\nThe user can now set their password and log in.');
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to send email'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error sending welcome email');
            });
        }

        let currentResetUserId = null;
        let currentResetEmail = null;

        function openPasswordResetModal(userId, email) {
            currentResetUserId = userId;
            currentResetEmail = email;
            document.getElementById('agentEmail').value = email;
            document.getElementById('passwordResetModal').style.display = 'block';
            document.getElementById('methodSetPassword').checked = true;
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            toggleResetMethod();
        }

        function closePasswordResetModal() {
            document.getElementById('passwordResetModal').style.display = 'none';
            currentResetUserId = null;
            currentResetEmail = null;
        }

        function toggleResetMethod() {
            const emailMethodDiv = document.getElementById('emailMethodDiv');
            const newPasswordInput = document.getElementById('newPassword').parentElement;
            
            if (document.getElementById('methodSendLink').checked) {
                emailMethodDiv.style.display = 'block';
                newPasswordInput.style.display = 'none';
            } else {
                emailMethodDiv.style.display = 'none';
                newPasswordInput.style.display = 'block';
            }
        }

        function submitPasswordReset() {
            const method = document.querySelector('input[name="resetMethod"]:checked').value;
            
            if (method === 'set-password') {
                submitManualPasswordReset();
            } else {
                submitPasswordResetLink();
            }
        }

        function submitManualPasswordReset() {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (!newPassword || !confirmPassword) {
                alert('❌ Please enter both password fields');
                return;
            }

            if (newPassword !== confirmPassword) {
                alert('❌ Passwords do not match');
                return;
            }

            if (newPassword.length < 6) {
                alert('❌ Password must be at least 6 characters');
                return;
            }

            if (!confirm('Set new password for this agent?')) {
                return;
            }

            const formData = new FormData();
            formData.append('user_id', currentResetUserId);
            formData.append('password', newPassword);

            fetch('<?php echo APP_URL; ?>admin-reset-agent-password', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Password updated successfully!\n\nAgent Email: ' + currentResetEmail);
                    closePasswordResetModal();
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to reset password'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error resetting password');
            });
        }

        function submitPasswordResetLink() {
            if (!currentResetUserId || !currentResetEmail) {
                alert('❌ Error: Missing user information. Please close and reopen the modal.');
                return;
            }

            if (!currentResetEmail || currentResetEmail.trim() === '') {
                alert('❌ Error: This user does not have an email address set. Please update their profile first.');
                return;
            }

            if (!confirm('Send password reset link to ' + currentResetEmail + '?')) {
                return;
            }

            const formData = new FormData();
            formData.append('user_id', currentResetUserId);
            formData.append('email', currentResetEmail);

            fetch('<?php echo APP_URL; ?>admin-send-reset-link', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Password reset link sent successfully!\n\nEmail: ' + currentResetEmail + '\n\nThe link will expire in 24 hours.');
                    closePasswordResetModal();
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to send reset link'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error sending reset link');
            });
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('passwordResetModal');
            if (event.target === modal) {
                closePasswordResetModal();
            }
            const addStaffModal = document.getElementById('addStaffModal');
            if (event.target === addStaffModal) {
                closeAddStaffModal();
            }
            /* DEPRECATED - Manage Roles Modal moved to Roles & Permissions page
            const manageRolesModal = document.getElementById('manageRolesModal');
            if (event.target === manageRolesModal) {
                closeManageRolesModal();
            }
            */
        }

        // Add Staff Modal Functions
        function openAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'block';
        }

        function closeAddStaffModal() {
            document.getElementById('addStaffModal').style.display = 'none';
            document.getElementById('addStaffForm').reset();
        }

        function submitAddStaff(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            
            // Debug: Log form data
            console.log('=== FORM DATA ===');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }
            console.log('=================');
            
            fetch('<?php echo APP_URL; ?>admin/add-staff', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.text();
            })
            .then(text => {
                console.log('Response text:', text);
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        alert('✅ Staff member added successfully!');
                        closeAddStaffModal();
                        location.reload();
                    } else {
                        alert('❌ Error: ' + (data.message || 'Failed to add staff member'));
                    }
                } catch (e) {
                    console.error('JSON parse error:', e);
                    alert('❌ Server error. Check console for details.');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                alert('❌ Error adding staff member: ' + error.message);
            });
        }

        // ========================================
        // MANAGE ROLES MODAL FUNCTIONS - DEPRECATED
        // This functionality has been moved to admin/roles-permissions page
        // Keeping these functions commented out in case of rollback needs
        // ========================================
        /*
        function openManageRolesModal(userId, userName) {
            document.getElementById('manageRolesModal').style.display = 'block';
            loadUserRoles(userId, userName);
        }

        function closeManageRolesModal() {
            document.getElementById('manageRolesModal').style.display = 'none';
        }

        function loadUserRoles(userId, userName) {
            const content = document.getElementById('manageRolesContent');
            content.innerHTML = '<p style="text-align: center; color: #999;">Loading...</p>';

            fetch('<?php echo APP_URL; ?>admin/get-user-roles?user_id=' + userId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let html = `
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                                <h3 style="margin: 0 0 5px 0; color: #333;">👤 ${userName}</h3>
                                <p style="margin: 0; color: #666; font-size: 14px;">User ID: ${userId}</p>
                            </div>

                            <!-- Department Assignments Section (Primary) -->
                            <div style="margin-bottom: 30px;">
                                <h3 style="color: #333; margin-bottom: 10px;"><i class="fas fa-building"></i> Department Assignments</h3>
                                <p style="color: #666; font-size: 13px; margin-bottom: 15px;">Assign user to departments and set their role & permissions for each department.</p>
                                
                                <div id="departmentAssignments" style="display: grid; gap: 15px; margin-bottom: 15px;">
                        `;

                        if (data.user_departments.length > 0) {
                            data.user_departments.forEach(dept => {
                                html += `
                                    <div style="border: 2px solid ${dept.is_manager ? '#e74c3c' : '#3498db'}; border-radius: 8px; padding: 15px; background: ${dept.is_manager ? '#fee' : '#f0f8ff'};">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                            <div>
                                                <h4 style="margin: 0 0 5px 0; color: #333;">
                                                    ${dept.name} 
                                                    ${dept.is_manager ? '<span style="background: #e74c3c; color: white; padding: 2px 8px; border-radius: 3px; font-size: 11px; margin-left: 8px;">MANAGER</span>' : '<span style="background: #3498db; color: white; padding: 2px 8px; border-radius: 3px; font-size: 11px; margin-left: 8px;">AGENT</span>'}
                                                </h4>
                                                <p style="margin: 0; color: #666; font-size: 12px;">${dept.description || 'No description'}</p>
                                            </div>
                                            <button onclick="removeDepartment(${userId}, ${dept.id}, '${userName}')" style="background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; white-space: nowrap;">
                                                <i class="fas fa-times"></i> Remove
                                            </button>
                                        </div>
                                        
                                        <div style="background: white; padding: 12px; border-radius: 5px; border: 1px solid #ddd;">
                                            <div style="font-weight: 600; margin-bottom: 10px; color: #555; font-size: 13px;">Department Role & Permissions:</div>
                                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px;">
                                                <label style="display: flex; align-items: center; cursor: pointer; padding: 8px; background: ${dept.is_manager ? '#ffe6e6' : '#f8f9fa'}; border-radius: 4px; border: 2px solid ${dept.is_manager ? '#e74c3c' : '#ddd'};">
                                                    <input type="radio" name="role_${dept.id}" ${dept.is_manager ? 'checked' : ''} onchange="updateDepartmentRole(${userId}, ${dept.id}, true, '${userName}')" style="margin-right: 8px;">
                                                    <div>
                                                        <div style="font-weight: 600; font-size: 13px;">Department Manager</div>
                                                        <div style="font-size: 11px; color: #666;">Full control</div>
                                                    </div>
                                                </label>
                                                <label style="display: flex; align-items: center; cursor: pointer; padding: 8px; background: ${!dept.is_manager ? '#e3f2fd' : '#f8f9fa'}; border-radius: 4px; border: 2px solid ${!dept.is_manager ? '#3498db' : '#ddd'};">
                                                    <input type="radio" name="role_${dept.id}" ${!dept.is_manager ? 'checked' : ''} onchange="updateDepartmentRole(${userId}, ${dept.id}, false, '${userName}')" style="margin-right: 8px;">
                                                    <div>
                                                        <div style="font-weight: 600; font-size: 13px;">Support Agent</div>
                                                        <div style="font-size: 11px; color: #666;">Standard access</div>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e0e0e0;">
                                                <div style="font-weight: 600; margin-bottom: 8px; color: #555; font-size: 12px;">Additional Permissions:</div>
                                                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                                    <label style="display: flex; align-items: center; cursor: pointer; font-size: 13px;">
                                                        <input type="checkbox" ${dept.can_assign_tickets ? 'checked' : ''} onchange="updateDepartmentPermission(${userId}, ${dept.id}, 'can_assign', this.checked, '${userName}')" style="margin-right: 6px; width: 16px; height: 16px;">
                                                        <span><i class="fas fa-user-plus" style="margin-right: 4px; color: #3498db;"></i>Can Assign Tickets</span>
                                                    </label>
                                                    <label style="display: flex; align-items: center; cursor: pointer; font-size: 13px;">
                                                        <input type="checkbox" ${dept.can_close_tickets ? 'checked' : ''} onchange="updateDepartmentPermission(${userId}, ${dept.id}, 'can_close', this.checked, '${userName}')" style="margin-right: 6px; width: 16px; height: 16px;">
                                                        <span><i class="fas fa-check-circle" style="margin-right: 4px; color: #27ae60;"></i>Can Close Tickets</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            html += '<p style="text-align: center; color: #999; padding: 20px; background: #f8f9fa; border-radius: 5px;">No department assignments yet</p>';
                        }

                        html += `
                                </div>
                                
                                <!-- Add to Department Section -->
                                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 2px dashed #ddd;">
                                    <div style="font-weight: 600; margin-bottom: 10px; color: #333;">
                                        <i class="fas fa-plus-circle" style="color: #27ae60;"></i> Add to Department
                                    </div>
                                    <div style="display: flex; gap: 10px; align-items: end; flex-wrap: wrap;">
                                        <div style="flex: 1; min-width: 200px;">
                                            <label style="display: block; font-size: 12px; color: #666; margin-bottom: 5px;">Select Department:</label>
                                            <select id="addDeptSelect_${userId}" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                                <option value="">-- Choose Department --</option>
                        `;

                        data.available_departments.forEach(dept => {
                            html += `<option value="${dept.id}">${dept.name}</option>`;
                        });

                        html += `
                                            </select>
                                        </div>
                                        <div style="flex: 1; min-width: 180px;">
                                            <label style="display: block; font-size: 12px; color: #666; margin-bottom: 5px;">Role:</label>
                                            <select id="addRoleSelect_${userId}" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                                <option value="0">Support Agent</option>
                                                <option value="1">Department Manager</option>
                                            </select>
                                        </div>
                                        <button onclick="addDepartment(${userId}, '${userName}')" style="background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: 600; white-space: nowrap;">
                                            <i class="fas fa-plus"></i> Add
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- System Roles Section (Read-mostly) -->
                            <div style="margin-bottom: 20px; padding: 15px; background: #f0f4ff; border-radius: 8px; border-left: 4px solid #667eea;">
                                <h3 style="color: #333; margin: 0 0 10px 0; font-size: 16px;">
                                    <i class="fas fa-shield-alt"></i> System-Level Roles
                                    <span style="font-size: 12px; font-weight: normal; color: #666; margin-left: 10px;">(Auto-assigned based on department assignments)</span>
                                </h3>
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        `;

                        // Show current system roles
                        const systemRoles = ['super_admin', 'admin'];
                        data.all_roles.forEach(role => {
                            if (systemRoles.includes(role.name)) {
                                const isAssigned = data.user_roles.some(ur => ur.id === role.id);
                                html += `
                                    <label style="display: flex; align-items: center; padding: 10px 15px; border: 2px solid ${isAssigned ? '#667eea' : '#ddd'}; border-radius: 5px; cursor: pointer; background: ${isAssigned ? '#f0f4ff' : 'white'};">
                                        <input type="checkbox" id="role_${role.id}" value="${role.id}" ${isAssigned ? 'checked' : ''} onchange="toggleRole(${userId}, ${role.id}, this.checked, this)" style="margin-right: 10px; width: 16px; height: 16px; cursor: pointer;">
                                        <div>
                                            <div style="font-weight: 600; color: #333; font-size: 14px;">${role.display_name}</div>
                                            <div style="font-size: 11px; color: #666;">Level: ${role.level}</div>
                                        </div>
                                    </label>
                                `;
                            }
                        });

                        // Show auto-assigned roles
                        data.user_roles.forEach(role => {
                            if (!systemRoles.includes(role.name)) {
                                html += `
                                    <div style="padding: 10px 15px; border: 2px solid #27ae60; border-radius: 5px; background: #e8f5e9;">
                                        <div style="font-weight: 600; color: #333; font-size: 14px;">
                                            <i class="fas fa-check-circle" style="color: #27ae60;"></i> ${role.display_name}
                                        </div>
                                        <div style="font-size: 11px; color: #666;">Auto-assigned • Level: ${role.level}</div>
                                    </div>
                                `;
                            }
                        });

                        html += `
                                </div>
                            </div>

                            <div style="padding-top: 20px; border-top: 2px solid #ddd; text-align: right;">
                                <button onclick="closeManageRolesModal(); location.reload();" style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; font-weight: 600; font-size: 14px;">
                                    <i class="fas fa-check"></i> Done
                                </button>
                            </div>
                        `;

                        content.innerHTML = html;
                    } else {
                        content.innerHTML = '<p style="color: red;">Error loading data</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    content.innerHTML = '<p style="color: red;">Error loading data</p>';
                });
        }

        function toggleRole(userId, roleId, isAssigned, checkboxElement) {
            const action = isAssigned ? 'assign' : 'remove';
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('role_id', roleId);
            formData.append('action', action);

            console.log('Toggling role:', { userId, roleId, action, isAssigned });

            fetch('<?php echo APP_URL; ?>admin/manage-user-role', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.text();
            })
            .then(text => {
                console.log('Response text:', text);
                try {
                    const data = JSON.parse(text);
                    console.log('Parsed data:', data);
                    
                    if (data.success) {
                        console.log('Role updated successfully');
                        // Reload the user roles to update the display
                        const userName = document.querySelector('#manageRolesModal h3').textContent.replace('👤 ', '');
                        loadUserRoles(userId, userName);
                    } else {
                        alert('Error: ' + (data.message || 'Unknown error'));
                        console.error('Error details:', data);
                        // Revert checkbox
                        if (checkboxElement) {
                            checkboxElement.checked = !isAssigned;
                        }
                    }
                } catch (e) {
                    console.error('JSON parse error:', e);
                    console.error('Raw text:', text);
                    alert('Error: Invalid response from server. Check console for details.');
                    // Revert checkbox
                    if (checkboxElement) {
                        checkboxElement.checked = !isAssigned;
                    }
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                alert('Error updating role: ' + error.message);
                // Revert checkbox
                if (checkboxElement) {
                    checkboxElement.checked = !isAssigned;
                }
            });
        }

        function updateDepartmentRole(userId, deptId, isManager, userName) {
            console.log('Updating department role:', {userId, deptId, isManager});
            
            fetch('<?php echo APP_URL; ?>admin/update-department-permission', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    user_id: userId,
                    department_id: deptId,
                    permission: 'is_manager',
                    value: isManager ? 1 : 0
                })
            })
            .then(response => response.text())
            .then(text => {
                console.log('Raw response:', text);
                const data = JSON.parse(text);
                console.log('Parsed data:', data);
                
                if (data.success) {
                    // Reload to show updated role
                    loadUserRoles(userId, userName);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating department role');
            });
        }

        function addDepartment(userId, userName) {
            console.log('addDepartment called:', {userId, userName});
            
            const select = document.getElementById('addDeptSelect_' + userId);
            const departmentId = select.value;
            const roleSelect = document.getElementById('addRoleSelect_' + userId);
            const isManager = roleSelect.value === '1';
            
            console.log('Department selection:', {departmentId, isManager});
            
            if (!departmentId) {
                alert('Please select a department');
                return;
            }

            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('department_id', departmentId);
            formData.append('is_manager', isManager ? '1' : '0');

            console.log('Sending request to assign department...');
            
            fetch('<?php echo APP_URL; ?>admin/assign-user-department', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.text();
            })
            .then(text => {
                console.log('Response text:', text);
                const data = JSON.parse(text);
                console.log('Parsed data:', data);
                
                if (data.success) {
                    loadUserRoles(userId, userName);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error assigning department: ' + error.message);
            });
        }

        function removeDepartment(userId, departmentId, userName) {
            if (!confirm('Remove this department assignment?')) return;

            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('department_id', departmentId);

            fetch('<?php echo APP_URL; ?>admin/remove-user-department', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadUserRoles(userId, userName);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error removing department');
            });
        }

        function updateDepartmentPermission(userId, departmentId, permission, value, userName) {
            console.log('Updating permission:', {userId, departmentId, permission, value});
            
            fetch('<?php echo APP_URL; ?>admin/update-department-permission', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    user_id: userId,
                    department_id: departmentId,
                    permission: permission,
                    value: value ? 1 : 0
                })
            })
            .then(response => response.text())
            .then(text => {
                console.log('Response:', text);
                const data = JSON.parse(text);
                if (data.success) {
                    console.log('Permission updated successfully');
                    // Reload to update auto-assigned roles
                    loadUserRoles(userId, userName);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating permission');
            });
        }
        */
        // ========================================
        // END OF DEPRECATED MANAGE ROLES FUNCTIONS
        // ========================================
    </script>
</body>

</html>
