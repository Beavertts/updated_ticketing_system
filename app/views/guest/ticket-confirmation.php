<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Confirmation - <?php echo APP_NAME; ?></title>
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
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .ticket-info {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: left;
        }

        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 20px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-label {
            font-weight: 600;
            color: #667eea;
            font-size: 14px;
            text-transform: uppercase;
        }

        .info-value {
            color: #333;
            font-size: 16px;
        }

        .next-steps {
            background: #e8f4f8;
            padding: 20px;
            border-radius: 5px;
            margin: 30px 0;
            text-align: left;
        }

        .next-steps h3 {
            color: #0277bd;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .next-steps ul {
            margin-left: 20px;
            color: #333;
            line-height: 1.8;
        }

        .next-steps li {
            margin-bottom: 8px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .reference-text {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            color: #856404;
            margin: 20px 0;
            font-size: 14px;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            .container {
                padding: 35px;
                max-width: 550px;
            }

            .header h1 {
                font-size: 28px;
            }

            .header p {
                font-size: 15px;
            }

            .ticket-info {
                padding: 25px;
            }

            .info-row {
                grid-template-columns: 130px 1fr;
                gap: 15px;
            }

            .info-label {
                font-size: 12px;
            }

            .info-value {
                font-size: 14px;
            }

            .buttons {
                gap: 8px;
            }

            .btn {
                padding: 10px 24px;
                font-size: 13px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            body {
                padding: 15px;
                align-items: flex-start;
                padding-top: 30px;
            }

            .container {
                padding: 25px;
                max-width: 100%;
                border-radius: 8px;
                text-align: center;
            }

            .success-icon {
                font-size: 48px;
                margin-bottom: 15px;
            }

            .header h1 {
                font-size: 24px;
            }

            .header p {
                font-size: 13px;
                margin-bottom: 15px;
            }

            .ticket-info {
                padding: 20px;
                margin: 20px 0;
            }

            .info-row {
                grid-template-columns: 100px 1fr;
                gap: 12px;
                margin-bottom: 12px;
                padding-bottom: 12px;
            }

            .info-label {
                font-size: 11px;
            }

            .info-value {
                font-size: 13px;
            }

            .next-steps {
                padding: 15px;
                margin: 20px 0;
                text-align: left;
            }

            .next-steps h3 {
                font-size: 14px;
                margin-bottom: 8px;
            }

            .next-steps ul {
                margin-left: 18px;
                font-size: 12px;
                line-height: 1.6;
            }

            .buttons {
                gap: 8px;
                margin-top: 20px;
                flex-wrap: wrap;
            }

            .btn {
                padding: 10px 16px;
                font-size: 12px;
                flex: 1;
                min-width: 120px;
            }

            .reference-text {
                padding: 12px;
                margin: 15px 0;
                font-size: 12px;
            }
        }

        @media (max-width: 479px) {
            body {
                padding: 10px;
                align-items: flex-start;
                padding-top: 20px;
            }

            .container {
                padding: 15px;
                max-width: 100%;
                border-radius: 8px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
                margin-top: 10px;
            }

            .success-icon {
                font-size: 40px;
                margin-bottom: 10px;
            }

            .header h1 {
                font-size: 20px;
                margin-bottom: 8px;
            }

            .header p {
                font-size: 12px;
                margin-bottom: 12px;
            }

            .ticket-info {
                padding: 12px;
                margin: 15px 0;
                text-align: left;
            }

            .info-row {
                grid-template-columns: 80px 1fr;
                gap: 10px;
                margin-bottom: 10px;
                padding-bottom: 10px;
            }

            .info-label {
                font-size: 10px;
            }

            .info-value {
                font-size: 12px;
            }

            .next-steps {
                padding: 12px;
                margin: 15px 0;
                text-align: left;
            }

            .next-steps h3 {
                font-size: 12px;
                margin-bottom: 6px;
            }

            .next-steps ul {
                margin-left: 16px;
                font-size: 11px;
                line-height: 1.4;
            }

            .next-steps li {
                margin-bottom: 6px;
            }

            .buttons {
                flex-direction: column;
                gap: 8px;
                margin-top: 15px;
            }

            .btn {
                width: 100%;
                padding: 10px 12px;
                font-size: 11px;
            }

            .reference-text {
                padding: 10px;
                margin: 12px 0;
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
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .buttons {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>

<body>
    <div class="container">
        <div class="success-icon">✅</div>

        <div class="header">
            <h1>Ticket Created Successfully!</h1>
            <p>Your support ticket has been created and assigned an ID for tracking.</p>
        </div>

        <div class="reference-text">
            <strong>Your Ticket Reference Number:</strong> <?php echo htmlspecialchars($ticket['ticket_number']); ?>
        </div>

        <div class="ticket-info">
            <div class="info-row">
                <div class="info-label">Ticket Number</div>
                <div class="info-value"><?php echo htmlspecialchars($ticket['ticket_number']); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Subject</div>
                <div class="info-value"><?php echo htmlspecialchars($ticket['title']); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Help Topic</div>
                <div class="info-value"><?php echo htmlspecialchars($ticket['category']); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Priority</div>
                <div class="info-value"><?php echo ucfirst(htmlspecialchars($ticket['priority'])); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Status</div>
                <div class="info-value"><span style="background: #cfe2ff; color: #084298; padding: 4px 8px; border-radius: 3px;"><?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?></span></div>
            </div>

            <div class="info-row">
                <div class="info-label">Created</div>
                <div class="info-value"><?php echo date('M d, Y h:i A', strtotime($ticket['created_at'])); ?></div>
            </div>
        </div>

        <div class="next-steps">
            <h3>📋 What Happens Next?</h3>
            <ul>
                <li>Our support team will review your ticket shortly</li>
                <li>You will receive updates via email as your ticket progresses</li>
                <li>Keep your ticket number <strong><?php echo htmlspecialchars($ticket['ticket_number']); ?></strong> for future reference</li>
                <li>You can check the status of your ticket anytime using the ticket number above</li>
            </ul>
        </div>

        <div class="buttons">
            <a href="<?php echo APP_URL; ?>guest/tracking" class="btn btn-primary">Back to Tracking</a>
            <a href="<?php echo APP_URL; ?>guest/view-ticket-status" class="btn btn-secondary">View Ticket Status</a>
        </div>
    </div>
</body>

</html>
