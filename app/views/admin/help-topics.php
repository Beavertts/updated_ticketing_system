<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Help Topics - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/mobile-responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; }
        .container { display: flex; height: 100vh; }
        .sidebar { width: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 0; box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); }
        .sidebar-brand { padding: 0 20px; margin-bottom: 30px; font-size: 20px; font-weight: bold; }
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .sidebar-menu a { display: block; padding: 15px 20px; color: white; text-decoration: none; transition: background 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255, 255, 255, 0.2); }
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .top-bar { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        .top-bar h1 { font-size: 24px; color: #333; }
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        .section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); margin-bottom: 20px; }
        .section h2 { margin-bottom: 20px; color: #333; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .btn-sm { padding: 8px 16px; font-size: 14px; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #764ba2; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        table { width: 100%; border-collapse: collapse; }
        table th { background: #f9f9f9; padding: 12px; text-align: left; font-weight: 600; border-bottom: 2px solid #ddd; }
        table td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        table tr:hover { background: #f9f9f9; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .logout { color: #667eea; text-decoration: none; font-weight: 600; }
        .action-buttons { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .action-buttons .btn { min-width: auto; flex-shrink: 0; }

        /* TABS */
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #e0e0e0; }
        .tab { padding: 12px 24px; background: transparent; border: none; cursor: pointer; font-weight: 600; color: #666; border-bottom: 3px solid transparent; transition: all 0.3s; }
        .tab:hover { color: #667eea; }
        .tab.active { color: #667eea; border-bottom-color: #667eea; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .sla-priority { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .sla-urgent { background: #fee; color: #c00; }
        .sla-high { background: #ffe; color: #c60; }
        .sla-medium { background: #fef; color: #06c; }
        .sla-low { background: #efe; color: #060; }

        /* Desktop: Show tables, hide mobile cards */
        .topics-table,
        .sla-table,
        .keywords-table {
            display: table;
            width: 100%;
        }
        
        .topics-mobile,
        .sla-mobile,
        .keywords-mobile {
            display: none;
        }

        /* MODAL */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow-y: auto; background: rgba(0, 0, 0, 0.5); align-items: flex-start; justify-content: center; padding: 20px 0; }
        .modal-content { background: white; margin: 0 auto; padding: 30px; border-radius: 8px; width: 90%; max-width: 500px; max-height: 85vh; overflow-y: auto; overscroll-behavior: contain; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h3 { margin: 0; color: #333; }
        .close { font-size: 28px; font-weight: bold; color: #aaa; cursor: pointer; }
        .close:hover { color: #000; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-group input:focus { outline: none; border-color: #667eea; }
        .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; background-color: white; }
        .form-group select:focus { outline: none; border-color: #667eea; }

        /* RESPONSIVE MEDIA QUERIES */
        @media (max-width: 1199px) and (min-width: 768px) {
            .sidebar { width: 200px; padding: 20px 0; }
            .sidebar-brand { font-size: 16px; padding: 0 15px; margin-bottom: 20px; }
            .sidebar-menu a { padding: 12px 15px; font-size: 13px; }
            .top-bar { padding: 15px 20px; }
            .top-bar h1 { font-size: 20px; }
            .content { padding: 20px; }
            .section { padding: 15px; }
            table { font-size: 13px; }
            table th, table td { padding: 10px; }
            .btn { padding: 8px 16px; font-size: 12px; }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; padding: 15px 0; height: auto; display: flex; justify-content: space-between; align-items: center; }
            .sidebar-brand { padding: 0 15px; margin-bottom: 0; font-size: 16px; }
            .sidebar-menu { display: flex; flex-direction: row; flex: 1; margin-left: 20px; }
            .sidebar-menu li { border-bottom: none; border-right: 1px solid rgba(255, 255, 255, 0.1); }
            .sidebar-menu li:last-child { border-right: none; }
            .sidebar-menu a { padding: 12px 12px; font-size: 12px; }
            .top-bar { padding: 15px; flex-direction: column; gap: 10px; }
            .top-bar h1 { font-size: 18px; }
            .content { padding: 15px; }
            .section { padding: 12px; }
            table { font-size: 12px; display: block; overflow-x: auto; }
            table th, table td { padding: 8px; }
            .btn { padding: 6px 12px; font-size: 11px; }
            .action-buttons { flex-wrap: wrap; gap: 5px; }
            
            /* Mobile: Hide tables, show cards */
            .topics-table,
            .sla-table,
            .keywords-table {
                display: none !important;
            }
            
            .topics-mobile,
            .sla-mobile,
            .keywords-mobile {
                display: block !important;
            }
        }

        @media (max-width: 479px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; padding: 12px 0; height: auto; display: flex; flex-wrap: wrap; justify-content: center; }
            .sidebar-brand { width: 100%; padding: 10px; margin-bottom: 0; font-size: 14px; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
            .sidebar-menu { width: 100%; display: flex; flex-direction: row; }
            .sidebar-menu li { flex: 1; border-right: 1px solid rgba(255, 255, 255, 0.1); border-bottom: none; }
            .sidebar-menu li:last-child { border-right: none; }
            .sidebar-menu a { padding: 10px 8px; font-size: 11px; text-align: center; }
            .top-bar { padding: 12px; flex-direction: column; gap: 8px; }
            .top-bar h1 { font-size: 16px; }
            .content { padding: 12px; }
            .section { padding: 10px; }
            .section h2 { font-size: 16px; margin-bottom: 12px; }
            table { font-size: 11px; display: block; overflow-x: auto; border: 1px solid #ddd; }
            table th, table td { padding: 6px; }
            table th { font-size: 10px; }
            .btn { padding: 5px 10px; font-size: 10px; }
            .action-buttons { flex-wrap: wrap; gap: 3px; }
            
            /* Mobile: Hide tables, show cards */
            .topics-table,
            .sla-table,
            .keywords-table {
                display: none !important;
            }
            
            .topics-mobile,
            .sla-mobile,
            .keywords-mobile {
                display: block !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * { animation: none !important; transition: none !important; }
        }

        @media print {
            .sidebar, .top-bar { display: none; }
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
                <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics" class="active">Help Topics</a></li>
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
                <h1>Manage Help Topics</h1>
                <a href="<?php echo APP_URL; ?>logout" class="logout">Logout</a>
            </div>

            <div class="content">
                <?php if ($success = getSessionMessage('success')): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <!-- Tabs -->
                <div class="tabs">
                    <button class="tab active" onclick="switchTab('topics')">Help Topics</button>
                    <button class="tab" onclick="switchTab('sla')">SLA Policies</button>
                    <button class="tab" onclick="switchTab('keywords')">Keyword Rules</button>
                    <button class="tab" onclick="switchTab('trending')">📈 Trending Rules</button>
                    <button class="tab" onclick="switchTab('analytics')">📊 Analytics</button>
                    <button class="tab" onclick="switchTab('form')">🎫 Ticket Form</button>
                </div>

                <!-- Help Topics Tab -->
                <div id="topics-content" class="tab-content active">
                    <div class="section">
                        <h2>Help Topics</h2>
                        <a href="<?php echo APP_URL; ?>admin/add-help-topic" class="btn btn-primary" style="margin-bottom: 20px;">+ Add Help Topic</a>

                        <!-- Desktop Table View -->
                        <table class="topics-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($topics)): ?>
                                    <?php foreach ($topics as $topic): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($topic['name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($topic['description'] ?? '', 0, 50)); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($topic['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php
                                                    $rowSubjects = json_decode($topic['subjects'] ?? '', true);
                                                    $rowSubjects = is_array($rowSubjects) ? $rowSubjects : [];
                                                ?>
                                                <button class="btn btn-sm btn-primary" onclick="openSubjectModal(<?php echo $topic['id']; ?>, '<?php echo htmlspecialchars(addslashes($topic['name'])); ?>', <?php echo htmlspecialchars(json_encode($rowSubjects), ENT_QUOTES); ?>)">Subjects</button>
                                                <button class="btn btn-sm btn-secondary" onclick="window.location.href='<?php echo APP_URL; ?>admin/edit-help-topic?id=<?php echo $topic['id']; ?>'">Edit</button>
                                                <?php if (Auth::isSuperAdmin()): ?>
                                                <form method="POST" action="<?php echo APP_URL; ?>admin/delete-help-topic" style="display:inline;">
                                                    <input type="hidden" name="id" value="<?php echo $topic['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this topic?')">Delete</button>
                                                </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; color: #999;">No help topics found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        
                        <!-- Mobile Card View -->
                        <div class="topics-mobile">
                            <?php if (!empty($topics)): ?>
                                <?php foreach ($topics as $topic): ?>
                                <div class="topic-card">
                                    <div class="topic-card-header">
                                        <div class="topic-icon">📌</div>
                                        <div class="topic-card-info">
                                            <div class="topic-name"><?php echo htmlspecialchars($topic['name']); ?></div>
                                            <div class="topic-date"><?php echo date('M d, Y', strtotime($topic['created_at'])); ?></div>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($topic['description'])): ?>
                                    <div class="topic-card-body">
                                        <div class="topic-meta-label">Description</div>
                                        <div class="topic-description"><?php echo htmlspecialchars($topic['description']); ?></div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="topic-card-actions">
                                        <?php
                                            $cardSubjects = json_decode($topic['subjects'] ?? '', true);
                                            $cardSubjects = is_array($cardSubjects) ? $cardSubjects : [];
                                        ?>
                                        <button class="btn btn-primary" onclick="openSubjectModal(<?php echo $topic['id']; ?>, '<?php echo htmlspecialchars(addslashes($topic['name'])); ?>', <?php echo htmlspecialchars(json_encode($cardSubjects), ENT_QUOTES); ?>)" style="width: 100%; justify-content: center; margin-bottom: 8px;">
                                            <i class="fas fa-list"></i> Subjects
                                        </button>
                                        <button class="btn btn-primary" onclick="window.location.href='<?php echo APP_URL; ?>admin/edit-help-topic?id=<?php echo $topic['id']; ?>'" style="width: 100%; justify-content: center;">
                                            <i class="fas fa-edit"></i> Edit Topic
                                        </button>
                                        <?php if (Auth::isSuperAdmin()): ?>
                                        <form method="POST" action="<?php echo APP_URL; ?>admin/delete-help-topic" style="width: 100%;">
                                            <input type="hidden" name="id" value="<?php echo $topic['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center;" onclick="return confirm('Delete this topic?')">
                                                <i class="fas fa-trash"></i> Delete Topic
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="text-align: center; padding: 40px; color: #999;">
                                    No help topics found
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- SLA Policies Tab -->
                <div id="sla-content" class="tab-content">
                    <div class="section">
                        <h2>SLA Policies</h2>
                        <p style="margin-bottom: 20px; color: #666;">Define response and resolution times for each priority level.</p>

                        <!-- Desktop Table View -->
                        <table class="sla-table">
                            <thead>
                                <tr>
                                    <th>Priority</th>
                                    <th>Response Time (Hours)</th>
                                    <th>Resolution Time (Hours)</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sla-table-body">
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #999;">Loading SLA policies...</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <!-- Mobile Card View -->
                        <div class="sla-mobile" id="sla-mobile-cards">
                            <div style="text-align: center; padding: 40px; color: #999;">
                                Loading SLA policies...
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keyword Rules Tab -->
                <div id="keywords-content" class="tab-content">
                    <div class="section">
                        <h2>🔑 Keyword Rules for Auto-Prioritization</h2>
                        <p style="margin-bottom: 20px; color: #666;">Assign keywords or phrases to help topics. When a ticket contains these keywords, it will be auto-prioritized according to the associated help topic.</p>
                        
                        <div style="background: #f0f8ff; border: 1px solid #b3d9ff; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            <strong>💡 How it works:</strong>
                            <ul style="margin: 10px 0 0 20px; color: #555;">
                                <li>Click the <strong>"➕ Add"</strong> or <strong>"✏️ Edit"</strong> button in the Actions column below</li>
                                <li>Add keywords like: <code>urgent, critical, down, cannot access</code></li>
                                <li>When tickets contain these keywords, priority is automatically set</li>
                                <li>Keywords are case-insensitive and comma-separated</li>
                            </ul>
                        </div>
                        
                        <table class="keywords-table">
                            <thead>
                                <tr>
                                    <th>Help Topic</th>
                                    <th style="width: 50%;">Keywords/Phrases</th>
                                    <th style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($topics)): ?>
                                    <?php foreach ($topics as $topic): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($topic['name']); ?></strong></td>
                                        <td>
                                            <?php if (!empty($topic['keywords'])): ?>
                                                <span style="color: #333;">
                                                    <?php 
                                                    // Parse JSON keywords
                                                    $keywordsData = json_decode($topic['keywords'], true);
                                                    if (is_array($keywordsData)) {
                                                        $priorityColors = [
                                                            'urgent' => '#ff4757',
                                                            'high' => '#ffa502',
                                                            'medium' => '#3498db',
                                                            'low' => '#2ed573'
                                                        ];
                                                        $priorityEmojis = [
                                                            'urgent' => '🔴',
                                                            'high' => '🟠',
                                                            'medium' => '🟡',
                                                            'low' => '🟢'
                                                        ];
                                                        foreach ($keywordsData as $kwObj) {
                                                            $kw = $kwObj['keyword'] ?? '';
                                                            $priority = $kwObj['priority'] ?? 'medium';
                                                            $color = $priorityColors[$priority] ?? '#3498db';
                                                            $emoji = $priorityEmojis[$priority] ?? '🟡';
                                                            echo '<span style="display: inline-block; background: ' . $color . '15; border: 1px solid ' . $color . '50; color: #333; padding: 4px 10px; margin: 2px; border-radius: 12px; font-size: 12px; font-weight: 500;">';
                                                            echo $emoji . ' ' . htmlspecialchars($kw);
                                                            echo '</span>';
                                                        }
                                                    } else {
                                                        // Legacy: plain text keywords
                                                        $keywords = array_map('trim', explode(',', $topic['keywords']));
                                                        foreach ($keywords as $kw) {
                                                            echo '<span style="display: inline-block; background: #e8f4f8; padding: 4px 8px; margin: 2px; border-radius: 3px; font-size: 13px;">' . htmlspecialchars($kw) . '</span>';
                                                        }
                                                    }
                                                    ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #999; font-style: italic;">No keywords set</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="openKeywordModal(<?php echo $topic['id']; ?>, '<?php echo htmlspecialchars(addslashes($topic['name'])); ?>', <?php echo htmlspecialchars(json_encode($topic['keywords'] ?? ''), ENT_QUOTES); ?>)">
                                                <?php echo !empty($topic['keywords']) ? '✏️ Edit' : '➕ Add'; ?>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #999;">No help topics found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <!-- Mobile Card View for Keywords -->
                        <div class="keywords-mobile">
                            <?php if (!empty($topics)): ?>
                                <?php foreach ($topics as $topic): ?>
                                <div class="topic-card" style="border-left: 4px solid #667eea; margin-bottom: 15px; background: white; padding: 15px; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <div style="margin-bottom: 10px;">
                                        <strong style="font-size: 16px; color: #333;">📌 <?php echo htmlspecialchars($topic['name']); ?></strong>
                                    </div>
                                    
                                    <div style="margin-bottom: 15px;">
                                        <div style="font-size: 12px; color: #666; margin-bottom: 5px;">Keywords/Phrases:</div>
                                        <?php if (!empty($topic['keywords'])): ?>
                                            <div>
                                                <?php 
                                                // Parse JSON keywords
                                                $keywordsData = json_decode($topic['keywords'], true);
                                                if (is_array($keywordsData)) {
                                                    $priorityColors = [
                                                        'urgent' => '#ff4757',
                                                        'high' => '#ffa502',
                                                        'medium' => '#3498db',
                                                        'low' => '#2ed573'
                                                    ];
                                                    $priorityEmojis = [
                                                        'urgent' => '🔴',
                                                        'high' => '🟠',
                                                        'medium' => '🟡',
                                                        'low' => '🟢'
                                                    ];
                                                    foreach ($keywordsData as $kwObj) {
                                                        $kw = $kwObj['keyword'] ?? '';
                                                        $priority = $kwObj['priority'] ?? 'medium';
                                                        $color = $priorityColors[$priority] ?? '#3498db';
                                                        $emoji = $priorityEmojis[$priority] ?? '🟡';
                                                        echo '<span style="display: inline-block; background: ' . $color . '15; border: 1px solid ' . $color . '50; color: #333; padding: 4px 10px; margin: 2px; border-radius: 12px; font-size: 11px; font-weight: 500;">';
                                                        echo $emoji . ' ' . htmlspecialchars($kw);
                                                        echo '</span>';
                                                    }
                                                } else {
                                                    // Legacy: plain text keywords
                                                    $keywords = array_map('trim', explode(',', $topic['keywords']));
                                                    foreach ($keywords as $kw) {
                                                        echo '<span style="display: inline-block; background: #e8f4f8; padding: 4px 8px; margin: 2px; border-radius: 3px; font-size: 12px;">' . htmlspecialchars($kw) . '</span>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        <?php else: ?>
                                            <span style="color: #999; font-style: italic; font-size: 13px;">No keywords set</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button class="btn btn-primary" onclick="openKeywordModal(<?php echo $topic['id']; ?>, '<?php echo htmlspecialchars(addslashes($topic['name'])); ?>', <?php echo htmlspecialchars(json_encode($topic['keywords'] ?? ''), ENT_QUOTES); ?>)" style="width: 100%; justify-content: center; padding: 10px;">
                                        <?php echo !empty($topic['keywords']) ? '✏️ Edit Keywords' : '➕ Add Keywords'; ?>
                                    </button>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="text-align: center; padding: 40px; color: #999;">
                                    No help topics found
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Trending Rules Tab -->
                <div id="trending-content" class="tab-content">
                    <div class="content-wrapper">
                        <h2>📈 Trending Issue Escalation Rules</h2>
                        <p style="color: #666; margin-bottom: 20px;">
                            Configure automatic priority escalation when multiple users report the same issue within a time window.
                        </p>

                        <button class="btn btn-primary" onclick="openTrendingRuleModal()" style="margin-bottom: 20px;">
                            ➕ Add New Rule
                        </button>

                        <!-- Desktop Table View -->
                        <table class="topics-table trending-rules-table">
                            <thead>
                                <tr>
                                    <th>Rule Name</th>
                                    <th>Type</th>
                                    <th>Threshold</th>
                                    <th>Time Window</th>
                                    <th>Escalate To</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="trendingRulesTableBody">
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 20px;">
                                        <span style="color: #999;">Loading rules...</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Mobile Card View -->
                        <div class="topics-mobile trending-rules-mobile" id="trendingRulesMobile">
                            <div style="text-align: center; padding: 20px; color: #999;">Loading rules...</div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Tab -->
                <div id="analytics-content" class="tab-content">
                    <div class="content-wrapper">
                        <h2>📊 Trending Issues Analytics</h2>
                        <p style="color: #666; margin-bottom: 20px;">
                            View trending help topics and subject patterns with occurrence statistics.
                        </p>

                        <!-- Time Range Selector -->
                        <div style="margin-bottom: 30px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                            <label style="font-weight: 600; color: #333;">From:</label>
                            <input type="date" id="analyticsStartDate" value="<?php echo date('Y-m-d', strtotime('-7 days')); ?>" onchange="loadAnalytics()" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px;">
                            <label style="font-weight: 600; color: #333;">To:</label>
                            <input type="date" id="analyticsEndDate" value="<?php echo date('Y-m-d'); ?>" onchange="loadAnalytics()" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px;">
                            <button class="btn btn-primary" onclick="downloadAnalyticsReport()" style="margin-left: auto;">
                                📥 Download Report
                            </button>
                        </div>

                        <!-- Analytics Summary Cards -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;" id="analyticsSummary">
                            <!-- Summary cards will be loaded here -->
                        </div>

                        <!-- VISUAL CHARTS -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                            <!-- Topics Chart -->
                            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <h3 style="margin-bottom: 15px; color: #333; display: flex; align-items: center; gap: 8px;">
                                    🔥 <span>Trending Help Topics</span>
                                </h3>
                                <div style="position: relative; height: 300px;">
                                    <canvas id="topicsChart"></canvas>
                                </div>
                            </div>

                            <!-- Users Impact Chart -->
                            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <h3 style="margin-bottom: 15px; color: #333; display: flex; align-items: center; gap: 8px;">
                                    👥 <span>Users Affected by Topic</span>
                                </h3>
                                <div style="position: relative; height: 300px;">
                                    <canvas id="usersChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Trending Help Topics Table -->
                        <div style="margin-bottom: 30px;">
                            <h3 style="margin-bottom: 15px; color: #333;">🔥 Trending Help Topics Details</h3>
                            <div id="trendingTopicsContainer">
                                <p style="color: #999; text-align: center; padding: 40px;">Loading data...</p>
                            </div>
                        </div>

                        <!-- SUBJECT PATTERN CHARTS -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;" id="subjectChartsSection">
                            <!-- Subjects Chart -->
                            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <h3 style="margin-bottom: 15px; color: #333; display: flex; align-items: center; gap: 8px;">
                                    📝 <span>Trending Subject Patterns</span>
                                </h3>
                                <div style="position: relative; height: 300px;">
                                    <canvas id="subjectsChart"></canvas>
                                </div>
                            </div>

                            <!-- Subject Users Chart -->
                            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <h3 style="margin-bottom: 15px; color: #333; display: flex; align-items: center; gap: 8px;">
                                    👥 <span>Users by Subject Pattern</span>
                                </h3>
                                <div style="position: relative; height: 300px;">
                                    <canvas id="subjectUsersChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Trending Subjects Table -->
                        <div style="margin-bottom: 30px;">
                            <h3 style="margin-bottom: 15px; color: #333;">📝 Trending Subject Patterns Details</h3>
                            <div id="trendingSubjectsContainer">
                                <p style="color: #999; text-align: center; padding: 40px;">Loading data...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ticket Form Tab -->
                <div id="form-content" class="tab-content">
                    <div class="section">
                        <h2>🎫 Ticket Creation Form Settings</h2>
                        <p style="margin-bottom: 20px; color: #666;">
                            Control how the ticket creation page looks — the subject field type, visible fields and custom labels.
                            Each user group has its own independent form, so you can configure them separately.
                        </p>

                        <?php
                        $groupLabels = ['user' => '🫅 User', 'admin' => '🛠️ Admin', 'guest' => '👤 Guest'];
                        $groupDesc = [
                            'user' => 'regular logged-in users (staff/students)',
                            'admin' => 'admins, super admins & department managers',
                            'guest' => 'the public guest submission form'
                        ];
                        ?>
                        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-bottom:20px; padding:14px 16px; background:#f3f4f6; border:1px solid #e0e0e0; border-radius:8px;">
                            <strong style="color:#333; margin-right:4px;">Form for:</strong>
                            <?php foreach (['user', 'admin', 'guest'] as $g): ?>
                                <a href="?group=<?php echo $g; ?>#tab-form"
                                   style="display:inline-block; padding:8px 16px; border-radius:6px; text-decoration:none; font-weight:600; font-size:14px;
                                          <?php echo ($activeGroup === $g) ? 'background:#667eea; color:#fff; box-shadow:0 2px 6px rgba(102,126,234,.4);' : 'background:#fff; color:#444; border:1px solid #d0d0d0;'; ?>">
                                    <?php echo $groupLabels[$g]; ?>
                                </a>
                            <?php endforeach; ?>
                            <span style="color:#888; font-size:13px;">
                                — editing the <strong style="color:#333;"><?php echo $groupLabels[$activeGroup]; ?></strong> form
                                (<?php echo $groupDesc[$activeGroup]; ?>)
                            </span>
                        </div>

                        <div style="background: #f0f8ff; border: 1px solid #b3d9ff; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            <strong>💡 How to configure the form:</strong>
                            <ol style="margin: 10px 0 0 20px; color: #555;">
                                <li>Choose the <strong>subject field type</strong> below (free text or dropdown).</li>
                                <li>If <strong>"Dropdown list"</strong> is selected, <em>use the Subject Editor below</em> to set the subjects for each help topic — topics with no subjects will fall back to free text on the form.</li>
                                <li>Toggle which <strong>fields are visible</strong> (phone, ID, Vodafone, attachments, priority).</li>
                                <li>Create your own fields — labels with a chosen type (text, paragraph, dropdown, number, date, email) — in the <strong>Custom Fields</strong> section.</li>
                                <li>Click <strong>"💾 Save Settings"</strong>.</li>
                            </ol>
                        </div>

                        <form id="ticketFormSettingsForm">
                            <!-- Subject Field Type -->
                            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); margin-bottom: 20px;">
                                <h3 style="color: #333; margin-bottom: 10px;">📝 Subject Field</h3>
                                <p style="color: #666; font-size: 13px; margin-bottom: 15px;">
                                    Choose how users enter the ticket subject. When "dropdown" is selected, each help topic's predefined subject options (configured below) are shown; the user must first pick a help topic.
                                </p>
                                <label style="display: block; margin-bottom: 10px; cursor: pointer;">
                                    <input type="radio" name="subject_type" value="text" onchange="toggleSubjectTypeAlert()" <?php echo (($formSettings['subject_type'] ?? 'text') === 'text') ? 'checked' : ''; ?>>
                                    <strong>Free text input</strong> — user types any subject
                                </label>
                                <label style="display: block; cursor: pointer;">
                                    <input type="radio" name="subject_type" value="select" onchange="toggleSubjectTypeAlert()" <?php echo (($formSettings['subject_type'] ?? 'text') === 'select') ? 'checked' : ''; ?>>
                                    <strong>Dropdown list</strong> — user picks from the topic's predefined subjects
                                </label>

                                <div id="subjectTypeAlert" style="display: none; margin-top: 15px; background: #fff8e1; border: 1px solid #ffd54f; padding: 12px 15px; border-radius: 5px; color: #5d4e0a; font-size: 14px;">
                                    ⚠️ <strong>Subject is set to a dropdown.</strong> Pick a help topic in the <strong>Subject Editor</strong> below and define its subject options. A topic that has no options will show a free-text box instead.
                                </div>
                            </div>

                            <!-- Subject Options per Help Topic -->
                            <div id="subject-options-section" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); margin-bottom: 20px;">
                                <h3 style="color: #333; margin-bottom: 10px;">📋 Subject Options per Help Topic</h3>
                                <p style="color: #666; font-size: 13px; margin-bottom: 15px;">
                                    Define the predefined subjects for each help topic. These appear in the subject dropdown when "Dropdown list" is selected above.
                                </p>

                                <!-- Subject editor: add, edit, delete, save -->
                                <div style="background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 6px; padding: 15px; margin-bottom: 15px;">
                                    <strong style="color: #333;">📝 Subject Editor — add, edit &amp; delete options</strong>
                                    <div style="display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; align-items: center;">
                                        <select id="subjects-topic-select" onchange="loadTopicSubjects()" style="padding: 8px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; min-width: 180px;">
                                            <option value="">-- Select Help Topic --</option>
                                            <?php if (!empty($topics)): ?>
                                                <?php foreach ($topics as $topic): ?>
                                                    <option value="<?php echo htmlspecialchars($topic['id']); ?>"><?php echo htmlspecialchars($topic['name']); ?></option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <input type="text" id="subjects-raw-input" placeholder="Internet is down, Cannot login, Forgot password" style="flex: 1; min-width: 220px; padding: 8px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;">
                                        <button type="button" class="btn btn-primary" onclick="addSubjectOptions()" style="padding: 8px 16px;">➕ Add</button>
                                    </div>
                                    <small style="color: #666; display: block; margin-top: 8px;">
                                        New options (comma-separated) are added to the list below. Edit any option's text, press <strong>✕</strong> to remove it, then click <strong>💾 Save Changes</strong>.
                                    </small>

                                    <div id="subjects-list" style="margin-top: 12px;"></div>

                                    <div style="margin-top: 12px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                        <button type="button" class="btn btn-primary" onclick="saveSubjectEditor()" style="padding: 8px 16px;">💾 Save Changes</button>
                                        <span id="subjects-quick-status" style="font-weight: 600;"></span>
                                    </div>
                                </div>

                                <table class="topics-table">
                                    <thead>
                                        <tr>
                                            <th>Help Topic</th>
                                            <th>Subject Options</th>
                                            <th style="width: 130px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($topics)): ?>
                                            <?php foreach ($topics as $topic):
                                                $topicSubjects = json_decode($topic['subjects'] ?? '', true);
                                                $topicSubjects = is_array($topicSubjects) ? $topicSubjects : [];
                                            ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($topic['name']); ?></strong></td>
                                                <td>
                                                    <?php if (!empty($topicSubjects)): ?>
                                                        <span style="display: inline-block; background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; margin-bottom: 6px;"><?php echo count($topicSubjects); ?> subject(s) — click ✕ to delete one</span>
                                                        <br>
                                                        <?php foreach ($topicSubjects as $subject): ?>
                                                            <span style="display: inline-flex; align-items: center; gap: 6px; background: #e8f4f8; border: 1px solid #c5e1ec; padding: 3px 4px 3px 10px; margin: 2px; border-radius: 12px; font-size: 12px; color: #333;">
                                                                <?php echo htmlspecialchars($subject); ?>
                                                                <button type="button" title="Remove subject" onclick="removeSubjectChip(<?php echo $topic['id']; ?>, <?php echo htmlspecialchars(json_encode($subject), ENT_QUOTES); ?>)" style="background: none; border: none; color: #e74c3c; font-weight: 700; cursor: pointer; font-size: 15px; line-height: 1; padding: 0 3px; border-radius: 50%;">✕</button>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <span style="display: inline-block; background: #fff3e0; border: 1px solid #ffb74d; color: #e65100; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">⚠️ No subjects yet</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-primary" onclick="openSubjectModal(<?php echo $topic['id']; ?>, '<?php echo htmlspecialchars(addslashes($topic['name'])); ?>', <?php echo htmlspecialchars(json_encode($topicSubjects), ENT_QUOTES); ?>)">
                                                        <?php echo !empty($topicSubjects) ? '✏️ Edit / Delete Subjects' : '➕ Add Subjects'; ?>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3" style="text-align: center; color: #999;">No help topics found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Field Visibility -->
                            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); margin-bottom: 20px;">
                                <h3 style="color: #333; margin-bottom: 10px;">👁️ Visible Fields</h3>
                                <p style="color: #666; font-size: 13px; margin-bottom: 15px;">
                                    Toggle which optional fields appear on the ticket creation page. The subject, help topic and description are always shown.
                                </p>

                                <?php
                                $fieldToggles = [
                                    ['show_phone', 'Phone Number', 'Telephone number used for contact'],
                                    ['show_ext', 'Extension (Ext)', 'Internal phone extension next to the phone number'],
                                    ['show_student_id', 'Student ID / Staff ID', 'School or employee identifier'],
                                    ['show_vodafone', 'School Vodafone Number', 'Mobile/Vodafone contact number'],
                                    ['show_attachments', 'Attachments', 'Ability to upload files with the ticket'],
                                    ['show_priority', 'Priority', 'Priority selection (logged-in users)']
                                ];
                                ?>
                                <?php foreach ($fieldToggles as $toggle): ?>
                                    <label style="display: flex; align-items: center; gap: 12px; padding: 12px; margin-bottom: 8px; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 6px; cursor: pointer;">
                                        <input type="checkbox" name="<?php echo $toggle[0]; ?>" value="1" style="width: 18px; height: 18px; cursor: pointer;"
                                               <?php echo ($formSettings[$toggle[0]] ?? 1) ? 'checked' : ''; ?>>
                                        <span>
                                            <strong style="color: #333;"><?php echo htmlspecialchars($toggle[1]); ?></strong>
                                            <small style="display: block; color: #888; font-size: 12px;"><?php echo htmlspecialchars($toggle[2]); ?></small>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                            <!-- Custom Fields (Labels) -->
                            <div id="custom-fields-section" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.08); margin-bottom: 20px;">
                                <h3 style="color: #333; margin-bottom: 10px;">🏷️ Custom Fields (Labels)</h3>
                                <p style="color: #666; font-size: 13px; margin-bottom: 15px;">
                                    Create your own labels and choose how each one appears on the ticket form — single-line text, paragraph, dropdown, number, date or email.
                                    These fields belong to the selected form group only and the submitted values are stored on the ticket.
                                </p>

                                <div style="margin-bottom: 15px;">
                                    <button type="button" class="btn btn-primary" onclick="openFieldModal()">➕ Add Field</button>
                                </div>

                                <?php if (!empty($formFields)): ?>
                                <table class="topics-table">
                                    <thead>
                                        <tr>
                                            <th>Label</th>
                                            <th>Type</th>
                                            <th>Options</th>
                                            <th>Required</th>
                                            <th>Order</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($formFields as $field): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($field['label']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($field['field_type']); ?></td>
                                            <td style="max-width: 220px;">
                                                <?php
                                                    $fopts = json_decode($field['options'] ?? '', true);
                                                    if (is_array($fopts) && !empty($fopts)) {
                                                        echo htmlspecialchars(implode(', ', $fopts));
                                                    } else {
                                                        echo '<span style="color:#999;">—</span>';
                                                    }
                                                ?>
                                            </td>
                                            <td><?php echo $field['is_required'] ? 'Yes' : 'No'; ?></td>
                                            <td><?php echo (int)$field['sort_order']; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm <?php echo $field['is_active'] ? 'btn-primary' : ''; ?>" style="<?php echo $field['is_active'] ? '' : 'background:#999; color:#fff;'; ?>" onclick="toggleField(<?php echo (int)$field['id']; ?>)">
                                                    <?php echo $field['is_active'] ? '🟢 Active' : '⚪ Disabled'; ?>
                                                </button>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="openFieldModal(<?php echo (int)$field['id']; ?>)">✏️ Edit</button>
                                                <button type="button" class="btn btn-sm" style="background:#e74c3c; color:#fff;" onclick="deleteField(<?php echo (int)$field['id']; ?>)">🗑 Delete</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                    <div style="padding: 20px; background: #f8f9fa; border: 1px dashed #bbb; border-radius: 6px; color: #888; text-align: center;">
                                        No custom fields yet. Click <strong>➕ Add Field</strong> to create your first label.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div style="display: flex; gap: 12px; align-items: center;">
                                <button type="button" class="btn btn-primary" onclick="saveTicketFormSettings()">
                                    💾 Save Settings
                                </button>
                                <span id="form-settings-status" style="color: #2ed573; font-weight: 600;"></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Field Modal -->
    <div id="fieldModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:2000; align-items:center; justify-content:center;">
        <div style="background:#fff; padding:25px; border-radius:8px; width:90%; max-width:520px; box-shadow:0 4px 16px rgba(0,0,0,0.25); max-height:95vh; overflow-y:auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3 id="fieldModalTitle" style="color:#333; margin:0;">➕ Add Field</h3>
                <span onclick="closeFieldModal()" style="cursor:pointer; font-size:26px; color:#999; line-height:1;">&times;</span>
            </div>
            <form id="fieldForm" onsubmit="event.preventDefault(); saveField();">
                <input type="hidden" id="ff_id" name="id">
                <div class="form-group">
                    <label for="ff_label" style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Label <span style="color:#e74c3c;">*</span></label>
                    <input type="text" id="ff_label" name="label" placeholder="e.g. Department, Room Number, Project Name" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px; box-sizing:border-box;">
                </div>
                <div class="form-group">
                    <label for="ff_type" style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Field Type</label>
                    <select id="ff_type" name="field_type" onchange="toggleFieldOptions()" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;">
                        <option value="text">Text (single line)</option>
                        <option value="textarea">Textarea (paragraph)</option>
                        <option value="select">Dropdown (select)</option>
                        <option value="number">Number</option>
                        <option value="date">Date</option>
                        <option value="email">Email</option>
                    </select>
                </div>
                <div class="form-group" id="ff_options_wrap" style="display:none;">
                    <label for="ff_options" style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Options <span style="color:#e74c3c;">*</span></label>
                    <textarea id="ff_options" name="options" rows="4" placeholder="Option 1&#10;Option 2&#10;Option 3" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px; box-sizing:border-box; resize:vertical;"></textarea>
                    <small style="color:#888;">One option per line (or comma-separated).</small>
                </div>
                <div style="display:flex; gap:20px; margin:15px 0;">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" id="ff_required" name="is_required" value="1" style="width:17px; height:17px; cursor:pointer;"> Required
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" id="ff_active" name="is_active" value="1" checked style="width:17px; height:17px; cursor:pointer;"> Active on form
                    </label>
                </div>
                <div class="form-group">
                    <label for="ff_sort" style="display:block; margin-bottom:8px; font-weight:600; color:#333;">Display Order</label>
                    <input type="number" id="ff_sort" name="sort_order" value="0" min="0" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px; box-sizing:border-box;">
                    <small style="color:#888;">Lower numbers appear first.</small>
                </div>
                <div style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="button" class="btn" style="background:#999;" onclick="closeFieldModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">💾 Save Field</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit SLA Modal -->
    <div id="editSlaModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit SLA Policy</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form id="editSlaForm">
                <input type="hidden" id="sla_id" name="id">
                <div class="form-group">
                    <label>Priority</label>
                    <input type="text" id="sla_priority" readonly style="background: #f5f5f5;">
                </div>
                <div class="form-group">
                    <label>Response Time (Hours)</label>
                    <input type="number" id="sla_response_time" name="response_time_hours" min="1" required>
                    <small style="color: #666;">Time allowed to send first response to customer</small>
                </div>
                <div class="form-group">
                    <label>Resolution Time (Hours)</label>
                    <input type="number" id="sla_resolution_time" name="resolution_time_hours" min="1" required>
                    <small style="color: #666;">Time allowed to resolve/close the ticket</small>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn" onclick="closeModal()" style="background: #999;">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab switching
        function switchTab(tab) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            if (tab === 'topics') {
                document.querySelector('.tab:nth-child(1)').classList.add('active');
                document.getElementById('topics-content').classList.add('active');
            } else if (tab === 'sla') {
                document.querySelector('.tab:nth-child(2)').classList.add('active');
                document.getElementById('sla-content').classList.add('active');
                loadSLAPolicies();
            } else if (tab === 'keywords') {
                document.querySelector('.tab:nth-child(3)').classList.add('active');
                document.getElementById('keywords-content').classList.add('active');
            } else if (tab === 'trending') {
                document.querySelector('.tab:nth-child(4)').classList.add('active');
                document.getElementById('trending-content').classList.add('active');
                loadTrendingRules();
            } else if (tab === 'analytics') {
                document.querySelector('.tab:nth-child(5)').classList.add('active');
                document.getElementById('analytics-content').classList.add('active');
                loadAnalytics();
            } else if (tab === 'form') {
                document.querySelector('.tab:nth-child(6)').classList.add('active');
                document.getElementById('form-content').classList.add('active');
            }
            if (history.replaceState) {
                history.replaceState(null, '', '#tab-' + tab);
            }
        }

        // Restore the last active tab after a page reload
        (function restoreTabFromHash() {
            var h = location.hash;
            if (h === '#tab-sla') switchTab('sla');
            else if (h === '#tab-keywords') switchTab('keywords');
            else if (h === '#tab-trending') switchTab('trending');
            else if (h === '#tab-analytics') switchTab('analytics');
            else if (h === '#tab-form') switchTab('form');
        })();

        // Modal for editing keywords
        function openKeywordModal(topicId, topicName, keywords) {
            // Parse keywords (could be JSON string or empty)
            console.log('Raw keywords parameter:', keywords);
            console.log('Type:', typeof keywords);
            
            let keywordsList = [];
            try {
                if (keywords) {
                    // If it's already an object/array, use it directly
                    if (typeof keywords === 'object') {
                        keywordsList = Array.isArray(keywords) ? keywords : [];
                    } else if (typeof keywords === 'string' && keywords.trim()) {
                        // Try to parse as JSON
                        keywordsList = JSON.parse(keywords);
                        if (!Array.isArray(keywordsList)) keywordsList = [];
                    }
                }
            } catch(e) {
                console.error('Error parsing keywords:', e);
                console.log('Attempting legacy format parse...');
                // Legacy format: comma-separated text
                if (keywords && typeof keywords === 'string' && keywords.trim()) {
                    keywordsList = keywords.split(',').map(k => ({
                        keyword: k.trim(),
                        priority: 'medium'
                    }));
                }
            }
            
            console.log('Parsed keywordsList:', keywordsList);
            
            const modalHtml = `
                <div class="modal" id="keywordModal" style="display:block;">
                    <div class="modal-content" style="max-width: 700px;">
                        <div class="modal-header">
                            <h3>Edit Keyword Rules for: ${topicName}</h3>
                            <span class="close" onclick="closeKeywordModal()">&times;</span>
                        </div>
                        <div style="padding: 20px;">
                            <p style="color: #666; margin-bottom: 15px;">
                                Add keywords and assign priority levels. When these keywords are found in a ticket, the priority will be auto-assigned.
                            </p>
                            <div id="keywordsList"></div>
                            <button type="button" class="btn btn-sm" onclick="addKeywordRow()" style="background: #667eea; color: white; margin-top: 10px;">
                                ➕ Add Keyword
                            </button>
                            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd;">
                                <button type="button" class="btn" onclick="closeKeywordModal()" style="background: #999;">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="saveKeywords(${topicId})">💾 Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Render existing keywords
            renderKeywords(keywordsList);
            
            // Add at least one empty row if no keywords exist
            if (keywordsList.length === 0) {
                addKeywordRow();
            }
        }
        
        function renderKeywords(keywordsList) {
            const container = document.getElementById('keywordsList');
            container.innerHTML = '';
            keywordsList.forEach((item, index) => {
                addKeywordRow(item.keyword, item.priority);
            });
        }
        
        function addKeywordRow(keyword = '', priority = 'medium') {
            const container = document.getElementById('keywordsList');
            const rowId = 'keyword-row-' + Date.now() + Math.random();
            const rowHtml = `
                <div class="keyword-row" id="${rowId}" style="display: flex; gap: 10px; margin-bottom: 10px; align-items: center;">
                    <input type="text" class="keyword-input" value="${keyword}" placeholder="e.g., urgent, down, cannot access" 
                           style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;">
                    <select class="priority-select" style="padding: 8px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; width: 120px;">
                        <option value="urgent" ${priority === 'urgent' ? 'selected' : ''}>🔴 Urgent</option>
                        <option value="high" ${priority === 'high' ? 'selected' : ''}>🟠 High</option>
                        <option value="medium" ${priority === 'medium' ? 'selected' : ''}>🟡 Medium</option>
                        <option value="low" ${priority === 'low' ? 'selected' : ''}>🟢 Low</option>
                    </select>
                    <button type="button" onclick="removeKeywordRow('${rowId}')" 
                            style="background: #e74c3c; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; font-weight: 600;">
                        ❌
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', rowHtml);
        }
        
        function removeKeywordRow(rowId) {
            const row = document.getElementById(rowId);
            if (row) row.remove();
        }
        
        function saveKeywords(topicId) {
            const rows = document.querySelectorAll('.keyword-row');
            const keywords = [];
            
            rows.forEach(row => {
                const keyword = row.querySelector('.keyword-input').value.trim();
                const priority = row.querySelector('.priority-select').value;
                if (keyword) {
                    keywords.push({ keyword, priority });
                }
            });
            
            // Send as JSON
            const formData = new FormData();
            formData.append('topic_id', topicId);
            formData.append('keywords', JSON.stringify(keywords));
            
            fetch('<?php echo APP_URL; ?>admin/update-help-topic-keywords', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeKeywordModal();
                    alert('✅ Keywords updated successfully!');
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to update keywords'));
                }
            })
            .catch(error => {
                console.error('Error updating keywords:', error);
                alert('❌ Error updating keywords. Please try again.');
            });
        }
        
        function closeKeywordModal() {
            const modal = document.getElementById('keywordModal');
            if (modal) modal.remove();
        }

        // Modal for editing predefined subjects per help topic
        function openSubjectModal(topicId, topicName, subjects) {
            let subjectsList = [];
            try {
                if (subjects) {
                    if (typeof subjects === 'object') {
                        subjectsList = Array.isArray(subjects) ? subjects : [];
                    } else if (typeof subjects === 'string' && subjects.trim()) {
                        subjectsList = JSON.parse(subjects);
                        if (!Array.isArray(subjectsList)) subjectsList = [];
                    }
                }
            } catch(e) {
                console.error('Error parsing subjects:', e);
            }

            // Make sure every entry is a string (data may have come from PHP objects)
            subjectsList = subjectsList.map(s => (typeof s === 'object' && s !== null) ? (s.subject || '') : String(s || ''));

            const modalHtml = `
                <div class="modal" id="subjectModal" style="display:block;">
                    <div class="modal-content" style="max-width: 700px;">
                        <div class="modal-header">
                            <h3>Manage Subject Options for: ${topicName}</h3>
                            <span class="close" onclick="closeSubjectModal()">&times;</span>
                        </div>
                        <div style="padding: 20px;">
                            <p style="color: #666; margin-bottom: 15px;">
                                Add the predefined subjects that users can pick when creating a ticket under this help topic (only used when the subject field is a dropdown).
                                <br><strong>✏️ Edit</strong> any subject by changing its text &nbsp;•&nbsp; <strong>❌</strong> removes that row &nbsp;•&nbsp; click <strong>💾 Save</strong> when done.
                            </p>
                            <div id="subjectsList"></div>
                            <button type="button" class="btn btn-sm" onclick="addSubjectRow()" style="background: #667eea; color: white; margin-top: 10px;">
                                ➕ Add Subject
                            </button>
                            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd;">
                                <button type="button" class="btn" onclick="closeSubjectModal()" style="background: #999;">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="saveSubjects(${topicId})">💾 Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            renderSubjects(subjectsList);

            if (subjectsList.length === 0) {
                addSubjectRow();
            }
        }

        function renderSubjects(subjectsList) {
            const container = document.getElementById('subjectsList');
            container.innerHTML = '';
            subjectsList.forEach(subject => {
                addSubjectRow(subject);
            });
        }

        function addSubjectRow(subject = '') {
            const container = document.getElementById('subjectsList');
            const rowId = 'subject-row-' + Date.now() + Math.random();
            const rowHtml = `
                <div class="subject-row" id="${rowId}" style="display: flex; gap: 10px; margin-bottom: 10px; align-items: center;">
                    <input type="text" class="subject-input" value="${String(subject || '').replace(/"/g, '&quot;').replace(/</g, '&lt;')}" placeholder="e.g., Cannot access my account"
                           style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;">
                    <button type="button" onclick="removeSubjectRow('${rowId}')"
                            style="background: #e74c3c; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; font-weight: 600;">
                        ❌
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', rowHtml);
        }

        function removeSubjectRow(rowId) {
            const row = document.getElementById(rowId);
            if (row) row.remove();
        }

        function saveSubjects(topicId) {
            const rows = document.querySelectorAll('.subject-row');
            const subjects = [];

            rows.forEach(row => {
                const subject = row.querySelector('.subject-input').value.trim();
                if (subject) {
                    subjects.push(subject);
                }
            });

            const formData = new FormData();
            formData.append('topic_id', topicId);
            formData.append('subjects', JSON.stringify(subjects));
            formData.append('group', activeFormGroup);

            fetch('<?php echo APP_URL; ?>admin/update-help-topic-subjects', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeSubjectModal();
                    alert('✅ Subject options updated successfully!');
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to update subjects'));
                }
            })
            .catch(error => {
                console.error('Error updating subjects:', error);
                alert('❌ Error updating subjects. Please try again.');
            });
        }

        function closeSubjectModal() {
            const modal = document.getElementById('subjectModal');
            if (modal) modal.remove();
        }

        // Show/hide the "dropdown needs subjects" reminder based on the selected subject type
        function toggleSubjectTypeAlert() {
            var selectType = document.querySelector('input[name="subject_type"]:checked');
            var alertBox = document.getElementById('subjectTypeAlert');
            if (alertBox) {
                alertBox.style.display = (selectType && selectType.value === 'select') ? 'block' : 'none';
            }
        }

        // Which group's form is being edited on this page (set server-side)
        var activeFormGroup = <?php echo json_encode($activeGroup); ?>;

        // Save ticket form settings (subject type + field visibility toggles)
        function saveTicketFormSettings() {
            const form = document.getElementById('ticketFormSettingsForm');
            const formData = new FormData(form);
            formData.append('group', activeFormGroup);

            fetch('<?php echo APP_URL; ?>admin/update-ticket-form-settings', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const status = document.getElementById('form-settings-status');
                status.textContent = data.success ? '✅ ' + data.message : '❌ ' + (data.message || 'Failed to save');
                setTimeout(() => { status.textContent = ''; }, 4000);

                if (data.success) {
                    toggleSubjectTypeAlert();
                    var selectType = document.querySelector('input[name="subject_type"]:checked');
                    if (selectType && selectType.value === 'select') {
                        // Guide the admin straight to the subject configuration table
                        setTimeout(function() {
                            var section = document.getElementById('subject-options-section');
                            if (section) {
                                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                section.style.transition = 'box-shadow 0.5s';
                                section.style.boxShadow = '0 0 0 3px #ffd54f';
                                setTimeout(function() {
                                    section.style.boxShadow = '0 2px 4px rgba(0,0,0,0.08)';
                                }, 2500);
                            }
                        }, 200);
                    }
                }
            })
            .catch(error => {
                console.error('Error saving settings:', error);
                const status = document.getElementById('form-settings-status');
                status.textContent = '❌ Error saving settings. Please try again.';
                setTimeout(() => { status.textContent = ''; }, 4000);
            });
        }

        // ---- Subject editor (add / edit / delete / save, all in one box) ----
        // Server-provided map of help topic id => current subjects
        var topicsSubjectsMap = <?php
            $subjectsMap = [];
            foreach ($topics as $topic) {
                $sArr = json_decode($topic['subjects'] ?? '', true);
                $subjectsMap[$topic['id']] = is_array($sArr) ? array_values(array_map('strval', $sArr)) : [];
            }
            echo json_encode($subjectsMap);
        ?>;

        function createSubjectRow(subject) {
            const row = document.createElement('div');
            row.style.cssText = 'display:flex; gap:8px; align-items:center; margin-bottom:6px;';
            const input = document.createElement('input');
            input.type = 'text';
            input.className = 'subject-input';
            input.value = subject;
            input.style.cssText = 'flex:1; padding:7px 9px; border:1px solid #ddd; border-radius:5px; font-size:14px; box-sizing:border-box;';
            const del = document.createElement('button');
            del.type = 'button';
            del.title = 'Remove this subject';
            del.textContent = '✕';
            del.style.cssText = 'background:#e74c3c; color:#fff; border:none; border-radius:5px; width:32px; height:32px; cursor:pointer; font-size:15px; font-weight:700; flex:none;';
            del.onclick = function() { row.remove(); };
            row.appendChild(input);
            row.appendChild(del);
            return row;
        }

        function renderSubjectEditorList() {
            const select = document.getElementById('subjects-topic-select');
            const list = document.getElementById('subjects-list');
            if (!select || !list) return;
            const topicId = select.value;
            list.innerHTML = '';
            if (!topicId) {
                list.innerHTML = '<div style="color:#999; font-size:13px;">⬆️ Select a help topic above to manage its subjects.</div>';
                return;
            }
            const subjects = topicsSubjectsMap[topicId] || [];
            if (!subjects.length) {
                list.innerHTML = '<div style="color:#999; font-size:13px;">No subjects yet — type options above and click ➕ Add.</div>';
                return;
            }
            subjects.forEach(function(s) {
                list.appendChild(createSubjectRow(s));
            });
        }

        function loadTopicSubjects() {
            const status = document.getElementById('subjects-quick-status');
            if (status) status.textContent = '';
            renderSubjectEditorList();
        }

        function addSubjectOptions() {
            const select = document.getElementById('subjects-topic-select');
            const rawInput = document.getElementById('subjects-raw-input');
            const status = document.getElementById('subjects-quick-status');
            if (!select || !rawInput || !status) return;
            const topicId = select.value;
            const newOnes = rawInput.value.split(',').map(function(s){ return s.trim(); }).filter(Boolean);

            if (!topicId) {
                status.style.color = '#e74c3c';
                status.textContent = '❌ Select a help topic first.';
                setTimeout(function(){ status.textContent = ''; }, 4000);
                return;
            }
            if (!newOnes.length) {
                status.style.color = '#e74c3c';
                status.textContent = '❌ Enter at least one subject.';
                setTimeout(function(){ status.textContent = ''; }, 4000);
                return;
            }

            const existing = topicsSubjectsMap[topicId] || (topicsSubjectsMap[topicId] = []);
            const seen = {};
            existing.forEach(function(s){ seen[s] = true; });
            let added = 0;
            newOnes.forEach(function(s) {
                if (!seen[s]) { seen[s] = true; existing.push(s); added++; }
            });

            renderSubjectEditorList();
            rawInput.value = '';
            status.style.color = added ? '#2ed573' : '#e67e22';
            status.textContent = added
                ? '➕ Added ' + added + ' option(s) to the list below — click 💾 Save Changes to keep them.'
                : 'All of those already exist in the list.';
            setTimeout(function(){ status.textContent = ''; }, 6000);
        }

        function saveSubjectEditor() {
            const select = document.getElementById('subjects-topic-select');
            const status = document.getElementById('subjects-quick-status');
            if (!select || !status) return;
            const topicId = select.value;
            if (!topicId) {
                status.style.color = '#e74c3c';
                status.textContent = '❌ Select a help topic first.';
                setTimeout(function(){ status.textContent = ''; }, 4000);
                return;
            }

            const subjects = Array.prototype.map.call(
                document.querySelectorAll('.subject-input'),
                function(inp) { return inp.value.trim(); }
            ).filter(Boolean);

            const formData = new FormData();
            formData.append('topic_id', topicId);
            formData.append('subjects', JSON.stringify(subjects));
            formData.append('group', activeFormGroup);

            fetch('<?php echo APP_URL; ?>admin/update-help-topic-subjects', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                status.style.color = data.success ? '#2ed573' : '#e74c3c';
                status.textContent = data.success ? '✅ ' + data.message : '❌ ' + (data.message || 'Failed to save');
                if (data.success) {
                    setTimeout(function(){ location.reload(); }, 800);
                } else {
                    setTimeout(function(){ status.textContent = ''; }, 4000);
                }
            })
            .catch(function(err) {
                console.error('Error saving subjects:', err);
                status.style.color = '#e74c3c';
                status.textContent = '❌ Error saving subjects. Please try again.';
                setTimeout(function(){ status.textContent = ''; }, 4000);
            });
        }

        // Remove a single subject option (the ✕ on a chip in the table)
        function removeSubjectChip(topicId, subject) {
            if (!confirm('Remove subject "' + subject + '" from this topic?')) return;

            const formData = new FormData();
            formData.append('topic_id', topicId);
            formData.append('subject', subject);
            formData.append('group', activeFormGroup);

            fetch('<?php echo APP_URL; ?>admin/remove-help-topic-subject', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ ' + (data.message || 'Failed to remove subject'));
                }
            })
            .catch(error => {
                console.error('Error removing subject:', error);
                alert('❌ Error removing subject. Please try again.');
            });
        }

        // Show the correct alert state when the tab is first opened
        toggleSubjectTypeAlert();

        // Pre-load the Subject Editor with the first help topic so options are visible immediately
        (function initSubjectEditor() {
            var sel = document.getElementById('subjects-topic-select');
            if (sel && sel.options.length > 1) {
                sel.selectedIndex = 1;
            }
            loadTopicSubjects();
        })();

        // ---- Custom Fields (labels) builder ----
        var formFieldsJson = <?php echo json_encode($formFields); ?>;

        function openFieldModal(id) {
            var modal = document.getElementById('fieldModal');
            var form = document.getElementById('fieldForm');
            form.reset();
            document.getElementById('ff_id').value = '';
            document.getElementById('ff_required').checked = false;
            document.getElementById('ff_active').checked = true;
            document.getElementById('ff_sort').value = '0';
            document.getElementById('fieldModalTitle').textContent = '➕ Add Field';

            var field = null;
            if (id) {
                for (var i = 0; i < formFieldsJson.length; i++) {
                    if (String(formFieldsJson[i].id) === String(id)) { field = formFieldsJson[i]; break; }
                }
            }
            if (field) {
                document.getElementById('fieldModalTitle').textContent = '✏️ Edit Field';
                document.getElementById('ff_id').value = field.id;
                document.getElementById('ff_label').value = field.label;
                document.getElementById('ff_type').value = field.field_type;
                document.getElementById('ff_required').checked = !!field.is_required;
                document.getElementById('ff_active').checked = !!field.is_active;
                document.getElementById('ff_sort').value = field.sort_order;
                var opts = [];
                if (field.options) { try { opts = JSON.parse(field.options); } catch (e) {} }
                document.getElementById('ff_options').value = Array.isArray(opts) ? opts.join('\n') : '';
            }
            toggleFieldOptions();
            modal.style.display = 'flex';
        }

        function closeFieldModal() {
            document.getElementById('fieldModal').style.display = 'none';
        }

        function toggleFieldOptions() {
            var isSelect = document.getElementById('ff_type').value === 'select';
            document.getElementById('ff_options_wrap').style.display = isSelect ? 'block' : 'none';
        }

        function collectFieldForm() {
            var formData = new FormData(document.getElementById('fieldForm'));
            formData.set('is_required', document.getElementById('ff_required').checked ? '1' : '0');
            formData.set('is_active', document.getElementById('ff_active').checked ? '1' : '0');
            formData.set('sort_order', document.getElementById('ff_sort').value || '0');
            formData.append('group', activeFormGroup);
            return formData;
        }

        function saveField() {
            fetch('<?php echo APP_URL; ?>admin/save-ticket-form-field', {
                method: 'POST',
                body: collectFieldForm()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('❌ ' + (data.message || 'Failed to save field'));
                }
            })
            .catch(error => {
                console.error('Error saving field:', error);
                alert('❌ Error saving field. Please try again.');
            });
        }

        function deleteField(id) {
            if (!confirm('Delete this field? The form will stop asking for it. Already-submitted ticket values stay on the ticket.')) return;
            var formData = new FormData();
            formData.append('id', id);
            fetch('<?php echo APP_URL; ?>admin/delete-ticket-form-field', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('❌ ' + (data.message || 'Failed to delete field'));
                }
            })
            .catch(() => alert('❌ Error deleting field. Please try again.'));
        }

        function toggleField(id) {
            var field = null;
            for (var i = 0; i < formFieldsJson.length; i++) {
                if (String(formFieldsJson[i].id) === String(id)) { field = formFieldsJson[i]; break; }
            }
            if (!field) return;
            var opts = [];
            if (field.options) { try { opts = JSON.parse(field.options); } catch (e) {} }
            document.getElementById('ff_id').value = field.id;
            document.getElementById('ff_label').value = field.label;
            document.getElementById('ff_type').value = field.field_type;
            document.getElementById('ff_required').checked = !!field.is_required;
            document.getElementById('ff_active').checked = !field.is_active;
            document.getElementById('ff_sort').value = field.sort_order;
            document.getElementById('ff_options').value = Array.isArray(opts) ? opts.join('\n') : '';
            saveField();
        }

        // Load SLA policies
        function loadSLAPolicies() {
            fetch('<?php echo APP_URL; ?>admin/get-sla-policies')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderSLATable(data.policies);
                    } else {
                        document.getElementById('sla-table-body').innerHTML = 
                            '<tr><td colspan="5" style="text-align: center; color: #e74c3c;">' + (data.message || 'Failed to load SLA policies') + '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error loading SLA policies:', error);
                    document.getElementById('sla-table-body').innerHTML = 
                        '<tr><td colspan="5" style="text-align: center; color: #e74c3c;">Error loading SLA policies. Please refresh the page.</td></tr>';
                });
        }

        // Render SLA table
        function renderSLATable(policies) {
            const tbody = document.getElementById('sla-table-body');
            const mobileCards = document.getElementById('sla-mobile-cards');
            
            if (!policies || policies.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #999;">No SLA policies found. Please run install-sla.php to set up defaults.</td></tr>';
                mobileCards.innerHTML = '<div style="text-align: center; padding: 40px; color: #999;">No SLA policies found.</div>';
                return;
            }

            // Render desktop table
            tbody.innerHTML = policies.map(policy => {
                const priorityClass = 'sla-' + policy.priority.toLowerCase();
                return `
                    <tr>
                        <td><span class="sla-priority ${priorityClass}">${policy.priority}</span></td>
                        <td>${policy.response_time_hours} hours</td>
                        <td>${policy.resolution_time_hours} hours</td>
                        <td>${policy.description || '—'}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="editSLA(${policy.id}, '${policy.priority}', ${policy.response_time_hours}, ${policy.resolution_time_hours})">
                                Edit
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
            
            // Render mobile cards
            mobileCards.innerHTML = policies.map(policy => {
                const priorityClass = 'sla-' + policy.priority.toLowerCase();
                const priorityIcons = {
                    'Urgent': '🔴',
                    'High': '🟠',
                    'Medium': '🟡',
                    'Low': '🟢'
                };
                const icon = priorityIcons[policy.priority] || '⚪';
                
                return `
                    <div class="sla-card">
                        <div class="sla-card-header">
                            <div class="sla-icon">${icon}</div>
                            <div class="sla-card-info">
                                <div class="sla-priority-badge ${priorityClass}">${policy.priority} Priority</div>
                            </div>
                        </div>
                        
                        <div class="sla-card-body">
                            <div class="sla-meta-item">
                                <div class="sla-meta-label">⏱️ Response Time</div>
                                <div class="sla-meta-value">${policy.response_time_hours} hours</div>
                            </div>
                            
                            <div class="sla-meta-item">
                                <div class="sla-meta-label">✅ Resolution Time</div>
                                <div class="sla-meta-value">${policy.resolution_time_hours} hours</div>
                            </div>
                            
                            ${policy.description ? `
                            <div class="sla-meta-item">
                                <div class="sla-meta-label">Description</div>
                                <div class="sla-description">${policy.description}</div>
                            </div>
                            ` : ''}
                        </div>
                        
                        <div class="sla-card-actions">
                            <button class="btn btn-primary" onclick="editSLA(${policy.id}, '${policy.priority}', ${policy.response_time_hours}, ${policy.resolution_time_hours})" style="width: 100%; justify-content: center;">
                                <i class="fas fa-edit"></i> Edit SLA Policy
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Edit SLA
        function editSLA(id, priority, responseTime, resolutionTime) {
            document.getElementById('sla_id').value = id;
            document.getElementById('sla_priority').value = priority;
            document.getElementById('sla_response_time').value = responseTime;
            document.getElementById('sla_resolution_time').value = resolutionTime;
            document.getElementById('editSlaModal').style.display = 'block';
        }

        // Close modal
        function closeModal() {
            document.getElementById('editSlaModal').style.display = 'none';
        }

        // Handle form submission
        document.getElementById('editSlaForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('<?php echo APP_URL; ?>admin/update-sla', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeModal();
                    loadSLAPolicies();
                    alert('SLA policy updated successfully!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to update SLA policy'));
                }
            })
            .catch(error => {
                console.error('Error updating SLA:', error);
                alert('Error updating SLA policy. Please try again.');
            });
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editSlaModal');
            if (event.target === modal) {
                closeModal();
            }
        }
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

            // Load trending rules and analytics on page load
            loadTrendingRules();
        });

        // ==================== TRENDING RULES FUNCTIONS ====================

        // Map of help topic IDs to names (built server-side)
        const helpTopicsMap = {
            <?php if (!empty($topics)): ?>
                <?php foreach ($topics as $topic): ?>
                    <?php echo (int)$topic['id']; ?>: <?php echo json_encode($topic['name'] ?? ''); ?>,
                <?php endforeach; ?>
            <?php endif; ?>
        };

        // Show/hide the Help Topic dropdown based on the selected detection type
        function handleRuleTypeChange() {
            const type = document.getElementById('ruleType').value;
            const group = document.getElementById('helpTopicSelectGroup');
            const select = document.getElementById('helpTopicSelect');
            if (type === 'help_topic') {
                group.style.display = 'block';
                select.required = true;
            } else {
                group.style.display = 'none';
                select.value = '';
                select.required = false;
            }
        }

        function loadTrendingRules() {
            fetch('?action=get-trending-rules')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderTrendingRules(data.rules);
                    } else {
                        document.getElementById('trendingRulesTableBody').innerHTML = 
                            '<tr><td colspan="7" style="text-align: center; color: #e74c3c;">' + (data.message || 'Failed to load rules') + '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error loading trending rules:', error);
                    document.getElementById('trendingRulesTableBody').innerHTML = 
                        '<tr><td colspan="7" style="text-align: center; color: #e74c3c;">Error loading rules</td></tr>';
                });
        }

        function renderTrendingRules(rules) {
            const tbody = document.getElementById('trendingRulesTableBody');
            const mobileCards = document.getElementById('trendingRulesMobile');

            if (!rules || rules.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: #999;">No escalation rules found. Add your first rule!</td></tr>';
                mobileCards.innerHTML = '<div style="text-align: center; padding: 40px; color: #999;">No escalation rules found.</div>';
                return;
            }

            // Desktop table
            tbody.innerHTML = rules.map(rule => {
                const typeLabel = rule.rule_type === 'help_topic' ? '📋 Help Topic' : '📝 Subject Pattern';
                let topicName = '';
                if (rule.rule_type === 'help_topic') {
                    topicName = (rule.help_topic_id && helpTopicsMap[rule.help_topic_id])
                        ? helpTopicsMap[rule.help_topic_id]
                        : (rule.help_topic_id ? '#' + rule.help_topic_id : 'Any');
                }
                const priorityColors = {
                    'LOW': '#27ae60',
                    'MEDIUM': '#f39c12',
                    'HIGH': '#e67e22',
                    'URGENT': '#e74c3c'
                };
                const statusBadge = rule.is_active == 1 
                    ? '<span style="background: #27ae60; color: white; padding: 4px 8px; border-radius: 3px; font-size: 12px;">Active</span>'
                    : '<span style="background: #95a5a6; color: white; padding: 4px 8px; border-radius: 3px; font-size: 12px;">Inactive</span>';

                return `
                    <tr>
                        <td><strong>${escapeHtml(rule.rule_name)}</strong></td>
                        <td>${typeLabel}${topicName ? '<div style="color: #666; font-size: 12px; margin-top: 2px;">' + escapeHtml(topicName) + '</div>' : ''}</td>
                        <td>${rule.occurrence_count} users</td>
                        <td>${rule.time_window_hours}h</td>
                        <td><span style="color: ${priorityColors[rule.escalate_to_priority]}; font-weight: 600;">${rule.escalate_to_priority}</span></td>
                        <td>${statusBadge}</td>
                        <td>
                            <button class="btn btn-sm" onclick="editTrendingRule(${rule.id})" style="background: #3498db; color: white; padding: 5px 10px;">✏️ Edit</button>
                            <button class="btn btn-sm" onclick="deleteTrendingRule(${rule.id})" style="background: #e74c3c; color: white; padding: 5px 10px; margin-left: 5px;">🗑️ Delete</button>
                        </td>
                    </tr>
                `;
            }).join('');

            // Mobile cards
            mobileCards.innerHTML = rules.map(rule => {
                const typeLabel = rule.rule_type === 'help_topic' ? '📋 Help Topic' : '📝 Subject Pattern';
                let topicName = '';
                if (rule.rule_type === 'help_topic') {
                    topicName = (rule.help_topic_id && helpTopicsMap[rule.help_topic_id])
                        ? helpTopicsMap[rule.help_topic_id]
                        : (rule.help_topic_id ? '#' + rule.help_topic_id : 'Any');
                }
                const statusBadge = rule.is_active == 1 
                    ? '<span style="background: #27ae60; color: white; padding: 4px 8px; border-radius: 3px; font-size: 12px;">Active</span>'
                    : '<span style="background: #95a5a6; color: white; padding: 4px 8px; border-radius: 3px; font-size: 12px;">Inactive</span>';

                return `
                    <div class="topic-card">
                        <div class="card-header">
                            <strong>${escapeHtml(rule.rule_name)}</strong>
                            ${statusBadge}
                        </div>
                        <div class="card-body">
                            <p><strong>Type:</strong> ${typeLabel}${topicName ? ' — ' + escapeHtml(topicName) : ''}</p>
                            <p><strong>Threshold:</strong> ${rule.occurrence_count} users in ${rule.time_window_hours}h</p>
                            <p><strong>Escalate To:</strong> ${rule.escalate_to_priority}</p>
                        </div>
                        <div class="card-actions">
                            <button class="btn btn-sm" onclick="editTrendingRule(${rule.id})" style="background: #3498db; color: white;">✏️ Edit</button>
                            <button class="btn btn-sm" onclick="deleteTrendingRule(${rule.id})" style="background: #e74c3c; color: white;">🗑️ Delete</button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function openTrendingRuleModal(ruleId = null) {
            document.getElementById('trendingRuleModal').style.display = 'flex';
            document.getElementById('trendingRuleForm').reset();
            document.getElementById('trendingRuleId').value = '';
            document.getElementById('trendingRuleModalTitle').textContent = 'Add Escalation Rule';
            document.getElementById('helpTopicSelect').value = '';
            handleRuleTypeChange();

            if (ruleId) {
                // Load rule data for editing
                fetch(`?action=get-trending-rule&id=${ruleId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const rule = data.rule;
                            document.getElementById('trendingRuleId').value = rule.id;
                            document.getElementById('ruleName').value = rule.rule_name;
                            document.getElementById('ruleType').value = rule.rule_type;
                            document.getElementById('occurrenceCount').value = rule.occurrence_count;
                            document.getElementById('timeWindow').value = rule.time_window_hours;
                            document.getElementById('escalateToPriority').value = rule.escalate_to_priority;
                            document.getElementById('isActive').checked = rule.is_active == 1;
                            document.getElementById('helpTopicSelect').value = rule.help_topic_id || '';
                            document.getElementById('trendingRuleModalTitle').textContent = 'Edit Escalation Rule';
                            handleRuleTypeChange();
                        }
                    });
            }
        }

        function editTrendingRule(ruleId) {
            openTrendingRuleModal(ruleId);
        }

        function closeTrendingRuleModal() {
            document.getElementById('trendingRuleModal').style.display = 'none';
        }

        function saveTrendingRule(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            const ruleId = formData.get('id');
            const action = ruleId ? 'update-trending-rule' : 'create-trending-rule';

            fetch(`?action=${action}`, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Log the full response for debugging
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.text().then(text => {
                    console.log('Response text:', text);
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Failed to parse JSON:', e);
                        console.error('Raw response:', text);
                        throw new Error('Invalid JSON response: ' + text.substring(0, 200));
                    }
                });
            })
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Rule saved successfully!');
                    closeTrendingRuleModal();
                    loadTrendingRules();
                } else {
                    alert('Error: ' + (data.message || 'Failed to save rule'));
                }
            })
            .catch(error => {
                console.error('Error saving rule:', error);
                alert('Error saving rule. Please try again.\n\nCheck browser console for details.');
            });
        }

        function deleteTrendingRule(ruleId) {
            if (!confirm('Are you sure you want to delete this escalation rule?')) {
                return;
            }

            fetch(`?action=delete-trending-rule&id=${ruleId}`, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Rule deleted successfully!');
                    loadTrendingRules();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete rule'));
                }
            })
            .catch(error => {
                console.error('Error deleting rule:', error);
                alert('Error deleting rule. Please try again.');
            });
        }

        // ==================== ANALYTICS FUNCTIONS ====================

        let topicsChart = null;
        let usersChart = null;
        let subjectsChart = null;
        let subjectUsersChart = null;

        function loadAnalytics() {
            const startDate = document.getElementById('analyticsStartDate').value;
            const endDate = document.getElementById('analyticsEndDate').value;

            if (!startDate || !endDate) {
                console.error('Please select both start and end dates.');
                return;
            }
            if (endDate < startDate) {
                console.error('End date cannot be before the start date.');
                return;
            }

            // Load summary stats
            if (window.LoadingIndicator) LoadingIndicator.showOverlay('Loading analytics...');
            fetch(`?action=get-trending-analytics&start_date=${startDate}&end_date=${endDate}`)
                .then(response => response.json())
                .then(data => {
                    console.log('Analytics response:', data);
                    if (data.success) {
                        console.log('Trending topics:', data.trending_topics);
                        console.log('Trending subjects:', data.trending_subjects);
                        renderAnalyticsSummary(data.summary);
                        renderCharts(data.trending_topics);
                        renderSubjectCharts(data.trending_subjects);
                        renderTrendingTopics(data.trending_topics);
                        renderTrendingSubjects(data.trending_subjects);
                    } else {
                        console.error('Failed to load analytics:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error loading analytics:', error);
                })
                .finally(() => {
                    if (window.LoadingIndicator) LoadingIndicator.hideOverlay();
                });
        }

        function renderCharts(topics) {
            if (!topics || topics.length === 0) {
                // Destroy existing charts if no data
                if (topicsChart) {
                    topicsChart.destroy();
                    topicsChart = null;
                }
                if (usersChart) {
                    usersChart.destroy();
                    usersChart = null;
                }
                return;
            }

            // Prepare data
            const labels = topics.map(t => t.topic_name || 'Unknown');
            const occurrences = topics.map(t => t.occurrence_count);
            const users = topics.map(t => t.unique_users);

            // Color palette
            const colors = [
                'rgba(255, 99, 132, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(255, 206, 86, 0.8)',
                'rgba(75, 192, 192, 0.8)',
                'rgba(153, 102, 255, 0.8)',
                'rgba(255, 159, 64, 0.8)',
                'rgba(199, 199, 199, 0.8)',
            ];

            // Topics Bar Chart
            const topicsCtx = document.getElementById('topicsChart').getContext('2d');
            if (topicsChart) topicsChart.destroy();
            topicsChart = new Chart(topicsCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Occurrences',
                        data: occurrences,
                        backgroundColor: colors.slice(0, labels.length),
                        borderColor: colors.slice(0, labels.length).map(c => c.replace('0.8', '1')),
                        borderWidth: 2,
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: { size: 14 },
                            bodyFont: { size: 13 },
                            callbacks: {
                                label: function(context) {
                                    return `Reported ${context.parsed.y} times`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                font: { size: 11 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: 11 },
                                maxRotation: 45,
                                minRotation: 45
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Users Doughnut Chart
            const usersCtx = document.getElementById('usersChart').getContext('2d');
            if (usersChart) usersChart.destroy();
            usersChart = new Chart(usersCtx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Unique Users',
                        data: users,
                        backgroundColor: colors.slice(0, labels.length),
                        borderColor: '#fff',
                        borderWidth: 3,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: { size: 11 },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const value = data.datasets[0].data[i];
                                            return {
                                                text: `${label}: ${value} user${value !== 1 ? 's' : ''}`,
                                                fillStyle: data.datasets[0].backgroundColor[i],
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: { size: 14 },
                            bodyFont: { size: 13 },
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `${label}: ${value} users (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        function renderSubjectCharts(subjects) {
            const chartsSection = document.getElementById('subjectChartsSection');
            
            if (!subjects || subjects.length === 0) {
                // Hide charts section if no data
                chartsSection.style.display = 'none';
                if (subjectsChart) {
                    subjectsChart.destroy();
                    subjectsChart = null;
                }
                if (subjectUsersChart) {
                    subjectUsersChart.destroy();
                    subjectUsersChart = null;
                }
                return;
            }

            // Show charts section
            chartsSection.style.display = 'grid';

            // Prepare data
            const labels = subjects.map(s => {
                const text = s.subject_normalized || 'Unknown';
                // Truncate long subject patterns for chart labels
                return text.length > 30 ? text.substring(0, 30) + '...' : text;
            });
            const occurrences = subjects.map(s => s.occurrence_count);
            const users = subjects.map(s => s.unique_users);

            // Color palette (different from topics)
            const colors = [
                'rgba(231, 76, 60, 0.8)',
                'rgba(46, 204, 113, 0.8)',
                'rgba(155, 89, 182, 0.8)',
                'rgba(52, 152, 219, 0.8)',
                'rgba(241, 196, 15, 0.8)',
                'rgba(230, 126, 34, 0.8)',
                'rgba(149, 165, 166, 0.8)',
            ];

            // Subjects Bar Chart
            const subjectsCtx = document.getElementById('subjectsChart').getContext('2d');
            if (subjectsChart) subjectsChart.destroy();
            subjectsChart = new Chart(subjectsCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Occurrences',
                        data: occurrences,
                        backgroundColor: colors.slice(0, labels.length),
                        borderColor: colors.slice(0, labels.length).map(c => c.replace('0.8', '1')),
                        borderWidth: 2,
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: { size: 14 },
                            bodyFont: { size: 13 },
                            callbacks: {
                                title: function(context) {
                                    // Show full text in tooltip
                                    const index = context[0].dataIndex;
                                    return subjects[index].subject_normalized;
                                },
                                label: function(context) {
                                    return `Reported ${context.parsed.y} times`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                font: { size: 11 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: 11 },
                                maxRotation: 45,
                                minRotation: 45
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Subject Users Doughnut Chart
            const subjectUsersCtx = document.getElementById('subjectUsersChart').getContext('2d');
            if (subjectUsersChart) subjectUsersChart.destroy();
            subjectUsersChart = new Chart(subjectUsersCtx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Unique Users',
                        data: users,
                        backgroundColor: colors.slice(0, labels.length),
                        borderColor: '#fff',
                        borderWidth: 3,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: { size: 11 },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const value = data.datasets[0].data[i];
                                            return {
                                                text: `${label}: ${value} user${value !== 1 ? 's' : ''}`,
                                                fillStyle: data.datasets[0].backgroundColor[i],
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: { size: 14 },
                            bodyFont: { size: 13 },
                            callbacks: {
                                title: function(context) {
                                    // Show full text in tooltip
                                    const index = context[0].dataIndex;
                                    return subjects[index].subject_normalized;
                                },
                                label: function(context) {
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `${value} users (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        function renderAnalyticsSummary(summary) {
            const container = document.getElementById('analyticsSummary');
            container.innerHTML = `
                <div class="stats-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 14px; opacity: 0.9; margin-bottom: 8px;">Total Occurrences</div>
                    <div style="font-size: 32px; font-weight: 700;">${summary.total_occurrences || 0}</div>
                </div>
                <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 14px; opacity: 0.9; margin-bottom: 8px;">Unique Users</div>
                    <div style="font-size: 32px; font-weight: 700;">${summary.unique_users || 0}</div>
                </div>
                <div class="stats-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 14px; opacity: 0.9; margin-bottom: 8px;">Trending Topics</div>
                    <div style="font-size: 32px; font-weight: 700;">${summary.trending_topics_count || 0}</div>
                </div>
                <div class="stats-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 14px; opacity: 0.9; margin-bottom: 8px;">Trending Subjects</div>
                    <div style="font-size: 32px; font-weight: 700;">${summary.trending_subjects_count || 0}</div>
                </div>
            `;
        }

        function renderTrendingTopics(topics) {
            const container = document.getElementById('trendingTopicsContainer');
            
            console.log('renderTrendingTopics called with:', topics);
            
            if (!topics || topics.length === 0) {
                console.log('No topics to display');
                container.innerHTML = '<p style="color: #999; text-align: center; padding: 40px;">No trending topics in this time range.</p>';
                return;
            }

            console.log('Rendering', topics.length, 'topics');
            
            try {
                container.innerHTML = `
                    <table class="topics-table">
                        <thead>
                            <tr>
                                <th>Help Topic</th>
                                <th>Unique Users</th>
                                <th>Total Occurrences</th>
                                <th>Last Reported</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${topics.map(topic => `
                                <tr>
                                    <td><strong>${escapeHtml(topic.topic_name || 'Unknown Topic')}</strong></td>
                                    <td><span style="background: #3498db; color: white; padding: 4px 10px; border-radius: 12px; font-weight: 600;">${topic.unique_users}</span></td>
                                    <td>${topic.occurrence_count}</td>
                                    <td>${formatDateTime(topic.last_occurrence)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `;
                console.log('Topics rendered successfully');
            } catch (error) {
                console.error('Error rendering topics:', error);
                container.innerHTML = '<p style="color: #e74c3c; text-align: center; padding: 40px;">Error rendering topics</p>';
            }
        }

        function renderTrendingSubjects(subjects) {
            const container = document.getElementById('trendingSubjectsContainer');
            
            if (!subjects || subjects.length === 0) {
                container.innerHTML = '<p style="color: #999; text-align: center; padding: 40px;">No trending subject patterns in this time range.</p>';
                return;
            }

            container.innerHTML = `
                <table class="topics-table">
                    <thead>
                        <tr>
                            <th>Subject Pattern</th>
                            <th>Unique Users</th>
                            <th>Total Occurrences</th>
                            <th>Last Reported</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${subjects.map(subject => `
                            <tr>
                                <td><strong>${escapeHtml(subject.subject_normalized)}</strong></td>
                                <td><span style="background: #e74c3c; color: white; padding: 4px 10px; border-radius: 12px; font-weight: 600;">${subject.unique_users}</span></td>
                                <td>${subject.occurrence_count}</td>
                                <td>${formatDateTime(subject.last_occurrence)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        function downloadAnalyticsReport() {
            const startDate = document.getElementById('analyticsStartDate').value;
            const endDate = document.getElementById('analyticsEndDate').value;
            if (!startDate || !endDate) return;
            window.location.href = `?action=download-trending-report&start_date=${startDate}&end_date=${endDate}`;
        }

        function formatDateTime(datetime) {
            if (!datetime) return 'N/A';
            const date = new Date(datetime);
            return date.toLocaleString();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>

    <!-- Trending Rule Modal -->
    <div id="trendingRuleModal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 600px;">
            <span class="close" onclick="closeTrendingRuleModal()">&times;</span>
            <h2 id="trendingRuleModalTitle">Add Escalation Rule</h2>
            
            <form id="trendingRuleForm" onsubmit="saveTrendingRule(event)">
                <input type="hidden" id="trendingRuleId" name="id" value="">
                
                <div class="form-group">
                    <label for="ruleName">Rule Name *</label>
                    <input type="text" id="ruleName" name="rule_name" required 
                           placeholder="e.g., High Impact Topics - 24h">
                </div>

                <div class="form-group">
                    <label for="ruleType">Detection Type *</label>
                    <select id="ruleType" name="rule_type" required onchange="handleRuleTypeChange()">
                        <option value="help_topic">Help Topic (Same topic chosen by multiple users)</option>
                        <option value="subject_pattern">Subject Pattern (Similar subject lines)</option>
                    </select>
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Help Topic = exact topic match | Subject Pattern = normalized text similarity
                    </small>
                </div>

                <div class="form-group" id="helpTopicSelectGroup" style="display: none;">
                    <label for="helpTopicSelect">Help Topic *</label>
                    <select id="helpTopicSelect" name="specific_topic_id">
                        <option value="">— Select a Help Topic —</option>
                        <?php if (!empty($topics)): ?>
                            <?php foreach ($topics as $topic): ?>
                                <option value="<?php echo (int)$topic['id']; ?>"><?php echo htmlspecialchars($topic['name'] ?? ''); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small style="color: #666; display: block; margin-top: 5px;">
                        This rule only tracks occurrences of the selected help topic.
                    </small>
                </div>

                <div class="form-group">
                    <label for="occurrenceCount">Occurrence Threshold *</label>
                    <input type="number" id="occurrenceCount" name="occurrence_count" required min="2" max="100" value="5">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Minimum number of unique users reporting the same issue
                    </small>
                </div>

                <div class="form-group">
                    <label for="timeWindow">Time Window (hours) *</label>
                    <input type="number" id="timeWindow" name="time_window_hours" required min="1" max="720" value="24">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Check occurrences within this time period (1-720 hours)
                    </small>
                </div>

                <div class="form-group">
                    <label for="escalateToPriority">Escalate To Priority *</label>
                    <select id="escalateToPriority" name="escalate_to_priority" required>
                        <option value="LOW">🟢 LOW</option>
                        <option value="MEDIUM">🟡 MEDIUM</option>
                        <option value="HIGH">🟠 HIGH</option>
                        <option value="URGENT">🔴 URGENT</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" id="isActive" name="is_active" checked style="margin-right: 8px;">
                        <span>Rule is Active</span>
                    </label>
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Uncheck to disable this rule without deleting it
                    </small>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 25px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Save Rule</button>
                    <button type="button" class="btn" onclick="closeTrendingRuleModal()" style="flex: 1; background: #95a5a6;">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
