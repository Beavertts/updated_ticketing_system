<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - <?php echo APP_NAME; ?></title>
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

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .tab-button {
            padding: 10px 20px;
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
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
        }

        .badge-ticket_deleted {
            background-color: #f8d7da;
            color: #842029;
        }

        .badge-delete {
            background-color: #f8d7da;
            color: #842029;
        }

        .action-delete {
            color: #c0392b;
            font-weight: 600;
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

        .alert-info {
            background-color: #cfe2ff;
            color: #084298;
            border: 1px solid #b6d4fe;
        }

        .timestamp {
            color: #666;
            font-size: 12px;
        }

        .user-info {
            font-weight: 600;
            color: #333;
        }

        .ticket-info {
            color: #667eea;
            font-weight: 600;
        }

        .description {
            color: #555;
            font-size: 13px;
            max-width: 400px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .old-value {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 4px;
            border-left: 3px solid #ffc107;
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.6;
        }
        
        .old-value ul {
            list-style: none;
        }
        
        .old-value li {
            padding: 4px 0;
            color: #333;
        }
        
        .old-value strong {
            color: #666;
            font-weight: 600;
        }

        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 3px;
        }

        .info-box p {
            margin: 5px 0;
            color: #333;
        }

        @media (max-width: 1199px) {
            .sidebar {
                width: 200px;
                padding: 20px 0;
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

        @media (max-width: 767px) {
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

            .sidebar-menu a {
                padding: 12px 12px;
                font-size: 12px;
            }

            .content {
                padding: 15px;
            }

            .tabs {
                flex-wrap: wrap;
            }

            .tab-button {
                padding: 8px 15px;
                font-size: 12px;
            }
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
                <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <?php if (Auth::isSuperAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/roles-permissions">Roles & Permissions</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>admin/activity-logs" class="active">Activity Logs</a></li>
                <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <h1>Activity Logs</h1>
                <a href="<?php echo APP_URL; ?>logout" class="logout" style="color: #667eea; text-decoration: none; font-weight: 600;">Logout</a>
            </div>

            <div class="content">
                <div class="section">
                    <div class="info-box">
                        <p><strong>📋 Activity Logs</strong></p>
                        <p>Monitor all system activities including ticket deletions, updates, and other administrative actions.</p>
                    </div>

                    <div class="tabs">
                        <button class="tab-button active" onclick="switchTab('all-logs')">All Activities</button>
                        <button class="tab-button" onclick="switchTab('deletions')">Ticket Deletions</button>
                    </div>

                    <!-- All Activities Tab -->
                    <div id="all-logs" class="tab-content active">
                        <h3 style="margin-bottom: 15px;">All Activities</h3>
                        
                        <?php if (empty($logs)): ?>
                            <p style="color: #999; text-align: center; padding: 20px;">No activity logs found</p>
                        <?php else: ?>
                            <!-- Desktop Table View -->
                            <table class="activity-table">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>User</th>
                                        <th>Ticket</th>
                                        <th>Description</th>
                                        <th>IP Address</th>
                                        <th>Timestamp</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td>
                                                <span class="badge badge-<?php echo htmlspecialchars($log['action']); ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', htmlspecialchars($log['action']))); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="user-info">
                                                    <?php echo htmlspecialchars($log['firstname'] ?? 'Unknown') . ' ' . htmlspecialchars($log['lastname'] ?? ''); ?>
                                                </div>
                                                <div style="font-size: 12px; color: #999;">
                                                    <?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($log['ticket_number']): ?>
                                                    <span class="ticket-info"><?php echo htmlspecialchars($log['ticket_number']); ?></span>
                                                    <div style="font-size: 12px; color: #666;">
                                                        <?php echo htmlspecialchars(substr($log['title'] ?? '', 0, 30)); ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span style="color: #999;">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="description">
                                                    <?php echo htmlspecialchars($log['description'] ?? ''); ?>
                                                </div>
                                                <?php if ($log['old_value']): ?>
                                                    <?php $details = json_decode($log['old_value'], true); ?>
                                                    <div class="old-value">
                                                        <strong>Deleted Ticket Info:</strong>
                                                        <ul style="margin: 8px 0 0 20px; padding: 0;">
                                                            <?php if (!empty($details['number'])): ?>
                                                                <li><strong>Ticket #:</strong> <?php echo htmlspecialchars($details['number']); ?></li>
                                                            <?php endif; ?>
                                                            <?php if (!empty($details['title'])): ?>
                                                                <li><strong>Title:</strong> <?php echo htmlspecialchars($details['title']); ?></li>
                                                            <?php endif; ?>
                                                            <?php if (!empty($details['id'])): ?>
                                                                <li><strong>ID:</strong> #<?php echo htmlspecialchars($details['id']); ?></li>
                                                            <?php endif; ?>
                                                        </ul>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="ip-address" style="font-family: monospace; font-size: 13px;">
                                                    <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="timestamp">
                                                    <?php echo date('M d, Y h:i A', strtotime($log['created_at'])); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Mobile Card View -->
                            <div class="activity-logs-mobile">
                                <?php foreach ($logs as $log): ?>
                                    <div class="activity-card">
                                        <div class="activity-card-header">
                                            <span class="badge badge-<?php echo htmlspecialchars($log['action']); ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', htmlspecialchars($log['action']))); ?>
                                            </span>
                                            <span class="activity-timestamp">
                                                <?php echo date('M d, h:i A', strtotime($log['created_at'])); ?>
                                            </span>
                                        </div>
                                        
                                        <div class="activity-card-body">
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">User</span>
                                                <div>
                                                    <div class="user-info">
                                                        <?php echo htmlspecialchars($log['firstname'] ?? 'Unknown') . ' ' . htmlspecialchars($log['lastname'] ?? ''); ?>
                                                    </div>
                                                    <div style="font-size: 11px; color: #999;">
                                                        <?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <?php if ($log['ticket_number']): ?>
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">Ticket</span>
                                                <div>
                                                    <span class="ticket-info"><?php echo htmlspecialchars($log['ticket_number']); ?></span>
                                                    <div style="font-size: 11px; color: #666; margin-top: 2px;">
                                                        <?php echo htmlspecialchars(substr($log['title'] ?? '', 0, 40)); ?>...
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">Action</span>
                                                <div style="font-size: 13px; color: #555;">
                                                    <?php echo htmlspecialchars($log['description'] ?? ''); ?>
                                                </div>
                                            </div>
                                            
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">IP Address</span>
                                                <div style="font-family: monospace; font-size: 12px; color: #666;">
                                                    <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                                                </div>
                                            </div>
                                            
                                            <?php if ($log['old_value']): ?>
                                                <?php $details = json_decode($log['old_value'], true); ?>
                                                <div class="old-value" style="margin-top: 10px;">
                                                    <strong style="font-size: 12px;">Deleted Ticket:</strong>
                                                    <div style="margin-top: 5px; font-size: 11px;">
                                                        <?php if (!empty($details['number'])): ?>
                                                            <div><strong>Ticket #:</strong> <?php echo htmlspecialchars($details['number']); ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($details['title'])): ?>
                                                            <div><strong>Title:</strong> <?php echo htmlspecialchars(substr($details['title'], 0, 40)); ?>...</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if ($totalPages > 1): ?>
                                <div class="pagination">
                                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                        <a href="?page=<?php echo $i; ?>" class="<?php echo $page === $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Deletions Tab -->
                    <div id="deletions" class="tab-content">
                        <h3 style="margin-bottom: 15px;">Ticket Deletions</h3>
                        
                        <div class="alert alert-info">
                            <strong>🗑️ Deleted Tickets:</strong> Track all tickets that have been deleted from the system.
                        </div>

                        <?php if (empty($deletionLogs)): ?>
                            <p style="color: #999; text-align: center; padding: 20px;">No ticket deletions found</p>
                        <?php else: ?>
                            <!-- Desktop Table View -->
                            <table class="activity-table">
                                <thead>
                                    <tr>
                                        <th>Ticket ID</th>
                                        <th>Ticket Number</th>
                                        <th>Ticket Title</th>
                                        <th>Deleted By</th>
                                        <th>IP Address</th>
                                        <th>Deletion Date</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($deletionLogs as $log): ?>
                                        <tr>
                                            <td>
                                                <span class="action-delete">#<?php echo $log['ticket_id']; ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                $details = json_decode($log['old_value'], true);
                                                echo htmlspecialchars($details['number'] ?? 'N/A'); 
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                echo htmlspecialchars($details['title'] ?? 'Unknown Title'); 
                                                ?>
                                            </td>
                                            <td>
                                                <div class="user-info">
                                                    <?php echo htmlspecialchars($log['firstname'] ?? 'Unknown') . ' ' . htmlspecialchars($log['lastname'] ?? ''); ?>
                                                </div>
                                                <div style="font-size: 12px; color: #999;">
                                                    <?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="ip-address" style="font-family: monospace; font-size: 13px;">
                                                    <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="timestamp">
                                                    <?php echo date('M d, Y h:i A', strtotime($log['created_at'])); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-size: 12px; color: #666;">
                                                    <?php echo htmlspecialchars($log['description'] ?? ''); ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Mobile Card View for Deletions -->
                            <div class="activity-logs-mobile">
                                <?php foreach ($deletionLogs as $log): 
                                    $details = json_decode($log['old_value'], true);
                                ?>
                                    <div class="activity-card deletion-card">
                                        <div class="activity-card-header">
                                            <span class="badge badge-delete">Deletion</span>
                                            <span class="activity-timestamp">
                                                <?php echo date('M d, h:i A', strtotime($log['created_at'])); ?>
                                            </span>
                                        </div>
                                        
                                        <div class="activity-card-body">
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">Ticket ID</span>
                                                <span class="action-delete">#<?php echo $log['ticket_id']; ?></span>
                                            </div>
                                            
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">Ticket Number</span>
                                                <span><?php echo htmlspecialchars($details['number'] ?? 'N/A'); ?></span>
                                            </div>
                                            
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">Title</span>
                                                <span><?php echo htmlspecialchars($details['title'] ?? 'Unknown Title'); ?></span>
                                            </div>
                                            
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">Deleted By</span>
                                                <div>
                                                    <div class="user-info">
                                                        <?php echo htmlspecialchars($log['firstname'] ?? 'Unknown') . ' ' . htmlspecialchars($log['lastname'] ?? ''); ?>
                                                    </div>
                                                    <div style="font-size: 11px; color: #999;">
                                                        <?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">IP Address</span>
                                                <div style="font-family: monospace; font-size: 12px; color: #666;">
                                                    <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                                                </div>
                                            </div>
                                            
                                            <?php if (!empty($log['description'])): ?>
                                            <div class="activity-meta-item">
                                                <span class="activity-meta-label">Details</span>
                                                <div style="font-size: 12px; color: #666;">
                                                    <?php echo htmlspecialchars($log['description']); ?>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if ($deletionPages > 1): ?>
                                <div class="pagination">
                                    <?php for ($i = 1; $i <= $deletionPages; $i++): ?>
                                        <a href="?page=<?php echo $i; ?>&tab=deletions" class="<?php echo $page === $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
        
        function switchTab(tabName) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));

            // Remove active class from all buttons
            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(btn => btn.classList.remove('active'));

            // Show selected tab
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');
        }
    </script>
</body>

</html>
