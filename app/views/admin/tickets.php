<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tickets - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/mobile-responsive.css">
    <script src="<?php echo APP_URL; ?>js/tinymce-loader.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #006100 0%, #2d7d2d 100%);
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

        .badge-open {
            background-color: #cfe2ff;
            color: #084298;
        }

        .badge-in_progress {
            background-color: #fff3cd;
            color: #664d03;
        }

        .badge-resolved {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .badge-closed {
            background-color: #e2e3e5;
            color: #41464b;
        }

        .badge-reopened {
            background-color: #cfe2ff;
            color: #084298;
        }

        .badge-low {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .badge-medium {
            background-color: #fff3cd;
            color: #664d03;
        }

        .badge-high {
            background-color: #f8d7da;
            color: #842029;
        }

        .badge-urgent {
            background-color: #842029;
            color: white;
        }

        .btn-small {
            display: inline-block;
            padding: 6px 12px;
            background: #006100;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-small:hover {
            background: #2d7d2d;
        }

        /* Export dropdown styles */
        #exportDropdown button:hover {
            background: #f5f5f5 !important;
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
            color: #006100;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 3px;
            transition: all 0.3s;
        }

        .pagination a.active {
            background: #006100;
            color: white;
            border-color: #006100;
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

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Loading Spinner Animation */
        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            vertical-align: middle;
            margin-right: 5px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Desktop: Show tables, hide mobile cards */
        .tickets-table {
            display: table;
            width: 100%;
        }
        
        .tickets-mobile {
            display: none;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        /* Medium Devices (768px to 1199px) - Tablets */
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

        /* Small Devices (480px to 767px) - Mobile Landscape & Large Phones */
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
                gap: 0;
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

            .main-content {
                flex-direction: column;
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

            .alert {
                padding: 12px;
                margin-bottom: 15px;
                font-size: 13px;
            }

            .pagination {
                margin-top: 20px;
            }

            .pagination a {
                padding: 6px 10px;
                margin: 0 3px;
                font-size: 12px;
            }
            
            /* Mobile: Hide tables, show cards */
            .tickets-table {
                display: none !important;
            }
            
            .tickets-mobile {
                display: block !important;
            }
        }

        /* Extra Small Devices (Below 480px) - Small Phones */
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
                gap: 0;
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
                gap: 0;
                list-style: none;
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
                display: block;
            }

            .main-content {
                flex-direction: column;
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

            .section h2 {
                margin-bottom: 12px;
                font-size: 16px;
            }

            table {
                font-size: 11px;
                display: block;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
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

            .alert {
                padding: 10px;
                margin-bottom: 12px;
                font-size: 12px;
            }

            .pagination {
                margin-top: 15px;
            }

            .pagination a {
                padding: 5px 8px;
                margin: 0 2px;
                font-size: 11px;
            }
            
            /* Mobile: Hide tables, show cards */
            .tickets-table {
                display: none !important;
            }
            
            .tickets-mobile {
                display: block !important;
            }
        }

        /* Accessibility: Reduce motion for users who prefer it */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        /* Print styles */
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

        /* ============================================
           FILTER TAB STYLES
           ============================================ */
        .filter-tab {
            transition: all 0.3s ease;
        }

        .filter-tab:hover {
            color: #006100 !important;
            background: #f0f3ff;
        }

        .filter-tab.active {
            color: #006100 !important;
            border-bottom: 3px solid #006100 !important;
        }

        .count-badge {
            font-size: 13px;
            opacity: 0.8;
        }

        /* ============================================
           MODAL STYLES
           ============================================ */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            padding: 20px;
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 650px;
            padding: 30px;
            position: relative;
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* ============================================
           SORTABLE TABLE HEADERS
           ============================================ */
        th[onclick] {
            transition: background 0.2s, color 0.2s;
            position: relative;
            padding-right: 25px !important;
        }

        th[onclick]:hover {
            background: #f0f0f0;
            color: #006100;
        }

        th[onclick]:active {
            background: #e8e8e8;
        }

        th[onclick] span {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            transition: opacity 0.2s;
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
                <li><a href="<?php echo APP_URL; ?>admin/tickets" class="active">All Tickets</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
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
                <h1>All Tickets</h1>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <?php if (Auth::isDepartmentManager() || Auth::isAdmin() || Auth::isSuperAdmin()): ?>
                    <button onclick="openCreateTicketModal()" class="btn-primary" style="background: #006100; color: white; padding: 10px 20px; border-radius: 5px; border: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <span style="font-size: 18px;">+</span> Create Ticket
                    </button>
                    <?php endif; ?>
                    <a href="<?php echo APP_URL; ?>logout" class="logout" style="color: #006100; text-decoration: none; font-weight: 600;">Logout</a>
                </div>
            </div>

            <div class="content">
                <?php if ($success = getSessionMessage('success')): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Search Box -->
                <div style="margin-bottom: 20px;">
                    <div style="position: relative; max-width: 500px;">
                        <input type="text" id="ticketSearchInput" placeholder="🔍 Search by ticket number, name, or email..." onkeyup="searchTickets()" style="width: 100%; padding: 12px 45px 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: all 0.3s; outline: none;">
                        <button onclick="clearSearch()" id="clearSearchBtn" style="display: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #999; cursor: pointer; font-size: 18px; padding: 5px;">✕</button>
                    </div>
                    <div id="searchResultsCount" style="margin-top: 8px; font-size: 13px; color: #666; display: none;"></div>
                </div>

                <!-- Filter Tabs -->
                <div style="margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #e0e0e0;">
                        <div class="filter-tabs" style="display: flex; gap: 10px; padding-bottom: 0; position: relative;">
                            <button class="filter-tab active" data-filter="all" onclick="filterTickets('all')" style="background: none; border: none; padding: 12px 24px; font-size: 15px; font-weight: 600; cursor: pointer; border-bottom: 3px solid #006100; color: #006100;">
                                All Tickets <span id="count-all" class="count-badge">(<?php echo count($tickets); ?>)</span>
                            </button>
                            <button class="filter-tab" data-filter="open" onclick="filterTickets('open')" style="background: none; border: none; padding: 12px 24px; font-size: 15px; font-weight: 600; cursor: pointer; border-bottom: 3px solid transparent; color: #666;">
                                Open <span id="count-open" class="count-badge">(0)</span>
                            </button>
                            <div style="position: relative;">
                                <button class="filter-tab" data-filter="closed" onclick="toggleClosedDropdown(event)" style="background: none; border: none; padding: 12px 24px; font-size: 15px; font-weight: 600; cursor: pointer; border-bottom: 3px solid transparent; color: #666; position: relative;">
                                    Closed <span id="count-closed" class="count-badge">(0)</span>
                                    <span style="margin-left: 5px; font-size: 12px;">▼</span>
                                </button>
                                <!-- Dropdown menu appears directly under the Closed tab -->
                                <div id="closedDropdownMenu" style="display: none; position: absolute; top: 100%; left: 0; background: white; border: 1px solid #ddd; border-radius: 5px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 180px; z-index: 1000; margin-top: 5px;">
                                    <div onclick="filterClosedByTime('all')" style="padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #333; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                        All Time
                                    </div>
                                    <div onclick="filterClosedByTime('today')" style="padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #333; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                        Today
                                    </div>
                                    <div onclick="filterClosedByTime('yesterday')" style="padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #333; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                        Yesterday
                                    </div>
                                    <div onclick="filterClosedByTime('this_week')" style="padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #333; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                        This Week
                                    </div>
                                    <div onclick="filterClosedByTime('this_month')" style="padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #333; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                        This Month
                                    </div>
                                    <div onclick="filterClosedByTime('this_quarter')" style="padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #333; transition: background 0.2s;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                        This Quarter
                                    </div>
                                    <div onclick="filterClosedByTime('this_year')" style="padding: 12px 16px; cursor: pointer; font-size: 14px; color: #333; transition: background 0.2s; border-radius: 0 0 5px 5px;" onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                                        This Year
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <!-- Export Button - Only for Admins and Department Managers -->
                            <?php if (Auth::isSuperAdmin() || Auth::isAdmin() || Auth::isDepartmentManager()): ?>
                            <div style="position: relative; display: inline-block;">
                                <button onclick="toggleExportMenu()" id="exportBtn" style="background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: background 0.3s;">
                                    <span style="font-size: 16px;">📊</span> Export Tickets <span style="font-size: 12px;">▼</span>
                                </button>
                                <div id="exportDropdown" style="display: none; position: absolute; top: 100%; left: 0; margin-top: 5px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 5px; z-index: 1000; min-width: 180px;">
                                    <button onclick="exportToExcel()" style="width: 100%; text-align: left; padding: 12px 16px; border: none; background: white; cursor: pointer; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #eee; transition: background 0.2s;">
                                        <span style="font-size: 18px;">📗</span>
                                        <span style="font-weight: 500;">Export to Excel</span>
                                    </button>
                                    <button onclick="exportToPDF()" style="width: 100%; text-align: left; padding: 12px 16px; border: none; background: white; cursor: pointer; display: flex; align-items: center; gap: 10px; border-radius: 0 0 5px 5px; transition: background 0.2s;">
                                        <span style="font-size: 18px;">📕</span>
                                        <span style="font-weight: 500;">Export to PDF</span>
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="section">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0;">
                        <?php if (Auth::isSuperAdmin() || Auth::isDepartmentManager()): ?>
                        <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)">
                        <span style="font-weight: 600; color: #333;">Select All</span>
                        <button id="deleteSelectedBtn" onclick="deleteSelected()" style="background: #c0392b; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; font-weight: 600; display: none;">
                            🗑️ Delete Selected
                        </button>
                        <button id="mergeSelectedBtn" onclick="openMergeModal()" style="background: #3498db; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; font-weight: 600; display: none;">
                            🔗 Merge Tickets
                        </button>
                        <?php endif; ?>
                    </div>
                    <table class="tickets-table">
                        <thead>
                            <tr>
                                <?php if (Auth::isSuperAdmin() || Auth::isDepartmentManager()): ?>
                                <th style="width: 40px;"></th>
                                <?php endif; ?>
                                <th onclick="sortTable('ticket_number')" style="cursor: pointer; user-select: none;">
                                    Ticket # <span id="sort-ticket_number" style="opacity: 0.3;">↕</span>
                                </th>
                                <th onclick="sortTable('title')" style="cursor: pointer; user-select: none;">
                                    Title <span id="sort-title" style="opacity: 0.3;">↕</span>
                                </th>
                                <th onclick="sortTable('user')" style="cursor: pointer; user-select: none;">
                                    User <span id="sort-user" style="opacity: 0.3;">↕</span>
                                </th>
                                <th>Status</th>
                                <th onclick="sortTable('priority')" style="cursor: pointer; user-select: none;">
                                    Priority <span id="sort-priority" style="opacity: 0.3;">↕</span>
                                </th>
                                <th onclick="sortTable('help_topic')" style="cursor: pointer; user-select: none;">
                                    Help Topic <span id="sort-help_topic" style="opacity: 0.3;">↕</span>
                                </th>
                                <th onclick="sortTable('department')" style="cursor: pointer; user-select: none;">
                                    Department <span id="sort-department" style="opacity: 0.3;">↕</span>
                                </th>
                                <th onclick="sortTable('assigned_to')" style="cursor: pointer; user-select: none;">
                                    Assigned To <span id="sort-assigned_to" style="opacity: 0.3;">↕</span>
                                </th>
                                <th onclick="sortTable('created')" style="cursor: pointer; user-select: none;">
                                    Created <span id="sort-created" style="opacity: 0.3;">↕</span>
                                </th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tickets)): ?>
                                <tr class="no-tickets-message">
                                    <td colspan="<?php echo (Auth::isSuperAdmin() || Auth::isDepartmentManager()) ? '11' : '10'; ?>" style="text-align: center; padding: 40px; color: #666;">
                                        <div style="font-size: 48px; margin-bottom: 15px;">📭</div>
                                        <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No Tickets Found</div>
                                        <div style="font-size: 14px; color: #999;">There are currently no tickets to display.</div>
                                    </td>
                                </tr>
                            <?php else: ?>
                            <?php foreach ($tickets as $ticket): 
                                $replies = $allReplies[$ticket['id']] ?? [];
                                $ticketData = $ticket;
                                $ticketData['replies'] = $replies;
                                
                                // Check if ticket is merged
                                $isMerged = !empty($ticket['merged_into']);
                                $isParent = !empty($ticket['linked_tickets']);
                                
                                // Determine filter status (open includes: open, reopened, in_progress, etc.)
                                $filterStatus = ($ticket['status'] === 'closed' || $ticket['status'] === 'resolved') ? 'closed' : 'open';
                                
                                // Get the closed_at timestamp for closed tickets
                                $closedDate = ($filterStatus === 'closed' && !empty($ticket['closed_at'])) ? $ticket['closed_at'] : '';
                                
                                // Prepare searchable data
                                $userName = trim($ticket['firstname'] . ' ' . $ticket['lastname']);
                                $userEmail = $ticket['email'] ?? '';
                                $ticketNumber = $ticket['ticket_number'] ?? '';
                                $createdDate = $ticket['created_at'] ?? '';
                            ?>
                                <tr class="ticket-row" 
                                    data-ticket-id="<?php echo $ticket['id']; ?>"
                                    data-merged="<?php echo $isMerged ? 'true' : 'false'; ?>" 
                                    data-is-parent="<?php echo $isParent ? 'true' : 'false'; ?>" 
                                    data-filter-status="<?php echo $filterStatus; ?>" 
                                    data-closed-date="<?php echo htmlspecialchars($closedDate); ?>"
                                    data-created-date="<?php echo htmlspecialchars($createdDate); ?>"
                                    data-ticket-number="<?php echo htmlspecialchars($ticketNumber); ?>"
                                    data-user-name="<?php echo htmlspecialchars(strtolower($userName)); ?>"
                                    data-user-email="<?php echo htmlspecialchars(strtolower($userEmail)); ?>"
                                    data-priority="<?php echo htmlspecialchars($ticket['priority']); ?>"
                                    data-help-topic="<?php echo htmlspecialchars(strtolower($ticket['category'])); ?>"
                                    data-department="<?php echo htmlspecialchars(strtolower($ticket['dept_name'] ?? 'unassigned')); ?>"
                                    data-assigned-to="<?php echo htmlspecialchars(strtolower($ticket['assignee_name'] ?? 'unassigned')); ?>"
                                    data-replies="<?php echo htmlspecialchars(json_encode($replies), ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php if (Auth::isSuperAdmin() || Auth::isDepartmentManager()): ?>
                                    <td style="width: 40px;">
                                        <input type="checkbox" class="ticket-checkbox" value="<?php echo $ticket['id']; ?>" onchange="updateDeleteButton()">
                                    </td>
                                    <?php endif; ?>
                                    <td>
                                        <?php if ($isParent): ?>
                                            <span style="color: #9b59b6; font-weight: bold;" title="This ticket has <?php echo count($ticket['linked_tickets']); ?> merged ticket(s)">🔗</span>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($ticket['ticket_number']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($ticket['title']); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['firstname'] . ' ' . $ticket['lastname']); ?></td>
                                    <td><span class="badge badge-<?php echo htmlspecialchars($ticket['status']); ?>"><?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?></span></td>
                                    <td><span class="badge badge-<?php echo htmlspecialchars($ticket['priority']); ?>"><?php echo ucfirst($ticket['priority']); ?></span></td>
                                    <td><?php echo htmlspecialchars($ticket['category']); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['dept_name'] ?? 'Unassigned'); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['assignee_name'] ?? 'Unassigned'); ?></td>
                                    <td>
                                        <?php if ($filterStatus === 'closed' && !empty($ticket['closed_at'])): ?>
                                            <div style="font-weight: 600; color: #e74c3c;">Closed:</div>
                                            <div style="font-weight: 600;"><?php echo date('M d, Y', strtotime($ticket['closed_at'])); ?></div>
                                            <div style="font-size: 12px; color: #666;"><?php echo date('h:i A', strtotime($ticket['closed_at'])); ?></div>
                                        <?php elseif ($ticket['status'] === 'in_progress' && !empty($ticket['first_response_at'])): ?>
                                            <div style="font-weight: 600; color: #856404;">In Progress:</div>
                                            <div style="font-weight: 600;"><?php echo date('M d, Y', strtotime($ticket['first_response_at'])); ?></div>
                                            <div style="font-size: 12px; color: #666;"><?php echo date('h:i A', strtotime($ticket['first_response_at'])); ?></div>
                                            <div style="font-size: 11px; color: #999; margin-top: 3px;">
                                                <?php 
                                                $responseTime = strtotime($ticket['first_response_at']) - strtotime($ticket['created_at']);
                                                $hours = floor($responseTime / 3600);
                                                $minutes = floor(($responseTime % 3600) / 60);
                                                echo "Response: {$hours}h {$minutes}m";
                                                ?>
                                            </div>
                                        <?php else: ?>
                                            <div style="font-weight: 600;"><?php echo date('M d, Y', strtotime($ticket['created_at'])); ?></div>
                                            <div style="font-size: 12px; color: #666;"><?php echo date('h:i A', strtotime($ticket['created_at'])); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><button onclick="openTicketModalById(<?php echo $ticket['id']; ?>)" class="btn-small">View</button></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <!-- Mobile Tickets View -->
                    <div class="tickets-mobile">
                        <!-- Mobile Sort Dropdown -->
                        <div id="mobileSortContainer" style="display: none; margin-bottom: 15px; padding: 10px 15px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <label style="display: block; font-size: 12px; color: #666; margin-bottom: 8px; font-weight: 600; text-transform: uppercase;">Sort By</label>
                            <select id="mobileSortSelect" onchange="sortMobileCards(this.value)" style="width: 100%; padding: 10px 12px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; background: white; color: #333; font-weight: 500;">
                                <option value="">Default Order</option>
                                <option value="ticket_number-asc">Ticket # (A-Z)</option>
                                <option value="ticket_number-desc">Ticket # (Z-A)</option>
                                <option value="title-asc">Title (A-Z)</option>
                                <option value="title-desc">Title (Z-A)</option>
                                <option value="user-asc">User (A-Z)</option>
                                <option value="user-desc">User (Z-A)</option>
                                <option value="created-asc">Created (Oldest First)</option>
                                <option value="created-desc">Created (Newest First)</option>
                            </select>
                        </div>
                        
                        <?php if (empty($tickets)): ?>
                            <div class="mobile-empty-state" style="text-align: center; padding: 40px; color: #666;">
                                <div style="font-size: 48px; margin-bottom: 15px;">📭</div>
                                <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No Tickets Found</div>
                                <div style="font-size: 14px; color: #999;">There are currently no tickets to display.</div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($tickets as $ticket): 
                                $replies = $allReplies[$ticket['id']] ?? [];
                                $ticketData = $ticket;
                                $ticketData['replies'] = $replies;
                                
                                // Check if ticket is merged
                                $isMerged = !empty($ticket['merged_into']);
                                $isParent = !empty($ticket['linked_tickets']);
                                
                                // Determine filter status
                                $filterStatus = ($ticket['status'] === 'closed' || $ticket['status'] === 'resolved') ? 'closed' : 'open';
                                
                                // Get the closed_at timestamp for closed tickets
                                $closedDate = ($filterStatus === 'closed' && !empty($ticket['closed_at'])) ? $ticket['closed_at'] : '';
                                
                                // Prepare searchable data
                                $userName = trim($ticket['firstname'] . ' ' . $ticket['lastname']);
                                $userEmail = $ticket['email'] ?? '';
                                $ticketNumber = $ticket['ticket_number'] ?? '';
                                $createdDate = $ticket['created_at'] ?? '';
                            ?>
                                <div class="ticket-card <?php echo $ticket['status']; ?>" 
                                     data-ticket-id="<?php echo $ticket['id']; ?>"
                                     data-merged="<?php echo $isMerged ? 'true' : 'false'; ?>" 
                                     data-is-parent="<?php echo $isParent ? 'true' : 'false'; ?>" 
                                     data-filter-status="<?php echo $filterStatus; ?>" 
                                     data-closed-date="<?php echo htmlspecialchars($closedDate); ?>"
                                     data-created-date="<?php echo htmlspecialchars($createdDate); ?>"
                                     data-ticket-number="<?php echo htmlspecialchars($ticketNumber); ?>"
                                     data-user-name="<?php echo htmlspecialchars(strtolower($userName)); ?>"
                                     data-user-email="<?php echo htmlspecialchars(strtolower($userEmail)); ?>"
                                     ontouchstart="handleTouchStart(event, this)"
                                     ontouchend="handleTouchEnd(event, this)"
                                     ontouchcancel="handleTouchCancel(this)">
                                    
                                    <!-- Selection indicator for mobile -->
                                    <div class="mobile-selection-indicator" style="display: none;">
                                        <span style="font-size: 24px;">✓</span>
                                    </div>
                                    
                                    <div class="ticket-header">
                                        <div class="ticket-number">
                                            <?php if ($isParent): ?>
                                                <span style="color: #9b59b6;" title="This ticket has <?php echo count($ticket['linked_tickets']); ?> merged ticket(s)">🔗</span>
                                            <?php endif; ?>
                                            #<?php echo htmlspecialchars($ticket['ticket_number']); ?>
                                        </div>
                                        <span class="ticket-status-badge <?php echo $ticket['status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="ticket-title">
                                        <?php echo htmlspecialchars($ticket['title']); ?>
                                    </div>
                                    
                                    <div class="ticket-meta">
                                        <div class="ticket-meta-item">
                                            <span class="ticket-meta-label">From</span>
                                            <span class="ticket-meta-value"><?php echo htmlspecialchars($userName); ?></span>
                                        </div>
                                        <div class="ticket-meta-item">
                                            <span class="ticket-meta-label">Subject</span>
                                            <span class="ticket-meta-value"><?php echo htmlspecialchars($ticket['category']); ?></span>
                                        </div>
                                        <div class="ticket-meta-item">
                                            <span class="ticket-meta-label">Assigned To</span>
                                            <span class="ticket-meta-value"><?php echo htmlspecialchars($ticket['assignee_name'] ?? 'Unassigned'); ?></span>
                                        </div>
                                        <div class="ticket-meta-item">
                                            <span class="ticket-meta-label">Due Date</span>
                                            <span class="ticket-meta-value"><?php echo !empty($ticket['due_date']) ? date('M d', strtotime($ticket['due_date'])) : 'N/A'; ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="ticket-footer">
                                        <span class="ticket-timestamp">
                                            <?php if ($filterStatus === 'closed' && !empty($ticket['closed_at'])): ?>
                                                <span style="color: #e74c3c; font-weight: 600;">Closed:</span>
                                                <?php echo date('M d, Y \a\t h:i A', strtotime($ticket['closed_at'])); ?>
                                            <?php elseif ($ticket['status'] === 'in_progress' && !empty($ticket['first_response_at'])): ?>
                                                <div>
                                                    <span style="color: #856404; font-weight: 600;">In Progress:</span>
                                                    <?php echo date('M d, Y \a\t h:i A', strtotime($ticket['first_response_at'])); ?>
                                                </div>
                                                <div style="font-size: 11px; color: #999; margin-top: 3px;">
                                                    <?php 
                                                    $responseTime = strtotime($ticket['first_response_at']) - strtotime($ticket['created_at']);
                                                    $hours = floor($responseTime / 3600);
                                                    $minutes = floor(($responseTime % 3600) / 60);
                                                    echo "⏱ Response time: {$hours}h {$minutes}m";
                                                    ?>
                                                </div>
                                            <?php else: ?>
                                                <?php echo date('M d, Y \a\t h:i A', strtotime($ticket['created_at'])); ?>
                                            <?php endif; ?>
                                        </span>
                                        <button onclick="openTicketModalById(<?php echo $ticket['id']; ?>)" class="ticket-action-btn">
                                            View
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>" class="<?php echo $page === $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                    <div style="display: flex; align-items: center; margin: 18px 0 8px 0; gap: 24px;">
                        <div style="flex:0 0 auto; color: #444; font-size: 15px; font-weight: 600; background: #f8f9fa; padding: 8px 18px; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.03);">
                            <span style="color:#006100; font-size: 17px; font-weight: bold; vertical-align: middle;">&#35;</span>
                            <span style="margin-left: 7px;">Total Tickets:</span>
                            <span style="margin-left: 5px; color: #222; font-weight: bold; font-size: 16px; letter-spacing: 1px;">
                                <?php echo isset($totalTickets) ? (int)$totalTickets : 'N/A'; ?>
                            </span>
                        </div>
                        <form method="get" style="display: flex; align-items: center; gap: 8px;">
                            <label for="perPageInput" style="font-size: 14px; color: #555;">Tickets per page:</label>
                            <input type="number" min="1" max="100" name="per_page" id="perPageInput" value="<?php echo isset($_GET['per_page']) ? (int)$_GET['per_page'] : (isset($limit) ? (int)$limit : 10); ?>" style="width: 60px; padding: 4px 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">
                            <button type="submit" style="padding: 4px 14px; background: #006100; color: white; border: none; border-radius: 4px; font-size: 14px; cursor: pointer;">Apply</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for viewing tickets -->
    <div id="ticketModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeTicketModal()">&times;</span>
            <div id="modalBody" class="modal-body">
                <p>Loading...</p>
            </div>
        </div>
    </div>

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 10px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: slideIn 0.3s;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            padding: 20px 30px;
            cursor: pointer;
            display: block;
        }

        .close:hover,
        .close:focus {
            color: #000;
        }

        .modal-body {
            padding: 30px;
        }

        .ticket-modal-header {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .ticket-modal-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        .ticket-modal-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .ticket-modal-meta-item {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
        }

        .ticket-modal-meta-label {
            color: #777;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
        }

        .ticket-modal-meta-value {
            color: #333;
            margin-top: 5px;
            font-weight: 600;
        }

        .ticket-description-section {
            margin: 20px 0;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #006100;
            display: inline-block;
        }

        .description-text {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            line-height: 1.6;
            color: #555;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .replies-container {
            margin-top: 30px;
        }

        .reply-item {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #006100;
            border-radius: 5px;
        }

        .reply-author {
            color: #006100;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .reply-date {
            color: #999;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .reply-message {
            color: #555;
            line-height: 1.6;
        }

        /* Rich text content styling */
        .description-text p, .reply-message p {
            margin: 0 0 10px 0;
        }
        
        .description-text ul, .reply-message ul,
        .description-text ol, .reply-message ol {
            margin: 10px 0;
            padding-left: 25px;
        }
        
        .description-text li, .reply-message li {
            margin: 5px 0;
        }
        
        .description-text strong, .reply-message strong,
        .description-text b, .reply-message b {
            font-weight: 600;
            color: #222;
        }
        
        .description-text em, .reply-message em,
        .description-text i, .reply-message i {
            font-style: italic;
        }
        
        .description-text h1, .reply-message h1,
        .description-text h2, .reply-message h2,
        .description-text h3, .reply-message h3 {
            margin: 15px 0 10px 0;
            color: #333;
        }
        
        .description-text h1, .reply-message h1 {
            font-size: 24px;
        }
        
        .description-text h2, .reply-message h2 {
            font-size: 20px;
        }
        
        .description-text h3, .reply-message h3 {
            font-size: 18px;
        }
        
        .description-text a, .reply-message a {
            color: #006100;
            text-decoration: underline;
        }
        
        .description-text code, .reply-message code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        
        .description-text pre, .reply-message pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            margin: 10px 0;
        }
        
        .description-text table, .reply-message table {
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
        }
        
        .description-text th, .reply-message th,
        .description-text td, .reply-message td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .description-text th, .reply-message th {
            background: #f4f4f4;
            font-weight: 600;
        }

        .no-replies {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            color: #664d03;
        }
    </style>

    <script>
        let currentOpenTicketData = null;
        
        // User permissions for export
        const userCanExportAll = <?php echo (Auth::isSuperAdmin() || Auth::isAdmin() || Auth::isDepartmentManager()) ? 'true' : 'false'; ?>;
        const isAgent = <?php echo Auth::isAgent() ? 'true' : 'false'; ?>;
        const currentUserId = <?php echo Auth::user()['id'] ?? 'null'; ?>;
        
        // User permission for anonymization
        const userCanAnonymize = <?php echo Auth::hasPermission('ticket.anonymize') ? 'true' : 'false'; ?>;
        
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
                    if (window.innerWidth <= 1200) {
                        toggleMobileMenu();
                    }
                });
            });
        });
        
        // Mobile ticket selection functionality
        let mobileSelectionMode = false;
        let mobileSelectedTickets = new Set();
        let touchTimer = null;
        let touchStartPos = { x: 0, y: 0 };
        let touchMoved = false;
        let justEnteredSelectionMode = false;
        const LONG_PRESS_DURATION = 500; // 500ms for long press
        const MOVE_THRESHOLD = 10; // pixels
        
        function handleTouchStart(event, card) {
            // Only for mobile views
            if (window.innerWidth > 1024) return;
            
            // Store touch position
            const touch = event.touches[0];
            touchStartPos.x = touch.clientX;
            touchStartPos.y = touch.clientY;
            touchMoved = false;
            
            // Add touch move listener to detect scrolling
            card.addEventListener('touchmove', handleTouchMove, { passive: true });
            
            // If already in selection mode, don't prevent default yet
            // We'll check for movement before selecting
            if (mobileSelectionMode) {
                return;
            }
            
            // Start long press timer for entering selection mode
            touchTimer = setTimeout(() => {
                if (!touchMoved) {
                    enterMobileSelectionMode(card);
                }
            }, LONG_PRESS_DURATION);
        }
        
        function handleTouchMove(event) {
            const touch = event.touches[0];
            const deltaX = Math.abs(touch.clientX - touchStartPos.x);
            const deltaY = Math.abs(touch.clientY - touchStartPos.y);
            
            // If moved more than threshold, consider it a scroll
            if (deltaX > MOVE_THRESHOLD || deltaY > MOVE_THRESHOLD) {
                touchMoved = true;
                
                // Cancel long press timer if scrolling
                if (touchTimer) {
                    clearTimeout(touchTimer);
                    touchTimer = null;
                }
            }
        }
        
        function handleTouchEnd(event, card) {
            // Remove touch move listener
            card.removeEventListener('touchmove', handleTouchMove);
            
            // Clear long press timer
            if (touchTimer) {
                clearTimeout(touchTimer);
                touchTimer = null;
            }
            
            // If we just entered selection mode, don't toggle on this touch end
            if (justEnteredSelectionMode) {
                justEnteredSelectionMode = false;
                touchMoved = false;
                return;
            }
            
            // If in selection mode and it was a tap (not scroll), toggle selection
            if (mobileSelectionMode && !touchMoved) {
                event.preventDefault();
                toggleTicketSelection(card);
            }
            
            touchMoved = false;
        }
        
        function handleTouchCancel(card) {
            // Remove touch move listener
            card.removeEventListener('touchmove', handleTouchMove);
            
            if (touchTimer) {
                clearTimeout(touchTimer);
                touchTimer = null;
            }
            
            touchMoved = false;
            justEnteredSelectionMode = false;
        }
        
        function enterMobileSelectionMode(card) {
            mobileSelectionMode = true;
            justEnteredSelectionMode = true;
            
            // Add visual feedback
            if (navigator.vibrate) {
                navigator.vibrate(50); // Vibrate for 50ms
            }
            
            // Select the first ticket
            toggleTicketSelection(card);
            
            // Show action buttons
            updateMobileSelectionUI();
        }
        
        function toggleTicketSelection(card) {
            const ticketId = card.dataset.ticketId;
            
            if (card.classList.contains('mobile-selected')) {
                card.classList.remove('mobile-selected');
                card.querySelector('.mobile-selection-indicator').style.display = 'none';
                mobileSelectedTickets.delete(ticketId);
            } else {
                card.classList.add('mobile-selected');
                card.querySelector('.mobile-selection-indicator').style.display = 'flex';
                mobileSelectedTickets.add(ticketId);
            }
            
            updateMobileSelectionUI();
        }
        
        function updateMobileSelectionUI() {
            const selectedCount = mobileSelectedTickets.size;
            
            if (selectedCount === 0) {
                exitMobileSelectionMode();
                return;
            }
            
            // Show or update the floating action bar
            let actionBar = document.getElementById('mobileActionBar');
            if (!actionBar) {
                actionBar = document.createElement('div');
                actionBar.id = 'mobileActionBar';
                actionBar.className = 'mobile-action-bar';
                actionBar.innerHTML = `
                    <div style="display: flex; align-items: center; gap: 15px; width: 100%;">
                        <button onclick="exitMobileSelectionMode()" style="background: #95a5a6; color: white; border: none; padding: 12px 20px; border-radius: 5px; font-weight: 600; cursor: pointer;">
                            Cancel
                        </button>
                        <span id="mobileSelectionCount" style="flex: 1; text-align: center; font-weight: 600; color: white;"></span>
                        <button onclick="deleteSelectedMobile()" style="background: #c0392b; color: white; border: none; padding: 12px 20px; border-radius: 5px; font-weight: 600; cursor: pointer;">
                            🗑️ Delete
                        </button>
                        <button onclick="mergeSelectedMobile()" style="background: #3498db; color: white; border: none; padding: 12px 20px; border-radius: 5px; font-weight: 600; cursor: pointer; display: none;" id="mobileMergeBtn">
                            🔗 Merge
                        </button>
                    </div>
                `;
                document.body.appendChild(actionBar);
            }
            
            document.getElementById('mobileSelectionCount').textContent = `${selectedCount} selected`;
            
            // Show merge button only if 2+ tickets selected
            const mergeBtn = document.getElementById('mobileMergeBtn');
            if (selectedCount >= 2) {
                mergeBtn.style.display = 'block';
            } else {
                mergeBtn.style.display = 'none';
            }
        }
        
        function exitMobileSelectionMode() {
            mobileSelectionMode = false;
            mobileSelectedTickets.clear();
            
            // Remove selection from all cards
            document.querySelectorAll('.ticket-card.mobile-selected').forEach(card => {
                card.classList.remove('mobile-selected');
                card.querySelector('.mobile-selection-indicator').style.display = 'none';
            });
            
            // Remove action bar
            const actionBar = document.getElementById('mobileActionBar');
            if (actionBar) {
                actionBar.remove();
            }
        }
        
        function deleteSelectedMobile() {
            if (mobileSelectedTickets.size === 0) return;
            
            if (confirm(`Are you sure you want to delete ${mobileSelectedTickets.size} ticket(s)? This action cannot be undone.`)) {
                const ticketIds = Array.from(mobileSelectedTickets);
                
                const formData = new FormData();
                formData.append('ticket_ids', JSON.stringify(ticketIds));
                formData.append('csrf_token', window.csrfToken);
                
                fetch('<?php echo APP_URL; ?>admin-delete-tickets', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Ticket(s) deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to delete tickets'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error: Failed to delete tickets');
                });
            }
        }
        
        function mergeSelectedMobile() {
            if (mobileSelectedTickets.size < 2) {
                alert('Please select at least 2 tickets to merge');
                return;
            }
            
            const ticketIds = Array.from(mobileSelectedTickets);
            
            // Populate selected tickets list in the modal
            const selectedList = document.getElementById('selectedTicketsList');
            selectedList.innerHTML = '';
            
            // Get ticket details from the selected cards
            ticketIds.forEach(ticketId => {
                const card = document.querySelector(`.ticket-card[data-ticket-id="${ticketId}"]`);
                if (card) {
                    const ticketNumber = card.querySelector('.ticket-number').textContent.trim();
                    const title = card.querySelector('.ticket-title').textContent.trim();
                    
                    const li = document.createElement('li');
                    li.innerHTML = `
                        <input type="radio" name="parent_ticket" value="${ticketId}" required>
                        <strong>${ticketNumber}</strong>: ${title}
                    `;
                    selectedList.appendChild(li);
                }
            });
            
            // Store ticket IDs
            document.getElementById('mergeTicketIds').value = ticketIds.join(',');
            
            // Exit selection mode and show modal
            exitMobileSelectionMode();
            
            // Show modal
            document.getElementById('mergeModal').style.display = 'block';
        }
        
        // Timezone utility functions
        function formatDateToLocal(utcDateString) {
            if (!utcDateString) return 'N/A';
            
            try {
                // Parse UTC date
                const date = new Date(utcDateString + ' UTC');
                
                // Format to local timezone
                const options = {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                };
                
                return date.toLocaleString('en-US', options);
            } catch (e) {
                return utcDateString;
            }
        }
        
        function getRelativeTime(utcDateString) {
            if (!utcDateString) return '';
            
            try {
                const date = new Date(utcDateString + ' UTC');
                const now = new Date();
                const diffInSeconds = Math.floor((now - date) / 1000);
                
                if (diffInSeconds < 60) return 'Just now';
                if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' min ago';
                if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hr ago';
                if (diffInSeconds < 604800) return Math.floor(diffInSeconds / 86400) + ' days ago';
                
                return formatDateToLocal(utcDateString);
            } catch (e) {
                return utcDateString;
            }
        }
        
        function openTicketModalById(ticketId) {
            const modal = document.getElementById('ticketModal');
            const modalBody = document.getElementById('modalBody');
            
            // Show loading state
            modalBody.innerHTML = '<p>Loading ticket details...</p>';
            modal.style.display = 'block';
            
            // Fetch ticket data via AJAX
            fetch('<?php echo APP_URL; ?>get-ticket?id=' + ticketId)
                .then(response => response.json())
                .then(data => {
                    console.log('API Response:', data);
                    if (data.success) {
                        console.log('Ticket data:', data.ticket);
                        console.log('Linked tickets:', data.ticket.linked_tickets);
                        console.log('Linked tickets count:', data.ticket.linked_tickets ? data.ticket.linked_tickets.length : 0);
                        openTicketModal(data.ticket);
                    } else {
                        modalBody.innerHTML = '<p style="color: red;">❌ Error: ' + escapeHtml(data.message) + '</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching ticket:', error);
                    modalBody.innerHTML = '<p style="color: red;">❌ Error loading ticket</p>';
                });
        }
        
        function openTicketModal(ticketData) {
            const modal = document.getElementById('ticketModal');
            const modalBody = document.getElementById('modalBody');
            
            // Show loading state
            modalBody.innerHTML = '<p>Loading ticket details...</p>';
            modal.style.display = 'block';
            
            // Get ticket data and replies from the passed parameter
            try {
                if (typeof ticketData === 'string') {
                    ticketData = JSON.parse(ticketData);
                }
                
                const ticket = {
                    id: ticketData.id,
                    title: ticketData.title,
                    description: ticketData.description,
                    status: ticketData.status,
                    priority: ticketData.priority,
                    category: ticketData.category,
                    created_at: ticketData.created_at,
                    firstname: ticketData.firstname,
                    lastname: ticketData.lastname,
                    email: ticketData.email,
                    student_id: ticketData.student_id || 'N/A',
                    ticket_number: ticketData.ticket_number,
                    assigned_to: ticketData.assigned_to,
                    updated_at: ticketData.updated_at,
                    linked_tickets: ticketData.linked_tickets || [],
                    merge_info: ticketData.merge_info || null,
                    auto_priority: ticketData.auto_priority || 0,
                    matched_keywords: ticketData.matched_keywords || null,
                    escalated_by_trend: ticketData.escalated_by_trend || 0,
                    trend_reason: ticketData.trend_reason || null,
                    sla_name: ticketData.sla_name || null,
                    response_time_hours: ticketData.response_time_hours || null,
                    resolution_time_hours: ticketData.resolution_time_hours || null,
                    attachments: ticketData.attachments || [],
                    reply_attachments: ticketData.reply_attachments || {},
                    is_anonymized: ticketData.is_anonymized || 0,
                    anonymized_at: ticketData.anonymized_at || null,
                    prevent_anonymization: ticketData.prevent_anonymization || 0,
                    // User type fields
                    user_type: ticketData.user_type || null,
                    reference_id: ticketData.reference_id || null,
                    phone: ticketData.phone || null
                };
                
                const replies = ticketData.replies || [];
                
                // Store current ticket data for later refresh and export
                currentOpenTicketData = ticketData;
                window.currentTicketForExport = ticket;
                window.currentRepliesForExport = replies;
                
                displayTicketInModal(ticket, replies);
            } catch (error) {
                console.error('Error opening ticket modal:', error);
                modalBody.innerHTML = '<p style="color: red;">❌ Error: ' + escapeHtml(error.message) + '</p>';
            }
        }

        function displayTicketInModal(ticket, replies) {
            const modalBody = document.getElementById('modalBody');
            
            let html = '<div class="ticket-modal-header">';
            html += '<div class="ticket-modal-title">Ticket #' + escapeHtml(ticket.id) + ' - ' + escapeHtml(ticket.ticket_number) + '</div>';
            html += '<h3 style="color: #555; margin-top: 5px;">' + escapeHtml(ticket.title) + '</h3>';
            
            // User Information
            html += '<div style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin-top: 15px; margin-bottom: 15px;">';
            html += '<div style="font-weight: 600; color: #333; margin-bottom: 10px;">Submitted By</div>';
            
            // Debug: log what we have
           /*  console.log('Ticket object keys:', Object.keys(ticket));
            console.log('firstname:', ticket.firstname);
            console.log('lastname:', ticket.lastname);
            console.log('email:', ticket.email); */
            
            // Show user name if available
            let submittedBy = '';
            if (ticket.firstname && String(ticket.firstname).trim()) {
                submittedBy += escapeHtml(String(ticket.firstname).trim());
            }
            if (ticket.lastname && String(ticket.lastname).trim()) {
                if (submittedBy) submittedBy += ' ';
                submittedBy += escapeHtml(String(ticket.lastname).trim());
            }
            
            if (submittedBy) {
                html += '<div style="color: #555; margin-bottom: 5px; font-weight: 500;">' + submittedBy + '</div>';
            } else if (ticket.email && String(ticket.email).trim()) {
                html += '<div style="color: #555; margin-bottom: 5px; font-weight: 500;">' + escapeHtml(String(ticket.email).trim()) + '</div>';
            } else {
                html += '<div style="color: #999; margin-bottom: 5px; font-style: italic;">Unknown User</div>';
            }
            
            // Show email if available (below the name)
            if (ticket.email && String(ticket.email).trim() && submittedBy) {
                html += '<div style="color: #777; font-size: 12px;">' + escapeHtml(String(ticket.email).trim()) + '</div>';
            }
            
            // Show user type if available
            if (ticket.user_type) {
                const userTypeLabels = {
                    'student': '👨‍🎓 Student',
                    'staff': '👨‍💼 Staff',
                    'prospective_student': '🎯 Prospective Student',
                    'prospective_staff': '🎯 Prospective Staff'
                };
                const userTypeLabel = userTypeLabels[ticket.user_type] || ticket.user_type;
                html += '<div style="color: #006100; font-size: 12px; margin-top: 5px; font-weight: 600;">' + userTypeLabel + '</div>';
            }
            
            // Show reference ID if available
            if (ticket.reference_id && String(ticket.reference_id).trim()) {
                let idLabel = 'ID';
                if (ticket.user_type === 'student') {
                    idLabel = 'Student ID / Reference Number';
                } else if (ticket.user_type === 'staff') {
                    idLabel = 'Staff ID / Staff Number';
                } else if (ticket.user_type === 'prospective_student') {
                    idLabel = 'Serial / Application Number';
                }
                html += '<div style="color: #666; font-size: 12px; margin-top: 3px;">';
                html += '<strong>' + idLabel + ':</strong> ' + escapeHtml(String(ticket.reference_id).trim());
                html += '</div>';
            }
            
            // Show phone number if available
            if (ticket.phone && String(ticket.phone).trim()) {
                html += '<div style="color: #666; font-size: 12px; margin-top: 3px;">';
                html += '<strong>Phone Number:</strong> ' + escapeHtml(String(ticket.phone).trim());
                html += '</div>';
            }
            
            html += '</div>';
            
            html += '<div class="ticket-modal-meta">';
            html += '<div class="ticket-modal-meta-item">';
            html += '<div class="ticket-modal-meta-label">Status</div>';
            html += '<div class="ticket-modal-meta-value"><span class="badge badge-' + escapeHtml(ticket.status || 'unknown') + '">' + capitalizeWords((ticket.status || 'unknown').replace(/_/g, ' ')) + '</span></div>';
            html += '</div>';
            
            html += '<div class="ticket-modal-meta-item">';
            html += '<div class="ticket-modal-meta-label">Priority</div>';
            html += '<div class="ticket-modal-meta-value">';
            html += '<span class="badge badge-' + escapeHtml(ticket.priority || 'medium') + '">' + capitalizeWords(ticket.priority || 'medium') + '</span>';
            
            // Show trend escalation indicator if priority was escalated by trending
            if (ticket.escalated_by_trend && ticket.escalated_by_trend == 1) {
                html += ' <span style="display: inline-block; background: #e74c3c; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; margin-left: 5px;" title="Priority escalated due to trending issue">📈 TREND</span>';
                
                // Show trending escalation reason
                if (ticket.trend_reason) {
                    html += '<div style="margin-top: 5px; font-size: 11px; color: #e74c3c; font-weight: normal;">';
                    html += '<strong>Trending:</strong> ' + escapeHtml(ticket.trend_reason);
                    html += '</div>';
                }
            }
            
            // Show auto-priority indicator if priority was auto-assigned by keywords
            if (ticket.auto_priority && ticket.auto_priority == 1) {
                html += ' <span style="display: inline-block; background: #ffc107; color: #000; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; margin-left: 5px;" title="Priority auto-assigned based on keywords">🤖 AUTO</span>';
                
                // Show matched keywords
                if (ticket.matched_keywords) {
                    html += '<div style="margin-top: 5px; font-size: 11px; color: #666; font-weight: normal;">';
                    html += '🔍 Matched: <span style="color: #e74c3c; font-weight: 600;">' + escapeHtml(ticket.matched_keywords) + '</span>';
                    html += '</div>';
                }
            }
            html += '</div>';
            html += '</div>';
            
            // Show SLA information if available
            if (ticket.sla_name) {
                html += '<div class="ticket-modal-meta-item">';
                html += '<div class="ticket-modal-meta-label">SLA Policy</div>';
                html += '<div class="ticket-modal-meta-value">';
                html += '<div style="font-weight: 600; color: #333;">' + escapeHtml(ticket.sla_name) + '</div>';
                html += '<div style="font-size: 11px; color: #666; margin-top: 3px;">';
                html += '⏱️ Response: ' + ticket.response_time_hours + 'h | Resolution: ' + ticket.resolution_time_hours + 'h';
                html += '</div>';
                html += '</div>';
                html += '</div>';
            }
            
            html += '<div class="ticket-modal-meta-item">';
            html += '<div class="ticket-modal-meta-label">Help Topic</div>';
            html += '<div class="ticket-modal-meta-value">' + escapeHtml(ticket.category || 'N/A') + '</div>';
            html += '</div>';
            
            // Show user type if available
            if (ticket.user_type) {
                const userTypeLabels = {
                    'student': 'Student',
                    'staff': 'Staff',
                    'prospective_student': 'Prospective Student',
                    'prospective_staff': 'Prospective Staff'
                };
                html += '<div class="ticket-modal-meta-item">';
                html += '<div class="ticket-modal-meta-label">User Type</div>';
                html += '<div class="ticket-modal-meta-value">' + (userTypeLabels[ticket.user_type] || ticket.user_type) + '</div>';
                html += '</div>';
            }
            
            // Show reference ID if available
            if (ticket.reference_id && String(ticket.reference_id).trim()) {
                let idLabel = 'Reference ID';
                if (ticket.user_type === 'student') {
                    idLabel = 'Student ID / Reference Number';
                } else if (ticket.user_type === 'staff') {
                    idLabel = 'Staff ID / Staff Number';
                } else if (ticket.user_type === 'prospective_student') {
                    idLabel = 'Serial / Application Number';
                }
                html += '<div class="ticket-modal-meta-item">';
                html += '<div class="ticket-modal-meta-label">' + idLabel + '</div>';
                html += '<div class="ticket-modal-meta-value">' + escapeHtml(String(ticket.reference_id).trim()) + '</div>';
                html += '</div>';
            }
            
            // Show phone number if available
            if (ticket.phone && String(ticket.phone).trim()) {
                html += '<div class="ticket-modal-meta-item">';
                html += '<div class="ticket-modal-meta-label">Phone Number</div>';
                html += '<div class="ticket-modal-meta-value">' + escapeHtml(String(ticket.phone).trim()) + '</div>';
                html += '</div>';
            }
            
            html += '<div class="ticket-modal-meta-item">';
            html += '<div class="ticket-modal-meta-label">Created</div>';
            html += '<div class="ticket-modal-meta-value">' + formatDate(ticket.created_at) + '</div>';
            html += '</div>';
            html += '</div></div>';
            
            // Show linked tickets in a thread format (similar to osTicket)
            console.log('Checking linked tickets...', ticket.linked_tickets);
            console.log('Is array?', Array.isArray(ticket.linked_tickets));
            console.log('Length:', ticket.linked_tickets ? ticket.linked_tickets.length : 'undefined');
            
            if (ticket.linked_tickets && ticket.linked_tickets.length > 0) {
                console.log('RENDERING TICKET THREAD...');
                html += '<div style="margin: 20px 0; border: 2px solid #006100; border-radius: 10px; overflow: hidden;">';
                
                // Header
                html += '<div style="background: linear-gradient(135deg, #006100 0%, #2d7d2d 100%); color: white; padding: 15px; display: flex; align-items: center; justify-content: space-between;">';
                html += '<div>';
                html += '<span style="font-size: 20px; margin-right: 10px;">🔗</span>';
                html += '<span style="font-weight: 600; font-size: 16px;">Ticket Thread (' + (ticket.linked_tickets.length + 1) + ' tickets merged)</span>';
                html += '</div>';
                html += '<div style="font-size: 13px; opacity: 0.9;">Replies sent here reach all users</div>';
                html += '</div>';
                
                // Show merge reason if available (from first merged ticket)
                if (ticket.linked_tickets.length > 0 && ticket.linked_tickets[0].merge_reason) {
                    html += '<div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 10px 15px; margin: 0; border-bottom: 1px solid #ffeaa7;">';
                    html += '<div style="font-size: 13px; color: #856404; font-style: italic;">';
                    html += '<strong>Merge Reason:</strong> ' + escapeHtml(ticket.linked_tickets[0].merge_reason);
                    html += '</div>';
                    html += '</div>';
                }
                
                // Main parent ticket info
                html += '<div style="padding: 15px; background: #f8f9ff; border-bottom: 2px solid #e0e0e0;">';
                html += '<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">';
                html += '<span style="background: #006100; color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;">PARENT</span>';
                html += '<strong style="color: #006100; font-size: 15px;">#' + escapeHtml(ticket.ticket_number) + '</strong>';
                html += '<span style="color: #666;">-</span>';
                html += '<span style="color: #333; font-weight: 500;">' + escapeHtml(ticket.title) + '</span>';
                html += '</div>';
                html += '<div style="font-size: 13px; color: #666;">';
                html += '<strong>From:</strong> ' + escapeHtml((ticket.firstname || '') + ' ' + (ticket.lastname || ''));
                html += ' <span style="color: #999;">(' + escapeHtml(ticket.email || 'N/A') + ')</span>';
                html += '</div>';
                html += '<div style="margin-top: 8px; padding: 10px; background: white; border-radius: 5px; font-size: 13px; color: #555;">';
                html += escapeHtml(ticket.description || 'No description');
                html += '</div>';
                html += '</div>';
                
                // Child tickets
                ticket.linked_tickets.forEach(function(linked, index) {
                    html += '<div style="padding: 15px; background: white; border-bottom: 1px solid #e0e0e0;">';
                    html += '<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">';
                    html += '<span style="background: #95a5a6; color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: 600;">MERGED</span>';
                    html += '<strong style="color: #555; font-size: 15px;">#' + escapeHtml(linked.ticket_number) + '</strong>';
                    html += '<span style="color: #999;">-</span>';
                    html += '<span style="color: #333; font-weight: 500;">' + escapeHtml(linked.title) + '</span>';
                    html += '</div>';
                    html += '<div style="font-size: 13px; color: #666;">';
                    html += '<strong>From:</strong> ' + escapeHtml((linked.firstname || 'Unknown') + ' ' + (linked.lastname || ''));
                    html += ' <span style="color: #999;">(' + escapeHtml(linked.email || 'N/A') + ')</span>';
                    html += '</div>';
                    html += '<div style="margin-top: 8px; padding: 10px; background: #f9f9f9; border-radius: 5px; font-size: 13px; color: #555;">';
                    html += escapeHtml(linked.description || 'No description provided');
                    html += '</div>';
                    html += '</div>';
                });
                
                html += '</div>';
            }
            
            // Show if this ticket is linked to a parent
            if (ticket.merge_info) {
                html += '<div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 5px; margin: 20px 0;">';
                html += '<div style="font-weight: 600; color: #856404; margin-bottom: 5px;">ℹ️ This ticket is part of a merged group</div>';
                html += '<div style="color: #666; font-size: 13px;">Main ticket: ';
                html += '<strong><a href="#" onclick="openTicketModalById(' + ticket.merge_info.parent_ticket_id + '); return false;" style="color: #0066cc;">#' + escapeHtml(ticket.merge_info.parent_ticket_number) + '</a></strong> - ' + escapeHtml(ticket.merge_info.parent_title);
                html += '</div>';
                html += '<div style="color: #666; font-size: 12px; margin-top: 8px;">💡 <strong>Tip:</strong> Open the main ticket to see the complete merged view and reply to all linked tickets at once.</div>';
                if (ticket.merge_info.merge_reason) {
                    html += '<div style="color: #666; font-size: 12px; margin-top: 5px; font-style: italic;">Reason: ' + escapeHtml(ticket.merge_info.merge_reason) + '</div>';
                }
                html += '</div>';
            }
            
            // Description section - Only show main ticket description (thread shows all)
            if (!ticket.linked_tickets || ticket.linked_tickets.length === 0) {
                html += '<div class="ticket-description-section">';
                html += '<div class="section-title">Description</div>';
                html += '<div class="description-text">' + ticket.description + '</div>';
                
                // Show attachments for ticket
                if (ticket.attachments && ticket.attachments.length > 0) {
                    html += '<div style="margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 5px; border: 1px solid #e9ecef;">';
                    html += '<div style="font-weight: 600; color: #555; margin-bottom: 10px; font-size: 14px;">';
                    html += '<i class="fas fa-paperclip"></i> Attachments (' + ticket.attachments.length + ')';
                    html += '</div>';
                    
                    ticket.attachments.forEach(function(attachment) {
                        const fileIcon = getFileIcon(attachment.file_type);
                        const fileSize = formatFileSize(attachment.file_size);
                        
                        html += '<div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 10px; background: white; border: 1px solid #dee2e6; border-radius: 5px; margin: 5px 5px 5px 0; color: #495057;">';
                        html += '<i class="fas ' + fileIcon + '" style="font-size: 16px;"></i>';
                        html += '<span style="font-size: 13px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' + escapeHtml(attachment.original_filename) + '</span>';
                        html += '<span style="font-size: 11px; color: #999; margin-left: 5px;">(' + fileSize + ')</span>';
                        html += '<span style="display: inline-flex; align-items: center; gap: 4px; margin-left: 6px; padding-left: 8px; border-left: 1px solid #dee2e6;">';
                        html += '<a href="javascript:void(0);" onclick="viewAttachment(' + attachment.id + ', \'' + escapeHtml(attachment.original_filename).replace(/'/g, "\\'") + '\', \'' + attachment.file_type + '\')" title="View ' + escapeHtml(attachment.original_filename) + '" style="font-size: 11px; padding: 3px 7px; background: #e7f1ff; color: #0d6efd; border-radius: 3px; text-decoration: none; font-weight: 600; cursor: pointer;"><i class="fas fa-eye" style="font-size: 11px;"></i> View</a>';
                        html += '<a href="<?php echo APP_URL; ?>download-attachment?id=' + attachment.id + '" title="Download ' + escapeHtml(attachment.original_filename) + '" style="font-size: 11px; padding: 3px 7px; background: #f8f9fa; color: #495057; border-radius: 3px; text-decoration: none; font-weight: 600;"><i class="fas fa-download" style="font-size: 11px;"></i> Download</a>';
                        html += '</span>';
                        html += '</div>';
                    });
                    
                    html += '</div>';
                }
                
                // Show custom form fields
                if (ticket.custom_fields) {
                    let customObj = null;
                    try { customObj = JSON.parse(ticket.custom_fields); } catch (e) {}
                    if (customObj && Object.keys(customObj).length > 0) {
                        html += '<div style="margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 5px; border: 1px solid #e9ecef;">';
                        html += '<div style="font-weight: 600; color: #555; margin-bottom: 10px; font-size: 14px;">🏷️ Additional Information</div>';
                        Object.keys(customObj).forEach(function(label) {
                            html += '<div style="margin-bottom: 8px;">';
                            html += '<div style="font-size: 12px; color: #888; font-weight: 600;">' + escapeHtml(label) + '</div>';
                            html += '<div style="color: #333; word-break: break-word;">' + escapeHtml(customObj[label]) + '</div>';
                            html += '</div>';
                        });
                        html += '</div>';
                    }
                }
                
                html += '</div>';
            }
            
            // Replies - Combined from all tickets
            html += '<div class="replies-container">';
            html += '<div class="section-title">Replies' + (ticket.linked_tickets && ticket.linked_tickets.length > 0 ? ' (All Merged Tickets)' : '') + ' (' + replies.length + ')</div>';
            
            if (replies.length === 0) {
                html += '<div class="no-replies">No replies yet.</div>';
            } else {
                replies.forEach(function(reply) {
                    html += '<div class="reply-item">';
                    html += '<div class="reply-author">' + escapeHtml(reply.firstname + ' ' + reply.lastname) + ' (' + escapeHtml(reply.role) + ')</div>';
                    html += '<div class="reply-date">' + formatDate(reply.created_at) + '</div>';
                    html += '<div class="reply-message">' + reply.message + '</div>';
                    
                    // Show attachments for this reply
                    // Try both string and numeric keys since PHP might send either
                    var replyAttachments = null;
                    if (ticket.reply_attachments) {
                        replyAttachments = ticket.reply_attachments[reply.id] || ticket.reply_attachments[String(reply.id)] || ticket.reply_attachments[parseInt(reply.id)];
                    }
                    
                    if (replyAttachments && replyAttachments.length > 0) {
                        html += '<div style="margin-top: 10px; padding: 15px; background: #f8f9fa; border-radius: 5px; border: 1px solid #e9ecef;">';
                        html += '<div style="font-weight: 600; color: #555; margin-bottom: 10px; font-size: 14px;">';
                        html += '<i class="fas fa-paperclip"></i> Attachments (' + replyAttachments.length + ')';
                        html += '</div>';
                        
                        replyAttachments.forEach(function(attachment) {
                            const fileIcon = getFileIcon(attachment.file_type);
                            const fileSize = formatFileSize(attachment.file_size);
                            
                            html += '<div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 10px; background: white; border: 1px solid #dee2e6; border-radius: 5px; margin: 5px 5px 5px 0; color: #495057;">';
                            html += '<i class="fas ' + fileIcon + '" style="font-size: 16px;"></i>';
                            html += '<span style="font-size: 13px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' + escapeHtml(attachment.original_filename) + '</span>';
                            html += '<span style="font-size: 11px; color: #999; margin-left: 5px;">(' + fileSize + ')</span>';
                            html += '<span style="display: inline-flex; align-items: center; gap: 4px; margin-left: 6px; padding-left: 8px; border-left: 1px solid #dee2e6;">';
                            html += '<a href="javascript:void(0);" onclick="viewAttachment(' + attachment.id + ', \'' + escapeHtml(attachment.original_filename).replace(/'/g, "\\'") + '\', \'' + attachment.file_type + '\')" title="View ' + escapeHtml(attachment.original_filename) + '" style="font-size: 11px; padding: 3px 7px; background: #e7f1ff; color: #0d6efd; border-radius: 3px; text-decoration: none; font-weight: 600; cursor: pointer;"><i class="fas fa-eye" style="font-size: 11px;"></i> View</a>';
                            html += '<a href="<?php echo APP_URL; ?>download-attachment?id=' + attachment.id + '" title="Download ' + escapeHtml(attachment.original_filename) + '" style="font-size: 11px; padding: 3px 7px; background: #f8f9fa; color: #495057; border-radius: 3px; text-decoration: none; font-weight: 600;"><i class="fas fa-download" style="font-size: 11px;"></i> Download</a>';
                            html += '</span>';
                            html += '</div>';
                        });
                        
                        html += '</div>';
                    }
                    
                    html += '</div>';
                });
            }
            
            // Add reply form with notice about linked tickets
            html += '<div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0;">';
            html += '<div class="section-title">Add Reply</div>';
            
            // Check if ticket is closed
            const isClosed = ticket.status === 'closed' || ticket.status === 'resolved';
            
            if (isClosed) {
                // Show message that ticket is closed
                html += '<div style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0;">';
                html += '🔒 <strong>This ticket is closed.</strong> You must reopen the ticket before you can send replies.';
                html += '</div>';
            } else {
                // Show reply form only if ticket is not closed
                if (ticket.linked_tickets && ticket.linked_tickets.length > 0) {
                    html += '<div style="background: #e8f4fd; padding: 10px; border-radius: 5px; margin: 10px 0; font-size: 13px; color: #2980b9;">';
                    html += '📢 <strong>Note:</strong> Your reply will be sent to this ticket and ' + ticket.linked_tickets.length + ' linked ticket(s).';
                    html += '</div>';
                }
            }
            
            html += '<form id="replyForm" style="margin-top: 15px;">';
            
            // Add canned responses dropdown for agents
            html += '<div style="margin-bottom: 10px;">';
            html += '<label style="font-size: 13px; color: #666; margin-bottom: 5px; display: block;">💬 Quick Responses:</label>';
            html += '<select id="cannedResponseSelect" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; background: white;" ' + (isClosed ? 'disabled' : '') + '>';
            html += '<option value="">-- Select a canned response --</option>';
            html += '</select>';
            html += '</div>';
            
            html += '<textarea id="replyMessage" name="message" placeholder="Type your reply here..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: Arial, sans-serif; font-size: 14px; resize: vertical; min-height: 100px;" required ' + (isClosed ? 'disabled' : '') + '></textarea>';
            
            // Add file attachment input
            html += '<div style="margin-top: 10px;">';
            html += '<label style="font-size: 13px; color: #666; margin-bottom: 5px; display: block;">📎 Attachments (Optional):</label>';
            html += '<input type="file" id="replyAttachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.gif,.pdf" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; background: white;" ' + (isClosed ? 'disabled' : '') + '>';
            html += '<small style="display: block; margin-top: 5px; color: #999; font-size: 12px;">You can attach images (JPG, PNG, GIF) or PDF files. Maximum 5MB per file.</small>';
            html += '</div>';
            
            html += '<input type="hidden" name="ticket_id" value="' + escapeHtml(ticket.id) + '">';
            html += '<?php echo CSRFHelper::getTokenField(); ?>';
            
            // Check if this is a parent ticket with linked tickets
            const isParentTicket = ticket.linked_tickets && ticket.linked_tickets.length > 0;
            
            if (isParentTicket) {
                // For parent merged tickets, show "Send and Close Ticket" button
                html += '<button type="submit" class="btn-submit" id="sendAndCloseBtn" data-ticket-id="' + escapeHtml(ticket.id) + '" style="margin-top: 10px; background: ' + (isClosed ? '#ccc' : '#e74c3c') + '; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: ' + (isClosed ? 'not-allowed' : 'pointer') + '; font-weight: 600; opacity: ' + (isClosed ? '0.6' : '1') + ';" ' + (isClosed ? 'disabled' : '') + '>📩 Send and Close Ticket</button>';
            } else {
                // For regular tickets, show normal Send Reply button
                html += '<button type="submit" class="btn-submit" style="margin-top: 10px; background: ' + (isClosed ? '#ccc' : '#006100') + '; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: ' + (isClosed ? 'not-allowed' : 'pointer') + '; font-weight: 600; opacity: ' + (isClosed ? '0.6' : '1') + ';" ' + (isClosed ? 'disabled' : '') + '>Send Reply</button>';
            }
            
            html += '</form>';
            html += '</div>';
            
            // Add action buttons
            html += '<div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0; display: flex; gap: 10px; justify-content: space-between; flex-wrap: wrap;">';
            
            // Anonymization buttons on the left (replaces Export Report)
            if (userCanAnonymize) {
                // Check if ticket is anonymized (handle both boolean and string values)
                const isAnonymized = ticket.is_anonymized == 1 || ticket.is_anonymized === true || ticket.is_anonymized === '1';
                const isClosed = ticket.status === 'closed' || ticket.status === 'resolved';
                
                if (isAnonymized) {
                    // Show restore button for anonymized tickets
                    html += '<button onclick="restoreTicketFromModal(' + escapeHtml(ticket.id) + ')" class="btn-submit" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">↩️ Restore Data</button>';
                } else if (isClosed) {
                    // Show anonymize button only for closed/resolved tickets
                    html += '<button onclick="anonymizeTicketFromModal(' + escapeHtml(ticket.id) + ')" class="btn-submit" style="background: #006100; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">🔒 Anonymize Ticket</button>';
                } else {
                    // Show disabled message for non-closed tickets
                    html += '<div style="color: #999; font-size: 12px; font-style: italic;">Anonymization only available for closed tickets</div>';
                }
            } else {
                html += '<div></div>'; // Empty div for spacing
            }
            
            // Action buttons on the right
            html += '<div style="display: flex; gap: 10px; flex-wrap: wrap;">';
            
            // Check if ticket is assigned to an agent
            if (ticket.assigned_to) {
                html += '<button id="assignBtn_' + escapeHtml(ticket.id) + '" onclick="unassignTicket(' + escapeHtml(ticket.id) + ')" class="btn-submit" style="background: #f39c12; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">👤 Unassign</button>';
            } else {
                html += '<button id="assignBtn_' + escapeHtml(ticket.id) + '" onclick="openAssignModal(' + escapeHtml(ticket.id) + ')" class="btn-submit" style="background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">👤 Assign to Agent</button>';
            }
            
            // Show Reopen button for closed tickets (both parent merged and regular)
            if (ticket.status === 'closed' || ticket.status === 'resolved') {
                html += '<button onclick="reopenTicket(' + escapeHtml(ticket.id) + ')" class="btn-submit" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">🔄 Reopen Ticket</button>';
            }
            
            // Show Close button only for non-parent tickets that are not closed
            if (!isParentTicket && ticket.status !== 'closed' && ticket.status !== 'resolved') {
                html += '<button id="closeBtn_' + escapeHtml(ticket.id) + '" onclick="closeTicket(' + escapeHtml(ticket.id) + ')" class="btn-submit" style="background: #e74c3c; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">Close Ticket</button>';
            }
            
            html += '</div>';
            html += '</div>';
            
            html += '</div>';
            
            modalBody.innerHTML = html;
            
            // Load canned responses
            loadCannedResponses(ticket.department_id);
            
            // Ensure TinyMCE is available (using external loader with CDN → local fallback)
            ensureTinyMCE(function() {
                // Remove existing instance if it exists
                if (window.tinymce && tinymce.get && tinymce.get('reply_message')) {
                    tinymce.get('reply_message').remove();
                }

                // Initialize new instance
                setTimeout(function() {
                    if (!window.tinymce) return;
                    tinymce.init({
                        selector: '#reply_message',
                        height: 200,
                        menubar: false,
                        plugins: ['lists', 'link', 'code', 'table'],
                        toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link | code',
                        content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; }',
                        branding: false,
                        statusbar: false
                    });
                }, 100);

                // Attach form submit handler
                var replyFormEl = document.getElementById('replyForm');
                if (replyFormEl) replyFormEl.addEventListener('submit', submitReply);
            });
        }
        
        function submitReply(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            
            // Find submit button and disable it with loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner"></span> Sending...';
            submitBtn.style.opacity = '0.7';
            submitBtn.style.cursor = 'not-allowed';
            
            // Get content from TinyMCE (if loaded) and add to FormData
            var editor = null;
            if (window.tinymce && typeof tinymce.get === 'function') {
                try { editor = tinymce.get('reply_message'); } catch (e) { editor = null; }
            }
            if (editor) {
                formData.set('message', editor.getContent());
            }
            
            // Check if the submit button is "Send and Close"
            const sendAndCloseBtn = document.getElementById('sendAndCloseBtn');
            const shouldCloseTicket = sendAndCloseBtn !== null;
            const ticketId = formData.get('ticket_id');
            
            fetch('<?php echo APP_URL; ?>add-reply', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(response => response.text())
            .then(data => {
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
                
                // Show success message
                const replyForm = document.getElementById('replyForm');
                const successMsg = document.createElement('div');
                successMsg.style.cssText = 'background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 10px;';
                successMsg.textContent = shouldCloseTicket ? '✅ Reply sent! Closing ticket...' : '✅ Reply sent successfully!';
                replyForm.parentNode.insertBefore(successMsg, replyForm);
                
                // Clear form and TinyMCE
                form.reset();
                if (editor) {
                    editor.setContent('');
                }
                
                // If "Send and Close" was clicked, close the ticket
                if (shouldCloseTicket) {
                    setTimeout(() => {
                        closeTicket(ticketId);
                    }, 500);
                } else {
                    // Reload ticket modal after 1 second using openTicketModalById to fetch fresh data
                    setTimeout(() => {
                        openTicketModalById(ticketId);
                    }, 1000);
                }
            })
            .catch(error => {
                // Re-enable button on error
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
                
                alert('Error sending reply: ' + error);
            });
        }

        function closeTicket(ticketId) {
            if (!confirm('Are you sure you want to close this ticket?')) {
                return;
            }

            // Get the close button and show spinner
            const closeBtn = document.getElementById('closeBtn_' + ticketId);
            let originalBtnText = '';
            if (closeBtn) {
                originalBtnText = closeBtn.innerHTML;
                closeBtn.disabled = true;
                closeBtn.innerHTML = '<span class="spinner"></span> Closing...';
                closeBtn.style.opacity = '0.7';
                closeBtn.style.cursor = 'not-allowed';
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('csrf_token', window.csrfToken);

            fetch('<?php echo APP_URL; ?>admin-close-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Ticket closed successfully!');
                    location.reload();
                } else {
                    // Restore button on error
                    if (closeBtn) {
                        closeBtn.disabled = false;
                        closeBtn.innerHTML = originalBtnText;
                        closeBtn.style.opacity = '1';
                        closeBtn.style.cursor = 'pointer';
                    }
                    alert('Error: ' + (data.message || 'Failed to close ticket'));
                }
            })
            .catch(error => {
                console.error('Error closing ticket:', error);
                // Restore button on error
                if (closeBtn) {
                    closeBtn.disabled = false;
                    closeBtn.innerHTML = originalBtnText;
                    closeBtn.style.opacity = '1';
                    closeBtn.style.cursor = 'pointer';
                }
                alert('Error: Failed to close ticket');
            });
        }

        function reopenTicket(ticketId) {
            if (!confirm('Are you sure you want to reopen this ticket?')) {
                return;
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('csrf_token', window.csrfToken);

            fetch('<?php echo APP_URL; ?>admin-reopen-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Ticket reopened successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to reopen ticket'));
                }
            })
            .catch(error => {
                console.error('Error reopening ticket:', error);
                alert('Error: Failed to reopen ticket');
            });
        }

        function openAssignModal(ticketId) {
            // Fetch list of agents
            fetch('<?php echo APP_URL; ?>admin/get-agents')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.agents) {
                    showAssignmentDialog(ticketId, data.agents);
                } else {
                    alert('Error: Could not load agents list');
                }
            })
            .catch(error => {
                console.error('Error fetching agents:', error);
                alert('Error: Failed to load agents');
            });
        }

        function showAssignmentDialog(ticketId, agents) {
            let html = '<div id="assignmentDialog" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); z-index: 2000; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 90%; max-width: 400px;">';
            html += '<h3 style="margin-bottom: 15px; color: #333;">Assign Ticket to Agent</h3>';
            html += '<div style="max-height: 300px; overflow-y: auto; border: 1px solid #ddd; border-radius: 5px;">';
            
            agents.forEach(agent => {
                html += '<div onclick="assignTicketToAgent(' + ticketId + ', ' + agent.id + ')" style="padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background=\'#f5f5f5\'" onmouseout="this.style.background=\'transparent\'">';
                html += '<div style="font-weight: 600; color: #333;">' + escapeHtml(agent.firstname + ' ' + agent.lastname) + '</div>';
                html += '<div style="font-size: 12px; color: #777;">' + escapeHtml(agent.email) + '</div>';
                html += '</div>';
            });
            
            html += '</div>';
            html += '<div style="margin-top: 15px; display: flex; gap: 10px; justify-content: flex-end;">';
            html += '<button onclick="closeAssignmentDialog()" style="background: #95a5a6; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Cancel</button>';
            html += '</div>';
            html += '</div>';
            
            // Add overlay
            let overlay = document.createElement('div');
            overlay.id = 'assignmentOverlay';
            overlay.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1999;';
            overlay.onclick = closeAssignmentDialog;
            document.body.appendChild(overlay);
            
            // Add dialog
            let dialog = document.createElement('div');
            dialog.innerHTML = html;
            document.body.appendChild(dialog.firstChild);
        }

        function closeAssignmentDialog() {
            const dialog = document.getElementById('assignmentDialog');
            const overlay = document.getElementById('assignmentOverlay');
            if (dialog) dialog.remove();
            if (overlay) overlay.remove();
        }

        function assignTicketToAgent(ticketId, agentId) {
            // Get the assign button and show spinner
            const assignBtn = document.getElementById('assignBtn_' + ticketId);
            let originalBtnText = '';
            if (assignBtn) {
                originalBtnText = assignBtn.innerHTML;
                assignBtn.disabled = true;
                assignBtn.innerHTML = '<span class="spinner"></span> Assigning...';
                assignBtn.style.opacity = '0.7';
                assignBtn.style.cursor = 'not-allowed';
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('agent_id', agentId);

            fetch('<?php echo APP_URL; ?>admin/assign-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Ticket assigned successfully!');
                    closeAssignmentDialog();
                    location.reload();
                } else {
                    // Restore button on error
                    if (assignBtn) {
                        assignBtn.disabled = false;
                        assignBtn.innerHTML = originalBtnText;
                        assignBtn.style.opacity = '1';
                        assignBtn.style.cursor = 'pointer';
                    }
                    alert('Error: ' + (data.message || 'Failed to assign ticket'));
                }
            })
            .catch(error => {
                console.error('Error assigning ticket:', error);
                // Restore button on error
                if (assignBtn) {
                    assignBtn.disabled = false;
                    assignBtn.innerHTML = originalBtnText;
                    assignBtn.style.opacity = '1';
                    assignBtn.style.cursor = 'pointer';
                }
                alert('Error: Failed to assign ticket');
            });
        }

        function unassignTicket(ticketId) {
            if (!confirm('Are you sure you want to unassign this ticket?')) {
                return;
            }

            // Get the assign button and show spinner
            const assignBtn = document.getElementById('assignBtn_' + ticketId);
            let originalBtnText = '';
            if (assignBtn) {
                originalBtnText = assignBtn.innerHTML;
                assignBtn.disabled = true;
                assignBtn.innerHTML = '<span class="spinner"></span> Unassigning...';
                assignBtn.style.opacity = '0.7';
                assignBtn.style.cursor = 'not-allowed';
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);

            fetch('<?php echo APP_URL; ?>admin/unassign-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Ticket unassigned successfully!');
                    location.reload();
                } else {
                    // Restore button on error
                    if (assignBtn) {
                        assignBtn.disabled = false;
                        assignBtn.innerHTML = originalBtnText;
                        assignBtn.style.opacity = '1';
                        assignBtn.style.cursor = 'pointer';
                    }
                    alert('Error: ' + (data.message || 'Failed to unassign ticket'));
                }
            })
            .catch(error => {
                console.error('Error unassigning ticket:', error);
                // Restore button on error
                if (assignBtn) {
                    assignBtn.disabled = false;
                    assignBtn.innerHTML = originalBtnText;
                    assignBtn.style.opacity = '1';
                    assignBtn.style.cursor = 'pointer';
                }
                alert('Error: Failed to unassign ticket');
            });
        }

        function closeTicketModal() {
            document.getElementById('ticketModal').style.display = 'none';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('ticketModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.toString().replace(/[&<>"']/g, m => map[m]);
        }

        function capitalizeWords(str) {
            return str.split(' ').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            
            try {
                // Assume dates from database are in UTC
                const date = new Date(dateString + ' UTC');
                const options = { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric', 
                    hour: '2-digit', 
                    minute: '2-digit',
                    hour12: true
                };
                return date.toLocaleString('en-US', options);
            } catch (e) {
                return dateString;
            }
        }

        // Format file size for display
        function formatFileSize(bytes) {
            if (!bytes || bytes === 0) return '0 bytes';
            
            if (bytes >= 1073741824) {
                return (bytes / 1073741824).toFixed(2) + ' GB';
            } else if (bytes >= 1048576) {
                return (bytes / 1048576).toFixed(2) + ' MB';
            } else if (bytes >= 1024) {
                return (bytes / 1024).toFixed(2) + ' KB';
            } else {
                return bytes + ' bytes';
            }
        }

        // Get file icon based on file type
        function getFileIcon(fileType) {
            const imageTypes = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (imageTypes.includes(fileType.toLowerCase())) {
                return 'fa-image';
            } else if (fileType.toLowerCase() === 'pdf') {
                return 'fa-file-pdf';
            }
            
            return 'fa-file';
        }

        function viewAttachment(attachmentId, fileName, fileType) {
            const modal = document.createElement('div');
            modal.className = 'modal-overlay';
            modal.id = 'attachmentViewerModal';

            const ext = (fileType || '').toLowerCase();
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(ext);
            const isPdf = ext === 'pdf';

            let bodyContent = '';
            if (isImage) {
                bodyContent = '<img src="<?php echo APP_URL; ?>view-attachment?id=' + attachmentId + '" style="max-width: 100%; max-height: 70vh; display: block; margin: 0 auto; border-radius: 6px; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">';
            } else if (isPdf) {
                bodyContent = '<iframe src="<?php echo APP_URL; ?>view-attachment?id=' + attachmentId + '" style="width: 100%; height: 70vh; border: 1px solid #dee2e6; border-radius: 6px;"></iframe>';
            } else {
                bodyContent = '<div style="text-align: center; padding: 50px 20px; color: #666;">'
                    + '<i class="fas fa-file" style="font-size: 48px; color: #ccc; margin-bottom: 15px; display: block;"></i>'
                    + '<p style="font-size: 15px; margin-bottom: 20px;">Preview is not available for this file type.</p>'
                    + '<a href="<?php echo APP_URL; ?>download-attachment?id=' + attachmentId + '" '
                    + 'style="display: inline-block; padding: 10px 24px; background: #0d6efd; color: white; border-radius: 6px; text-decoration: none; font-weight: 600;">'
                    + '<i class="fas fa-download"></i> Download File</a></div>';
            }

            modal.innerHTML = '<div class="modal-content" style="max-width: 900px; max-height: 90vh; padding: 0; overflow: hidden; pointer-events: auto;">'
                + '<div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; background: #f8f9fa; border-bottom: 1px solid #e9ecef;">'
                + '<span style="font-size: 14px; font-weight: 600; color: #333; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 80%;"><i class="fas ' + getFileIcon(ext) + '" style="margin-right: 8px;"></i>' + escapeHtml(fileName) + '</span>'
                + '<div style="display: flex; gap: 6px; align-items: center;">'
                + (isImage || isPdf ? '<a href="<?php echo APP_URL; ?>view-attachment?id=' + attachmentId + '" target="_blank" title="Open in new tab" style="font-size: 12px; padding: 5px 10px; background: white; border: 1px solid #dee2e6; color: #495057; border-radius: 4px; text-decoration: none; cursor: pointer;"><i class="fas fa-external-link-alt"></i>Open in new tab</a>' : '')
                + '<a href="<?php echo APP_URL; ?>download-attachment?id=' + attachmentId + '" title="Download" style="font-size: 12px; padding: 5px 10px; background: white; border: 1px solid #dee2e6; color: #495057; border-radius: 4px; text-decoration: none; cursor: pointer;"><i class="fas fa-download"></i>Download</a>'
                + '<button onclick="document.getElementById(\'attachmentViewerModal\').remove();" style="background: #dc3545; border: none; color: white; width: 28px; height: 28px; border-radius: 4px; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center;">&times;</button>'
                + '</div></div>'
                + '<div style="padding: 16px; overflow-y: auto; max-height: calc(90vh - 56px); background: ' + (isImage ? '#f0f0f0' : '#fff') + ';">'
                + bodyContent + '</div></div>';

            modal.addEventListener('click', function(e) {
                if (e.target === modal) modal.remove();
            });
            modal.style.pointerEvents = 'auto';
            document.body.appendChild(modal);
        }

        // Checkbox functionality for bulk delete
        function toggleSelectAll(checkbox) {
            const allCheckboxes = document.querySelectorAll('.ticket-checkbox');
            allCheckboxes.forEach(cb => cb.checked = checkbox.checked);
            updateDeleteButton();
        }

        // updateDeleteButton function is now defined in the merge section below

        function deleteSelected() {
            const selectedCheckboxes = document.querySelectorAll('.ticket-checkbox:checked');
            const ticketIds = Array.from(selectedCheckboxes).map(cb => cb.value);
            
            if (ticketIds.length === 0) {
                alert('Please select at least one ticket to delete');
                return;
            }

            if (!confirm('Are you sure you want to delete ' + ticketIds.length + ' ticket(s)? This action cannot be undone.')) {
                return;
            }

            const formData = new FormData();
            formData.append('ticket_ids', JSON.stringify(ticketIds));
            formData.append('csrf_token', window.csrfToken);

            fetch('<?php echo APP_URL; ?>admin-delete-tickets', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Ticket(s) deleted successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete tickets'));
                }
            })
            .catch(error => {
                console.error('Error deleting tickets:', error);
                alert('Error: Failed to delete tickets');
            });
        }

        // Create Ticket Modal Functions
        function openCreateTicketModal() {
            // Fetch help topics based on user role
            fetch('<?php echo APP_URL; ?>admin/get-help-topics-for-user')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showCreateTicketModal(data.helpTopics);
                    } else {
                        alert('Error loading help topics');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading help topics');
                });
        }

        function showCreateTicketModal(helpTopics) {
            const modal = document.createElement('div');
            modal.className = 'modal-overlay';
            modal.style.pointerEvents = 'auto'; // Ensure pointer events work
            modal.innerHTML = `
                <div class="modal-content" style="max-width: 650px; max-height: 90vh; overflow-y: auto;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #006100 0%, #2d7d2d 100%); color: white; padding: 25px 30px; margin: -30px -30px 30px -30px; border-radius: 10px 10px 0 0;">
                        <h2 style="margin: 0; color: white; font-size: 24px; font-weight: 600;">✉️ Create New Ticket</h2>
                        <button onclick="closeCreateTicketModal()" style="background: rgba(255,255,255,0.2); border: none; font-size: 28px; cursor: pointer; color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">&times;</button>
                    </div>
                    <form id="createTicketForm" onsubmit="submitCreateTicket(event)" style="padding: 0 5px; pointer-events: auto;">
                        <?php echo CSRFHelper::getTokenField(); ?>
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">�📝 Subject *</label>
                            <input type="text" name="title" required placeholder="Enter ticket subject" style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; transition: all 0.3s; font-family: 'Montserrat', Tahoma, Geneva, Verdana, sans-serif; pointer-events: auto;" onfocus="this.style.borderColor='#006100'; this.style.boxShadow='0 0 0 3px rgba(102,126,234,0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                        </div>
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">🏷️ Help Topic *</label>
                            <select name="help_topic" required style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; background: white; transition: all 0.3s; font-family: 'Montserrat', Tahoma, Geneva, Verdana, sans-serif; cursor: pointer; pointer-events: auto;" onfocus="this.style.borderColor='#006100'; this.style.boxShadow='0 0 0 3px rgba(102,126,234,0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                                <option value="">Select a help topic</option>
                                ${helpTopics.map(topic => `<option value="${topic.id}">${topic.name}</option>`).join('')}
                            </select>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">⚡ Priority *</label>
                            <select name="priority" required style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; background: white; transition: all 0.3s; font-family: 'Montserrat', Tahoma, Geneva, Verdana, sans-serif; cursor: pointer; pointer-events: auto;" onfocus="this.style.borderColor='#006100'; this.style.boxShadow='0 0 0 3px rgba(102,126,234,0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                                <option value="low">🟢 Low</option>
                                <option value="medium" selected>🟡 Medium</option>
                                <option value="high">🟠 High</option>
                                <option value="urgent">🔴 Urgent</option>
                            </select>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px;">💬 Description *</label>
                            <textarea name="message" required rows="7" placeholder="Describe your issue in detail..." style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; resize: vertical; font-family: 'Montserrat', Tahoma, Geneva, Verdana, sans-serif; transition: all 0.3s; line-height: 1.5; pointer-events: auto;" onfocus="this.style.borderColor='#006100'; this.style.boxShadow='0 0 0 3px rgba(102,126,234,0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'"></textarea>
                        </div>
                        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
                            <button type="button" onclick="closeCreateTicketModal()" style="padding: 12px 28px; border: 2px solid #e0e0e0; background: white; border-radius: 8px; cursor: pointer; font-weight: 600; color: #666; font-size: 15px; transition: all 0.3s; font-family: 'Montserrat', Tahoma, Geneva, Verdana, sans-serif;" onmouseover="this.style.background='#f5f5f5'; this.style.borderColor='#ccc'" onmouseout="this.style.background='white'; this.style.borderColor='#e0e0e0'">Cancel</button>
                            <button type="submit" style="padding: 12px 28px; border: none; background: linear-gradient(135deg, #006100 0%, #2d7d2d 100%); color: white; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 15px; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0, 97, 0, 0.3); font-family: 'Montserrat', Tahoma, Geneva, Verdana, sans-serif;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0, 97, 0, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0, 97, 0, 0.3)'">✓ Create Ticket</button>
                        </div>
                    </form>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closeCreateTicketModal() {
            const modal = document.querySelector('.modal-overlay');
            if (modal) {
                modal.remove();
            }
        }

        function submitCreateTicket(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);

            fetch('<?php echo APP_URL; ?>create-ticket', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => {
                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }
                
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    return response.text();
                }
            })
            .then(data => {
                if (typeof data === 'object' && data.success === false) {
                    // Handle validation errors
                    alert('Error creating ticket: ' + (data.errors ? data.errors.join(', ') : 'Unknown error'));
                } else {
                    // Success
                    closeCreateTicketModal();
                    alert('Ticket created successfully!');
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating ticket');
            });
        }

        // ============================================
        // TICKET MERGE FUNCTIONALITY
        // ============================================

        // Update both delete and merge buttons
        function updateDeleteButton() {
            const selectedCheckboxes = document.querySelectorAll('.ticket-checkbox:checked');
            const deleteBtn = document.getElementById('deleteSelectedBtn');
            const mergeBtn = document.getElementById('mergeSelectedBtn');
            
            if (selectedCheckboxes.length > 0) {
                deleteBtn.style.display = 'inline-block';
                deleteBtn.textContent = '🗑️ Delete Selected (' + selectedCheckboxes.length + ')';
                
                // Show merge/unmerge button only if 2 or more tickets selected
                if (selectedCheckboxes.length >= 2) {
                    // Check if any selected tickets are already merged
                    const ticketIds = Array.from(selectedCheckboxes).map(cb => parseInt(cb.value));
                    const isMerged = checkIfTicketsMerged(ticketIds); if (isMerged) { mergeBtn.style.display = "inline-block"; mergeBtn.textContent = " Unmerge " + selectedCheckboxes.length + " Tickets"; mergeBtn.onclick = openUnmergeConfirmation; mergeBtn.style.background = "#e67e22"; } else { mergeBtn.style.display = "inline-block"; mergeBtn.textContent = " Merge " + selectedCheckboxes.length + " Tickets"; mergeBtn.onclick = openMergeModal; mergeBtn.style.background = "#3498db"; }
                } else if (selectedCheckboxes.length === 1) {
                    // If only 1 ticket selected, check if it's merged and show unmerge option
                    const ticketId = parseInt(selectedCheckboxes[0].value);
                    const isMerged = checkIfTicketsMerged([ticketId]);
                    
                    if (isMerged) {
                        mergeBtn.style.display = 'inline-block';
                        mergeBtn.textContent = '🔓 Unmerge Ticket';
                        mergeBtn.onclick = openUnmergeConfirmation;
                        mergeBtn.style.background = '#e67e22';
                    } else {
                        mergeBtn.style.display = 'none';
                    }
                } else {
                    mergeBtn.style.display = 'none';
                }
            } else {
                deleteBtn.style.display = 'none';
                mergeBtn.style.display = 'none';
            }
        }

        // Check if tickets are part of a merge (synchronous version)
        function checkIfTicketsMerged(ticketIds) {
            // Check the ticket rows in the DOM for merge indicators
            for (let ticketId of ticketIds) {
                const checkbox = document.querySelector(`.ticket-checkbox[value="${ticketId}"]`);
                if (checkbox) {
                    const row = checkbox.closest('tr');
                    // Check if row has merged data attribute (set when rendering)
                    if (row.dataset.merged === 'true' || row.dataset.isParent === 'true') {
                        return true;
                    }
                }
            }
            
            return false;
        }

        function openUnmergeConfirmation() {
            const selectedCheckboxes = document.querySelectorAll('.ticket-checkbox:checked');
            const ticketIds = Array.from(selectedCheckboxes).map(cb => cb.value);
            
            if (ticketIds.length === 0) {
                alert('Please select at least 1 ticket to unmerge');
                return;
            }

            if (!confirm('Are you sure you want to unmerge the selected ticket(s)? This will remove all merge relationships and make them independent tickets again.')) {
                return;
            }

            // Perform unmerge
            const formData = new FormData();
            formData.append('ticket_ids', ticketIds.join(','));
            formData.append('csrf_token', window.csrfToken);

            fetch('<?php echo APP_URL; ?>admin/unmerge-tickets', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Tickets unmerged successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to unmerge tickets'));
                }
            })
            .catch(error => {
                console.error('Error unmerging tickets:', error);
                alert('Error: Failed to unmerge tickets');
            });
        }

        function openMergeModal() {
            const selectedCheckboxes = document.querySelectorAll('.ticket-checkbox:checked');
            const ticketIds = Array.from(selectedCheckboxes).map(cb => cb.value);
            
            if (ticketIds.length < 2) {
                alert('Please select at least 2 tickets to merge');
                return;
            }

            // Populate selected tickets list
            const selectedList = document.getElementById('selectedTicketsList');
            selectedList.innerHTML = '';
            
            selectedCheckboxes.forEach((checkbox, index) => {
                const row = checkbox.closest('tr');
                const ticketNumber = row.querySelector('td:nth-child(2)').textContent;
                const title = row.querySelector('td:nth-child(3)').textContent;
                const ticketId = checkbox.value;
                
                const li = document.createElement('li');
                li.style.cssText = 'padding: 8px; margin-bottom: 5px; background: #f8f9fa; border-radius: 4px; border-left: 4px solid ' + (index === 0 ? '#3498db' : '#ddd') + ';';
                li.innerHTML = `
                    ${index === 0 ? '<strong>📌 MAIN TICKET:</strong> ' : ''}<strong>${ticketNumber}</strong>: ${title}
                `;
                selectedList.appendChild(li);
            });

            // Store ticket IDs
            document.getElementById('mergeTicketIds').value = ticketIds.join(',');
            
            // Show modal
            document.getElementById('mergeModal').style.display = 'block';
        }

        function closeMergeModal() {
            document.getElementById('mergeModal').style.display = 'none';
            document.getElementById('mergeForm').reset();
        }

        function submitMerge(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            
            if (!confirm('Are you sure you want to link these tickets? The first ticket will be the main ticket. Replies sent to the main ticket will automatically be sent to all linked tickets. All tickets will remain open.')) {
                return;
            }

            fetch('<?php echo APP_URL; ?>admin/merge-tickets', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Tickets linked successfully!');
                    location.reload();
                } else {
                    alert(data.message || 'Error linking tickets');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error linking tickets');
            });
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const mergeModal = document.getElementById('mergeModal');
            const closedDropdownMenu = document.getElementById('closedDropdownMenu');
            
            if (event.target === mergeModal) {
                closeMergeModal();
            }
            
            // Close dropdown when clicking outside
            if (closedDropdownMenu && !event.target.closest('.filter-tab[data-filter="closed"]') && !event.target.closest('#closedDropdownMenu')) {
                closedDropdownMenu.style.display = 'none';
            }
        }

        // Toggle the closed tickets dropdown menu
        function toggleClosedDropdown(event) {
            event.stopPropagation();
            const dropdownMenu = document.getElementById('closedDropdownMenu');
            const closedTab = event.currentTarget;
            const filterTabs = document.querySelectorAll('.filter-tab');
            const isCurrentlyVisible = dropdownMenu.style.display === 'block';
            
            // Activate the Closed tab
            filterTabs.forEach(tab => {
                if (tab.dataset.filter === 'closed') {
                    tab.classList.add('active');
                    tab.style.borderBottom = '3px solid #006100';
                    tab.style.color = '#006100';
                } else {
                    tab.classList.remove('active');
                    tab.style.borderBottom = '3px solid transparent';
                    tab.style.color = '#666';
                }
            });
            
            // Toggle dropdown visibility
            if (isCurrentlyVisible) {
                dropdownMenu.style.display = 'none';
            } else {
                dropdownMenu.style.display = 'block';
                // Show all closed tickets when opening dropdown
                filterClosedByTime('all', true); // Pass true to keep dropdown open
            }
        }

        // Filter tickets by status
        function filterTickets(status) {
            const ticketRows = document.querySelectorAll('.ticket-row');
            const ticketCards = document.querySelectorAll('.ticket-card');
            const filterTabs = document.querySelectorAll('.filter-tab');
            const closedDropdownMenu = document.getElementById('closedDropdownMenu');
            
            // Hide the dropdown menu if switching away from closed
            if (closedDropdownMenu) {
                closedDropdownMenu.style.display = 'none';
            }
            
            // Update active tab
            filterTabs.forEach(tab => {
                if (tab.dataset.filter === status) {
                    tab.classList.add('active');
                    tab.style.borderBottom = '3px solid #006100';
                    tab.style.color = '#006100';
                } else {
                    tab.classList.remove('active');
                    tab.style.borderBottom = '3px solid transparent';
                    tab.style.color = '#666';
                }
            });
            
            // Filter rows and cards
            let visibleCount = 0;
            
            // Filter table rows
            ticketRows.forEach(row => {
                if (status === 'all') {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    if (row.dataset.filterStatus === status) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
            
            // Filter mobile cards
            ticketCards.forEach(card => {
                if (status === 'all') {
                    card.style.display = '';
                } else {
                    if (card.dataset.filterStatus === status) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
            
            // Show "no tickets" message if no tickets visible
            // Match the breakpoint from mobile-responsive.css (1025px)
            const isDesktop = window.innerWidth >= 1025;
            
            if (isDesktop) {
                // Desktop: manage table tbody empty state
                const tbody = document.querySelector('tbody');
                const existingNoTickets = tbody.querySelector('.no-tickets-message');
                if (existingNoTickets) {
                    existingNoTickets.remove();
                }
                
                if (visibleCount === 0) {
                    const noTicketsRow = document.createElement('tr');
                    noTicketsRow.className = 'no-tickets-message';
                    noTicketsRow.innerHTML = `
                        <td colspan="<?php echo (Auth::isSuperAdmin() || Auth::isDepartmentManager()) ? '10' : '9'; ?>" style="text-align: center; padding: 40px; color: #666;">
                            <div style="font-size: 48px; margin-bottom: 15px;">📭</div>
                            <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No ${status.charAt(0).toUpperCase() + status.slice(1)} Tickets</div>
                            <div style="font-size: 14px; color: #999;">There are no ${status} tickets to display.</div>
                        </td>
                    `;
                    tbody.appendChild(noTicketsRow);
                }
            } else {
                // Mobile: manage mobile cards empty state
                const mobileContainer = document.querySelector('.tickets-mobile');
                const existingNoTickets = mobileContainer ? mobileContainer.querySelector('.mobile-empty-state') : null;
                if (existingNoTickets) {
                    existingNoTickets.remove();
                }
                
                if (visibleCount === 0 && mobileContainer) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'mobile-empty-state';
                    emptyState.style.cssText = 'text-align: center; padding: 40px 20px; color: #666;';
                    emptyState.innerHTML = `
                        <div style="font-size: 48px; margin-bottom: 15px;">📭</div>
                        <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No ${status.charAt(0).toUpperCase() + status.slice(1)} Tickets</div>
                        <div style="font-size: 14px; color: #999;">There are no ${status} tickets to display.</div>
                    `;
                    mobileContainer.appendChild(emptyState);
                }
            }
        }

        // Update ticket counts on page load
        document.addEventListener('DOMContentLoaded', function() {
            const ticketRows = document.querySelectorAll('.ticket-row');
            let openCount = 0;
            let closedCount = 0;
            
            ticketRows.forEach(row => {
                if (row.dataset.filterStatus === 'open') {
                    openCount++;
                } else if (row.dataset.filterStatus === 'closed') {
                    closedCount++;
                }
            });
            
            document.getElementById('count-open').textContent = `(${openCount})`;
            document.getElementById('count-closed').textContent = `(${closedCount})`;
        });

        // Filter closed tickets by time period
        function filterClosedByTime(timePeriod, keepDropdownOpen = false) {
            const ticketRows = document.querySelectorAll('.ticket-row');
            const ticketCards = document.querySelectorAll('.ticket-card');
            const closedDropdownMenu = document.getElementById('closedDropdownMenu');
            const now = new Date();
            let visibleCount = 0;
            
            // Close the dropdown menu after selection (unless we want to keep it open)
            if (closedDropdownMenu && !keepDropdownOpen) {
                closedDropdownMenu.style.display = 'none';
            }
            
            // Calculate date ranges
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            
            const thisWeekStart = new Date(today);
            thisWeekStart.setDate(today.getDate() - today.getDay()); // Start of week (Sunday)
            
            const thisMonthStart = new Date(now.getFullYear(), now.getMonth(), 1);
            
            const currentQuarter = Math.floor(now.getMonth() / 3);
            const thisQuarterStart = new Date(now.getFullYear(), currentQuarter * 3, 1);
            
            const thisYearStart = new Date(now.getFullYear(), 0, 1);
            
            // Filter table rows
            ticketRows.forEach(row => {
                const filterStatus = row.dataset.filterStatus;
                const closedDateStr = row.dataset.closedDate;
                
                // Only process closed tickets
                if (filterStatus !== 'closed') {
                    row.style.display = 'none';
                    return;
                }
                
                // Show all closed tickets if "all" is selected
                if (timePeriod === 'all') {
                    row.style.display = '';
                    visibleCount++;
                    return;
                }
                
                // Parse the closed date
                if (!closedDateStr) {
                    row.style.display = 'none';
                    return;
                }
                
                const closedDate = new Date(closedDateStr);
                let shouldShow = false;
                
                switch(timePeriod) {
                    case 'today':
                        shouldShow = closedDate >= today;
                        break;
                    case 'yesterday':
                        shouldShow = closedDate >= yesterday && closedDate < today;
                        break;
                    case 'this_week':
                        shouldShow = closedDate >= thisWeekStart;
                        break;
                    case 'this_month':
                        shouldShow = closedDate >= thisMonthStart;
                        break;
                    case 'this_quarter':
                        shouldShow = closedDate >= thisQuarterStart;
                        break;
                    case 'this_year':
                        shouldShow = closedDate >= thisYearStart;
                        break;
                }
                
                if (shouldShow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Filter mobile cards
            ticketCards.forEach(card => {
                const filterStatus = card.dataset.filterStatus;
                const closedDateStr = card.dataset.closedDate;
                
                // Only process closed tickets
                if (filterStatus !== 'closed') {
                    card.style.display = 'none';
                    return;
                }
                
                // Show all closed tickets if "all" is selected
                if (timePeriod === 'all') {
                    card.style.display = '';
                    return;
                }
                
                // Parse the closed date
                if (!closedDateStr) {
                    card.style.display = 'none';
                    return;
                }
                
                const closedDate = new Date(closedDateStr);
                let shouldShow = false;
                
                switch(timePeriod) {
                    case 'today':
                        shouldShow = closedDate >= today;
                        break;
                    case 'yesterday':
                        shouldShow = closedDate >= yesterday && closedDate < today;
                        break;
                    case 'this_week':
                        shouldShow = closedDate >= thisWeekStart;
                        break;
                    case 'this_month':
                        shouldShow = closedDate >= thisMonthStart;
                        break;
                    case 'this_quarter':
                        shouldShow = closedDate >= thisQuarterStart;
                        break;
                    case 'this_year':
                        shouldShow = closedDate >= thisYearStart;
                        break;
                }
                
                if (shouldShow) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show "no tickets" message if needed
            // Match the breakpoint from mobile-responsive.css (1025px)
            const isDesktop = window.innerWidth >= 1025;
            
            if (isDesktop) {
                // Desktop: manage table tbody empty state
                const tbody = document.querySelector('tbody');
                const existingNoTickets = tbody.querySelector('.no-tickets-message');
                if (existingNoTickets) {
                    existingNoTickets.remove();
                }
                
                if (visibleCount === 0) {
                    const noTicketsRow = document.createElement('tr');
                    noTicketsRow.className = 'no-tickets-message';
                    const timePeriodText = timePeriod.replace('_', ' ');
                    noTicketsRow.innerHTML = `
                        <td colspan="<?php echo (Auth::isSuperAdmin() || Auth::isDepartmentManager()) ? '10' : '9'; ?>" style="text-align: center; padding: 40px; color: #666;">
                            <div style="font-size: 48px; margin-bottom: 15px;">📭</div>
                            <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No Closed Tickets Found</div>
                            <div style="font-size: 14px; color: #999;">There are no closed tickets ${timePeriod === 'all' ? '' : 'for ' + timePeriodText} to display.</div>
                        </td>
                    `;
                    tbody.appendChild(noTicketsRow);
                }
            } else {
                // Mobile: manage mobile cards empty state
                const mobileContainer = document.querySelector('.tickets-mobile');
                const existingNoTickets = mobileContainer ? mobileContainer.querySelector('.mobile-empty-state') : null;
                if (existingNoTickets) {
                    existingNoTickets.remove();
                }
                
                if (visibleCount === 0 && mobileContainer) {
                    const timePeriodText = timePeriod.replace('_', ' ');
                    const emptyState = document.createElement('div');
                    emptyState.className = 'mobile-empty-state';
                    emptyState.style.cssText = 'text-align: center; padding: 40px 20px; color: #666;';
                    emptyState.innerHTML = `
                        <div style="font-size: 48px; margin-bottom: 15px;">📭</div>
                        <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No Closed Tickets Found</div>
                        <div style="font-size: 14px; color: #999;">There are no closed tickets ${timePeriod === 'all' ? '' : 'for ' + timePeriodText} to display.</div>
                    `;
                    mobileContainer.appendChild(emptyState);
                }
            }
        }

        // Export tickets to CSV
        function exportTickets() {
            // This is kept for backward compatibility but now called from exportToExcel
            exportToExcel();
        }

        // Toggle export dropdown menu
        function toggleExportMenu() {
            const dropdown = document.getElementById('exportDropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const exportBtn = document.getElementById('exportBtn');
            const dropdown = document.getElementById('exportDropdown');
            if (exportBtn && dropdown && !exportBtn.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Export to Excel (CSV format compatible with Excel)
        function exportToExcel() {
            // Check permissions
            if (!userCanExportAll) {
                alert('⛔ Access Denied: You do not have permission to export tickets.\n\nOnly Administrators and Department Managers can export ticket data.');
                return;
            }
            
            const ticketRows = document.querySelectorAll('.ticket-row');
            
            // CSV Headers - Added Conversation column
            let csvData = "Ticket Number,Title,User,Status,Priority,Help Topic,Department,Assigned To,Created Date,Is Merged Parent,Conversation\n";
            
            let exportCount = 0;
            
            ticketRows.forEach(row => {
                // Only export visible rows
                if (row.style.display === 'none') {
                    return;
                }
                
                const cells = row.querySelectorAll('td');
                <?php if (Auth::isSuperAdmin() || Auth::isDepartmentManager()): ?>
                const startIndex = 1; // Skip checkbox column
                <?php else: ?>
                const startIndex = 0;
                <?php endif; ?>
                
                // Extract data from cells (updated for new Assigned To column)
                const ticketNumber = cells[startIndex].textContent.trim().replace('🔗', '').trim();
                const title = cells[startIndex + 1].textContent.trim();
                const userName = cells[startIndex + 2].textContent.trim();
                const status = cells[startIndex + 3].textContent.trim();
                const priority = cells[startIndex + 4].textContent.trim();
                const helpTopic = cells[startIndex + 5].textContent.trim();
                const department = cells[startIndex + 6].textContent.trim();
                const assignedTo = cells[startIndex + 7].textContent.trim();
                const createdDate = cells[startIndex + 8].textContent.trim().replace(/\n/g, ' ');
                
                // Get additional data from data attributes
                const isMergedParent = row.dataset.isParent === 'true' ? 'Yes' : 'No';
                
                // Get replies from data attribute
                let conversationText = 'No replies yet';
                const repliesData = row.dataset.replies;
                
                if (repliesData) {
                    try {
                        const replies = JSON.parse(repliesData);
                        
                        if (replies && replies.length > 0) {
                            conversationText = replies.map(reply => {
                                const author = reply.firstname + ' ' + reply.lastname + ' (' + reply.role + ')';
                                const date = reply.created_at;
                                // Strip HTML tags from message
                                const message = reply.message.replace(/<[^>]*>/g, '').trim();
                                return `[${date}] ${author}: ${message}`;
                            }).join(' | ');
                        }
                    } catch (e) {
                        console.error('Error parsing replies:', e);
                        conversationText = 'Error reading conversation';
                    }
                }
                
                // Escape special characters for CSV
                const escapeCSV = (str) => {
                    if (str.includes(',') || str.includes('"') || str.includes('\n')) {
                        return '"' + str.replace(/"/g, '""') + '"';
                    }
                    return str;
                };
                
                // Build CSV row - Added conversation
                const row_data = [
                    escapeCSV(ticketNumber),
                    escapeCSV(title),
                    escapeCSV(userName),
                    escapeCSV(status),
                    escapeCSV(priority),
                    escapeCSV(helpTopic),
                    escapeCSV(department),
                    escapeCSV(assignedTo),
                    escapeCSV(createdDate),
                    isMergedParent,
                    escapeCSV(conversationText)
                ];
                
                csvData += row_data.join(',') + '\n';
                exportCount++;
            });
            
            if (exportCount === 0) {
                alert('No tickets to export. Please adjust your filters.');
                return;
            }
            
            // Get current filter info for filename
            const activeTab = document.querySelector('.filter-tab.active');
            const filterType = activeTab ? activeTab.dataset.filter : 'all';
            const closedTimeFilterElement = document.getElementById('closedTimeFilter');
            const closedTimeFilter = closedTimeFilterElement ? closedTimeFilterElement.value : 'all';
            
            let filename = 'tickets_export';
            if (filterType === 'closed' && closedTimeFilter !== 'all') {
                filename += '_closed_' + closedTimeFilter;
            } else {
                filename += '_' + filterType;
            }
            filename += '_' + new Date().toISOString().split('T')[0] + '.csv';
            
            // Create download link with proper encoding
            const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csvData);
            const link = document.createElement('a');
            link.setAttribute('href', csvContent);
            link.setAttribute('download', filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Show success message
            alert(`✅ Successfully exported ${exportCount} ticket(s) to ${filename}`);
            
            // Close dropdown
            document.getElementById('exportDropdown').style.display = 'none';
        }

        // Export to PDF
        function exportToPDF() {
            // Check permissions
            if (!userCanExportAll) {
                alert('⛔ Access Denied: You do not have permission to export tickets.\n\nOnly Administrators and Department Managers can export ticket data.');
                return;
            }
            
            const ticketRows = document.querySelectorAll('.ticket-row');
            let exportCount = 0;
            let ticketsData = [];
            
            ticketRows.forEach(row => {
                // Only export visible rows
                if (row.style.display === 'none') {
                    return;
                }
                
                const cells = row.querySelectorAll('td');
                <?php if (Auth::isSuperAdmin() || Auth::isDepartmentManager()): ?>
                const startIndex = 1; // Skip checkbox column
                <?php else: ?>
                const startIndex = 0;
                <?php endif; ?>
                
                // Get replies from data attribute
                let replies = [];
                const repliesData = row.dataset.replies;
                
                if (repliesData) {
                    try {
                        replies = JSON.parse(repliesData);
                    } catch (e) {
                        console.error('Error parsing replies:', e);
                    }
                }
                
                ticketsData.push({
                    ticketNumber: cells[startIndex].textContent.trim().replace('🔗', '').trim(),
                    title: cells[startIndex + 1].textContent.trim(),
                    userName: cells[startIndex + 2].textContent.trim(),
                    status: cells[startIndex + 3].textContent.trim(),
                    priority: cells[startIndex + 4].textContent.trim(),
                    helpTopic: cells[startIndex + 5].textContent.trim(),
                    department: cells[startIndex + 6].textContent.trim(),
                    assignedTo: cells[startIndex + 7].textContent.trim(),
                    createdDate: cells[startIndex + 8].textContent.trim().replace(/\n/g, ' '),
                    replies: replies
                });
                
                exportCount++;
            });
            
            if (exportCount === 0) {
                alert('No tickets to export. Please adjust your filters.');
                return;
            }
            
            // Create PDF content
            const activeTab = document.querySelector('.filter-tab.active');
            const filterType = activeTab ? activeTab.dataset.filter : 'all';
            
            let pdfContent = `
<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Tickets Export</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; text-align: center; }
        .meta { text-align: center; color: #666; margin-bottom: 30px; }
        .ticket-section { margin-bottom: 40px; page-break-inside: avoid; border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: #f9f9f9; }
        .ticket-header { background: #006100; color: white; padding: 15px; margin: -20px -20px 20px -20px; border-radius: 8px 8px 0 0; }
        .ticket-header h2 { margin: 0; font-size: 18px; }
        .ticket-info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
        .info-item { padding: 8px; background: white; border-radius: 4px; }
        .info-label { font-weight: 600; color: #555; font-size: 12px; }
        .info-value { color: #333; font-size: 14px; margin-top: 4px; }
        .conversation { background: white; border-radius: 6px; padding: 15px; margin-top: 15px; }
        .conversation-title { font-weight: 600; color: #333; font-size: 16px; margin-bottom: 15px; border-bottom: 2px solid #006100; padding-bottom: 8px; }
        .reply { margin-bottom: 15px; padding: 12px; border-left: 3px solid #006100; background: #f8f9fa; border-radius: 4px; }
        .reply-header { font-weight: 600; color: #555; font-size: 13px; margin-bottom: 5px; }
        .reply-date { font-size: 11px; color: #999; margin-bottom: 8px; }
        .reply-message { font-size: 13px; color: #333; line-height: 1.5; }
        .no-replies { text-align: center; color: #999; padding: 20px; font-style: italic; }
        .badge { padding: 4px 8px; border-radius: 3px; font-size: 11px; font-weight: 600; display: inline-block; }
        .badge-open { background: #cfe2ff; color: #084298; }
        .badge-in_progress { background: #fff3cd; color: #664d03; }
        .badge-closed { background: #e2e3e5; color: #41464b; }
        .badge-resolved { background: #d1e7dd; color: #0f5132; }
        .badge-low { background: #d1e7dd; color: #0f5132; }
        .badge-medium { background: #fff3cd; color: #664d03; }
        .badge-high { background: #ffe69c; color: #cc8400; }
        .badge-urgent { background: #f8d7da; color: #842029; }
        @media print {
            .ticket-section { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <h1>Helpdesk Tickets Export with Conversations</h1>
    <div class="meta">
        <p>Filter: ${filterType.toUpperCase()} | Export Date: ${new Date().toLocaleString()}</p>
        <p>Total Tickets: ${exportCount}</p>
    </div>
`;
            
            ticketsData.forEach(ticket => {
                pdfContent += `
    <div class="ticket-section">
        <div class="ticket-header">
            <h2>Ticket #${escapeHtml(ticket.ticketNumber)} - ${escapeHtml(ticket.title)}</h2>
        </div>
        <div class="ticket-info">
            <div class="info-item">
                <div class="info-label">User</div>
                <div class="info-value">${escapeHtml(ticket.userName)}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Status</div>
                <div class="info-value"><span class="badge badge-${ticket.status.toLowerCase().replace(' ', '_')}">${escapeHtml(ticket.status)}</span></div>
            </div>
            <div class="info-item">
                <div class="info-label">Priority</div>
                <div class="info-value"><span class="badge badge-${ticket.priority.toLowerCase()}">${escapeHtml(ticket.priority)}</span></div>
            </div>
            <div class="info-item">
                <div class="info-label">Help Topic</div>
                <div class="info-value">${escapeHtml(ticket.helpTopic)}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Department</div>
                <div class="info-value">${escapeHtml(ticket.department)}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Assigned To</div>
                <div class="info-value">${escapeHtml(ticket.assignedTo)}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Created</div>
                <div class="info-value">${escapeHtml(ticket.createdDate)}</div>
            </div>
        </div>
        
        <div class="conversation">
            <div class="conversation-title">Conversation (${ticket.replies.length} ${ticket.replies.length === 1 ? 'reply' : 'replies'})</div>
`;
                
                if (ticket.replies.length === 0) {
                    pdfContent += '<div class="no-replies">No replies yet</div>';
                } else {
                    ticket.replies.forEach(reply => {
                        const replyMessage = reply.message.replace(/<[^>]*>/g, ''); // Strip HTML tags
                        pdfContent += `
            <div class="reply">
                <div class="reply-header">${escapeHtml(reply.firstname + ' ' + reply.lastname)} (${escapeHtml(reply.role)})</div>
                <div class="reply-date">${escapeHtml(reply.created_at)}</div>
                <div class="reply-message">${escapeHtml(replyMessage)}</div>
            </div>
`;
                    });
                }
                
                pdfContent += `
        </div>
    </div>
`;
            });
            
            pdfContent += `
</body>
</html>
`;
            
            // Open print dialog for PDF
            const printWindow = window.open('', '_blank');
            printWindow.document.write(pdfContent);
            printWindow.document.close();
            
            // Wait for content to load, then print
            printWindow.onload = function() {
                printWindow.print();
            };
            
            // Show success message
            alert(`✅ Preparing PDF export for ${exportCount} ticket(s). Please use your browser's print dialog to save as PDF.`);
            
            // Close dropdown
            document.getElementById('exportDropdown').style.display = 'none';
        }

        // Export single ticket with full details and replies
        function exportSingleTicket(ticketId) {
            if (!window.currentTicketForExport || !window.currentRepliesForExport) {
                alert('Error: Ticket data not available for export');
                return;
            }
            
            const ticket = window.currentTicketForExport;
            const replies = window.currentRepliesForExport;
            
            // Check permissions - Allow if admin/manager OR if agent has replied to this ticket
            let canExport = userCanExportAll;
            if (isAgent && replies.length > 0) {
                const agentHasReplied = replies.some(reply => reply.user_id == currentUserId);
                canExport = canExport || agentHasReplied;
            }
            
            if (!canExport) {
                alert('⛔ Access Denied: You can only export tickets you have replied to.\n\nPlease add at least one reply to this ticket to export it.');
                return;
            }
            
            // Create detailed CSV
            let csvContent = "data:text/csv;charset=utf-8,";
            
            // Ticket Header Information
            csvContent += "TICKET REPORT\n";
            csvContent += `Generated: ${new Date().toLocaleString()}\n\n`;
            
            // Ticket Details Section
            csvContent += "TICKET DETAILS\n";
            csvContent += "Field,Value\n";
            csvContent += `Ticket Number,${ticket.ticket_number || 'N/A'}\n`;
            csvContent += `Title,${escapeCSVValue(ticket.title || 'N/A')}\n`;
            csvContent += `Status,${ticket.status || 'N/A'}\n`;
            csvContent += `Priority,${ticket.priority || 'N/A'}\n`;
            csvContent += `Category,${ticket.category || 'N/A'}\n`;
            csvContent += `Created Date,${ticket.created_at ? new Date(ticket.created_at).toLocaleString() : 'N/A'}\n`;
            csvContent += `Last Updated,${ticket.updated_at ? new Date(ticket.updated_at).toLocaleString() : 'N/A'}\n`;
            
            // User Information
            csvContent += `\nCUSTOMER INFORMATION\n`;
            csvContent += "Field,Value\n";
            csvContent += `Name,${escapeCSVValue((ticket.firstname || '') + ' ' + (ticket.lastname || ''))}\n`;
            csvContent += `Email,${ticket.email || 'N/A'}\n`;
            
            // Description
            csvContent += `\nDESCRIPTION\n`;
            csvContent += `"${escapeCSVValue(ticket.description || 'No description provided')}"\n`;
            
            // Merged Tickets Info
            if (ticket.linked_tickets && ticket.linked_tickets.length > 0) {
                csvContent += `\nMERGED TICKETS (${ticket.linked_tickets.length})\n`;
                csvContent += "Ticket Number,Title,Customer,Email\n";
                ticket.linked_tickets.forEach(linked => {
                    csvContent += `${linked.ticket_number},${escapeCSVValue(linked.title || 'N/A')},${escapeCSVValue((linked.firstname || '') + ' ' + (linked.lastname || ''))},${linked.email || 'N/A'}\n`;
                });
            }
            
            // Replies Section
            csvContent += `\n\nREPLIES (${replies.length})\n`;
            if (replies.length > 0) {
                csvContent += "Date,Author,Role,Message\n";
                replies.forEach(reply => {
                    const replyDate = reply.created_at ? new Date(reply.created_at).toLocaleString() : 'N/A';
                    const author = escapeCSVValue((reply.firstname || '') + ' ' + (reply.lastname || ''));
                    const role = reply.role || 'N/A';
                    const message = escapeCSVValue(reply.message || '');
                    csvContent += `${replyDate},${author},${role},"${message}"\n`;
                });
            } else {
                csvContent += "No replies yet\n";
            }
            
            // Helper function to escape CSV values
            function escapeCSVValue(str) {
                if (!str) return '';
                str = String(str);
                // Remove extra whitespace and newlines
                str = str.replace(/\s+/g, ' ').trim();
                // Escape quotes
                str = str.replace(/"/g, '""');
                return str;
            }
            
            // Generate filename
            const filename = `ticket_${ticket.ticket_number}_report_${new Date().toISOString().split('T')[0]}.csv`;
            
            // Create download
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement('a');
            link.setAttribute('href', encodedUri);
            link.setAttribute('download', filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            alert(`✅ Ticket report exported successfully to ${filename}`);
        }

        // Search tickets by ticket number, name, or email
        function searchTickets() {
            const searchInput = document.getElementById('ticketSearchInput');
            const searchTerm = searchInput.value.toLowerCase().trim();
            const clearBtn = document.getElementById('clearSearchBtn');
            const resultsCount = document.getElementById('searchResultsCount');
            const ticketRows = document.querySelectorAll('.ticket-row');
            const ticketCards = document.querySelectorAll('.ticket-card');
            
            // Show/hide clear button
            if (searchTerm) {
                clearBtn.style.display = 'block';
            } else {
                clearBtn.style.display = 'none';
                resultsCount.style.display = 'none';
            }
            
            let visibleCount = 0;
            let totalRows = 0;
            
            // Search table rows
            ticketRows.forEach(row => {
                // Skip if row is hidden by filter
                const filterStatus = row.dataset.filterStatus;
                const activeTab = document.querySelector('.filter-tab.active');
                const currentFilter = activeTab ? activeTab.dataset.filter : 'all';
                
                // Check if row should be visible based on current filter
                let visibleByFilter = true;
                if (currentFilter === 'open' && filterStatus !== 'open') {
                    visibleByFilter = false;
                } else if (currentFilter === 'closed' && filterStatus !== 'closed') {
                    visibleByFilter = false;
                }
                
                if (!visibleByFilter) {
                    return; // Skip this row in search
                }
                
                totalRows++;
                
                // If no search term, show all filtered rows
                if (!searchTerm) {
                    row.style.display = '';
                    visibleCount++;
                    return;
                }
                
                // Get searchable data
                const ticketNumber = row.dataset.ticketNumber?.toLowerCase() || '';
                const userName = row.dataset.userName?.toLowerCase() || '';
                const userEmail = row.dataset.userEmail?.toLowerCase() || '';
                
                // Check if search term matches any field
                const matches = 
                    ticketNumber.includes(searchTerm) ||
                    userName.includes(searchTerm) ||
                    userEmail.includes(searchTerm);
                
                if (matches) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Search mobile cards
            ticketCards.forEach(card => {
                // Skip if card is hidden by filter
                const filterStatus = card.dataset.filterStatus;
                const activeTab = document.querySelector('.filter-tab.active');
                const currentFilter = activeTab ? activeTab.dataset.filter : 'all';
                
                // Check if card should be visible based on current filter
                let visibleByFilter = true;
                if (currentFilter === 'open' && filterStatus !== 'open') {
                    visibleByFilter = false;
                } else if (currentFilter === 'closed' && filterStatus !== 'closed') {
                    visibleByFilter = false;
                }
                
                if (!visibleByFilter) {
                    return; // Skip this card in search
                }
                
                // If no search term, show all filtered cards
                if (!searchTerm) {
                    card.style.display = '';
                    return;
                }
                
                // Get searchable data
                const ticketNumber = card.dataset.ticketNumber?.toLowerCase() || '';
                const userName = card.dataset.userName?.toLowerCase() || '';
                const userEmail = card.dataset.userEmail?.toLowerCase() || '';
                
                // Check if search term matches any field
                const matches = 
                    ticketNumber.includes(searchTerm) ||
                    userName.includes(searchTerm) ||
                    userEmail.includes(searchTerm);
                
                if (matches) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show results count
            if (searchTerm) {
                resultsCount.style.display = 'block';
                if (visibleCount === 0) {
                    resultsCount.textContent = `No tickets found matching "${searchInput.value}"`;
                    resultsCount.style.color = '#e74c3c';
                } else if (visibleCount === totalRows) {
                    resultsCount.textContent = `Showing all ${visibleCount} ticket(s)`;
                    resultsCount.style.color = '#27ae60';
                } else {
                    resultsCount.textContent = `Found ${visibleCount} of ${totalRows} ticket(s)`;
                    resultsCount.style.color = '#006100';
                }
            }
            
            // Update "no tickets" message if needed
            // Match the breakpoint from mobile-responsive.css (1025px)
            const isDesktop = window.innerWidth >= 1025;
            
            if (isDesktop) {
                // Desktop: manage table tbody empty state
                const tbody = document.querySelector('tbody');
                const existingNoTickets = tbody.querySelector('.no-tickets-message');
                if (existingNoTickets) {
                    existingNoTickets.remove();
                }
                
                if (visibleCount === 0 && searchTerm) {
                    const noTicketsRow = document.createElement('tr');
                    noTicketsRow.className = 'no-tickets-message';
                    noTicketsRow.innerHTML = `
                        <td colspan="<?php echo (Auth::isSuperAdmin() || Auth::isDepartmentManager()) ? '10' : '9'; ?>" style="text-align: center; padding: 40px; color: #666;">
                            <div style="font-size: 48px; margin-bottom: 15px;">🔍</div>
                            <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No Tickets Found</div>
                            <div style="font-size: 14px; color: #999;">No tickets match your search for "${escapeHtml(searchInput.value)}"</div>
                            <button onclick="clearSearch()" style="margin-top: 15px; background: #006100; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">Clear Search</button>
                        </td>
                    `;
                    tbody.appendChild(noTicketsRow);
                }
            } else {
                // Mobile: manage mobile cards empty state
                const mobileContainer = document.querySelector('.tickets-mobile');
                const existingNoTickets = mobileContainer ? mobileContainer.querySelector('.mobile-empty-state') : null;
                if (existingNoTickets) {
                    existingNoTickets.remove();
                }
                
                if (visibleCount === 0 && searchTerm && mobileContainer) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'mobile-empty-state';
                    emptyState.style.cssText = 'text-align: center; padding: 40px 20px; color: #666;';
                    emptyState.innerHTML = `
                        <div style="font-size: 48px; margin-bottom: 15px;">🔍</div>
                        <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">No Tickets Found</div>
                        <div style="font-size: 14px; color: #999;">No tickets match your search for "${escapeHtml(searchInput.value)}"</div>
                        <button onclick="clearSearch()" style="margin-top: 15px; background: #006100; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 600;">Clear Search</button>
                    `;
                    mobileContainer.appendChild(emptyState);
                }
            }
        }

        // Clear search
        function clearSearch() {
            const searchInput = document.getElementById('ticketSearchInput');
            searchInput.value = '';
            searchTickets(); // Re-run search to show all tickets
        }

        // Table sorting functionality
        let currentSort = {
            column: null,
            direction: 'asc'
        };

        function sortTable(column) {
            const tbody = document.querySelector('.tickets-table tbody');
            const rows = Array.from(tbody.querySelectorAll('.ticket-row'));
            
            // Determine sort direction
            if (currentSort.column === column) {
                currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.column = column;
                currentSort.direction = 'asc';
            }
            
            // Sort rows
            rows.sort((a, b) => {
                let aValue, bValue;
                
                switch(column) {
                    case 'ticket_number':
                        // Extract ticket number from data attribute
                        aValue = a.dataset.ticketNumber || '';
                        bValue = b.dataset.ticketNumber || '';
                        break;
                        
                    case 'title':
                        // Get title from 3rd column (or 2nd if no checkbox)
                        const hasCheckbox = <?php echo (Auth::isSuperAdmin() || Auth::isDepartmentManager()) ? 'true' : 'false'; ?>;
                        const titleIndex = hasCheckbox ? 2 : 1;
                        aValue = a.cells[titleIndex]?.textContent.trim().toLowerCase() || '';
                        bValue = b.cells[titleIndex]?.textContent.trim().toLowerCase() || '';
                        break;
                        
                    case 'user':
                        // Get user name from data attribute
                        aValue = a.dataset.userName || '';
                        bValue = b.dataset.userName || '';
                        break;
                        
                    case 'priority':
                        // Get priority from data attribute and map to numeric value for proper sorting
                        const priorityOrder = { 'urgent': 4, 'high': 3, 'medium': 2, 'low': 1 };
                        aValue = priorityOrder[a.dataset.priority] || 0;
                        bValue = priorityOrder[b.dataset.priority] || 0;
                        break;
                        
                    case 'help_topic':
                        // Get help topic from data attribute
                        aValue = a.dataset.helpTopic || '';
                        bValue = b.dataset.helpTopic || '';
                        break;
                        
                    case 'department':
                        // Get department from data attribute
                        aValue = a.dataset.department || '';
                        bValue = b.dataset.department || '';
                        break;
                        
                    case 'assigned_to':
                        // Get assigned to from data attribute
                        aValue = a.dataset.assignedTo || '';
                        bValue = b.dataset.assignedTo || '';
                        break;
                        
                    case 'created':
                        // Get created date from data attribute
                        aValue = new Date(a.dataset.createdDate || 0).getTime();
                        bValue = new Date(b.dataset.createdDate || 0).getTime();
                        break;
                }
                
                // Compare values
                if (column === 'created' || column === 'priority') {
                    // Numeric comparison for dates and priority
                    return currentSort.direction === 'asc' ? aValue - bValue : bValue - aValue;
                } else {
                    // String comparison
                    if (aValue < bValue) return currentSort.direction === 'asc' ? -1 : 1;
                    if (aValue > bValue) return currentSort.direction === 'asc' ? 1 : -1;
                    return 0;
                }
            });
            
            // Clear and re-append sorted rows
            rows.forEach(row => tbody.appendChild(row));
            
            // Update sort indicators
            updateSortIndicators(column, currentSort.direction);
        }

        function updateSortIndicators(activeColumn, direction) {
            // Reset all indicators
            ['ticket_number', 'title', 'user', 'priority', 'help_topic', 'department', 'assigned_to', 'created'].forEach(col => {
                const indicator = document.getElementById(`sort-${col}`);
                if (indicator) {
                    if (col === activeColumn) {
                        indicator.style.opacity = '1';
                        indicator.textContent = direction === 'asc' ? '↑' : '↓';
                    } else {
                        indicator.style.opacity = '0.3';
                        indicator.textContent = '↕';
                    }
                }
            });
        }

        // Mobile card sorting functionality
        function sortMobileCards(sortOption) {
            if (!sortOption) {
                // Reset to default order - reload page or do nothing
                return;
            }
            
            const [column, direction] = sortOption.split('-');
            const mobileContainer = document.querySelector('.tickets-mobile');
            const cards = Array.from(mobileContainer.querySelectorAll('.ticket-card'));
            
            // Sort cards
            cards.sort((a, b) => {
                let aValue, bValue;
                
                switch(column) {
                    case 'ticket_number':
                        aValue = a.dataset.ticketNumber || '';
                        bValue = b.dataset.ticketNumber || '';
                        break;
                        
                    case 'title':
                        aValue = a.querySelector('.ticket-title')?.textContent.trim().toLowerCase() || '';
                        bValue = b.querySelector('.ticket-title')?.textContent.trim().toLowerCase() || '';
                        break;
                        
                    case 'user':
                        aValue = a.dataset.userName || '';
                        bValue = b.dataset.userName || '';
                        break;
                        
                    case 'created':
                        aValue = new Date(a.dataset.createdDate || 0).getTime();
                        bValue = new Date(b.dataset.createdDate || 0).getTime();
                        break;
                }
                
                // Compare values
                if (column === 'created') {
                    return direction === 'asc' ? aValue - bValue : bValue - aValue;
                } else {
                    if (aValue < bValue) return direction === 'asc' ? -1 : 1;
                    if (aValue > bValue) return direction === 'asc' ? 1 : -1;
                    return 0;
                }
            });
            
            // Re-append sorted cards
            cards.forEach(card => mobileContainer.appendChild(card));
        }

        // Add focus effect to search input
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('ticketSearchInput');
            
            searchInput.addEventListener('focus', function() {
                this.style.borderColor = '#006100';
                this.style.boxShadow = '0 0 0 3px rgba(0, 97, 0, 0.1)';
            });
            
            searchInput.addEventListener('blur', function() {
                this.style.borderColor = '#e0e0e0';
                this.style.boxShadow = 'none';
            });
        });

    // Auto-refresh logic: poll for new tickets/replies
    let lastTicketCount = <?php echo count($tickets); ?>;
    let lastTicketTime = '<?php echo !empty($tickets) ? max(array_map(function($t){return $t['updated_at'] ?? $t['created_at'];}, $tickets)) : ''; ?>';
    let lastReplyTime = '<?php echo isset($allReplies) && !empty($allReplies) ? max(array_map(function($replies){
        if (empty($replies)) return '';
        return max(array_map(function($r){return $r['created_at'];}, $replies));
    }, $allReplies)) : ''; ?>';

    let ticketModalOpen = false;
    let autoRefreshPending = false;

    function checkForTicketUpdates() {
        fetch('<?php echo APP_URL; ?>../public/api-get-tickets-summary.php')
            .then(res => {
                //console.log('[DEBUG] Polling API status:', res.status);
                return res.json();
            })
            .then(data => {
                //console.log('[DEBUG] Polling API data:', data);
                //console.log('[DEBUG] Current:', {lastTicketCount, lastTicketTime, lastReplyTime});
                if (!data.success) return;
                if (
                    data.ticket_count > lastTicketCount ||
                    data.latest_ticket_time > lastTicketTime ||
                    (data.latest_reply_time && data.latest_reply_time > lastReplyTime)
                ) {
                    if (ticketModalOpen) {
                        //console.log('[DEBUG] Change detected, but modal is open. Deferring refresh.');
                        autoRefreshPending = true;
                    } else {
                        //console.log('[DEBUG] Change detected, reloading page.');
                        // Save active tab to localStorage before reload
                        const activeTab = document.querySelector('.filter-tab.active');
                        if (activeTab && activeTab.dataset.filter) {
                            localStorage.setItem('adminTicketsActiveTab', activeTab.dataset.filter);
                        }
                        location.reload();
                    }
                }
            })
            .catch((err) => {
                //console.error('[DEBUG] Polling error:', err);
            });
    }
    setInterval(checkForTicketUpdates, 20000); // 20 seconds

    // Restore active tab from localStorage on page load
    document.addEventListener('DOMContentLoaded', function() {
        const savedTab = localStorage.getItem('adminTicketsActiveTab');
        if (savedTab) {
            // Remove active from all tabs
            document.querySelectorAll('.filter-tab').forEach(tab => tab.classList.remove('active'));
            // Find and activate the saved tab
            const tabToActivate = document.querySelector('.filter-tab[data-filter="' + savedTab + '"]');
            if (tabToActivate) {
                tabToActivate.classList.add('active');
                // If not 'all', trigger the filter function
                if (savedTab === 'open') filterTickets('open');
                else if (savedTab === 'closed') filterTickets('closed');
                else filterTickets('all');
            }
        }
    });

    // Patch modal open/close functions to track state and handle deferred refresh
    const originalOpenTicketModal = window.openTicketModal;
    window.openTicketModal = function(...args) {
        ticketModalOpen = true;
        if (originalOpenTicketModal) return originalOpenTicketModal.apply(this, args);
    };

    const originalOpenTicketModalById = window.openTicketModalById;
    window.openTicketModalById = function(...args) {
        ticketModalOpen = true;
        if (originalOpenTicketModalById) return originalOpenTicketModalById.apply(this, args);
    };

    const originalCloseTicketModal = window.closeTicketModal;
    window.closeTicketModal = function(...args) {
        ticketModalOpen = false;
        if (autoRefreshPending) {
            //console.log('[DEBUG] Modal closed, pending refresh detected. Reloading now.');
            location.reload();
        }
        autoRefreshPending = false;
        if (originalCloseTicketModal) return originalCloseTicketModal.apply(this, args);
    };

    // Patch merge modal functions to also track state
    const originalOpenMergeModal = window.openMergeModal;
    window.openMergeModal = function(...args) {
        ticketModalOpen = true;
        if (originalOpenMergeModal) return originalOpenMergeModal.apply(this, args);
    };

    const originalCloseMergeModal = window.closeMergeModal;
    window.closeMergeModal = function(...args) {
        ticketModalOpen = false;
        if (autoRefreshPending) {
            //console.log('[DEBUG] Modal closed, pending refresh detected. Reloading now.');
            location.reload();
        }
        autoRefreshPending = false;
        if (originalCloseMergeModal) return originalCloseMergeModal.apply(this, args);
    };

    // Patch assign modal functions
    const originalOpenAssignModal = window.openAssignModal;
    window.openAssignModal = function(...args) {
        ticketModalOpen = true;
        if (originalOpenAssignModal) return originalOpenAssignModal.apply(this, args);
    };

    // Patch create ticket modal functions
    const originalOpenCreateTicketModal = window.openCreateTicketModal;
    window.openCreateTicketModal = function(...args) {
        ticketModalOpen = true;
        if (originalOpenCreateTicketModal) return originalOpenCreateTicketModal.apply(this, args);
    };

    const originalCloseCreateTicketModal = window.closeCreateTicketModal;
    window.closeCreateTicketModal = function(...args) {
        ticketModalOpen = false;
        if (autoRefreshPending) {
            //console.log('[DEBUG] Modal closed, pending refresh detected. Reloading now.');
            location.reload();
        }
        autoRefreshPending = false;
        if (originalCloseCreateTicketModal) return originalCloseCreateTicketModal.apply(this, args);
    };
    
    // Canned Responses Functions
    function loadCannedResponses(departmentId) {
        const select = document.getElementById('cannedResponseSelect');
        if (!select) return;
        
        fetch('<?php echo APP_URL; ?>admin/get-canned-responses-for-reply?department_id=' + (departmentId || ''))
            .then(response => response.json())
            .then(data => {
                if (data.success && data.responses) {
                    // Clear existing options except the first one
                    select.innerHTML = '<option value="">-- Select a canned response --</option>';
                    
                    // Group by category
                    const grouped = {};
                    data.responses.forEach(response => {
                        const category = response.category || 'General';
                        if (!grouped[category]) {
                            grouped[category] = [];
                        }
                        grouped[category].push(response);
                    });
                    
                    // Add options grouped by category
                    Object.keys(grouped).sort().forEach(category => {
                        const optgroup = document.createElement('optgroup');
                        optgroup.label = category;
                        
                        grouped[category].forEach(response => {
                            const option = document.createElement('option');
                            option.value = response.content;
                            option.textContent = response.title;
                            optgroup.appendChild(option);
                        });
                        
                        select.appendChild(optgroup);
                    });
                    
                    // Add change event listener
                    select.addEventListener('change', function() {
                        const textarea = document.getElementById('replyMessage');
                        if (this.value && textarea) {
                            // Insert at cursor position or append
                            const currentValue = textarea.value;
                            const cursorPos = textarea.selectionStart;
                            
                            if (currentValue) {
                                // Add canned response with spacing
                                textarea.value = currentValue + '\n\n' + this.value;
                            } else {
                                // Insert directly
                                textarea.value = this.value;
                            }
                            
                            // Reset select
                            this.value = '';
                            
                            // Focus textarea
                            textarea.focus();
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error loading canned responses:', error);
            });
    }
    </script>

    <!-- Enforce single ticket view (desktop vs mobile) to avoid duplicate empty states -->
    <script>
        (function() {
            function enforceTicketView() {
                try {
                    const table = document.querySelector('.tickets-table');
                    const mobile = document.querySelector('.tickets-mobile');
                    const mobileSortContainer = document.getElementById('mobileSortContainer');
                    if (!table || !mobile) return;

                    // Match the CSS breakpoint used in mobile-responsive.css
                    const desktopBreakpoint = 1025; // widths >= 1025px -> desktop

                    if (window.innerWidth >= desktopBreakpoint) {
                        // Desktop: hide mobile cards, show table
                        mobile.style.display = 'none';
                        table.style.display = '';
                        if (mobileSortContainer) mobileSortContainer.style.display = 'none';
                        
                        // Remove any dynamic mobile empty states
                        const mobileEmpty = mobile.querySelector('.mobile-empty-state');
                        if (mobileEmpty) mobileEmpty.remove();
                    } else {
                        // Mobile/tablet: show mobile cards, hide table
                        mobile.style.display = '';
                        table.style.display = 'none';
                        if (mobileSortContainer) mobileSortContainer.style.display = 'block';
                        
                        // Remove any table empty states
                        const tbody = table.querySelector('tbody');
                        if (tbody) {
                            const tableEmpty = tbody.querySelector('.no-tickets-message');
                            if (tableEmpty) tableEmpty.remove();
                        }
                    }
                } catch (e) {
                    // Fail silently; do not break other scripts
                    console.error('enforceTicketView error:', e);
                }
            }

            // Run on load and on resize (debounced)
            document.addEventListener('DOMContentLoaded', enforceTicketView);
            let resizeTimer = null;
            window.addEventListener('resize', function() {
                if (resizeTimer) clearTimeout(resizeTimer);
                resizeTimer = setTimeout(enforceTicketView, 120);
            });
        })();
    </script>

    <!-- Merge Tickets Modal -->
    <div id="mergeModal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 600px;">
            <span class="close" onclick="closeMergeModal()">&times;</span>
            
            <div class="modal-header" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; margin: -20px -20px 20px -20px;">
                <h2 style="margin: 0; font-size: 24px;">🔗 Merge Tickets</h2>
            </div>

            <form id="mergeForm" onsubmit="submitMerge(event)">
                <input type="hidden" id="mergeTicketIds" name="ticket_ids">
                
                <div style="margin-bottom: 20px;">
                    <h3 style="color: #333; margin-bottom: 10px;">Selected Tickets to Link</h3>
                    <p style="color: #666; font-size: 14px; margin-bottom: 15px;">
                        <strong>Purpose:</strong> Link tickets together so replies sent to the main ticket will automatically be sent to all linked tickets. The first selected ticket will be the main ticket. All tickets will remain open.
                    </p>
                    <ul id="selectedTicketsList" style="list-style: none; padding: 0;">
                        <!-- Populated by JavaScript -->
                    </ul>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                        Reason for Linking Tickets
                    </label>
                    <textarea 
                        name="merge_reason" 
                        rows="3" 
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit;"
                        placeholder="e.g., Same issue affecting multiple users, Related tickets, Broadcast updates, etc."
                        required
                    ></textarea>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeMergeModal()" style="padding: 10px 20px; background: #95a5a6; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">
                        Cancel
                    </button>
                    <button type="submit" style="padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">
                        Link Tickets
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Anonymization Functions for Modal -->
    <script>
        /**
         * Anonymize a ticket from the modal view
         */
        function anonymizeTicketFromModal(ticketId) {
            if (!confirm('Are you sure you want to anonymize this ticket?\n\nThis will:\n- Replace personal information with placeholder values\n- Store original data encrypted for potential restoration\n- Mark the ticket as anonymized\n\nThe modal will close and the page will reload.')) {
                return;
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('csrf_token', window.csrfToken);

            fetch('<?php echo APP_URL; ?>admin/anonymize-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Check if response is ok
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Response is not JSON');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('✅ Ticket anonymized successfully!');
                    // Close modal and reload page to show updated data
                    closeTicketModal();
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to anonymize ticket'));
                }
            })
            .catch(error => {
                console.error('Error details:', error);
                alert('❌ Error: ' + error.message);
                // Still reload in case it worked
                setTimeout(() => location.reload(), 2000);
            });
        }

        /**
         * Restore anonymized ticket data from the modal view
         */
        function restoreTicketFromModal(ticketId) {
            if (!confirm('Are you sure you want to restore the original data for this ticket?\n\nThis will:\n- Restore all original personal information\n- Remove the anonymized flag\n\nThe modal will close and the page will reload.')) {
                return;
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('csrf_token', window.csrfToken);

            fetch('<?php echo APP_URL; ?>admin/restore-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Check if response is ok
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Response is not JSON');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('✅ Ticket data restored successfully!');
                    // Close modal and reload page to show updated data
                    closeTicketModal();
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to restore ticket'));
                }
            })
            .catch(error => {
                console.error('Error details:', error);
                alert('❌ Error: ' + error.message);
                // Still reload in case it worked
                setTimeout(() => location.reload(), 2000);
            });
        }
    </script>
    <script>
        // Make CSRF token available to JavaScript
        window.csrfToken = '<?php echo CSRFHelper::generateToken(); ?>';
    </script>
    <script>
        // Auto-open a specific ticket when arriving with ?open_ticket=<id>
        (function () {
            var params = new URLSearchParams(window.location.search);
            var ticketId = params.get('open_ticket');
            if (ticketId) {
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof openTicketModalById === 'function') {
                        openTicketModalById(ticketId);
                    }
                });
            }
        })();
    </script>
</body>

</html>


