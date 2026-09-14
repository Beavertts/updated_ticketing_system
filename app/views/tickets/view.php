<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket <?php echo htmlspecialchars($ticket['ticket_number']); ?> - <?php echo APP_NAME; ?></title>
    <script src="<?php echo APP_URL; ?>js/tinymce-loader.js"></script>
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

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
        }

        .navbar-menu {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        .navbar-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .ticket-header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .ticket-title {
            font-size: 28px;
            color: #333;
            margin-bottom: 15px;
        }

        .ticket-meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .meta-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }

        .meta-label {
            color: #777;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .meta-value {
            color: #333;
            font-size: 16px;
            font-weight: 600;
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

        .ticket-description {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            line-height: 1.6;
            color: #555;
        }

        .replies-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .replies-header {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .reply {
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .reply-author {
            color: #667eea;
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
        .ticket-description p, .reply-message p {
            margin: 0 0 10px 0;
        }
        
        .ticket-description ul, .reply-message ul,
        .ticket-description ol, .reply-message ol {
            margin: 10px 0;
            padding-left: 25px;
        }
        
        .ticket-description li, .reply-message li {
            margin: 5px 0;
        }
        
        .ticket-description strong, .reply-message strong,
        .ticket-description b, .reply-message b {
            font-weight: 600;
            color: #222;
        }
        
        .ticket-description em, .reply-message em,
        .ticket-description i, .reply-message i {
            font-style: italic;
        }
        
        .ticket-description h1, .reply-message h1,
        .ticket-description h2, .reply-message h2,
        .ticket-description h3, .reply-message h3 {
            margin: 15px 0 10px 0;
            color: #333;
        }
        
        .ticket-description h1, .reply-message h1 {
            font-size: 24px;
        }
        
        .ticket-description h2, .reply-message h2 {
            font-size: 20px;
        }
        
        .ticket-description h3, .reply-message h3 {
            font-size: 18px;
        }
        
        .ticket-description a, .reply-message a {
            color: #667eea;
            text-decoration: underline;
        }
        
        .ticket-description code, .reply-message code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        
        .ticket-description pre, .reply-message pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            margin: 10px 0;
        }
        
        .ticket-description table, .reply-message table {
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
        }
        
        .ticket-description th, .reply-message th,
        .ticket-description td, .reply-message td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .ticket-description th, .reply-message th {
            background: #f4f4f4;
            font-weight: 600;
        }

        .add-reply-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
            resize: vertical;
            min-height: 120px;
        }

        textarea:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.1);
        }

        input[type="file"] {
            min-height: auto;
            resize: none;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-reopen-action {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            padding: 10px 20px;
            font-size: 14px;
            margin-right: 10px;
        }

        .btn-reopen-action:hover {
            transform: translateY(-2px);
        }

        /* Anonymization Control Buttons */
        .btn-anonymize,
        .btn-restore,
        .btn-prevent,
        .btn-allow,
        .btn-delete-permanent {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-anonymize {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            color: white;
        }

        .btn-anonymize:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .btn-restore {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
        }

        .btn-restore:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .btn-prevent {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
        }

        .btn-prevent:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .btn-allow {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #333;
        }

        .btn-allow:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .btn-delete-permanent {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .btn-delete-permanent:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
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

        .close-ticket-section {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .close-ticket-section h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .attachments-section {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #e9ecef;
        }

        .attachments-title {
            font-weight: 600;
            color: #555;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .attachment-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin: 5px 5px 5px 0;
            text-decoration: none;
            color: #495057;
            transition: all 0.2s;
        }

        .attachment-item:hover {
            background: #e9ecef;
            border-color: #667eea;
            color: #667eea;
        }

        .attachment-item i {
            font-size: 16px;
        }

        .attachment-name {
            font-size: 13px;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .attachment-size {
            font-size: 11px;
            color: #999;
            margin-left: 5px;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            .navbar {
                padding: 12px 20px;
            }

            .navbar-brand {
                font-size: 20px;
            }

            .navbar-menu {
                gap: 20px;
            }

            .navbar-menu a {
                font-size: 14px;
            }

            .container {
                max-width: 850px;
                margin: 30px auto;
                padding: 0 15px;
            }

            .ticket-title {
                font-size: 24px;
            }

            .ticket-meta {
                grid-template-columns: repeat(2, 1fr);
            }

            .ticket-header,
            .ticket-description,
            .replies-section,
            .add-reply-section {
                padding: 20px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            .navbar {
                flex-direction: column;
                padding: 12px;
                gap: 10px;
            }

            .navbar-brand {
                font-size: 18px;
            }

            .navbar-menu {
                gap: 12px;
                width: 100%;
                justify-content: center;
            }

            .navbar-menu a {
                font-size: 12px;
            }

            .container {
                max-width: 100%;
                margin: 15px;
                padding: 0 10px;
            }

            .back-link {
                font-size: 12px;
            }

            .ticket-header {
                padding: 15px;
                border-radius: 8px;
            }

            .ticket-title {
                font-size: 20px;
            }

            .ticket-meta {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .meta-item {
                padding: 10px;
            }

            .meta-label {
                font-size: 10px;
            }

            .meta-value {
                font-size: 14px;
            }

            .ticket-description,
            .replies-section,
            .add-reply-section {
                padding: 15px;
                border-radius: 8px;
            }

            .replies-header {
                font-size: 16px;
                margin-bottom: 12px;
            }

            .reply {
                padding: 12px;
                margin-bottom: 12px;
            }

            .reply-author {
                font-size: 13px;
            }

            .reply-date {
                font-size: 11px;
            }

            .reply-message {
                font-size: 13px;
            }

            textarea {
                padding: 10px;
                font-size: 13px;
                min-height: 80px;
            }

            .btn {
                padding: 10px 16px;
                font-size: 13px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            label {
                font-size: 12px;
            }
        }

        @media (max-width: 479px) {
            .navbar {
                flex-direction: column;
                padding: 10px;
                gap: 8px;
            }

            .navbar-brand {
                font-size: 16px;
            }

            .navbar-menu {
                gap: 8px;
                width: 100%;
                justify-content: space-around;
            }

            .navbar-menu a {
                font-size: 11px;
            }

            .container {
                max-width: 100%;
                margin: 10px;
                padding: 0 8px;
            }

            .back-link {
                font-size: 11px;
            }

            .ticket-header {
                padding: 12px;
                border-radius: 6px;
                margin-bottom: 10px;
            }

            .ticket-title {
                font-size: 18px;
                margin-bottom: 10px;
            }

            .ticket-meta {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .meta-item {
                padding: 8px;
            }

            .meta-label {
                font-size: 9px;
            }

            .meta-value {
                font-size: 12px;
            }

            .badge {
                padding: 3px 6px;
                font-size: 10px;
            }

            .ticket-description,
            .replies-section,
            .add-reply-section {
                padding: 10px;
                border-radius: 6px;
                margin-bottom: 10px;
            }

            .replies-header {
                font-size: 14px;
                margin-bottom: 10px;
            }

            .reply {
                padding: 10px;
                margin-bottom: 10px;
            }

            .reply-author {
                font-size: 12px;
            }

            .reply-date {
                font-size: 10px;
            }

            .reply-message {
                font-size: 12px;
                line-height: 1.4;
            }

            textarea {
                padding: 8px;
                font-size: 13px;
                min-height: 70px;
            }

            .btn {
                width: 100%;
                padding: 10px;
                font-size: 12px;
            }

            .form-group {
                margin-bottom: 12px;
            }

            label {
                font-size: 11px;
                margin-bottom: 4px;
            }

            .close-ticket-section {
                padding: 10px;
                border-radius: 6px;
            }

            .close-ticket-section h3 {
                font-size: 14px;
                margin-bottom: 10px;
            }

            .alert {
                padding: 10px;
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        @media print {
            .navbar,
            .back-link {
                display: none;
            }

            .btn {
                display: none;
            }

            .container {
                max-width: 100%;
            }

            .ticket-header,
            .ticket-description,
            .replies-section {
                box-shadow: none;
                border: 1px solid #ddd;
                page-break-inside: avoid;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-brand"><?php echo APP_NAME; ?></div>
        <ul class="navbar-menu">
            <li><a href="<?php echo APP_URL; ?>dashboard">My Tickets</a></li>
            <li><a href="<?php echo APP_URL; ?>create-ticket">Create Ticket</a></li>
            <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <a href="<?php echo APP_URL; ?>dashboard" class="back-link">← Back to Tickets</a>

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
        
        <?php if ($debug = getSessionMessage('email_debug')): ?>
            <div class="alert" style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px;">
                <strong>Email Debug:</strong> <?php echo htmlspecialchars($debug); ?>
            </div>
        <?php endif; ?>

        <div class="ticket-header">
            <div class="ticket-title"><?php echo htmlspecialchars($ticket['title']); ?></div>
            <div class="ticket-meta">
                <div class="meta-item">
                    <div class="meta-label">Ticket #</div>
                    <div class="meta-value"><?php echo htmlspecialchars($ticket['ticket_number']); ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Ticket ID</div>
                    <div class="meta-value">#<?php echo htmlspecialchars($ticket['id']); ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Status</div>
                    <div class="meta-value"><span class="badge badge-<?php echo htmlspecialchars($ticket['status']); ?>"><?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?></span></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Priority</div>
                    <div class="meta-value"><span class="badge badge-<?php echo htmlspecialchars($ticket['priority']); ?>"><?php echo ucfirst($ticket['priority']); ?></span></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Help Topic</div>
                    <div class="meta-value"><?php echo htmlspecialchars($ticket['category']); ?></div>
                </div>
            </div>

            <?php
            // Show anonymization status and controls
            require_once __DIR__ . '/../../models/Anonymization.php';
            $anonModel = new Anonymization();
            $canAnonymize = isset($_SESSION['permissions']) && in_array('ticket.anonymize', $_SESSION['permissions']);
            $canPrevent = isset($_SESSION['permissions']) && in_array('ticket.prevent_anonymization', $_SESSION['permissions']);
            $allowPermanent = $anonModel->getSetting('allow_permanent_deletion', '0') === '1';
            
            if ($ticket['is_anonymized'] || $ticket['prevent_anonymization'] || $canAnonymize || $canPrevent): ?>
                <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid <?php echo $ticket['is_anonymized'] ? '#6c757d' : ($ticket['prevent_anonymization'] ? '#28a745' : '#007bff'); ?>;">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <?php if ($ticket['is_anonymized']): ?>
                                <span style="font-size: 20px; background: white; padding: 8px 15px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                    🔒 <strong>Anonymized</strong>
                                </span>
                                <span style="font-size: 13px; color: #666;">
                                    User data anonymized on <?php echo date('M j, Y', strtotime($ticket['anonymized_at'])); ?>
                                </span>
                            <?php endif; ?>
                            
                            <?php if ($ticket['prevent_anonymization'] && !$ticket['is_anonymized']): ?>
                                <span style="font-size: 20px; background: white; padding: 8px 15px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                    🛡️ <strong>Protected</strong>
                                </span>
                                <span style="font-size: 13px; color: #666;">
                                    Protected from automatic anonymization
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($canAnonymize || $canPrevent): ?>
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <?php if ($canAnonymize && !$ticket['is_anonymized']): ?>
                                    <button onclick="anonymizeNow(<?php echo $ticket['id']; ?>)" 
                                            class="btn-anonymize" 
                                            title="Immediately anonymize this ticket">
                                        🔒 Anonymize Now
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($canAnonymize && $ticket['is_anonymized'] && $ticket['original_user_data']): ?>
                                    <button onclick="restoreData(<?php echo $ticket['id']; ?>)" 
                                            class="btn-restore" 
                                            title="Restore original user data">
                                        ↩️ Restore Data
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($canAnonymize && $ticket['is_anonymized'] && $ticket['original_user_data'] && $allowPermanent): ?>
                                    <button onclick="permanentlyDelete(<?php echo $ticket['id']; ?>)" 
                                            class="btn-delete-permanent" 
                                            title="Permanently delete original data (irreversible)">
                                        🗑️ Delete Permanently
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($canPrevent): ?>
                                    <?php if ($ticket['prevent_anonymization']): ?>
                                        <button onclick="togglePrevent(<?php echo $ticket['id']; ?>, false)" 
                                                class="btn-allow" 
                                                title="Remove protection - allow anonymization">
                                            ✓ Allow Anonymization
                                        </button>
                                    <?php else: ?>
                                        <button onclick="togglePrevent(<?php echo $ticket['id']; ?>, true)" 
                                                class="btn-prevent" 
                                                title="Protect from automatic anonymization">
                                            🛡️ Prevent Anonymization
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($ticket['is_anonymized'] && !$ticket['original_user_data']): ?>
                        <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-radius: 4px; color: #856404; font-size: 12px;">
                            ⚠️ Original user data was permanently deleted and cannot be restored.
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php
            // Show reopen button for closed tickets within 15 days
            if ($ticket['status'] === 'closed') {
                $closedAt = strtotime($ticket['updated_at']);
                $daysAgo = (time() - $closedAt) / (60 * 60 * 24);
                $daysRemaining = 15 - $daysAgo;
                
                if ($daysRemaining > 0) {
                    echo '<div style="margin-top: 15px;">';
                    echo '<button onclick="reopenTicketFromView(' . $ticket['id'] . ')" class="btn btn-reopen-action" title="Reopen this ticket (expires in ' . ceil($daysRemaining) . ' days)">🔄 Reopen Ticket</button>';
                    echo '<span style="margin-left: 10px; color: #666; font-size: 12px;">Expires in ' . ceil($daysRemaining) . ' day' . (ceil($daysRemaining) > 1 ? 's' : '') . '</span>';
                    echo '</div>';
                } else {
                    echo '<div style="margin-top: 15px; padding: 10px; background: #fff3cd; border-radius: 5px; color: #856404; font-size: 12px;">';
                    echo '⏰ Reopen window has expired (15 days since closure). Please create a new ticket if you need further assistance.';
                    echo '</div>';
                }
            }
            ?>
        </div>

        <div class="ticket-description">
            <h3 style="margin-bottom: 15px;">Description</h3>
            <?php 
            require_once '../app/helpers/HtmlHelper.php';
            echo HtmlHelper::display($ticket['description']); 
            ?>

            <?php
            $ticketCustomFields = json_decode($ticket['custom_fields'] ?? '', true);
            if (is_array($ticketCustomFields) && !empty($ticketCustomFields)): ?>
                <div style="margin-top: 25px; padding: 18px; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 8px;">
                    <h4 style="color: #333; margin-bottom: 12px;">Additional Information</h4>
                    <?php foreach ($ticketCustomFields as $label => $value): ?>
                        <div style="margin-bottom: 10px; word-break: break-word;">
                            <div style="font-size: 12px; color: #888; font-weight: 600; text-transform: uppercase;"><?php echo htmlspecialchars($label); ?></div>
                            <div style="color: #333;"><?php echo htmlspecialchars($value); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($ticketAttachments)): ?>
                <div class="attachments-section">
                    <div class="attachments-title">
                        <i class="fas fa-paperclip"></i> Attachments (<?php echo count($ticketAttachments); ?>)
                    </div>
                    <?php foreach ($ticketAttachments as $attachment): ?>
                        <a href="<?php echo APP_URL; ?>download-attachment?id=<?php echo $attachment['id']; ?>" 
                           class="attachment-item" 
                           target="_blank"
                           title="<?php echo htmlspecialchars($attachment['original_filename']); ?>">
                            <i class="fas <?php echo Attachment::getFileIcon($attachment['file_type']); ?>"></i>
                            <span class="attachment-name"><?php echo htmlspecialchars($attachment['original_filename']); ?></span>
                            <span class="attachment-size">(<?php echo Attachment::formatFileSize($attachment['file_size']); ?>)</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="replies-section">
            <div class="replies-header">Replies (<?php echo count($replies); ?>)</div>

            <?php if (count($replies) > 0): ?>
                <?php foreach ($replies as $reply): ?>
                    <div class="reply">
                        <div class="reply-author"><?php echo htmlspecialchars($reply['firstname'] . ' ' . $reply['lastname']); ?>
                            <span style="font-size: 11px; color: #999;">- <?php echo htmlspecialchars($reply['role']); ?></span>
                        </div>
                        <div class="reply-date"><?php echo date('M d, Y \a\t H:i', strtotime($reply['created_at'])); ?></div>
                        <div class="reply-message"><?php echo HtmlHelper::display($reply['message']); ?></div>
                        
                        <?php if (isset($replyAttachments[$reply['id']]) && !empty($replyAttachments[$reply['id']])): ?>
                            <div class="attachments-section" style="margin-top: 10px;">
                                <div class="attachments-title">
                                    <i class="fas fa-paperclip"></i> Attachments (<?php echo count($replyAttachments[$reply['id']]); ?>)
                                </div>
                                <?php foreach ($replyAttachments[$reply['id']] as $attachment): ?>
                                    <a href="<?php echo APP_URL; ?>download-attachment?id=<?php echo $attachment['id']; ?>" 
                                       class="attachment-item" 
                                       target="_blank"
                                       title="<?php echo htmlspecialchars($attachment['original_filename']); ?>">
                                        <i class="fas <?php echo Attachment::getFileIcon($attachment['file_type']); ?>"></i>
                                        <span class="attachment-name"><?php echo htmlspecialchars($attachment['original_filename']); ?></span>
                                        <span class="attachment-size">(<?php echo Attachment::formatFileSize($attachment['file_size']); ?>)</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #999; text-align: center; padding: 20px;">No replies yet.</p>
            <?php endif; ?>
        </div>

        <?php if ($ticket['status'] !== STATUS_CLOSED): ?>
            <div class="add-reply-section">
                <h3 style="margin-bottom: 20px;">Add Reply</h3>
                <form method="POST" action="<?php echo APP_URL; ?>add-reply" enctype="multipart/form-data" id="reply-form">
                    <input type="hidden" name="ticket_id" value="<?php echo htmlspecialchars($ticket['id']); ?>">

                    <div class="form-group">
                        <label for="message">Your Reply</label>
                        <textarea id="message" name="message"></textarea>
                        <span id="message-error" style="color: #dc3545; display: none;">Please enter your reply.</span>
                    </div>

                    <div class="form-group">
                        <label for="attachments">Attachments (Optional)</label>
                        <input type="file" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.gif,.pdf">
                        <small style="display: block; margin-top: 5px; color: #666;">
                            You can attach images (JPG, PNG, GIF) or PDF files. Maximum 5MB per file.
                        </small>
                    </div>

                    <button type="submit" class="btn">Add Reply</button>
                </form>
            </div>

            <?php if ($ticket['user_id'] == $_SESSION['user_id']): ?>
                <div class="close-ticket-section">
                    <h3>Close Ticket</h3>
                    <p style="color: #555; margin-bottom: 15px;">You can close this ticket if it has been resolved.</p>
                    <form method="POST" action="<?php echo APP_URL; ?>close-ticket">
                        <input type="hidden" name="ticket_id" value="<?php echo htmlspecialchars($ticket['id']); ?>">

                        <div class="form-group">
                            <label for="resolution">Resolution Notes (Optional)</label>
                            <textarea id="resolution" name="resolution" style="min-height: 100px;"></textarea>
                        </div>

                        <button type="submit" class="btn" style="background: #dc3545;">Close This Ticket</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="background: #d1e7dd; border: 1px solid #badbcc; color: #0f5132; padding: 20px; border-radius: 10px; text-align: center;">
                <strong>This ticket has been closed.</strong>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function reopenTicketFromView(ticketId) {
            if (!confirm('Are you sure you want to reopen this ticket?')) {
                return;
            }

            const formData = new FormData();
            formData.append('id', ticketId);

            fetch('<?php echo APP_URL; ?>user-reopen-ticket', {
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
        
        // Anonymization Functions
        function anonymizeNow(ticketId) {
            if (!confirm('⚠️ Are you sure you want to anonymize this ticket?\n\nThis will replace the user\'s name, email, and phone with anonymous values.\nOriginal data will be stored encrypted and can be restored later.')) {
                return;
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('permanent', 'false');

            fetch('<?php echo APP_URL; ?>anonymize-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Ticket anonymized successfully!');
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to anonymize ticket'));
                }
            })
            .catch(error => {
                console.error('Error anonymizing ticket:', error);
                alert('❌ Error: Failed to anonymize ticket');
            });
        }

        function restoreData(ticketId) {
            if (!confirm('Are you sure you want to restore the original user data?\n\nThis will replace the anonymized data with the original name, email, and phone.')) {
                return;
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);

            fetch('<?php echo APP_URL; ?>restore-ticket', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Original data restored successfully!');
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to restore data'));
                }
            })
            .catch(error => {
                console.error('Error restoring data:', error);
                alert('❌ Error: Failed to restore data');
            });
        }

        function togglePrevent(ticketId, prevent) {
            const action = prevent ? 'protect this ticket from automatic anonymization' : 'remove protection and allow anonymization';
            if (!confirm(`Are you sure you want to ${action}?`)) {
                return;
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('prevent', prevent ? 'true' : 'false');

            fetch('<?php echo APP_URL; ?>toggle-prevent-anonymization', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to update setting'));
                }
            })
            .catch(error => {
                console.error('Error toggling prevent:', error);
                alert('❌ Error: Failed to update setting');
            });
        }

        function permanentlyDelete(ticketId) {
            if (!confirm('⚠️⚠️⚠️ PERMANENT DELETION WARNING ⚠️⚠️⚠️\n\nThis will PERMANENTLY DELETE the original user data.\n\nThis action is IRREVERSIBLE - the original data can NEVER be restored.\n\nAre you ABSOLUTELY SURE you want to proceed?')) {
                return;
            }

            // Double confirmation for permanent deletion
            const confirmation = prompt('To confirm permanent deletion, please type "DELETE" (in capital letters):');
            if (confirmation !== 'DELETE') {
                alert('Permanent deletion cancelled - confirmation text did not match.');
                return;
            }

            const formData = new FormData();
            formData.append('ticket_id', ticketId);

            fetch('<?php echo APP_URL; ?>permanently-delete-data', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Original data permanently deleted.');
                    location.reload();
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to delete data'));
                }
            })
            .catch(error => {
                console.error('Error deleting data:', error);
                alert('❌ Error: Failed to delete data');
            });
        }
        
        // Initialize TinyMCE for reply message (using external loader with CDN → local fallback)
        document.addEventListener('DOMContentLoaded', function() {
            ensureTinyMCE(function() {
                if (!window.tinymce) return;
                tinymce.init({
                    selector: '#message',
                    height: 200,
                    menubar: false,
                    plugins: ['lists', 'link', 'code', 'table'],
                    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link | code',
                    content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; }',
                    branding: false,
                    statusbar: false
                });
            });

            // Validate reply message before submit. With TinyMCE active the original
            // textarea is hidden and stays empty, so native "required" would block the
            // form. Validate from the editor content instead.
            var replyForm = document.querySelector('#reply-form');
            if (replyForm) {
                replyForm.addEventListener('submit', function(e) {
                    var editor = window.tinymce ? tinymce.get('message') : null;
                    var message = '';
                    if (editor) {
                        editor.save();
                        message = editor.getContent();
                    } else {
                        message = document.getElementById('message').value;
                    }
                    if (!message.trim() || message === '<p></p>' || message === '<p><br></p>' || message === '<p><br data-mce-bogus="1"></p>') {
                        e.preventDefault();
                        var errorEl = document.getElementById('message-error');
                        if (errorEl) errorEl.style.display = 'inline';
                    }
                });
            }
        });
    </script>
</body>

</html>
