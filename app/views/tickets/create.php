<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Ticket - <?php echo APP_NAME; ?></title>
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

        /* Hide mobile elements on desktop */
        .mobile-menu-toggle,
        .mobile-overlay {
            display: none;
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
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .page-header .mobile-menu-toggle {
            display: none; /* Hidden on desktop */
        }

        .header-content {
            flex: 1;
        }

        h1 {
            margin-bottom: 30px;
            color: #333;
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

        input[type="text"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        input[type="text"]:focus,
        select:focus,
        textarea:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 150px;
        }

        input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        input[type="tel"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.1);
        }

        .phone-group {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .phone-group > div:first-child {
            flex: 1;
        }

        .ext-wrapper {
            width: 100px;
        }

        .ext-wrapper label {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }

        .ext-wrapper input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            text-align: center;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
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

        .btn-secondary {
            background: #ccc;
            color: #333;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        ul {
            padding-left: 20px;
        }

        ul li {
            margin-bottom: 5px;
        }

        /* ============================================
           RESPONSIVE MEDIA QUERIES
           ============================================ */

        @media (max-width: 767px) and (min-width: 480px) {
            /* Show hamburger inside page-header on mobile */
            .page-header .mobile-menu-toggle {
                display: flex !important;
                position: static !important; /* Not fixed, flows in page-header */
                background: #667eea;
                border: none;
                color: white;
                padding: 10px 14px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 20px;
                width: 44px;
                height: 44px;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                flex-shrink: 0;
            }

            .navbar {
                display: none;
                position: fixed;
                top: 0;
                left: -100%;
                width: 280px;
                height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                z-index: 1001;
                transition: left 0.3s ease;
                flex-direction: column;
                align-items: stretch;
                justify-content: flex-start;
                padding: 0;
                gap: 0;
            }

            .navbar.active {
                display: flex;
                left: 0;
            }

            .navbar-brand {
                font-size: 20px;
                color: white;
                padding: 25px;
                border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            }

            .navbar-menu {
                display: block;
                flex-direction: column;
                gap: 0;
                width: 100%;
                justify-content: flex-start;
                padding: 0;
                margin: 0;
                list-style: none;
            }

            .navbar-menu li {
                border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            }

            .navbar-menu a {
                display: block;
                padding: 18px 25px;
                font-size: 16px;
                color: white !important;
            }

            .navbar-menu a:hover {
                background: rgba(255, 255, 255, 0.1);
            }

            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.7);
                z-index: 1000;
            }

            .mobile-overlay.active {
                display: block;
            }

            .container {
                margin: 20px;
                padding: 25px;
            }

            h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 479px) {
            /* Show hamburger inside page-header on mobile */
            .page-header .mobile-menu-toggle {
                display: flex !important;
                position: static !important; /* Not fixed, flows in page-header */
                background: #667eea;
                border: none;
                color: white;
                padding: 10px 14px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 20px;
                width: 44px;
                height: 44px;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
                flex-shrink: 0;
            }

            .navbar {
                display: none;
                position: fixed;
                top: 0;
                left: -100%;
                width: 280px;
                height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                z-index: 1001;
                transition: left 0.3s ease;
                flex-direction: column;
                padding: 0;
                gap: 0;
            }

            .navbar.active {
                display: flex;
                left: 0;
            }

            .navbar-brand {
                font-size: 22px;
                color: white;
                padding: 25px;
                border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            }

            .navbar-menu {
                flex-direction: column;
                gap: 0;
                width: 100%;
                justify-content: flex-start;
                padding: 0;
                margin: 0;
                list-style: none;
            }

            .navbar-menu li {
                border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            }

            .navbar-menu a {
                display: block;
                padding: 18px 25px;
                font-size: 16px;
                color: white !important;
                text-decoration: none;
            }

            .navbar-menu a:hover,
            .navbar-menu a:active {
                background: rgba(255, 255, 255, 0.1);
            }

            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.7);
                z-index: 1000;
            }

            .mobile-overlay.active {
                display: block;
            }

            .container {
                margin: 15px;
                padding: 15px;
            }

            h1 {
                font-size: 20px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            input[type="text"],
            select,
            textarea {
                font-size: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        @media print {
            .navbar {
                display: none;
            }

            .btn {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>

<body>
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" onclick="toggleMobileMenu()"></div>

    <nav class="navbar" id="mobileNavbar">
        <div class="navbar-brand"><?php echo APP_NAME; ?></div>
        <ul class="navbar-menu">
            <li><a href="<?php echo APP_URL; ?>dashboard">My Tickets</a></li>
            <li><a href="<?php echo APP_URL; ?>create-ticket">Create Ticket</a></li>
            <li><a href="<?php echo APP_URL; ?>profile">Profile</a></li>
            <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="page-header">
            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                ☰
            </button>
            <div class="header-content">
                <h1>Create New Ticket</h1>
            </div>
        </div>

        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo APP_URL; ?>create-ticket" enctype="multipart/form-data">
            <div class="form-group">
                <label for="category">Help Topic</label>
                <select id="category" name="category" required onchange="applySubjectField(this.value, true)">
                    <option value="">-- Select Help Topic --</option>
                    <?php if (isset($helpTopics) && !empty($helpTopics)): ?>
                        <?php foreach ($helpTopics as $topic): ?>
                            <option value="<?php echo htmlspecialchars($topic['id']); ?>" <?php echo (isset($_POST['category']) && (string)$_POST['category'] === (string)$topic['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($topic['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">No help topics available</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="title">Ticket Subject</label>
                <div id="subject-field">
                    <input type="text" id="title" name="title" required value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                    <select id="title-select" name="" style="display: none;"></select>
                </div>
                <small id="subject-hint" style="color: #666;"></small>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>

            <?php if (($formSettings['show_priority'] ?? 1) && (($formSettings['subject_type'] ?? 'text') !== 'select')): ?>
            <div class="form-group" id="field-priority">
                <label for="priority">Priority</label>
                <select id="priority" name="priority" required>
                    <option value="<?php echo PRIORITY_LOW; ?>">Low</option>
                    <option value="<?php echo PRIORITY_MEDIUM; ?>" selected>Medium</option>
                    <option value="<?php echo PRIORITY_HIGH; ?>">High</option>
                    <option value="<?php echo PRIORITY_URGENT; ?>">Urgent</option>
                </select>
            </div>
            <?php endif; ?>

            <?php if (($formSettings['show_phone'] ?? 1)): ?>
            <div class="form-group" id="field-phone">
                <label for="phone">Phone Number</label>
                <div class="phone-group">
                    <div>
                        <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" placeholder="Phone Number">
                    </div>
                    <?php if (($formSettings['show_ext'] ?? 1)): ?>
                    <div class="ext-wrapper">
                        <label for="ext">Ext</label>
                        <input type="text" id="ext" name="ext" value="<?php echo isset($_POST['ext']) ? htmlspecialchars($_POST['ext']) : ''; ?>" placeholder="-">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (($formSettings['show_student_id'] ?? 1)): ?>
            <div class="form-group" id="field-student-id">
                <label for="student_id">Student ID or Staff ID</label>
                <input type="text" id="student_id" name="student_id" value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>">
            </div>
            <?php endif; ?>

            <?php if (($formSettings['show_vodafone'] ?? 1)): ?>
            <div class="form-group" id="field-vodafone">
                <label for="vodafone">School Vodafone Number</label>
                <input type="tel" id="vodafone" name="vodafone" value="<?php echo isset($_POST['vodafone']) ? htmlspecialchars($_POST['vodafone']) : ''; ?>">
            </div>
            <?php endif; ?>

            <?php if (($formSettings['show_attachments'] ?? 1)): ?>
            <div class="form-group" id="field-attachments">
                <label for="attachments">Attachments (Optional)</label>
                <input type="file" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.gif,.pdf">
                <small style="display: block; margin-top: 5px; color: #666;">
                    You can attach images (JPG, PNG, GIF) or PDF files. Maximum 5MB per file.
                </small>
            </div>
            <?php endif; ?>

            <?php if (!empty($formFields)): ?>
            <div style="border-top: 1px solid #eee; margin: 25px 0; padding-top: 5px;">
                <h4 style="color: #333; margin-bottom: 5px;">Additional Information</h4>
                <small style="color: #888;">Optional extra details for this ticket.</small>
                <?php foreach ($formFields as $field):
                    $fvalue = isset($_POST['custom_fields'][$field['id']]) ? $_POST['custom_fields'][$field['id']] : '';
                    $fieldOptions = json_decode($field['options'] ?? '', true);
                    $requiredMark = $field['is_required'] ? ' <span style="color:#e74c3c;">*</span>' : '';
                    $requiredAttr = $field['is_required'] ? ' required' : '';
                    $fieldInputName = 'custom_fields[' . (int)$field['id'] . ']';
                    $fieldInputId = 'custom_' . (int)$field['id'];
                ?>
                <div class="form-group">
                    <label for="<?php echo $fieldInputId; ?>"><?php echo htmlspecialchars($field['label']); ?><?php echo $requiredMark; ?></label>
                    <?php if ($field['field_type'] === 'textarea'): ?>
                        <textarea id="<?php echo $fieldInputId; ?>" name="<?php echo $fieldInputName; ?>"<?php echo $requiredAttr; ?>><?php echo htmlspecialchars($fvalue); ?></textarea>
                    <?php elseif ($field['field_type'] === 'select'): ?>
                        <select id="<?php echo $fieldInputId; ?>" name="<?php echo $fieldInputName; ?>"<?php echo $requiredAttr; ?>>
                            <option value="">-- Select --</option>
                            <?php if (is_array($fieldOptions)): foreach ($fieldOptions as $opt): ?>
                                <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo ((string)$fvalue === (string)$opt) ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt); ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    <?php else: ?>
                        <?php $inputType = in_array($field['field_type'], ['number', 'date', 'email'], true) ? $field['field_type'] : 'text'; ?>
                        <input type="<?php echo $inputType; ?>" id="<?php echo $fieldInputId; ?>" name="<?php echo $fieldInputName; ?>" value="<?php echo htmlspecialchars($fvalue); ?>"<?php echo $requiredAttr; ?>>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="btn-group">
                <button type="submit" class="btn">Create Ticket</button>
                <a href="<?php echo APP_URL; ?>dashboard" class="btn btn-secondary" style="text-decoration: none;">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const navbar = document.getElementById('mobileNavbar');
            const overlay = document.querySelector('.mobile-overlay');
            const hamburger = document.querySelector('.mobile-menu-toggle');
            
            navbar.classList.toggle('active');
            overlay.classList.toggle('active');
            hamburger.classList.toggle('menu-open');
        }
        
        // Close mobile menu when clicking a link
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.navbar-menu a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        toggleMobileMenu();
                    }
                });
            });
            
            // Subject field: dropdown (select) or free text based on settings
            applySubjectField(document.getElementById('category').value, true);
            
            // Initialize TinyMCE for description (using external loader with CDN → local fallback)
            ensureTinyMCE(function() {
                if (!window.tinymce) return;
                tinymce.init({
                    selector: '#description',
                    height: 300,
                    menubar: false,
                    plugins: ['lists', 'link', 'code', 'table'],
                    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link | code',
                    content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; }',
                    branding: false,
                    statusbar: false
                });
            });
        });

        var formSettings = <?php echo json_encode($formSettings); ?>;
        var subjectMap = <?php
            $subjectMap = [];
            foreach ($helpTopics as $topic) {
                $subjects = json_decode($topic['subjects'] ?? '', true);
                $subjectMap[$topic['id']] = is_array($subjects) ? $subjects : [];
            }
            echo json_encode($subjectMap);
        ?>;

        function applySubjectField(categoryId, preserveValue) {
            var textInput = document.getElementById('title');
            var select = document.getElementById('title-select');
            var hint = document.getElementById('subject-hint');
            if (!textInput || !select) return;

            var useSelectType = (formSettings.subject_type || 'text') === 'select';
            var subjects = categoryId && subjectMap[categoryId] ? subjectMap[categoryId] : [];
            var useSelect = useSelectType && subjects.length > 0;

            if (useSelect) {
                var current = preserveValue ? (select.value || textInput.value) : '';
                select.innerHTML = '';
                var ph = document.createElement('option');
                ph.value = '';
                ph.textContent = '-- Select Subject --';
                select.appendChild(ph);
                subjects.forEach(function(s) {
                    var opt = document.createElement('option');
                    opt.value = s;
                    opt.textContent = s;
                    if (current && current === s) opt.selected = true;
                    select.appendChild(opt);
                });
                select.name = 'title';
                select.required = true;
                select.style.display = 'block';
                textInput.name = '';
                textInput.required = false;
                textInput.style.display = 'none';
                hint.textContent = '';
            } else {
                select.name = '';
                select.required = false;
                select.style.display = 'none';
                select.innerHTML = '';
                textInput.name = 'title';
                textInput.required = true;
                textInput.style.display = 'block';
                if (useSelectType) {
                    hint.textContent = categoryId ? 'This help topic has no predefined subjects yet — please type the subject.' : 'Please select a help topic to see predefined subjects.';
                } else {
                    hint.textContent = '';
                }
            }
        }
    </script>
</body>

</html>
