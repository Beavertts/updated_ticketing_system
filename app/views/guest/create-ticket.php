<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open a New Ticket - <?php echo APP_NAME; ?></title>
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
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 16px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-row.full {
            grid-template-columns: 1fr;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group label .required {
            color: #e74c3c;
            margin-left: 2px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-group.ext {
            width: 100%;
        }

        .phone-group {
            display: grid;
            grid-template-columns: 1fr 80px;
            gap: 10px;
            align-items: flex-end;
        }

        .phone-group input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .phone-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .ext-input {
            text-align: center;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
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

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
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

        .help-text {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 1199px) and (min-width: 768px) {
            .container {
                padding: 30px;
                max-width: 550px;
            }

            .header h1 {
                font-size: 28px;
            }

            .header p {
                font-size: 15px;
            }

            .form-section-title {
                font-size: 16px;
            }

            .form-group label {
                font-size: 13px;
            }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 25px;
                max-width: 100%;
            }

            .header {
                margin-bottom: 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .header p {
                font-size: 14px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .phone-group {
                grid-template-columns: 1fr 70px;
                gap: 8px;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 10px;
                font-size: 13px;
            }

            .form-group label {
                font-size: 12px;
                margin-bottom: 6px;
            }

            .form-group textarea {
                min-height: 100px;
            }

            .buttons {
                gap: 8px;
                margin-top: 20px;
            }

            .btn {
                padding: 10px 20px;
                font-size: 13px;
            }

            .form-section {
                margin-bottom: 20px;
            }

            .form-section-title {
                font-size: 15px;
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
                padding: 15px;
                border-radius: 8px;
                max-width: 100%;
                margin-top: 10px;
            }

            .header {
                margin-bottom: 15px;
            }

            .header h1 {
                font-size: 20px;
                margin-bottom: 5px;
            }

            .header p {
                font-size: 12px;
            }

            .form-section {
                margin-bottom: 15px;
            }

            .form-section-title {
                font-size: 13px;
                margin-bottom: 12px;
                padding-bottom: 8px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 10px;
            }

            .form-group {
                margin-bottom: 8px;
            }

            .form-group label {
                font-size: 12px;
                margin-bottom: 5px;
                font-weight: 600;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 8px;
                font-size: 13px;
            }

            .form-group textarea {
                min-height: 80px;
            }

            .phone-group {
                grid-template-columns: 1fr 60px;
                gap: 6px;
            }

            .phone-group input {
                padding: 8px;
                font-size: 12px;
            }

            .phone-group label {
                font-size: 11px;
                margin-bottom: 5px;
            }

            .ext-input {
                font-size: 12px;
            }

            .buttons {
                flex-direction: column;
                gap: 8px;
                margin-top: 15px;
            }

            .btn {
                width: 100%;
                padding: 10px 15px;
                font-size: 12px;
            }

            .alert {
                padding: 12px;
                margin-bottom: 15px;
                font-size: 12px;
            }

            .help-text {
                font-size: 11px;
                margin-top: 4px;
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
                max-width: 100%;
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .btn {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Open a New Ticket</h1>
            <p>Please fill in the form below to open a new ticket.</p>
        </div>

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

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul style="margin-left: 20px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo APP_URL; ?>guest/create-ticket">
            <!-- Contact Information Section -->
            <div class="form-section">
                <div class="form-section-title">Contact Information</div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="fullname">Full Name <span class="required">*</span></label>
                        <input type="text" id="fullname" name="fullname" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <div class="phone-group">
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            <div style="text-align: center;">
                                <label for="ext" style="margin-bottom: 0;">Ext:</label>
                                <input type="text" id="ext" name="ext" class="ext-input" value="<?php echo htmlspecialchars($_POST['ext'] ?? ''); ?>" placeholder="-">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="student_id">Student ID or Staff ID</label>
                        <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($_POST['student_id'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="vodafone">School Vodafone Number</label>
                        <input type="tel" id="vodafone" name="vodafone" value="<?php echo htmlspecialchars($_POST['vodafone'] ?? ''); ?>">
                    </div>
                </div>
            </div>

            <!-- Ticket Information Section -->
            <div class="form-section">
                <div class="form-section-title">Ticket Information</div>

                <div class="form-row full">
                    <div class="form-group">
                        <label for="category">Help Topic <span class="required">*</span></label>
                        <select id="category" name="category" required>
                            <option value="">Select a Help Topic</option>
                            <?php if (isset($helpTopics) && !empty($helpTopics)): ?>
                                <?php foreach ($helpTopics as $topic): ?>
                                    <option value="<?php echo htmlspecialchars($topic['id']); ?>" 
                                            <?php echo ($_POST['category'] ?? '') === (string)$topic['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($topic['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No help topics available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label for="title">Subject <span class="required">*</span></label>
                        <input type="text" id="title" name="title" required placeholder="Brief description of your issue" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span></label>
                        <textarea id="description" name="description" required placeholder="Please provide detailed information about your issue..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        <div class="help-text">Please be as detailed as possible to help us resolve your issue faster.</div>
                    </div>
                </div>

                <!-- Priority is set to Medium by default for guest tickets -->
                <input type="hidden" name="priority" value="<?php echo PRIORITY_MEDIUM; ?>">
            </div>

            <!-- Buttons -->
            <div class="buttons">
                <button type="submit" class="btn btn-primary">Create Ticket</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                <a href="<?php echo APP_URL; ?>guest/tracking" style="display: flex; align-items: center;" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>

</html>
