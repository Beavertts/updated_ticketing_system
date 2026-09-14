<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Departments - <?php echo APP_NAME; ?></title>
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

        .top-bar .logout {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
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
            margin-bottom: 20px;
        }

        .section h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #764ba2;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-outline-primary {
            background: transparent;
            color: #667eea;
            border: 1px solid #667eea;
        }

        .btn-outline-primary:hover {
            background: #667eea;
            color: white;
        }

        .btn-outline-danger {
            background: transparent;
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        .btn-outline-danger:hover {
            background: #dc3545;
            color: white;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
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

        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        /* Card-based Department Layout */
        .departments-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fill, minmax(500px, 1fr));
            align-items: start;
        }

        .department-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }

        .department-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .dept-header {
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .dept-info h3 {
            margin: 0 0 10px 0;
            font-size: 22px;
            font-weight: 600;
            line-height: 1.3;
            word-wrap: break-word;
        }

        .dept-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .dept-email {
            font-size: 12px;
            opacity: 0.9;
        }

        .dept-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .dept-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: #e0e0e0;
            flex-shrink: 0;
        }

        .stat-item {
            background: white;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-item i {
            font-size: 24px;
            color: #667eea;
            flex-shrink: 0;
        }

        .stat-info {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
        }

        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            line-height: 1.3;
            word-break: break-word;
        }

        .stat-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            white-space: nowrap;
            margin-top: 2px;
        }

        .dept-details {
            padding: 15px;
            background: #f8f9fa;
        }

        .toggle-details-btn {
            width: 100%;
            padding: 10px;
            background: white;
            border: 2px solid #667eea;
            color: #667eea;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .toggle-details-btn:hover {
            background: #667eea;
            color: white;
        }

        .toggle-details-btn.active {
            background: #667eea;
            color: white;
        }

        .toggle-details-btn.active i {
            transform: rotate(180deg);
        }

        .details-content {
            margin-top: 15px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .detail-section {
            background: white;
            border-radius: 8px;
            padding: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        .section-header h4 {
            margin: 0;
            font-size: 16px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-header i {
            color: #667eea;
        }

        .agent-list, .topic-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 3px solid #667eea;
        }

        .list-item-info {
            flex: 1;
        }

        .list-item-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .list-item-email {
            font-size: 12px;
            color: #666;
        }

        .badge-manager {
            background: #28a745;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 3px;
            margin-left: 8px;
        }

        .badge-default {
            background: #ffc107;
            color: #333;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 3px;
            margin-left: 8px;
        }

        .btn-xs {
            padding: 5px 10px;
            font-size: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state p {
            margin: 15px 0;
            font-size: 16px;
        }

        .loading {
            text-align: center;
            color: #999;
            padding: 20px;
            font-size: 14px;
        }

        .no-items {
            text-align: center;
            color: #999;
            padding: 20px;
            font-size: 13px;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal.show {
            display: block;
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 700px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .modal-header h2 {
            margin: 0;
            color: #333;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            color: #999;
            cursor: pointer;
        }

        .close-btn:hover {
            color: #333;
        }

        .tabs {
            display: flex;
            gap: 0;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .tab-btn {
            background: none;
            border: none;
            padding: 15px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #999;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tab-btn.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .tab-section {
            margin-bottom: 25px;
        }

        .tab-section h3 {
            font-size: 16px;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .item-list {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #eee;
            border-radius: 5px;
        }

        .item {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item:hover {
            background: #f9f9f9;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .item-email {
            font-size: 12px;
            color: #999;
        }

        .item-actions {
            display: flex;
            gap: 8px;
        }

        .badge-manager {
            background: #d4edda;
            color: #155724;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            margin-left: 8px;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-check-input {
            cursor: pointer;
        }

        .loading {
            text-align: center;
            color: #999;
            padding: 20px;
        }

        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 8px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .empty-message {
            text-align: center;
            color: #999;
            padding: 20px;
            font-size: 14px;
        }

        /* RESPONSIVE MEDIA QUERIES */
        @media (max-width: 1199px) and (min-width: 768px) {
            .sidebar { width: 200px; padding: 20px 0; }
            .sidebar-brand { font-size: 16px; padding: 0 15px; margin-bottom: 20px; }
            .sidebar-menu a { padding: 12px 15px; font-size: 13px; }
            .top-bar { padding: 15px 20px; }
            .top-bar h1 { font-size: 20px; }
            .content { padding: 20px; }
            .section { padding: 15px; }
            .btn { padding: 8px 16px; font-size: 12px; }
            .departments-grid { grid-template-columns: 1fr; }
            .details-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 767px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; padding: 15px 0; height: auto; }
            .sidebar-brand { padding: 0 15px; font-size: 16px; }
            .sidebar-menu { display: flex; flex-wrap: wrap; }
            .sidebar-menu li { flex: 1; min-width: 100px; }
            .sidebar-menu a { padding: 12px 10px; font-size: 12px; text-align: center; }
            .top-bar { padding: 15px; flex-direction: column; gap: 10px; }
            .top-bar h1 { font-size: 18px; }
            .content { padding: 15px; }
            .section { padding: 12px; }
            .btn { padding: 6px 12px; font-size: 11px; }
            
            .departments-grid { 
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .dept-stats { 
                grid-template-columns: 1fr;
            }
            
            .details-grid { 
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .dept-header { 
                padding: 15px;
            }
            
            .dept-info h3 { 
                font-size: 18px;
            }
            
            .dept-actions {
                flex-direction: column;
            }
            
            .dept-actions .btn {
                width: 100%;
            }
            
            .dept-actions form {
                width: 100%;
            }
            
            .dept-actions form button {
                width: 100%;
            }
            
            .modal-content { 
                width: 95%; 
                margin: 20% auto; 
            }
        }

        @media print {
            .sidebar, .top-bar, .btn { display: none; }
            .content { padding: 0; }
            .section { page-break-inside: avoid; box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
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
                <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/departments" class="active">Departments</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <?php if (Auth::isSuperAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/roles-permissions">Roles & Permissions</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>admin/activity-logs">Activity Logs</a></li>
                <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <h1>Manage Departments</h1>
                <a href="<?php echo APP_URL; ?>logout" class="logout">Logout</a>
            </div>

            <div class="content">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['success']); ?>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <div class="section">
                    <h2>Departments</h2>
                    <?php if (Auth::isAdmin()): ?>
                    <a href="<?php echo APP_URL; ?>admin/add-department" class="btn btn-primary" style="margin-bottom: 20px;">+ Add Department</a>
                    <?php endif; ?>

                    <div class="departments-grid">
                        <?php if (empty($departments)): ?>
                            <div class="empty-state">
                                <i class="fas fa-building" style="font-size: 48px; color: #ccc;"></i>
                                <p>No departments found.</p>
                                <?php if (Auth::isAdmin()): ?>
                                <a href="<?php echo APP_URL; ?>admin/add-department" class="btn btn-primary">Create Department</a>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <?php foreach ($departments as $dept): ?>
                                <div class="department-card" data-dept-id="<?php echo $dept['id']; ?>">
                                    <div class="dept-header">
                                        <div class="dept-info">
                                            <h3><?php echo htmlspecialchars($dept['name']); ?></h3>
                                            <div class="dept-meta">
                                                <span class="badge badge-success"><i class="fas fa-check-circle"></i> Active</span>
                                                <span class="badge badge-info"><i class="fas fa-globe"></i> Public</span>
                                                <?php if (!empty($dept['email'])): ?>
                                                    <span class="dept-email"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($dept['email']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="dept-actions">
                                            <button class="btn btn-sm btn-secondary" onclick="window.location.href='<?php echo APP_URL; ?>admin/edit-department?id=<?php echo $dept['id']; ?>'">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <?php if (Auth::isSuperAdmin()): ?>
                                            <form method="POST" action="<?php echo APP_URL; ?>admin/delete-department" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $dept['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this department?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="dept-stats">
                                        <div class="stat-item">
                                            <i class="fas fa-users"></i>
                                            <div class="stat-info">
                                                <span class="stat-value"><?php echo intval($dept['agent_count'] ?? 0); ?></span>
                                                <span class="stat-label">Agents</span>
                                            </div>
                                        </div>
                                        <div class="stat-item">
                                            <i class="fas fa-list"></i>
                                            <div class="stat-info">
                                                <span class="stat-value"><?php echo intval($dept['topic_count'] ?? 0); ?></span>
                                                <span class="stat-label">Help Topics</span>
                                            </div>
                                        </div>
                                        <div class="stat-item">
                                            <i class="fas fa-user-tie"></i>
                                            <div class="stat-info">
                                                <span class="stat-value"><?php echo !empty($dept['manager_name']) && trim($dept['manager_name']) !== '' ? htmlspecialchars(trim($dept['manager_name'])) : 'None'; ?></span>
                                                <span class="stat-label">Manager</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="dept-details">
                                        <button class="toggle-details-btn" onclick="toggleDetails(<?php echo $dept['id']; ?>)">
                                            <i class="fas fa-chevron-down"></i> View Details
                                        </button>
                                        
                                        <div class="details-content" id="details-<?php echo $dept['id']; ?>" style="display: none;">
                                            <div class="details-grid">
                                                <div class="detail-section">
                                                    <div class="section-header">
                                                        <h4><i class="fas fa-users"></i> Assigned Agents</h4>
                                                        <button class="btn btn-xs btn-primary" onclick="openManageModal(<?php echo $dept['id']; ?>, '<?php echo htmlspecialchars($dept['name']); ?>', 'agents')">
                                                            <i class="fas fa-plus"></i> Manage
                                                        </button>
                                                    </div>
                                                    <div class="agent-list" id="agent-list-<?php echo $dept['id']; ?>">
                                                        <div class="loading">Loading...</div>
                                                    </div>
                                                </div>

                                                <div class="detail-section">
                                                    <div class="section-header">
                                                        <h4><i class="fas fa-list"></i> Help Topics</h4>
                                                        <button class="btn btn-xs btn-primary" onclick="openManageModal(<?php echo $dept['id']; ?>, '<?php echo htmlspecialchars($dept['name']); ?>', 'topics')">
                                                            <i class="fas fa-plus"></i> Manage
                                                        </button>
                                                    </div>
                                                    <div class="topic-list" id="topic-list-<?php echo $dept['id']; ?>">
                                                        <div class="loading">Loading...</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Modal -->
    <div id="managementModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Manage Department</h2>
                <button class="close-btn" onclick="closeModal()">×</button>
            </div>

            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('agents')">Agents</button>
                <button class="tab-btn" onclick="switchTab('topics')">Help Topics</button>
            </div>

            <!-- Agents Tab -->
            <div id="agents" class="tab-content active">
                <div class="tab-section">
                    <h3>Assign Agents</h3>
                    <div id="assignAgentForm" class="item-list"></div>
                </div>
                <div class="tab-section">
                    <h3>Assigned Agents</h3>
                    <div id="assignedAgentsList" class="item-list"></div>
                </div>
            </div>

            <!-- Help Topics Tab -->
            <div id="topics" class="tab-content">
                <div class="tab-section">
                    <h3>Assign Help Topics</h3>
                    <div id="assignTopicForm" class="item-list"></div>
                </div>
                <div class="tab-section">
                    <h3>Assigned Help Topics</h3>
                    <div id="assignedTopicsList" class="item-list"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; display: none; padding: 15px 20px; background: white; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);"></div>

    <script>
        let currentDeptId = null;

        document.addEventListener('DOMContentLoaded', function() {
            // View agents button
            document.querySelectorAll('.view-agents').forEach(btn => {
                btn.addEventListener('click', function() {
                    const deptId = this.dataset.deptId;
                    const deptName = this.dataset.deptName;
                    loadDepartmentDetails(deptId, deptName);
                });
            });

            // Select all checkbox
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const deptCheckboxes = document.querySelectorAll('.dept-checkbox');

            selectAllCheckbox?.addEventListener('change', function() {
                deptCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            deptCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    selectAllCheckbox.checked = Array.from(deptCheckboxes).every(cb => cb.checked);
                });
            });
        });

        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }

        function loadDepartmentDetails(deptId, deptName) {
            currentDeptId = deptId;
            document.getElementById('modalTitle').textContent = `Manage: ${deptName}`;
            document.getElementById('managementModal').classList.add('show');

            fetch(`<?php echo APP_URL; ?>admin/get-department-details?id=${deptId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateAssignedAgentsList(data.agents, deptId);
                        renderAgentForm(data.availableAgents, deptId);
                        updateAssignedTopicsList(data.helpTopics, deptId);
                        renderTopicForm(data.availableHelpTopics, deptId);

                        document.querySelector(`[data-dept-id="${deptId}"] .agent-count`).textContent = data.agents.length;
                        const manager = data.agents.find(a => a.is_manager);
                        document.querySelector(`[data-dept-id="${deptId}"] .manager-name`).textContent = manager ? manager.name : '-';
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function renderAgentForm(availableAgents, deptId) {
            const form = document.getElementById('assignAgentForm');
            if (!availableAgents || availableAgents.length === 0) {
                form.innerHTML = '<div class="empty-message">All agents are already assigned.</div>';
                return;
            }

            let html = '';
            availableAgents.forEach(agent => {
                html += `
                    <div class="item">
                        <div class="item-info">
                            <div class="item-name">${agent.name}</div>
                            <div class="item-email">${agent.email}</div>
                        </div>
                        <div class="item-actions">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input manager-checkbox" id="manager_${agent.id}" data-agent-id="${agent.id}">
                                <label for="manager_${agent.id}">Manager</label>
                            </div>
                            <button class="btn btn-sm btn-primary assign-agent-btn" data-agent-id="${agent.id}" data-dept-id="${deptId}">Assign</button>
                        </div>
                    </div>
                `;
            });
            form.innerHTML = html;

            document.querySelectorAll('.assign-agent-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const agentId = this.dataset.agentId;
                    const isManager = document.getElementById(`manager_${agentId}`).checked;
                    assignAgent(deptId, agentId, isManager);
                });
            });
        }

        function updateAssignedAgentsList(agents, deptId) {
            const list = document.getElementById('assignedAgentsList');
            if (!agents || agents.length === 0) {
                list.innerHTML = '<div class="empty-message">No agents assigned yet.</div>';
                return;
            }

            let html = '';
            agents.forEach(agent => {
                html += `
                    <div class="item">
                        <div class="item-info">
                            <div class="item-name">${agent.name}${agent.is_manager ? '<span class="badge-manager">Manager</span>' : ''}</div>
                            <div class="item-email">${agent.email}</div>
                        </div>
                        <button class="btn btn-sm btn-danger remove-agent-btn" data-agent-id="${agent.id}" data-dept-id="${deptId}">Remove</button>
                    </div>
                `;
            });
            list.innerHTML = html;

            document.querySelectorAll('.remove-agent-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const agentId = this.dataset.agentId;
                    removeAgent(deptId, agentId);
                });
            });
        }

        function renderTopicForm(availableTopics, deptId) {
            const form = document.getElementById('assignTopicForm');
            if (!availableTopics || availableTopics.length === 0) {
                form.innerHTML = '<div class="empty-message">All help topics are already assigned.</div>';
                return;
            }

            let html = '';
            availableTopics.forEach(topic => {
                html += `
                    <div class="item">
                        <div class="item-info">
                            <div class="item-name">${topic.name}</div>
                            <div class="item-email">${topic.description}</div>
                        </div>
                        <button class="btn btn-sm btn-primary assign-topic-btn" data-topic-id="${topic.id}" data-dept-id="${deptId}">Assign</button>
                    </div>
                `;
            });
            form.innerHTML = html;

            document.querySelectorAll('.assign-topic-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const topicId = this.dataset.topicId;
                    assignHelpTopic(deptId, topicId);
                });
            });
        }

        function updateAssignedTopicsList(topics, deptId) {
            const list = document.getElementById('assignedTopicsList');
            if (!topics || topics.length === 0) {
                list.innerHTML = '<div class="empty-message">No help topics assigned yet.</div>';
                return;
            }

            let html = '';
            topics.forEach(topic => {
                html += `
                    <div class="item">
                        <div class="item-info">
                            <div class="item-name">${topic.name}</div>
                        </div>
                        <button class="btn btn-sm btn-danger remove-topic-btn" data-topic-id="${topic.id}" data-dept-id="${deptId}">Remove</button>
                    </div>
                `;
            });
            list.innerHTML = html;

            document.querySelectorAll('.remove-topic-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const topicId = this.dataset.topicId;
                    removeHelpTopic(deptId, topicId);
                });
            });
        }

        function assignAgent(deptId, agentId, isManager) {
            fetch(`<?php echo APP_URL; ?>admin/assign-agent`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ department_id: deptId, agent_id: agentId, is_manager: isManager })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const name = document.querySelector(`[data-dept-id="${deptId}"]`).querySelector('h3').textContent;
                    loadDepartmentDetails(deptId, name);
                    refreshCardStats(deptId);
                    showNotification('Agent assigned successfully', 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            });
        }

        function removeAgent(deptId, agentId) {
            if (!confirm('Remove this agent from the department?')) return;
            fetch(`<?php echo APP_URL; ?>admin/remove-agent`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ department_id: deptId, agent_id: agentId })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const name = document.querySelector(`[data-dept-id="${deptId}"]`).querySelector('h3').textContent;
                    loadDepartmentDetails(deptId, name);
                    refreshCardStats(deptId);
                    showNotification('Agent removed successfully', 'success');
                }
            });
        }

        function assignHelpTopic(deptId, topicId) {
            fetch(`<?php echo APP_URL; ?>admin/assign-help-topic`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ department_id: deptId, help_topic_id: topicId, is_default: false })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const name = document.querySelector(`[data-dept-id="${deptId}"]`).querySelector('h3').textContent;
                    loadDepartmentDetails(deptId, name);
                    refreshCardStats(deptId);
                    showNotification('Help topic assigned successfully', 'success');
                }
            });
        }

        function removeHelpTopic(deptId, topicId) {
            if (!confirm('Remove this help topic from the department?')) return;
            fetch(`<?php echo APP_URL; ?>admin/remove-help-topic`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ department_id: deptId, help_topic_id: topicId })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const name = document.querySelector(`[data-dept-id="${deptId}"]`).querySelector('h3').textContent;
                    loadDepartmentDetails(deptId, name);
                    refreshCardStats(deptId);
                    showNotification('Help topic removed successfully', 'success');
                }
            });
        }

        function refreshCardStats(deptId) {
            // Refresh the card stats and expanded details if they're open
            fetch('<?php echo APP_URL; ?>admin/get-department-details?id=' + deptId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update agent count in stats
                        const agentCountEl = document.querySelector('[data-dept-id="' + deptId + '"] .stat-item:nth-child(1) .stat-value');
                        if (agentCountEl) {
                            agentCountEl.textContent = data.agents ? data.agents.length : 0;
                        }

                        // Update topic count in stats
                        const topicCountEl = document.querySelector('[data-dept-id="' + deptId + '"] .stat-item:nth-child(2) .stat-value');
                        if (topicCountEl) {
                            topicCountEl.textContent = data.helpTopics ? data.helpTopics.length : 0;
                        }

                        // Update manager name in stats
                        const managerEl = document.querySelector('[data-dept-id="' + deptId + '"] .stat-item:nth-child(3) .stat-value');
                        if (managerEl) {
                            const manager = data.agents ? data.agents.find(a => a.is_manager) : null;
                            managerEl.textContent = manager ? manager.name : 'None';
                        }

                        // If details are expanded, refresh them too
                        const detailsContent = document.getElementById('details-' + deptId);
                        if (detailsContent && detailsContent.style.display !== 'none') {
                            // Update agent list in expanded view
                            const agentList = document.getElementById('agent-list-' + deptId);
                            if (agentList && data.agents && data.agents.length > 0) {
                                let html = '';
                                data.agents.forEach(agent => {
                                    const managerBadge = agent.is_manager ? '<span class="badge-manager">Manager</span>' : '';
                                    html += '<div class="list-item">' +
                                            '<div class="list-item-info">' +
                                                '<div class="list-item-name">' + agent.name + managerBadge + '</div>' +
                                                '<div class="list-item-email">' + agent.email + '</div>' +
                                            '</div>' +
                                            '</div>';
                                });
                                agentList.innerHTML = html;
                            } else if (agentList) {
                                agentList.innerHTML = '<div class="no-items">No agents assigned</div>';
                            }

                            // Update topic list in expanded view
                            const topicList = document.getElementById('topic-list-' + deptId);
                            if (topicList && data.helpTopics && data.helpTopics.length > 0) {
                                let html = '';
                                data.helpTopics.forEach(topic => {
                                    const defaultBadge = topic.is_default ? '<span class="badge-default">Default</span>' : '';
                                    html += '<div class="list-item">' +
                                            '<div class="list-item-info">' +
                                                '<div class="list-item-name">' + topic.name + defaultBadge + '</div>' +
                                            '</div>' +
                                            '</div>';
                                });
                                topicList.innerHTML = html;
                            } else if (topicList) {
                                topicList.innerHTML = '<div class="no-items">No help topics assigned</div>';
                            }
                        }
                    }
                })
                .catch(error => console.error('Error refreshing stats:', error));
        }

        function closeModal() {
            document.getElementById('managementModal').classList.remove('show');
        }

        function toggleDetails(deptId) {
            const detailsContent = document.getElementById('details-' + deptId);
            const btn = event.target.closest('.toggle-details-btn');
            
            if (detailsContent.style.display === 'none' || detailsContent.style.display === '') {
                detailsContent.style.display = 'block';
                btn.classList.add('active');
                btn.innerHTML = '<i class="fas fa-chevron-up"></i> Hide Details';
                
                // Load agents and topics
                loadAgentsAndTopics(deptId);
            } else {
                detailsContent.style.display = 'none';
                btn.classList.remove('active');
                btn.innerHTML = '<i class="fas fa-chevron-down"></i> View Details';
            }
        }

        function loadAgentsAndTopics(deptId) {
            // Use the same endpoint as the manage modal
            fetch('<?php echo APP_URL; ?>admin/get-department-details?id=' + deptId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Load agents
                        const agentList = document.getElementById('agent-list-' + deptId);
                        if (data.agents && data.agents.length > 0) {
                            let html = '';
                            data.agents.forEach(agent => {
                                const managerBadge = agent.is_manager ? '<span class="badge-manager">Manager</span>' : '';
                                html += '<div class="list-item">' +
                                        '<div class="list-item-info">' +
                                            '<div class="list-item-name">' + agent.name + managerBadge + '</div>' +
                                            '<div class="list-item-email">' + agent.email + '</div>' +
                                        '</div>' +
                                        '</div>';
                            });
                            agentList.innerHTML = html;
                        } else {
                            agentList.innerHTML = '<div class="no-items">No agents assigned</div>';
                        }

                        // Load topics
                        const topicList = document.getElementById('topic-list-' + deptId);
                        if (data.helpTopics && data.helpTopics.length > 0) {
                            let html = '';
                            data.helpTopics.forEach(topic => {
                                const defaultBadge = topic.is_default ? '<span class="badge-default">Default</span>' : '';
                                html += '<div class="list-item">' +
                                        '<div class="list-item-info">' +
                                            '<div class="list-item-name">' + topic.name + defaultBadge + '</div>' +
                                        '</div>' +
                                        '</div>';
                            });
                            topicList.innerHTML = html;
                        } else {
                            topicList.innerHTML = '<div class="no-items">No help topics assigned</div>';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading department details:', error);
                    document.getElementById('agent-list-' + deptId).innerHTML = '<div class="no-items">Error loading agents</div>';
                    document.getElementById('topic-list-' + deptId).innerHTML = '<div class="no-items">Error loading topics</div>';
                });
        }

        function openManageModal(deptId, deptName, tab) {
            // Open the existing modal functionality
            loadDepartmentDetails(deptId, deptName);
            if (tab === 'topics') {
                switchTab('topics');
            }
        }

        function showNotification(message, type) {
            const notif = document.getElementById('notification');
            notif.textContent = message;
            notif.style.background = type === 'success' ? '#d4edda' : '#f8d7da';
            notif.style.color = type === 'success' ? '#155724' : '#721c24';
            notif.style.border = '1px solid ' + (type === 'success' ? '#c3e6cb' : '#f5c6cb');
            notif.style.display = 'block';
            setTimeout(() => notif.style.display = 'none', 3000);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('managementModal');
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        }
    </script>
</body>

</html>

<!-- Assignment Modal -->
<div class="modal fade" id="assignmentModal" tabindex="-1" aria-labelledby="assignmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignmentModalLabel">Manage Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Tabs for Agents and Help Topics -->
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="agents-tab" data-bs-toggle="tab" data-bs-target="#agentsTab" 
                                type="button" role="tab" aria-controls="agentsTab" aria-selected="true">
                            <i class="fas fa-users"></i> Agents
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="topics-tab" data-bs-toggle="tab" data-bs-target="#topicsTab" 
                                type="button" role="tab" aria-controls="topicsTab" aria-selected="false">
                            <i class="fas fa-list"></i> Help Topics
                        </button>
                    </li>
                </ul>

                <!-- Agents Tab -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="agentsTab" role="tabpanel" aria-labelledby="agents-tab">
                        <div class="mb-3">
                            <label class="form-label">Assign Agents</label>
                            <div id="assignAgentForm" style="max-height: 300px; overflow-y: auto;">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <label class="form-label">Assigned Agents</label>
                            <div id="assignedAgentsList">
                                <p class="text-muted">Loading...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Help Topics Tab -->
                    <div class="tab-pane fade" id="topicsTab" role="tabpanel" aria-labelledby="topics-tab">
                        <div class="mb-3">
                            <label class="form-label">Assign Help Topics</label>
                            <div id="assignTopicForm" style="max-height: 300px; overflow-y: auto;">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <label class="form-label">Assigned Help Topics</label>
                            <div id="assignedTopicsList">
                                <p class="text-muted">Loading...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .page-wrapper {
        padding: 20px 0;
    }

    .page-header {
        margin-bottom: 30px;
        padding: 0 15px;
    }

    .page-title {
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .card {
        border: 1px solid #e3e6f0;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 30px;
        border-radius: 0.35rem;
    }

    .table-header-sticky {
        background-color: #f8f9fc;
        font-weight: 600;
        color: #6e707e;
        border-top: none;
    }

    .table-hover tbody tr:hover {
        background-color: #f5f6f8;
    }

    .department-row {
        border-bottom: 1px solid #e3e6f0;
    }

    .badge {
        padding: 0.375rem 0.625rem;
        font-size: 0.85em;
    }

    .btn-outline-primary:hover {
        background-color: #004085;
        color: white;
    }

    .manager-name {
        color: #666;
        font-size: 0.9em;
    }

    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }

    .assigned-agent-item,
    .assigned-topic-item {
        padding: 10px;
        background-color: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 4px;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-check {
        padding-left: 0;
    }

    .form-check-input {
        margin-top: 0.25rem;
    }

    /* Responsive Design */
    @media (max-width: 1199px) {
        .table {
            font-size: 0.9rem;
        }

        .btn-outline-secondary, .btn-outline-danger {
            padding: 0.2rem 0.4rem;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 767px) {
        .page-header {
            flex-direction: column;
            gap: 15px;
        }

        .table {
            font-size: 0.85rem;
        }

        .table thead {
            display: none;
        }

        .table tbody,
        .table tr,
        .table td {
            display: block;
            width: 100%;
        }

        .table tr {
            margin-bottom: 15px;
            border: 1px solid #e3e6f0;
            border-radius: 4px;
            background: white;
        }

        .table td {
            padding: 10px 15px;
            text-align: left;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            position: relative;
            padding-left: 50%;
        }

        .table td:before {
            content: attr(data-label);
            position: absolute;
            left: 0;
            width: 45%;
            padding: 10px 15px;
            font-weight: 600;
            color: #666;
            background-color: #f8f9fc;
        }

        .table td:first-child,
        .table td:last-child {
            border-bottom: none;
        }

        .btn-outline-primary {
            width: 100%;
            margin-bottom: 8px;
        }

        .badge {
            display: inline-block;
            margin-bottom: 5px;
        }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 1.5rem;
        }

        .btn {
            font-size: 0.8rem;
            padding: 0.4rem 0.6rem;
        }

        .modal-dialog {
            margin: 10px;
        }

        .table td {
            padding: 8px 12px;
            padding-left: 45%;
        }

        .table td:before {
            width: 40%;
            padding: 8px 12px;
        }
    }

    @media (orientation: landscape) and (max-height: 600px) {
        .modal-body {
            max-height: 50vh;
        }

        .table tbody tr {
            margin-bottom: 8px;
        }
    }

    @media print {
        .btn, .form-check, .page-header .col-auto {
            display: none !important;
        }

        .table {
            border-collapse: collapse;
        }

        .table tr {
            page-break-inside: avoid;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // View agents button
    document.querySelectorAll('.view-agents').forEach(btn => {
        btn.addEventListener('click', function() {
            const deptId = this.dataset.deptId;
            const deptName = this.dataset.deptName;
            loadDepartmentDetails(deptId, deptName);
        });
    });

    // Select all checkbox
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const deptCheckboxes = document.querySelectorAll('.dept-checkbox');

    selectAllCheckbox?.addEventListener('change', function() {
        deptCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Update select all checkbox state
    deptCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            selectAllCheckbox.checked = Array.from(deptCheckboxes).every(cb => cb.checked);
        });
    });

    function loadDepartmentDetails(deptId, deptName) {
        currentDeptId = deptId;
        document.getElementById('modalTitle').textContent = `Manage: ${deptName}`;
        document.getElementById('managementModal').classList.add('show');

        fetch(`<?php echo APP_URL; ?>admin/get-department-details?id=${deptId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Load assigned agents
                    updateAssignedAgentsList(data.agents, deptId);
                    // Load available agents form
                    renderAgentForm(data.availableAgents, deptId);
                    // Load assigned topics
                    updateAssignedTopicsList(data.helpTopics, deptId);
                    // Load available topics form
                    renderTopicForm(data.availableHelpTopics, deptId);

                    // Update agent count on main table
                    document.querySelector(`[data-dept-id="${deptId}"] .agent-count`).textContent = data.agents.length;
                    
                    // Update manager name
                    const manager = data.agents.find(a => a.is_manager);
                    document.querySelector(`[data-dept-id="${deptId}"] .manager-name`).textContent = 
                        manager ? manager.name : '-';
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading department details');
            });
    }
            })
            .catch(error => console.error('Error:', error));
    }

    function renderAgentForm(availableAgents, deptId) {
        const form = document.getElementById('assignAgentForm');
        if (!availableAgents || availableAgents.length === 0) {
            form.innerHTML = '<div class="empty-message">All agents are already assigned.</div>';
            return;
        }

        let html = '';
        availableAgents.forEach(agent => {
            html += '<div class="item">' +
                    '<div class="item-info">' +
                        '<div class="item-name">' + agent.name + '</div>' +
                        '<div class="item-email">' + agent.email + '</div>' +
                    '</div>' +
                    '<div class="item-actions">' +
                        '<div class="form-check">' +
                            '<input type="checkbox" class="form-check-input manager-checkbox" id="manager_' + agent.id + '" data-agent-id="' + agent.id + '">' +
                            '<label for="manager_' + agent.id + '">Manager</label>' +
                        '</div>' +
                        '<button class="btn btn-sm btn-primary assign-agent-btn" data-agent-id="' + agent.id + '" data-dept-id="' + deptId + '">Assign</button>' +
                    '</div>' +
                '</div>';
        });
        form.innerHTML = html;

        // Attach event listeners
        document.querySelectorAll('.assign-agent-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const agentId = this.dataset.agentId;
                const deptId = this.dataset.deptId;
                const isManager = document.getElementById('manager_' + agentId).checked;
                assignAgent(deptId, agentId, isManager);
            });
        });
    }

    function updateAssignedAgentsList(agents, deptId) {
        const list = document.getElementById('assignedAgentsList');
        if (!agents || agents.length === 0) {
            list.innerHTML = '<div class="empty-message">No agents assigned yet.</div>';
            return;
        }

        let html = '';
        agents.forEach(agent => {
            const managerBadge = agent.is_manager ? '<span class="badge-manager">Manager</span>' : '';
            html += `
                <div class="item">
                    <div class="item-info">
                        <div class="item-name">` + agent.name + managerBadge + `</div>
                        <div class="item-email">` + agent.email + `</div>
                    </div>
                    <button class="btn btn-sm btn-danger remove-agent-btn" data-agent-id="` + agent.id + `" data-dept-id="` + deptId + `">Remove</button>
                </div>
            `;
        });
        list.innerHTML = html;

        // Attach event listeners
        document.querySelectorAll('.remove-agent-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const agentId = this.dataset.agentId;
                const deptId = this.dataset.deptId;
                removeAgent(deptId, agentId);
            });
        });
    }

    function renderTopicForm(availableTopics, deptId) {
        const form = document.getElementById('assignTopicForm');
        if (!availableTopics || availableTopics.length === 0) {
            form.innerHTML = '<div class="empty-message">All help topics are already assigned.</div>';
            return;
        }

        let html = '';
        availableTopics.forEach(topic => {
            html += '<div class="item">' +
                    '<div class="item-info">' +
                        '<div class="item-name">' + topic.name + '</div>' +
                        '<div class="item-email">' + topic.description + '</div>' +
                    '</div>' +
                    '<button class="btn btn-sm btn-primary assign-topic-btn" data-topic-id="' + topic.id + '" data-dept-id="' + deptId + '">Assign</button>' +
                '</div>';
        });
        });
        form.innerHTML = html;

        // Attach event listeners
        document.querySelectorAll('.assign-topic-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const topicId = this.dataset.topicId;
                const deptId = this.dataset.deptId;
                assignHelpTopic(deptId, topicId, false);
            });
        });
    }

    function updateAssignedTopicsList(topics, deptId) {
        const list = document.getElementById('assignedTopicsList');
        if (!topics || topics.length === 0) {
            list.innerHTML = '<div class="empty-message">No help topics assigned yet.</div>';
            return;
        }

        let html = '';
        topics.forEach(topic => {
            const defaultBadge = topic.is_default ? '<span class="badge-manager">Default</span>' : '';
            html += `
                <div class="item">
                    <div class="item-info">
                        <div class="item-name">` + topic.name + defaultBadge + `</div>
                        <div class="item-email">` + topic.description + `</div>
                    </div>
                    <button class="btn btn-sm btn-danger remove-topic-btn" data-topic-id="` + topic.id + `" data-dept-id="` + deptId + `">Remove</button>
                </div>
            `;
        });
        list.innerHTML = html;

        // Attach event listeners
        document.querySelectorAll('.remove-topic-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const topicId = this.dataset.topicId;
                const deptId = this.dataset.deptId;
                removeHelpTopic(deptId, topicId);
            });
        });
    }

    function assignAgent(deptId, agentId, isManager) {
        console.log('Assigning agent:', {deptId, agentId, isManager});
        fetch(`<?php echo APP_URL; ?>admin/assign-agent`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                department_id: deptId,
                agent_id: agentId,
                is_manager: isManager
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // Reload department details
                const deptName = document.querySelector(`[data-dept-id="${deptId}"] strong`).textContent;
                loadDepartmentDetails(deptId, deptName);
                showNotification('Agent assigned successfully', 'success');
            } else {
                showNotification(data.message || 'Failed to assign agent', 'error');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showNotification('Failed to assign agent: ' + error.message, 'error');
        });
    }

    function removeAgent(deptId, agentId) {
        if (!confirm('Remove this agent from the department?')) return;

        fetch(`<?php echo APP_URL; ?>admin/remove-agent`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                department_id: deptId,
                agent_id: agentId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload department details
                const deptName = document.querySelector(`[data-dept-id="${deptId}"] strong`).textContent;
                loadDepartmentDetails(deptId, deptName);
                showNotification('Agent removed successfully', 'success');
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to remove agent', 'error');
        });
    }

    function assignHelpTopic(deptId, topicId, isDefault) {
        fetch(`<?php echo APP_URL; ?>admin/assign-help-topic`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                department_id: deptId,
                help_topic_id: topicId,
                is_default: isDefault
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload department details
                const deptName = document.querySelector(`[data-dept-id="${deptId}"] strong`).textContent;
                loadDepartmentDetails(deptId, deptName);
                showNotification('Help topic assigned successfully', 'success');
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to assign help topic', 'error');
        });
    }

    function removeHelpTopic(deptId, topicId) {
        if (!confirm('Remove this help topic from the department?')) return;

        fetch(`<?php echo APP_URL; ?>admin/remove-help-topic`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                department_id: deptId,
                help_topic_id: topicId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload department details
                const deptName = document.querySelector(`[data-dept-id="${deptId}"] strong`).textContent;
                loadDepartmentDetails(deptId, deptName);
                showNotification('Help topic removed successfully', 'success');
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to remove help topic', 'error');
        });
    }

    function showNotification(message, type) {
        // Create toast notification
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; width: 300px;">
                <i class="fas ${icon}"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        const alertDiv = document.createElement('div');
        alertDiv.innerHTML = alertHtml;
        document.body.appendChild(alertDiv.firstElementChild);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const alert = document.body.lastElementChild;
            if (alert && alert.classList.contains('alert')) {
                alert.remove();
            }
        }, 5000);
    }
});
</script>

<script>
// Mobile menu toggle (separate script to be globally accessible)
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
</script>

