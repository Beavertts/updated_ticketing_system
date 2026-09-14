<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - <?php echo APP_NAME; ?></title>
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
            background: #f5f5f5;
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
            flex-shrink: 0;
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
            margin-bottom: 25px;
        }

        .top-bar h1 {
            font-size: 24px;
            color: #333;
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
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .section-subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 20px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 18px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .profile-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 22px;
            flex-shrink: 0;
        }

        .profile-name {
            font-size: 20px;
            font-weight: 700;
            color: #333;
        }

        .profile-email {
            color: #888;
            font-size: 14px;
            margin-top: 2px;
        }

        .badges-container {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 6px;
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

        .badge-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-warning {
            background: #fff3cd;
            color: #664d03;
        }

        .badge-info {
            background: #cfe2ff;
            color: #084298;
        }

        .badge-low {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-medium {
            background: #fff3cd;
            color: #664d03;
        }

        .badge-high {
            background: #ffe69c;
            color: #cc8400;
        }

        .badge-urgent {
            background: #f8d7da;
            color: #842029;
        }

        .badge-open {
            background: #cfe2ff;
            color: #084298;
        }

        .badge-in_progress {
            background: #fff3cd;
            color: #664d03;
        }

        .badge-resolved {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-closed {
            background: #e2e3e5;
            color: #41464b;
        }

        .badge-reopened {
            background: #f8d7da;
            color: #842029;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .info-item {
            margin-bottom: 5px;
        }

        .info-label {
            font-size: 12px;
            color: #888;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        .action-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
            padding-top: 22px;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #764ba2;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-outline {
            background: white;
            color: #667eea;
            border: 1px solid #667eea;
        }

        .btn-outline:hover {
            background: #eef0ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .clickable-row {
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .clickable-row:hover {
            background: #eef0ff;
        }

        .ticket-subject a {
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
        }

        .ticket-subject a:hover {
            text-decoration: underline;
        }

        .ticket-number {
            font-weight: 600;
            color: #667eea;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .pagination {
            display: flex;
            gap: 6px;
            margin-top: 20px;
            justify-content: flex-end;
        }

        .pagination a {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            color: #667eea;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .pagination a:hover {
            background: #eef0ff;
        }

        .pagination a.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .back-link:hover {
            color: #764ba2;
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>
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
                <h1>User Details</h1>
                <a href="<?php echo APP_URL; ?>logout" style="color: #667eea; text-decoration: none; font-weight: 600;">Logout</a>
            </div>

            <div class="content">
                <a href="<?php echo APP_URL; ?>admin/users" class="back-link"><i class="fas fa-arrow-left"></i> Back to Users</a>

                <?php if ($success = getSessionMessage('success')): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <?php if ($error = getSessionMessage('error')): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <!-- User Profile Section -->
                <div class="section">
                    <div class="profile-header">
                        <div class="profile-avatar"><?php echo strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)); ?></div>
                        <div>
                            <div class="profile-name"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></div>
                            <div class="profile-email"><?php echo htmlspecialchars($user['email']); ?></div>
                            <div class="badges-container">
                                <?php if ($user['role'] === ROLE_ADMIN): ?>
                                    <span class="badge badge-admin">Admin</span>
                                <?php elseif ($user['role'] === ROLE_AGENT): ?>
                                    <span class="badge badge-agent">Agent</span>
                                <?php else: ?>
                                    <span class="badge">Registered User</span>
                                <?php endif; ?>
                                <?php if (!empty($user['guest_origin'])): ?>
                                    <?php if (empty($user['guest_converted_at'])): ?>
                                        <span class="badge badge-warning">Guest (Not Claimed)</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Converted Guest</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Student ID</div>
                            <div class="info-value"><?php echo htmlspecialchars($user['student_id'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Phone</div>
                            <div class="info-value"><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Extension</div>
                            <div class="info-value"><?php echo htmlspecialchars($user['ext'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Vodafone</div>
                            <div class="info-value"><?php echo htmlspecialchars($user['vodafone'] ?? 'N/A'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Created At</div>
                            <div class="info-value"><?php echo date('M d, Y H:i', strtotime($user['created_at'])); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Updated At</div>
                            <div class="info-value"><?php echo date('M d, Y H:i', strtotime($user['updated_at'])); ?></div>
                        </div>
                    </div>

                    <div class="action-bar">
                        <?php if (Auth::isAdmin()): ?>
                        <button class="btn btn-primary" onclick="sendPasswordResetLink(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['email'], ENT_QUOTES); ?>')">
                            <i class="fas fa-key"></i> Send Password Reset Link
                        </button>
                        <?php endif; ?>
                        <?php if (Auth::isSuperAdmin()): ?>
                        <form method="POST" action="<?php echo APP_URL; ?>admin-delete-user" style="display: inline;">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user? This cannot be undone.')">
                                <i class="fas fa-trash"></i> Delete User
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tickets Section -->
                <div class="section">
                    <div class="section-title"><i class="fas fa-ticket-alt"></i> Tickets Created by User</div>
                    <div class="section-subtitle">
                        <?php echo $totalTickets; ?> total ticket(s) created by this user
                    </div>

                    <?php if (count($tickets) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Ticket #</th>
                                    <th>Subject</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tickets as $ticket): ?>
                                    <tr class="clickable-row" onclick="window.location.href='<?php echo APP_URL; ?>admin/tickets?open_ticket=<?php echo $ticket['id']; ?>'">
                                        <td class="ticket-number">#<?php echo htmlspecialchars($ticket['ticket_number']); ?></td>
                                        <td class="ticket-subject"><a href="<?php echo APP_URL; ?>admin/tickets?open_ticket=<?php echo $ticket['id']; ?>"><?php echo htmlspecialchars($ticket['title']); ?></a></td>
                                        <td><?php echo htmlspecialchars($ticket['dept_name'] ?? 'Unassigned'); ?></td>
                                        <td><span class="badge badge-<?php echo htmlspecialchars($ticket['status']); ?>"><?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?></span></td>
                                        <td><span class="badge badge-<?php echo htmlspecialchars($ticket['priority']); ?>"><?php echo ucfirst($ticket['priority']); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($ticket['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox" style="font-size: 32px; display: block; margin-bottom: 10px; color: #ccc;"></i>
                            No tickets created by this user yet.
                        </div>
                    <?php endif; ?>

                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="?id=<?php echo $user['id']; ?>&page=<?php echo $i; ?>" class="<?php echo $page === $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function sendPasswordResetLink(userId, email) {
            if (!confirm('Send a password reset link to:\n' + email + '?\n\nThe link will be valid for 24 hours.')) {
                return;
            }

            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('email', email);

            fetch('<?php echo APP_URL; ?>admin-send-reset-link', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Password reset link sent successfully!\n\nThe user can use the link to set a new password.');
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to send reset link'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error sending password reset link');
            });
        }

        function toggleMobileMenu() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.querySelector('.mobile-overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }
    </script>
</body>
</html>