<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Ticket Status - Guest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="<?php echo APP_URL; ?>js/tinymce-loader.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 700px;
            width: 100%;
            padding: 40px;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .header {
            margin-bottom: 30px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .search-form input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .search-form input:focus {
            outline: none;
            border-color: #667eea;
        }

        .search-form button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            animation: fadeIn 0.3s ease-out;
        }

        .alert-error {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }

        .alert-info {
            background: #eef;
            border: 1px solid #ccf;
            color: #003;
        }

        .ticket-details {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 25px;
            animation: slideIn 0.5s ease-out;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #667eea;
            min-width: 150px;
        }

        .detail-value {
            color: #333;
            text-align: right;
            flex: 1;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-open {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-in-progress {
            background: #fff3e0;
            color: #e65100;
        }

        .status-resolved {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-closed {
            background: #f3e5f5;
            color: #6a1b9a;
        }

        .replies-section {
            margin-top: 30px;
            border-top: 2px solid #f0f0f0;
            padding-top: 25px;
        }

        .replies-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .reply {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }

        .reply-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 12px;
            color: #999;
        }

        .reply-author {
            font-weight: 600;
            color: #667eea;
        }

        .reply-content {
            color: #333;
            line-height: 1.6;
        }

        /* Rich text content styling */
        .detail-value p, .reply-content p {
            margin: 0 0 10px 0;
        }
        
        .detail-value ul, .reply-content ul,
        .detail-value ol, .reply-content ol {
            margin: 10px 0;
            padding-left: 25px;
        }
        
        .detail-value li, .reply-content li {
            margin: 5px 0;
        }
        
        .detail-value strong, .reply-content strong,
        .detail-value b, .reply-content b {
            font-weight: 600;
            color: #222;
        }
        
        .detail-value em, .reply-content em,
        .detail-value i, .reply-content i {
            font-style: italic;
        }
        
        .detail-value h1, .reply-content h1,
        .detail-value h2, .reply-content h2,
        .detail-value h3, .reply-content h3 {
            margin: 15px 0 10px 0;
            color: #333;
        }
        
        .detail-value h1, .reply-content h1 {
            font-size: 24px;
        }
        
        .detail-value h2, .reply-content h2 {
            font-size: 20px;
        }
        
        .detail-value h3, .reply-content h3 {
            font-size: 18px;
        }
        
        .detail-value a, .reply-content a {
            color: #667eea;
            text-decoration: underline;
        }
        
        .detail-value code, .reply-content code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        
        .detail-value pre, .reply-content pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            margin: 10px 0;
        }
        
        .detail-value table, .reply-content table {
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
        }
        
        .detail-value th, .reply-content th,
        .detail-value td, .reply-content td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .detail-value th, .reply-content th {
            background: #f4f4f4;
            font-weight: 600;
        }

        .no-replies {
            color: #999;
            font-style: italic;
            text-align: center;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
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

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #e0e0e0;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #d0d0d0;
        }

        .reply-form-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
        }

        .reply-form-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .reply-form-section form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .reply-form-section textarea {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
            transition: border-color 0.3s ease;
        }

        .reply-form-section textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .reply-form-section button {
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .reply-form-section button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .action-buttons a,
        .action-buttons button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-close {
            background: #f44336;
            color: white;
        }

        .btn-close:hover {
            background: #da190b;
            transform: translateY(-2px);
        }

        .btn-search {
            background: #e0e0e0;
            color: #333;
        }

        .btn-search:hover {
            background: #d0d0d0;
        }

        .success-message {
            background: #e8f5e9;
            border: 1px solid #c8e6c9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            animation: fadeIn 0.3s ease-out;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            .container {
                padding: 35px;
                max-width: 650px;
            }

            h1 {
                font-size: 26px;
            }

            .subtitle {
                font-size: 13px;
            }

            .ticket-details {
                padding: 20px;
            }

            .detail-row {
                padding: 12px 0;
            }

            .search-form input {
                padding: 10px 12px;
                font-size: 14px;
            }

            .search-form button {
                padding: 10px 24px;
                font-size: 14px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }

            .container {
                padding: 20px;
                max-width: 100%;
                margin-top: 10px;
                border-radius: 8px;
            }

            h1 {
                font-size: 22px;
                margin-bottom: 8px;
            }

            .subtitle {
                font-size: 12px;
            }

            .search-form {
                flex-direction: column;
                gap: 8px;
                margin-bottom: 20px;
            }

            .search-form input {
                padding: 10px 12px;
                font-size: 13px;
                border: 1px solid #ddd;
            }

            .search-form button {
                padding: 10px 16px;
                font-size: 13px;
            }

            .ticket-details {
                padding: 15px;
                border: 1px solid #ddd;
            }

            .detail-row {
                flex-direction: column;
                gap: 5px;
                padding: 12px 0;
            }

            .detail-label {
                font-size: 13px;
                color: #667eea;
            }

            .detail-value {
                font-size: 13px;
                color: #333;
            }

            .replies-section {
                margin-top: 20px;
                padding-top: 20px;
            }

            .replies-section h3 {
                font-size: 16px;
                margin-bottom: 15px;
            }

            .reply {
                padding: 12px;
                margin-bottom: 12px;
            }

            .reply-header {
                font-size: 11px;
                margin-bottom: 8px;
            }

            .reply-content {
                font-size: 13px;
            }

            .reply-form-section {
                margin-top: 20px;
                padding-top: 20px;
            }

            .reply-form-section h3 {
                font-size: 16px;
                margin-bottom: 15px;
            }

            .reply-form-section textarea {
                padding: 10px 12px;
                font-size: 13px;
                min-height: 80px;
            }

            .reply-form-section button {
                padding: 10px 16px;
                font-size: 13px;
            }

            .action-buttons {
                gap: 8px;
                margin-top: 15px;
            }

            .action-buttons a,
            .action-buttons button {
                padding: 10px 12px;
                font-size: 12px;
            }

            .alert {
                padding: 12px;
                font-size: 12px;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 479px) {
            body {
                padding: 10px;
                align-items: flex-start;
                min-height: auto;
            }

            .container {
                padding: 12px;
                max-width: 100%;
                margin-top: 10px;
                border-radius: 8px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            }

            h1 {
                font-size: 18px;
                margin-bottom: 6px;
            }

            .subtitle {
                font-size: 11px;
            }

            .search-form {
                flex-direction: column;
                gap: 6px;
                margin-bottom: 15px;
            }

            .search-form input,
            .search-form button {
                width: 100%;
                padding: 10px;
                font-size: 12px;
            }

            .search-form button {
                padding: 10px 12px;
            }

            .ticket-details {
                padding: 12px;
                border: 1px solid #ddd;
                border-radius: 5px;
            }

            .detail-row {
                flex-direction: column;
                gap: 4px;
                padding: 10px 0;
                border-bottom: 1px solid #f5f5f5;
            }

            .detail-label {
                font-size: 12px;
                font-weight: 600;
                color: #667eea;
            }

            .detail-value {
                font-size: 12px;
                color: #333;
                text-align: left;
            }

            .status-badge {
                padding: 4px 10px;
                font-size: 10px;
            }

            .replies-section {
                margin-top: 15px;
                padding-top: 15px;
                border-top: 1px solid #f0f0f0;
            }

            .replies-section h3 {
                font-size: 14px;
                margin-bottom: 12px;
            }

            .reply {
                padding: 10px;
                margin-bottom: 10px;
                border-left: 3px solid #667eea;
                border-radius: 3px;
            }

            .reply-header {
                font-size: 10px;
                margin-bottom: 5px;
                flex-wrap: wrap;
                gap: 5px;
            }

            .reply-author {
                font-size: 10px;
            }

            .reply-content {
                font-size: 12px;
                line-height: 1.4;
            }

            .no-replies {
                padding: 12px;
                font-size: 12px;
            }

            .reply-form-section {
                margin-top: 15px;
                padding-top: 15px;
                border-top: 1px solid #f0f0f0;
            }

            .reply-form-section h3 {
                font-size: 14px;
                margin-bottom: 12px;
            }

            .reply-form-section form {
                gap: 10px;
            }

            .reply-form-section textarea {
                padding: 8px 10px;
                font-size: 12px;
                min-height: 70px;
            }

            .reply-form-section button {
                padding: 10px 12px;
                font-size: 12px;
            }

            .action-buttons {
                gap: 6px;
                margin-top: 12px;
                flex-direction: column;
            }

            .action-buttons a,
            .action-buttons button {
                width: 100%;
                padding: 10px 12px;
                font-size: 12px;
                text-align: center;
            }

            .alert {
                padding: 10px;
                font-size: 11px;
                margin-bottom: 12px;
            }

            .success-message {
                padding: 10px;
                font-size: 11px;
                margin-bottom: 12px;
            }

            .back-btn {
                margin-top: 12px;
                padding: 8px 16px;
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }

            @keyframes slideIn {
                from {
                    opacity: 1;
                    transform: translateY(0);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes fadeIn {
                from {
                    opacity: 1;
                }
                to {
                    opacity: 1;
                }
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                border: 1px solid #ddd;
                max-width: 100%;
                padding: 20px;
            }

            .search-form,
            .action-buttons,
            .reply-form-section,
            .back-btn {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="container">
        <a href="<?php echo APP_URL; ?>guest/tracking" style="display: inline-flex; align-items: center; color: #667eea; text-decoration: none; font-size: 14px; margin-bottom: 20px; font-weight: 600; transition: all 0.3s;">
            <span style="font-size: 18px; margin-right: 5px;">←</span> Back to Tracking
        </a>
        <div class="header">
            <h1>View Ticket Status</h1>
            <p class="subtitle">Enter your ticket number to check the status and view replies</p>
        </div>

        <form class="search-form" method="POST" action="<?php echo APP_URL; ?>guest/view-ticket-status">
            <div style="width: 100%; display: flex; flex-direction: column; gap: 10px;">
                <input 
                    type="email" 
                    name="email" 
                    id="emailInput"
                    placeholder="Enter your email address" 
                    value="<?php echo isset($searchEmail) && $searchEmail ? htmlspecialchars($searchEmail) : ''; ?>"
                    required
                >
                <input 
                    type="text" 
                    name="ticket_id" 
                    id="ticketInput"
                    placeholder="Enter ticket number (e.g., TKT-20251029-0123)" 
                    value="<?php echo isset($ticketId) && $ticketId ? htmlspecialchars($ticketId) : ''; ?>"
                    required
                >
            </div>
            <button type="submit" style="margin-top: 10px;">Search</button>
        </form>

        <script>
        // Clean the URL to remove ticket_number parameter for security
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.has('ticket_number')) {
                // Remove ticket_number from URL without auto-filling
                urlParams.delete('ticket_number');
                const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
                window.history.replaceState({}, '', newUrl);
            }
        });
        </script>

        <?php
        if (!empty($error)) {
            echo '<div class="alert alert-error">' . htmlspecialchars($error) . '</div>';
        } elseif (!empty($ticketId) && !empty($searchEmail)) {
            if ($ticket) {
        ?>

                <div class="ticket-details">
                    <div class="detail-row">
                        <span class="detail-label">Ticket Number:</span>
                        <span class="detail-value"><strong><?php echo htmlspecialchars($ticket['ticket_number']); ?></strong></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($ticket['email']); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($ticket['firstname'] . ' ' . $ticket['lastname']); ?></span>
                    </div>

                    <?php if (!empty($ticket['student_id'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Student ID:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($ticket['student_id']); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">
                            <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $ticket['status'])); ?>">
                                <?php echo htmlspecialchars($ticket['status']); ?>
                            </span>
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Priority:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($ticket['priority']); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Created Date:</span>
                        <span class="detail-value"><?php echo date('M d, Y H:i', strtotime($ticket['created_at'])); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Subject:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($ticket['title']); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Description:</span>
                        <span class="detail-value" style="text-align: left;">
                            <?php 
                            require_once '../app/helpers/HtmlHelper.php';
                            echo '<div style="background: #f5f5f5; padding: 10px; border-radius: 4px;">' . HtmlHelper::display($ticket['description']) . '</div>'; 
                            ?>
                            
                            <?php if (!empty($ticketAttachments)): ?>
                                <div class="attachments-section">
                                    <div class="attachments-title">
                                        <i class="fas fa-paperclip"></i> Attachments (<?php echo count($ticketAttachments); ?>)
                                    </div>
                                    <?php 
                                    require_once '../app/models/Attachment.php';
                                    foreach ($ticketAttachments as $attachment): 
                                    ?>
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

                            <?php
                            $ticketCustomFields = json_decode($ticket['custom_fields'] ?? '', true);
                            if (is_array($ticketCustomFields) && !empty($ticketCustomFields)): ?>
                                <div style="margin-top: 15px; background: #f5f5f5; padding: 10px; border-radius: 4px;">
                                    <div style="font-weight: 600; margin-bottom: 8px;">Additional Information</div>
                                    <?php foreach ($ticketCustomFields as $label => $value): ?>
                                        <div style="margin-bottom: 6px;">
                                            <span style="font-weight: 600; color: #555;"><?php echo htmlspecialchars($label); ?>:</span>
                                            <span><?php echo htmlspecialchars($value); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <?php if (!empty($replies)): ?>
                    <div class="replies-section">
                        <h3>📧 Replies (<?php echo count($replies); ?>)</h3>
                        <?php foreach ($replies as $reply): ?>
                            <div class="reply">
                                <div class="reply-header">
                                    <span class="reply-author"><?php echo htmlspecialchars($reply['user_name']); ?></span>
                                    <span><?php echo date('M d, Y H:i', strtotime($reply['created_at'])); ?></span>
                                </div>
                                <div class="reply-content">
                                    <?php echo HtmlHelper::display($reply['message']); ?>
                                    
                                    <?php if (isset($replyAttachments[$reply['id']]) && !empty($replyAttachments[$reply['id']])): ?>
                                        <div class="attachments-section" style="margin-top: 10px;">
                                            <div class="attachments-title">
                                                <i class="fas fa-paperclip"></i> Attachments (<?php echo count($replyAttachments[$reply['id']]); ?>)
                                            </div>
                                            <?php 
                                            require_once '../app/models/Attachment.php';
                                            foreach ($replyAttachments[$reply['id']] as $attachment): 
                                            ?>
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
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="replies-section">
                        <h3>📧 Replies</h3>
                        <div class="no-replies">
                            No replies yet. Our support team is working on your request.
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($ticket && $ticket['status'] !== STATUS_CLOSED): ?>
                    <div class="reply-form-section">
                        <h3>📝 Add a Reply</h3>
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert-error" style="background: #fee; border: 1px solid #fcc; color: #c33; padding: 12px; border-radius: 5px; margin-bottom: 15px;">
                                ❌ <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="success-message">
                                ✓ <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo APP_URL; ?>guest/add-reply" enctype="multipart/form-data">
                            <input type="hidden" name="ticket_id" value="<?php echo htmlspecialchars($ticket['id']); ?>">
                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($searchEmail); ?>">
                            <textarea id="guest_message" name="message" placeholder="Enter your reply here..."></textarea>
                            
                            <div style="margin-top: 15px;">
                                <label style="display: block; font-size: 14px; color: #555; margin-bottom: 8px; font-weight: 500;">
                                    📎 Attachments (Optional)
                                </label>
                                <input type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.gif,.pdf" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; background: white;">
                                <small style="display: block; margin-top: 5px; color: #999; font-size: 12px;">
                                    You can attach images (JPG, PNG, GIF) or PDF files. Maximum 5MB per file.
                                </small>
                            </div>
                            
                            <button type="submit" id="guestReplySubmitBtn">Submit Reply</button>
                        </form>
                    </div>
                <?php elseif ($ticket && $ticket['status'] === STATUS_CLOSED): ?>
                    <div style="background: #f3e5f5; border: 1px solid #ce93d8; color: #6a1b9a; padding: 15px; border-radius: 5px; margin-top: 30px; text-align: center;">
                        <strong>🔒 This ticket has been closed</strong>
                    </div>
                <?php endif; ?>

                <div class="action-buttons">
                    <a href="<?php echo APP_URL; ?>guest/tracking" class="back-btn">← Back to Tracking</a>
                    <a href="<?php echo APP_URL; ?>guest/view-ticket-status" class="btn-search">← New Search</a>
                </div>

                <?php
            } else {
                // No error set by controller, but ticket not found - shouldn't happen
                echo '<div class="alert alert-error">
                    ❌ Ticket not found. Please check your ticket number and try again.
                </div>';
            }
        } else {
            echo '<div class="alert alert-info">
                ℹ️ Enter your ticket number above to view the status and replies to your support request.
            </div>';
        }
        ?>
    </div>
    
    <script>
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('=== Guest Reply Form Debug Start ===');
            
            var form = document.querySelector('form[action*="guest/add-reply"]');
            var messageTextarea = document.getElementById('guest_message');
            var submitButton = document.getElementById('guestReplySubmitBtn');
            
            console.log('Form found:', !!form);
            console.log('Textarea found:', !!messageTextarea);
            console.log('Submit button found:', !!submitButton);
            
            if (!form) {
                console.error('ERROR: Reply form not found in DOM!');
                return;
            }
            
            // Initialize TinyMCE if available
            var tinyMCEInitialized = false;
            if (typeof ensureTinyMCE === 'function') {
                ensureTinyMCE(function() {
                    if (window.tinymce) {
                        console.log('TinyMCE available, initializing...');
                        tinymce.init({
                            selector: '#guest_message',
                            height: 200,
                            menubar: false,
                            plugins: ['lists', 'link', 'code', 'table'],
                            toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link | code',
                            content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; }',
                            branding: false,
                            statusbar: false,
                            init_instance_callback: function(editor) {
                                tinyMCEInitialized = true;
                                console.log('TinyMCE initialized for guest_message');
                            }
                        });
                    } else {
                        console.log('TinyMCE not available, using plain textarea');
                    }
                });
            }
            
            // Add form submit listener
            form.addEventListener('submit', function(e) {
                console.log('>>> Form submit event fired!');
                
                try {
                    // Sync TinyMCE if it's active
                    if (window.tinymce && tinymce.get('guest_message')) {
                        console.log('Syncing TinyMCE content...');
                        tinymce.get('guest_message').save();
                    }
                    
                    // Get message value
                    var message = messageTextarea.value.trim();
                    console.log('Message value:', message);
                    console.log('Message length:', message.length);
                    
                    // Validate message is not empty
                    var isEmpty = !message || 
                                  message === '' || 
                                  message === '<p></p>' || 
                                  message === '<p><br></p>' || 
                                  message === '<p><br data-mce-bogus="1"></p>';
                    
                    if (isEmpty) {
                        console.warn('Message is empty, preventing submission');
                        e.preventDefault();
                        alert('⚠️ Please enter a message before submitting your reply.');
                        return false;
                    }
                    
                    console.log('✓ Validation passed, form will submit');
                    // Let the form submit naturally
                    
                } catch (error) {
                    console.error('Error in form submit handler:', error);
                    // Don't prevent submission if there's an error in validation
                }
            });
            
            // Also add click listener to button for extra debugging
            if (submitButton) {
                submitButton.addEventListener('click', function(e) {
                    console.log('>>> Submit button clicked!');
                });
            }
            
            console.log('=== Guest Reply Form Debug End ===');
        });
    </script>
</body>
</html>
