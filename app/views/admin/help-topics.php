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
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); }
        .modal-content { background: white; margin: 5% auto; padding: 30px; border-radius: 8px; width: 90%; max-width: 500px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h3 { margin: 0; color: #333; }
        .close { font-size: 28px; font-weight: bold; color: #aaa; cursor: pointer; }
        .close:hover { color: #000; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-group input:focus { outline: none; border-color: #667eea; }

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
                                                <button class="btn btn-sm btn-primary" onclick="window.location.href='<?php echo APP_URL; ?>admin/edit-help-topic?id=<?php echo $topic['id']; ?>'">Edit</button>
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
                            <label style="font-weight: 600; color: #333;">Time Range:</label>
                            <select id="analyticsTimeRange" onchange="loadAnalytics()" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px;">
                                <option value="6">Last 6 hours</option>
                                <option value="12">Last 12 hours</option>
                                <option value="24" selected>Last 24 hours</option>
                                <option value="48">Last 48 hours</option>
                                <option value="72">Last 3 days</option>
                                <option value="168">Last 7 days</option>
                            </select>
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
            </div>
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
            }
        }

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
                        <td>${typeLabel}</td>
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
                            <p><strong>Type:</strong> ${typeLabel}</p>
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
                            document.getElementById('trendingRuleModalTitle').textContent = 'Edit Escalation Rule';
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
            const hours = document.getElementById('analyticsTimeRange').value;

            // Load summary stats
            fetch(`?action=get-trending-analytics&hours=${hours}`)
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
            const hours = document.getElementById('analyticsTimeRange').value;
            window.location.href = `?action=download-trending-report&hours=${hours}`;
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
                    <select id="ruleType" name="rule_type" required>
                        <option value="help_topic">Help Topic (Same topic chosen by multiple users)</option>
                        <option value="subject_pattern">Subject Pattern (Similar subject lines)</option>
                    </select>
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Help Topic = exact topic match | Subject Pattern = normalized text similarity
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
