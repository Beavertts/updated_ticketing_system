<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Ticket Tracking</title>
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
            max-width: 600px;
            width: 100%;
            padding: 40px;
            text-align: center;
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

        h1 {
            color: #333;
            margin-bottom: 15px;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 40px;
            font-size: 16px;
            line-height: 1.6;
        }

        .buttons-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            padding: 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            color: white;
        }

        .btn-create {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-view {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
        }

        .btn-icon {
            display: block;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .btn-text {
            display: block;
            font-size: 14px;
        }

        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-top: 30px;
            border-radius: 4px;
            text-align: left;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }

        .info-box strong {
            color: #667eea;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            .container {
                padding: 35px;
                max-width: 550px;
            }

            h1 {
                font-size: 26px;
            }

            .subtitle {
                font-size: 15px;
                margin-bottom: 35px;
            }

            .btn {
                padding: 18px;
                font-size: 15px;
            }

            .btn-icon {
                font-size: 28px;
                margin-bottom: 8px;
            }

            .buttons-container {
                gap: 15px;
                margin-top: 25px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 25px;
                max-width: 100%;
                border-radius: 8px;
            }

            h1 {
                font-size: 22px;
                margin-bottom: 12px;
            }

            .subtitle {
                font-size: 14px;
                margin-bottom: 30px;
                line-height: 1.5;
            }

            .buttons-container {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-top: 20px;
            }

            .btn {
                padding: 14px 16px;
                font-size: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                flex-direction: column;
            }

            .btn-icon {
                font-size: 24px;
                margin-bottom: 5px;
            }

            .btn-text {
                font-size: 13px;
            }

            .info-box {
                padding: 12px;
                margin-top: 20px;
                font-size: 13px;
            }
        }

        @media (max-width: 479px) {
            body {
                padding: 10px;
                align-items: flex-start;
                min-height: auto;
            }

            .container {
                padding: 15px;
                max-width: 100%;
                border-radius: 8px;
                margin-top: 10px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            }

            h1 {
                font-size: 18px;
                margin-bottom: 8px;
            }

            .subtitle {
                font-size: 12px;
                margin-bottom: 20px;
                line-height: 1.4;
            }

            .buttons-container {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-top: 15px;
            }

            .btn {
                padding: 12px 14px;
                font-size: 12px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            .btn-icon {
                font-size: 22px;
                margin-bottom: 2px;
            }

            .btn-text {
                font-size: 11px;
            }

            .info-box {
                padding: 10px;
                margin-top: 15px;
                font-size: 11px;
                line-height: 1.4;
                border-left: 3px solid #667eea;
            }

            .info-box strong {
                display: block;
                margin-top: 5px;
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

            .buttons-container,
            .btn {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="container">
        <h1>Guest Ticket Management</h1>
        <p class="subtitle">
            Welcome! You can create a new support ticket or check the status of an existing ticket using your ticket number.
        </p>

        <div class="buttons-container">
            <a href="<?php echo APP_URL; ?>/guest/create-ticket" class="btn btn-create">
                <span class="btn-icon">✏️</span>
                <span class="btn-text">Open Ticket</span>
            </a>
            <a href="<?php echo APP_URL; ?>/guest/view-ticket-status" class="btn btn-view">
                <span class="btn-icon">🔍</span>
                <span class="btn-text">View Ticket Status</span>
            </a>
        </div>

        <div class="info-box">
            <strong>💡 Tip:</strong> After creating a ticket, you'll receive a ticket number. Use this number to check the status of your support request at any time by clicking "View Ticket Status".
        </div>
    </div>
</body>
</html>
