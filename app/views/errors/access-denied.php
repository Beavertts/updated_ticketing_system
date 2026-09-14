<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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

        .modal {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            animation: slideIn 0.4s ease;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .modal-icon {
            font-size: 60px;
            margin-bottom: 15px;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .modal-header h2 {
            font-size: 28px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .modal-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .modal-body {
            padding: 30px;
            text-align: center;
        }

        .access-message {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .reason-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
            border-radius: 5px;
        }

        .reason-box strong {
            color: #856404;
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .reason-box p {
            color: #856404;
            font-size: 13px;
            margin: 0;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            text-align: left;
        }

        .info-list li {
            padding: 10px 15px;
            background: #f8f9fa;
            margin-bottom: 8px;
            border-radius: 5px;
            font-size: 14px;
            color: #555;
        }

        .info-list li i {
            color: #667eea;
            margin-right: 10px;
            width: 20px;
        }

        .modal-footer {
            padding: 0 30px 30px 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .support-text {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-size: 13px;
            color: #777;
        }

        .support-text a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .support-text a:hover {
            text-decoration: underline;
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h2>Access Denied</h2>
                <p>You don't have permission to access this resource</p>
            </div>

            <div class="modal-body">
                <p class="access-message">
                    We're sorry, but you don't have the necessary permissions to access this page or perform this action.
                </p>

                <?php if (isset($reason) && !empty($reason)): ?>
                <div class="reason-box">
                    <strong><i class="fas fa-info-circle"></i> Reason:</strong>
                    <p><?php echo htmlspecialchars($reason); ?></p>
                </div>
                <?php endif; ?>

                <ul class="info-list">
                    <li><i class="fas fa-user-shield"></i> Your current role may not have access to this feature</li>
                    <li><i class="fas fa-building"></i> This action may require department-specific permissions</li>
                    <li><i class="fas fa-key"></i> Contact your administrator for access</li>
                </ul>

                <div class="support-text">
                    Need help? Contact your system administrator or 
                    <a href="<?php echo APP_URL; ?>">return to homepage</a>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="window.history.back()">
                    <i class="fas fa-arrow-left"></i> Go Back
                </button>
                <a href="<?php echo APP_URL; ?>admin/dashboard" class="btn btn-primary">
                    <i class="fas fa-home"></i> Go to Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        // Auto-focus on modal for better UX
        document.querySelector('.modal').focus();
        
        // Allow ESC key to go back
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.history.back();
            }
        });
    </script>
</body>
</html>
