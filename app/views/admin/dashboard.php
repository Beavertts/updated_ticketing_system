<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/mobile-responsive.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .top-bar-left {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .top-bar h1 {
            font-size: 24px;
            color: #333;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #666;
        }

        .user-info .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .user-info .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-info .user-name {
            font-weight: 600;
            color: #333;
        }

        .user-info .user-role {
            font-size: 11px;
            color: #999;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .user-role .role-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
        }

        .top-bar .logout {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .top-bar .notifications-container {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 20px;
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: 60px;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            width: 380px;
            max-height: 500px;
            overflow-y: auto;
            z-index: 1000;
        }

        .notification-dropdown.active {
            display: block;
        }

        .notification-header {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: #333;
        }

        .notification-item {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background 0.2s;
        }

        .notification-item:hover {
            background: #f9f9f9;
        }

        .notification-item.unread {
            background: #f0f4ff;
            border-left: 3px solid #667eea;
        }

        .notification-item-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .notification-item-message {
            color: #666;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .notification-item-time {
            color: #999;
            font-size: 11px;
        }

        .notification-empty {
            padding: 30px;
            text-align: center;
            color: #999;
        }

        .notification-footer {
            padding: 10px 15px;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .notification-footer button {
            background: none;
            border: none;
            color: #667eea;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .notification-footer button:hover {
            text-decoration: underline;
        }

        .content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
            height: 160px;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        .stat-card-content {
            padding: 30px;
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .stat-info {
            flex: 1;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 48px;
            font-weight: 700;
            color: white;
            line-height: 1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            position: absolute;
            bottom: 20px;
            right: 25px;
            font-size: 60px;
            opacity: 0.3;
            filter: grayscale(100%) brightness(200%);
        }

        .section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .section h2 {
            margin-bottom: 20px;
            color: #333;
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
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-small:hover {
            background: #764ba2;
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

        .tabs-container {
            display: flex;
            gap: 0;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }

        .tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #666;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }

        .tab:hover {
            color: #333;
            background: #f9f9f9;
        }

        .tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-icon {
            margin-right: 8px;
        }

        .ticket-filter-badges {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            background: #f0f0f0;
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-badge:hover {
            background: #e0e0e0;
        }

        .filter-badge.active {
            background: #667eea;
            color: white;
        }

        .filter-badge-count {
            margin-left: 8px;
            font-weight: 600;
        }

        /* Dropdown Menu Styles */
        .tab-wrapper {
            position: relative;
            display: inline-block;
        }

        .tab-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
            min-width: 200px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 10;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .tab-wrapper:hover .tab-dropdown,
        .tab-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .dropdown-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            color: #333;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: #f5f5f5;
            color: #667eea;
        }

        .dropdown-divider {
            height: 1px;
            background: #ddd;
            margin: 5px 0;
        }

        .dropdown-count {
            color: #999;
            font-weight: 600;
            font-size: 12px;
        }

        .tab-dropdown-header {
            padding: 8px 16px;
            color: #999;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            background: #f9f9f9;
            border-bottom: 1px solid #ddd;
        }

        /* Analytics Section */
        .analytics-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            margin-top: 30px;
        }

        /* Assigned Tickets Section */
        .assigned-tickets-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-top: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-header h2 {
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }

        .ticket-count-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .tickets-table-container {
            overflow-x: auto;
        }

        .tickets-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .tickets-table thead {
            background: #f8f9fa;
        }

        .tickets-table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #666;
            border-bottom: 2px solid #e0e0e0;
        }

        .tickets-table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .ticket-row {
            cursor: pointer;
            transition: background 0.2s;
        }

        .ticket-row:hover {
            background: #f8f9fa;
        }

        .ticket-number {
            color: #667eea;
            font-weight: 600;
        }

        .ticket-subject {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .priority-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .priority-high {
            background: #fee;
            color: #c00;
        }

        .priority-normal {
            background: #e3f2fd;
            color: #1976d2;
        }

        .priority-low {
            background: #f1f8e9;
            color: #689f38;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state p {
            font-size: 16px;
        }

        .view-more-container {
            text-align: center;
            padding: 20px 0 10px;
        }

        .view-more-btn {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: transform 0.2s;
        }

        .view-more-btn:hover {
            transform: translateY(-2px);
        }

        .analytics-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .analytics-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .analytics-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-icon {
            width: 20px;
            height: 20px;
            background: #e3f2fd;
            border: 1px solid #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-size: 12px;
            font-weight: bold;
            cursor: help;
        }

        .analytics-controls {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .period-selector {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .period-selector label {
            font-size: 13px;
            color: #666;
            font-weight: 500;
        }

        .period-selector select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 13px;
            background: white;
            cursor: pointer;
        }

        .btn-refresh {
            padding: 8px 16px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-refresh:hover {
            background: #764ba2;
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin: 20px 0;
        }

        .statistics-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .statistics-table thead {
            background: #f9f9f9;
        }

        .statistics-table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #666;
            border-bottom: 2px solid #ddd;
        }

        .statistics-table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .statistics-table tbody tr:hover {
            background: #f9f9f9;
        }

        .stat-number {
            font-weight: 600;
            color: #333;
        }

        .stat-time {
            color: #999;
            font-size: 12px;
        }

        .tab-buttons {
            display: flex;
            gap: 10px;
            border-bottom: 2px solid #ddd;
            margin-bottom: 20px;
        }

        .stat-tab {
            padding: 12px 20px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #999;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }

        .stat-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .stat-tab:hover {
            color: #667eea;
        }

        .export-btn {
            padding: 8px 16px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .export-btn:hover {
            background: #f9f9f9;
            border-color: #667eea;
        }

        /* Management Menu Styles */
        .management-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        }

        .menu-card-icon {
            font-size: 32px;
        }

        .menu-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .menu-card-description {
            font-size: 13px;
            color: #999;
            line-height: 1.5;
        }

        .menu-card-link {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            width: fit-content;
            transition: background 0.3s;
        }

        .menu-card-link:hover {
            background: #764ba2;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        /* Large Devices (1200px and above) */
        @media (min-width: 1200px) {
            .stats {
                grid-template-columns: repeat(3, 1fr);
            }

            .management-menu {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            }

            .analytics-container {
                grid-template-columns: 1fr;
            }
        }

        /* Medium Devices (768px to 1199px) - Tablets */
        @media (max-width: 1199px) and (min-width: 768px) {
            .container {
                flex-direction: row;
            }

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

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin-bottom: 20px;
            }

            .stat-card {
                padding: 20px;
            }

            .stat-value {
                font-size: 28px;
            }

            .section {
                padding: 20px;
            }

            .management-menu {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin-bottom: 20px;
            }

            .menu-card {
                padding: 20px;
                gap: 12px;
            }

            .menu-card-icon {
                font-size: 28px;
            }

            .menu-card-title {
                font-size: 16px;
            }

            .menu-card-description {
                font-size: 12px;
            }

            .analytics-section {
                padding: 20px;
            }

            .chart-container {
                height: 250px;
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

            .stats {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 15px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 24px;
            }

            .stat-label {
                font-size: 10px;
            }

            .section {
                padding: 15px;
                margin-bottom: 15px;
            }

            .management-menu {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-bottom: 15px;
            }

            .menu-card {
                padding: 15px;
                gap: 10px;
            }

            .menu-card-icon {
                font-size: 24px;
            }

            .menu-card-title {
                font-size: 15px;
            }

            .menu-card-description {
                font-size: 11px;
                line-height: 1.4;
            }

            .analytics-section {
                padding: 15px;
            }

            .analytics-header {
                flex-direction: column;
                gap: 12px;
            }

            .analytics-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .period-selector {
                flex-direction: column;
            }

            .period-selector select {
                width: 100%;
            }

            .btn-refresh {
                width: 100%;
            }

            .chart-container {
                height: 250px;
            }

            .tabs-container {
                flex-wrap: wrap;
            }

            .tab {
                padding: 10px 15px;
                font-size: 12px;
            }

            .ticket-filter-badges {
                gap: 8px;
                margin-bottom: 15px;
            }

            .filter-badge {
                padding: 6px 12px;
                font-size: 11px;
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

            .tab-buttons {
                margin-bottom: 15px;
            }

            .stat-tab {
                padding: 10px 15px;
                font-size: 12px;
            }

            .btn-small {
                padding: 5px 10px;
                font-size: 11px;
            }

            .alert {
                padding: 12px;
                margin-bottom: 15px;
                font-size: 13px;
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
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

            .top-bar .logout {
                font-size: 12px;
            }

            .content {
                padding: 12px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 8px;
                margin-bottom: 12px;
            }

            .stat-card {
                padding: 12px;
            }

            .stat-value {
                font-size: 20px;
            }

            .stat-label {
                font-size: 9px;
            }

            .section {
                padding: 12px;
                margin-bottom: 12px;
            }

            .section h2 {
                margin-bottom: 12px;
                font-size: 16px;
            }

            .management-menu {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 12px;
            }

            .menu-card {
                padding: 12px;
                gap: 8px;
                border-left: 3px solid #667eea;
            }

            .menu-card-icon {
                font-size: 20px;
            }

            .menu-card-title {
                font-size: 14px;
            }

            .menu-card-description {
                font-size: 10px;
                line-height: 1.3;
                display: none;
            }

            .menu-card-link {
                padding: 6px 12px;
                font-size: 11px;
                width: 100%;
                text-align: center;
            }

            .analytics-section {
                padding: 12px;
            }

            .analytics-title {
                font-size: 15px;
            }

            .analytics-header {
                flex-direction: column;
                gap: 10px;
                margin-bottom: 15px;
            }

            .analytics-controls {
                width: 100%;
                flex-direction: column;
            }

            .period-selector {
                width: 100%;
                flex-direction: column;
                gap: 5px;
            }

            .period-selector label {
                font-size: 12px;
            }

            .period-selector select {
                width: 100%;
                font-size: 12px;
            }

            .btn-refresh {
                width: 100%;
                font-size: 12px;
            }

            .chart-container {
                height: 200px;
                margin: 15px 0;
            }

            .tabs-container {
                gap: 5px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .tab {
                padding: 8px 12px;
                font-size: 11px;
                white-space: nowrap;
            }

            .ticket-filter-badges {
                gap: 5px;
                margin-bottom: 12px;
            }

            .filter-badge {
                padding: 5px 10px;
                font-size: 10px;
            }

            .filter-badge-count {
                margin-left: 5px;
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

            .tab-buttons {
                margin-bottom: 12px;
                gap: 5px;
                overflow-x: auto;
            }

            .stat-tab {
                padding: 8px 12px;
                font-size: 11px;
                white-space: nowrap;
            }

            .btn-small {
                padding: 4px 8px;
                font-size: 10px;
            }

            .alert {
                padding: 10px;
                margin-bottom: 12px;
                font-size: 12px;
            }

            .badge {
                padding: 4px 8px;
                font-size: 10px;
            }

            .info-icon {
                width: 18px;
                height: 18px;
                font-size: 11px;
            }

            .export-btn {
                padding: 6px 12px;
                font-size: 11px;
                width: 100%;
            }

            .tab-dropdown {
                min-width: 150px;
                font-size: 12px;
            }

            .dropdown-item {
                padding: 10px 12px;
                font-size: 12px;
            }
        }

        /* Orientation-specific adjustments */
        @media (orientation: landscape) and (max-height: 600px) {
            .sidebar {
                height: auto;
            }

            .top-bar {
                padding: 10px 15px;
            }

            .content {
                padding: 10px;
            }

            .stats {
                margin-bottom: 10px;
            }

            .chart-container {
                height: 200px;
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
            .top-bar,
            .menu-card-link,
            .btn-refresh,
            .export-btn {
                display: none;
            }

            .content {
                padding: 0;
            }

            .section,
            .analytics-section {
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
                <li><a href="<?php echo APP_URL; ?>admin/dashboard" class="active">Dashboard</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/tickets">All Tickets</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
                <?php if (Auth::hasPermission('department.view_all') || Auth::hasPermission('department.view_own')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
                <?php endif; ?>
                <?php if (Auth::hasPermission('help_topic.view')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <?php if (Auth::hasPermission('admin.manage_roles')): ?>
                <li><a href="<?php echo APP_URL; ?>admin/roles-permissions">Roles & Permissions</a></li>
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

        <div class="main-content">
            <div class="top-bar">
                <div class="top-bar-left">
                    <h1>Admin Dashboard</h1>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php 
                            $user = Auth::user();
                            $initials = strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)); 
                            echo $initials;
                            ?>
                        </div>
                        <div class="user-details">
                            <span class="user-name">
                                <?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>
                            </span>
                            <span class="user-role">
                                <span class="role-badge">
                                    <?php 
                                    // Get user's highest role
                                    $roleModel = new Role();
                                    $userRoles = $roleModel->getUserRoles($user['id']);
                                    if (!empty($userRoles)) {
                                        echo htmlspecialchars($userRoles[0]['display_name']);
                                    } else {
                                        echo htmlspecialchars(ucfirst($user['role']));
                                    }
                                    ?>
                                </span>
                                <?php if (!empty($user['email'])): ?>
                                    • <?php echo htmlspecialchars($user['email']); ?>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="notifications-container">
                    <div class="notification-bell" onclick="toggleNotifications(event)" style="z-index: 1001; cursor: pointer;">
                        🔔
                        <?php if ($unreadCount > 0): ?>
                            <span class="notification-badge"><?php echo $unreadCount; ?></span>
                        <?php endif; ?>
                        <div class="notification-dropdown" id="notificationDropdown" onclick="event.stopPropagation()">
                            <div class="notification-header">
                                <span>Notifications</span>
                                <?php if (count($notifications) > 0): ?>
                                    <button onclick="clearAllNotifications(event)" style="background: none; border: none; color: #667eea; cursor: pointer; font-size: 12px;">Clear All</button>
                                <?php endif; ?>
                            </div>
                            <div id="notificationList">
                                <?php if (count($notifications) > 0): ?>
                                    <?php foreach ($notifications as $notif): ?>
                                        <div class="notification-item <?php echo $notif['is_read'] ? '' : 'unread'; ?>" onclick="markNotificationRead(<?php echo $notif['id']; ?>, event)" data-ticket-id="<?php echo $notif['related_ticket_id']; ?>">
                                            <div class="notification-item-title"><?php echo htmlspecialchars($notif['title']); ?></div>
                                            <div class="notification-item-message"><?php echo htmlspecialchars($notif['message']); ?></div>
                                            <div class="notification-item-time"><?php echo date('M d, Y H:i', strtotime($notif['created_at'])); ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="notification-empty">No notifications yet</div>
                                <?php endif; ?>
                            </div>
                            <?php if (count($notifications) > 0): ?>
                                <div class="notification-footer">
                                    <button onclick="markAllNotificationsRead(event)">Mark all as read</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="<?php echo APP_URL; ?>logout" class="logout">Logout</a>
                </div>
            </div>

            <div class="content">
                <?php if ($success = getSessionMessage('success')): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error = getSessionMessage('error')): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="stats">
                    <div class="stat-card">
                        <div class="stat-card-content">
                            <div class="stat-info">
                                <div class="stat-label">Total Tickets</div>
                                <div class="stat-value"><?php echo $totalTickets; ?></div>
                            </div>
                            <div class="stat-icon">🎫</div>
                        </div>
                    </div>
                    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="stat-card-content">
                            <div class="stat-info">
                                <div class="stat-label">Total Users</div>
                                <div class="stat-value"><?php echo $totalUsers; ?></div>
                            </div>
                            <div class="stat-icon">👥</div>
                        </div>
                    </div>
                    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="stat-card-content">
                            <div class="stat-info">
                                <div class="stat-label">Open Tickets</div>
                                <div class="stat-value"><?php echo $openTickets; ?></div>
                            </div>
                            <div class="stat-icon">📨</div>
                        </div>
                    </div>
                </div>

                <!-- Management Menu -->
                <div class="management-menu">
                    <?php if (Auth::hasPermission('department.view_all') || Auth::hasPermission('department.view_own')): ?>
                    <a href="<?php echo APP_URL; ?>admin/departments" class="menu-card">
                        <div class="menu-card-icon">🏢</div>
                        <div class="menu-card-title">Departments</div>
                        <div class="menu-card-description">Create and manage support departments to organize your team and route tickets.</div>
                    </a>
                    <?php endif; ?>

                    <?php if (Auth::hasPermission('help_topic.view')): ?>
                    <a href="<?php echo APP_URL; ?>admin/help-topics" class="menu-card">
                        <div class="menu-card-icon">📚</div>
                        <div class="menu-card-title">Help Topics</div>
                        <div class="menu-card-description">Define help topics to categorize tickets and improve organization of your support.</div>
                    </a>
                    <?php endif; ?>

                    <a href="<?php echo APP_URL; ?>admin/users" class="menu-card">
                        <div class="menu-card-icon">👥</div>
                        <div class="menu-card-title">Users</div>
                        <div class="menu-card-description">Manage support agents, admins, and end users in your helpdesk system.</div>
                    </a>

                    <a href="<?php echo APP_URL; ?>admin/tickets" class="menu-card">
                        <div class="menu-card-icon">🎫</div>
                        <div class="menu-card-title">All Tickets</div>
                        <div class="menu-card-description">View, manage, and respond to all support tickets from your users.</div>
                    </a>

                    <?php if (Auth::hasPermission('settings.edit')): ?>
                    <a href="<?php echo APP_URL; ?>admin/email-settings" class="menu-card">
                        <div class="menu-card-icon">📧</div>
                        <div class="menu-card-title">Email Settings</div>
                        <div class="menu-card-description">Configure email providers and SMTP settings for sending notifications.</div>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (Auth::hasPermission('settings.manage_anonymization')): ?>
                    <a href="<?php echo APP_URL; ?>admin/anonymization-settings" class="menu-card">
                        <div class="menu-card-icon">🔒</div>
                        <div class="menu-card-title">Anonymization Settings</div>
                        <div class="menu-card-description">Configure automatic ticket anonymization for GDPR compliance and data privacy.</div>
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Data Management Section - Super Admin Only -->
                <?php if (Auth::hasPermission('admin.system_maintenance')): ?>
                <div class="data-management-section" style="margin-top: 40px; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div class="section-header" style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0;">
                        <h2 style="color: #c0392b; display: flex; align-items: center; gap: 10px;">
                            ⚠️ Data Management (Super Admin Only)
                        </h2>
                        <p style="color: #666; font-size: 14px; margin-top: 10px;">
                            Delete specific data from the system. The Super Admin account (admin@helpdesk.local) will never be deleted.
                        </p>
                    </div>
                    
                    <div class="data-management-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                        <!-- Delete All Tickets -->
                        <div class="data-card" style="border: 2px solid #e74c3c; border-radius: 8px; padding: 20px; background: #fff5f5;">
                            <div style="font-size: 32px; margin-bottom: 10px;">🎫</div>
                            <h3 style="font-size: 16px; margin-bottom: 8px; color: #333;">All Tickets</h3>
                            <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Delete all tickets and their replies</p>
                            <button onclick="deleteData('tickets')" style="width: 100%; padding: 10px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; transition: background 0.3s;">
                                Delete All Tickets
                            </button>
                        </div>
                        
                        <!-- Delete All Users (except super admin) -->
                        <div class="data-card" style="border: 2px solid #e67e22; border-radius: 8px; padding: 20px; background: #fef5f1;">
                            <div style="font-size: 32px; margin-bottom: 10px;">👥</div>
                            <h3 style="font-size: 16px; margin-bottom: 8px; color: #333;">All Users</h3>
                            <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Delete all users except super admin</p>
                            <button onclick="deleteData('users')" style="width: 100%; padding: 10px; background: #e67e22; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; transition: background 0.3s;">
                                Delete All Users
                            </button>
                        </div>
                        
                        <!-- Delete All Departments -->
                        <div class="data-card" style="border: 2px solid #9b59b6; border-radius: 8px; padding: 20px; background: #f9f3fc;">
                            <div style="font-size: 32px; margin-bottom: 10px;">🏢</div>
                            <h3 style="font-size: 16px; margin-bottom: 8px; color: #333;">All Departments</h3>
                            <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Delete all departments</p>
                            <button onclick="deleteData('departments')" style="width: 100%; padding: 10px; background: #9b59b6; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; transition: background 0.3s;">
                                Delete All Departments
                            </button>
                        </div>
                        
                        <!-- Delete All Help Topics -->
                        <div class="data-card" style="border: 2px solid #3498db; border-radius: 8px; padding: 20px; background: #f0f8ff;">
                            <div style="font-size: 32px; margin-bottom: 10px;">📚</div>
                            <h3 style="font-size: 16px; margin-bottom: 8px; color: #333;">All Help Topics</h3>
                            <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Delete all help topics and SLA policies</p>
                            <button onclick="deleteData('help_topics')" style="width: 100%; padding: 10px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; transition: background 0.3s;">
                                Delete All Help Topics
                            </button>
                        </div>
                        
                        <!-- Delete All Activity Logs -->
                        <div class="data-card" style="border: 2px solid #16a085; border-radius: 8px; padding: 20px; background: #f0fdf9;">
                            <div style="font-size: 32px; margin-bottom: 10px;">📋</div>
                            <h3 style="font-size: 16px; margin-bottom: 8px; color: #333;">Activity Logs</h3>
                            <p style="font-size: 13px; color: #666; margin-bottom: 15px;">Delete all activity and deletion logs</p>
                            <button onclick="deleteData('logs')" style="width: 100%; padding: 10px; background: #16a085; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; transition: background 0.3s;">
                                Delete All Logs
                            </button>
                        </div>
                        
                        <!-- Delete Everything -->
                        <div class="data-card" style="border: 3px solid #c0392b; border-radius: 8px; padding: 20px; background: #ffe6e6; grid-column: span 1;">
                            <div style="font-size: 32px; margin-bottom: 10px;">💣</div>
                            <h3 style="font-size: 16px; margin-bottom: 8px; color: #c0392b; font-weight: 700;">DELETE EVERYTHING</h3>
                            <p style="font-size: 13px; color: #c0392b; margin-bottom: 15px; font-weight: 600;">Reset entire system (keeps super admin)</p>
                            <button onclick="deleteData('all')" style="width: 100%; padding: 12px; background: #c0392b; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 700; transition: background 0.3s; font-size: 14px;">
                                🔥 DELETE ALL DATA
                            </button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- My Assigned Tickets Section -->
                <div class="assigned-tickets-section">
                    <div class="section-header">
                        <h2>📋 My Assigned Tickets</h2>
                        <span class="ticket-count-badge"><?php echo count($myAssignedTickets); ?> tickets</span>
                    </div>
                    
                    <?php if (count($myAssignedTickets) > 0): ?>
                        <div class="tickets-table-container">
                            <table class="tickets-table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Ticket</th>
                                        <th>Last Updated</th>
                                        <th>Subject</th>
                                        <th>From</th>
                                        <th>Priority</th>
                                        <th>Assigned To</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($myAssignedTickets as $ticket): ?>
                                        <tr class="ticket-row" onclick="window.location.href='<?php echo APP_URL; ?>admin/tickets'">
                                            <td><input type="checkbox" onclick="event.stopPropagation()"></td>
                                            <td>
                                                <div class="ticket-number">
                                                    <?php 
                                                    $icon = ($ticket['source'] ?? 'web') === 'email' ? '📧' : '📝';
                                                    echo $icon . ' ' . ($ticket['ticket_number'] ?? 'TKT-' . str_pad($ticket['id'], 6, '0', STR_PAD_LEFT));
                                                    ?>
                                                </div>
                                            </td>
                                            <td><?php echo date('m/d/Y h:i A', strtotime($ticket['updated_at'] ?? $ticket['created_at'])); ?></td>
                                            <td>
                                                <div class="ticket-subject">
                                                    <?php 
                                                    $hasAttachment = isset($ticket['has_attachment']) && $ticket['has_attachment'];
                                                    echo $hasAttachment ? '📎 ' : '';
                                                    echo htmlspecialchars($ticket['title'] ?? $ticket['description'] ?? 'No subject'); 
                                                    ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars(($ticket['user_firstname'] ?? $ticket['firstname'] ?? 'Unknown') . ' ' . ($ticket['user_lastname'] ?? $ticket['lastname'] ?? '')); ?></td>
                                            <td>
                                                <span class="priority-badge priority-<?php echo strtolower($ticket['priority'] ?? 'normal'); ?>">
                                                    <?php echo ucfirst($ticket['priority'] ?? 'Normal'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars(($ticket['assigned_firstname'] ?? 'Support') . ' ' . ($ticket['assigned_lastname'] ?? 'Agent')); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>🎯 No tickets assigned to you yet.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- All Assigned Tickets Section -->
                <div class="assigned-tickets-section">
                    <div class="section-header">
                        <h2>👥 All Assigned Tickets</h2>
                        <span class="ticket-count-badge">
                            <?php 
                            $allAssignedCount = count(array_filter($allTickets, fn($t) => !empty($t['assigned_to'])));
                            echo $allAssignedCount . ' tickets'; 
                            ?>
                        </span>
                    </div>
                    
                    <?php 
                    $allAssignedTickets = array_filter($allTickets, fn($t) => !empty($t['assigned_to']));
                    if (count($allAssignedTickets) > 0): 
                    ?>
                        <div class="tickets-table-container">
                            <table class="tickets-table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Ticket</th>
                                        <th>Last Updated</th>
                                        <th>Subject</th>
                                        <th>From</th>
                                        <th>Priority</th>
                                        <th>Assigned To</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $displayLimit = 15; // Show first 15
                                    $displayedCount = 0;
                                    
                                    foreach ($allAssignedTickets as $ticket): 
                                        if ($displayedCount >= $displayLimit) break;
                                        $displayedCount++;
                                        
                                        // Get assigned agent name from query results (PERFORMANCE: No additional queries needed)
                                        $assignedName = ($ticket['assigned_agent_firstname'] ?? '') . ' ' . ($ticket['assigned_agent_lastname'] ?? '');
                                        $assignedName = trim($assignedName) ?: 'Unassigned';
                                    ?>
                                        <tr class="ticket-row" onclick="window.location.href='<?php echo APP_URL; ?>admin/tickets'">
                                            <td><input type="checkbox" onclick="event.stopPropagation()"></td>
                                            <td>
                                                <div class="ticket-number">
                                                    <?php 
                                                    $icon = ($ticket['source'] ?? 'web') === 'email' ? '📧' : '📝';
                                                    echo $icon . ' ' . ($ticket['ticket_number'] ?? 'TKT-' . str_pad($ticket['id'], 6, '0', STR_PAD_LEFT));
                                                    ?>
                                                </div>
                                            </td>
                                            <td><?php echo date('m/d/Y h:i A', strtotime($ticket['updated_at'] ?? $ticket['created_at'])); ?></td>
                                            <td>
                                                <div class="ticket-subject">
                                                    <?php 
                                                    $hasAttachment = isset($ticket['has_attachment']) && $ticket['has_attachment'];
                                                    echo $hasAttachment ? '📎 ' : '';
                                                    echo htmlspecialchars($ticket['title'] ?? $ticket['description'] ?? 'No subject'); 
                                                    ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars(($ticket['firstname'] ?? 'Unknown') . ' ' . ($ticket['lastname'] ?? '')); ?></td>
                                            <td>
                                                <span class="priority-badge priority-<?php echo strtolower($ticket['priority'] ?? 'normal'); ?>">
                                                    <?php echo ucfirst($ticket['priority'] ?? 'Normal'); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($assignedName); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($allAssignedTickets) > $displayLimit): ?>
                            <div class="view-more-container">
                                <a href="<?php echo APP_URL; ?>admin/tickets" class="view-more-btn">
                                    View all <?php echo count($allAssignedTickets); ?> assigned tickets →
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>📋 No tickets have been assigned yet.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Analytics Section -->
                <div class="analytics-container">
                    <!-- Ticket Activity Chart -->
                    <div class="analytics-section">
                        <div class="analytics-header">
                            <div class="analytics-title">
                                Ticket Activity
                                <span class="info-icon">?</span>
                            </div>
                            <div class="analytics-controls">
                                <div class="period-selector">
                                    <label>Report timeframe:</label>
                                    <select id="timeframeSelect" onchange="updateChart()">
                                        <option value="week">Last week</option>
                                        <option value="month" selected>Last month</option>
                                        <option value="quarter">Last quarter</option>
                                        <option value="year">Last year</option>
                                    </select>
                                </div>
                                <div class="period-selector">
                                    <label>period:</label>
                                    <select id="periodSelect" onchange="updateChart()">
                                        <option value="today" selected>Up to today</option>
                                        <option value="yesterday">Up to yesterday</option>
                                        <option value="last7">Last 7 days</option>
                                        <option value="last30">Last 30 days</option>
                                    </select>
                                </div>
                                <button class="btn-refresh" onclick="refreshChart()">
                                    🔄 Refresh
                                </button>
                            </div>
                        </div>

                        <div class="chart-container">
                            <canvas id="ticketActivityChart"></canvas>
                        </div>
                    </div>

                    <!-- Statistics Section -->
                    <div class="analytics-section">
                        <div class="analytics-header">
                            <div class="analytics-title">
                                Statistics
                                <span class="info-icon">?</span>
                            </div>
                            <button class="export-btn" onclick="exportStatistics()">
                                ☁️ Export
                            </button>
                        </div>

                        <p style="color: #999; font-size: 13px; margin-bottom: 20px;">
                            Statistics of tickets organized by department, help topic, and agent.
                        </p>

                        <p style="color: #666; font-size: 13px; margin-bottom: 20px;">
                            <strong>Range:</strong> 
                            <span id="statsRange"><?php 
                                $now = new DateTime();
                                $start = new DateTime('first day of September this year');
                                echo $start->format('F d, Y') . ' - ' . $now->format('F d, Y') . ' (America/New_York)';
                            ?></span>
                        </p>

                        <!-- Stat Tabs -->
                        <div class="tab-buttons">
                            <button class="stat-tab active" onclick="showStatTab('department')">
                                🏢 Department
                            </button>
                            <button class="stat-tab" onclick="showStatTab('topic')">
                                📌 Topics
                            </button>
                            <button class="stat-tab" onclick="showStatTab('agent')">
                                👤 Agent
                            </button>
                        </div>

                        <!-- Statistics Table -->
                        <table class="statistics-table" id="departmentStats">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Opened</th>
                                    <th>Assigned</th>
                                    <th>Overdue</th>
                                    <th>Closed</th>
                                    <th>Reopened</th>
                                    <th>Deleted</th>
                                    <th>Service Time</th>
                                    <th>Response Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Create a lookup array for metrics
                                $metricsLookup = [];
                                if (isset($departmentMetrics)) {
                                    foreach ($departmentMetrics as $metric) {
                                        $metricsLookup[$metric['name']] = $metric;
                                    }
                                }
                                
                                foreach ($statisticsData['department'] as $dept): 
                                    $metrics = $metricsLookup[$dept['name']] ?? null;
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($dept['name']); ?></strong></td>
                                    <td class="stat-number"><?php echo $dept['opened']; ?></td>
                                    <td class="stat-number"><?php echo $dept['assigned']; ?></td>
                                    <td class="stat-number">
                                        <?php 
                                        // Show awaiting response count (overdue without reply)
                                        echo $metrics ? $metrics['awaiting_count'] : 0; 
                                        ?>
                                    </td>
                                    <td class="stat-number"><?php echo $dept['closed']; ?></td>
                                    <td class="stat-number"><?php echo $dept['reopened']; ?></td>
                                    <td class="stat-number"><?php echo $dept['deleted']; ?></td>
                                    <td class="stat-time"><?php echo $metrics ? $metrics['service_time_formatted'] : '—'; ?></td>
                                    <td class="stat-time"><?php echo $metrics ? $metrics['response_time_formatted'] : '—'; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <table class="statistics-table" id="topicStats" style="display: none;">
                            <thead>
                                <tr>
                                    <th>Topic</th>
                                    <th>Opened</th>
                                    <th>Assigned</th>
                                    <th>Overdue</th>
                                    <th>Closed</th>
                                    <th>Reopened</th>
                                    <th>Deleted</th>
                                    <th>Service Time</th>
                                    <th>Response Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($statisticsData['topic'])): ?>
                                    <?php foreach ($statisticsData['topic'] as $topic): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($topic['name']); ?></strong></td>
                                        <td class="stat-number"><?php echo $topic['opened']; ?></td>
                                        <td class="stat-number"><?php echo $topic['assigned']; ?></td>
                                        <td class="stat-number">
                                            <?php 
                                            // Find awaiting count for this topic
                                            $awaitingCount = 0;
                                            foreach ($topicAwaitingCounts as $count) {
                                                $topicName = $count['topic_name'] ?: CATEGORY_UNCATEGORIZED;
                                                if ($topicName === $topic['name']) {
                                                    $awaitingCount = $count['awaiting_count'];
                                                    break;
                                                }
                                            }
                                            echo $awaitingCount;
                                            ?>
                                        </td>
                                        <td class="stat-number"><?php echo $topic['closed']; ?></td>
                                        <td class="stat-number"><?php echo $topic['reopened']; ?></td>
                                        <td class="stat-number"><?php echo $topic['deleted']; ?></td>
                                        <td class="stat-time">
                                            <?php 
                                            echo isset($topicServiceMetrics[$topic['name']]) 
                                                ? $topicServiceMetrics[$topic['name']]['formatted'] 
                                                : '—'; 
                                            ?>
                                        </td>
                                        <td class="stat-time">
                                            <?php 
                                            echo isset($topicResponseMetrics[$topic['name']]) 
                                                ? $topicResponseMetrics[$topic['name']]['formatted'] 
                                                : '—'; 
                                            ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" style="text-align: center; color: #999;">No topics data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <table class="statistics-table" id="agentStats" style="display: none;">
                            <thead>
                                <tr>
                                    <th>Agent</th>
                                    <th>Opened</th>
                                    <th>Assigned</th>
                                    <th>Overdue</th>
                                    <th>Closed</th>
                                    <th>Reopened</th>
                                    <th>Deleted</th>
                                    <th>Service Time</th>
                                    <th>Response Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($statisticsData['agent'])): ?>
                                    <?php foreach ($statisticsData['agent'] as $agent): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($agent['name']); ?></strong></td>
                                        <td class="stat-number"><?php echo $agent['opened']; ?></td>
                                        <td class="stat-number"><?php echo $agent['assigned']; ?></td>
                                        <td class="stat-number">
                                            <?php 
                                            // Find awaiting count for this agent
                                            $awaitingCount = 0;
                                            foreach ($agentAwaitingCounts as $count) {
                                                if ($count['agent_name'] === $agent['name']) {
                                                    $awaitingCount = $count['awaiting_count'];
                                                    break;
                                                }
                                            }
                                            echo $awaitingCount;
                                            ?>
                                        </td>
                                        <td class="stat-number"><?php echo $agent['closed']; ?></td>
                                        <td class="stat-number"><?php echo $agent['reopened']; ?></td>
                                        <td class="stat-number"><?php echo $agent['deleted']; ?></td>
                                        <td class="stat-time">
                                            <?php 
                                            echo isset($agentServiceMetrics[$agent['name']]) 
                                                ? $agentServiceMetrics[$agent['name']]['formatted'] 
                                                : '—'; 
                                            ?>
                                        </td>
                                        <td class="stat-time">
                                            <?php 
                                            echo isset($agentResponseMetrics[$agent['name']]) 
                                                ? $agentResponseMetrics[$agent['name']]['formatted'] 
                                                : '—'; 
                                            ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" style="text-align: center; color: #999;">No agent data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let ticketActivityChart = null;
        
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
            
            initializeChart();
        });
        
        // Real data from PHP
        const realChartData = {
            labels: <?php echo json_encode($chartData['labels']); ?>,
            created: <?php echo json_encode($chartData['created']); ?>,
            closed: <?php echo json_encode($chartData['closed']); ?>
        };
        
        const realStatsData = <?php echo json_encode($statisticsData); ?>;

        function initializeChart() {
            const ctx = document.getElementById('ticketActivityChart').getContext('2d');
            
            // Use real data
            const chartData = {
                labels: realChartData.labels,
                created: realChartData.created,
                closed: realChartData.closed
            };
            
            ticketActivityChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Created',
                            data: chartData.created,
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.05)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#667eea',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Closed',
                            data: chartData.closed,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.05)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#28a745',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                padding: 15,
                                font: { size: 12, weight: 600 },
                                color: '#666'
                            }
                        },
                        filler: {
                            propagate: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#999',
                                font: { size: 11 }
                            },
                            grid: {
                                color: '#f0f0f0',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                color: '#999',
                                font: { size: 11 }
                            },
                            grid: {
                                display: false,
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        }

        function updateChart() {
            if (ticketActivityChart) {
                ticketActivityChart.destroy();
                initializeChart();
            }
        }

        function refreshChart() {
            // In a real app, this would fetch new data from server
            location.reload();
        }

        function showStatTab(tab) {
            // Hide all tables
            document.getElementById('departmentStats').style.display = 'none';
            document.getElementById('topicStats').style.display = 'none';
            document.getElementById('agentStats').style.display = 'none';

            // Remove active class from all tabs
            document.querySelectorAll('.stat-tab').forEach(t => t.classList.remove('active'));

            // Show selected table and mark tab as active
            if (tab === 'department') {
                document.getElementById('departmentStats').style.display = 'table';
                event.target.classList.add('active');
            } else if (tab === 'topic') {
                document.getElementById('topicStats').style.display = 'table';
                event.target.classList.add('active');
            } else if (tab === 'agent') {
                document.getElementById('agentStats').style.display = 'table';
                event.target.classList.add('active');
            }
        }

        function exportStatistics() {
            alert('Export functionality would be implemented here.\nYou can export statistics as CSV or PDF.');
        }

        function toggleNotifications(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('active');
        }

        function markNotificationRead(notificationId, event) {
            event.stopPropagation();

            const formData = new FormData();
            formData.append('id', notificationId);

            fetch('<?php echo APP_URL; ?>admin/mark-notification-as-read', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove unread class
                    event.currentTarget.classList.remove('unread');
                    
                    // Navigate to ticket if it has a related_ticket_id
                    const ticketId = event.currentTarget.dataset.ticketId;
                    if (ticketId) {
                        window.location.href = '<?php echo APP_URL; ?>admin/tickets';
                    }
                    
                    // Refresh badge
                    updateNotificationBadge();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function markAllNotificationsRead(event) {
            event.stopPropagation();

            const formData = new FormData();

            fetch('<?php echo APP_URL; ?>admin/mark-all-notifications-as-read', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove all unread classes
                    document.querySelectorAll('.notification-item.unread').forEach(item => {
                        item.classList.remove('unread');
                    });
                    // Refresh badge
                    updateNotificationBadge();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function clearAllNotifications(event) {
            event.stopPropagation();
            
            const formData = new FormData();

            fetch('<?php echo APP_URL; ?>admin/mark-all-notifications-as-read', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear the notification list
                    document.getElementById('notificationList').innerHTML = '<div class="notification-empty">No notifications yet</div>';
                    // Hide clear all button and footer
                    const footer = document.querySelector('.notification-footer');
                    if (footer) footer.style.display = 'none';
                    // Refresh badge
                    updateNotificationBadge();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function updateNotificationBadge() {
            fetch('<?php echo APP_URL; ?>admin/get-notifications-count')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.notification-badge');
                if (data.unread_count > 0) {
                    if (!badge) {
                        const bell = document.querySelector('.notification-bell');
                        bell.innerHTML = '🔔<span class="notification-badge">' + data.unread_count + '</span>';
                    } else {
                        badge.textContent = data.unread_count;
                    }
                } else {
                    if (badge) badge.remove();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Close notification dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('notificationDropdown');
            const bell = document.querySelector('.notification-bell');
            
            // Only close if clicking outside the bell area
            if (dropdown && bell && !bell.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });

        // Refresh notifications every 30 seconds
        setInterval(function() {
            updateNotificationBadge();
        }, 30000);

        // Data Management Functions (Super Admin Only)
        function deleteData(dataType) {
            const confirmations = {
                'tickets': 'Are you sure you want to delete ALL TICKETS and their replies? This action cannot be undone!',
                'users': 'Are you sure you want to delete ALL USERS (except super admin)? This will also delete their tickets!',
                'departments': 'Are you sure you want to delete ALL DEPARTMENTS? This action cannot be undone!',
                'help_topics': 'Are you sure you want to delete ALL HELP TOPICS and SLA policies? This action cannot be undone!',
                'logs': 'Are you sure you want to delete ALL ACTIVITY LOGS? This action cannot be undone!',
                'all': '⚠️ FINAL WARNING ⚠️\n\nThis will DELETE EVERYTHING:\n- All Tickets\n- All Users (except super admin)\n- All Departments\n- All Help Topics\n- All Logs\n\nTHIS ACTION CANNOT BE UNDONE!\n\nType "DELETE ALL" to confirm:'
            };

            if (dataType === 'all') {
                const confirmation = prompt(confirmations[dataType]);
                if (confirmation !== 'DELETE ALL') {
                    alert('Action cancelled. You must type "DELETE ALL" to confirm.');
                    return;
                }
            } else {
                if (!confirm(confirmations[dataType])) {
                    return;
                }
            }

            // Second confirmation
            if (!confirm('Are you absolutely sure? Click OK to proceed with deletion.')) {
                return;
            }

            const formData = new FormData();
            formData.append('data_type', dataType);

            fetch('<?php echo APP_URL; ?>admin/delete-data', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Data deleted successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete data'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: Failed to delete data');
            });
        }
    </script>
</body>

</html>
