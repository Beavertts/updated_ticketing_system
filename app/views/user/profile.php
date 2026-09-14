<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo APP_NAME; ?></title>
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
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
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

        .page-header h2 {
            font-size: 28px;
            color: #333;
            margin: 0;
        }

        .profile-header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            text-align: center;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        .profile-name {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }

        .profile-email {
            color: #666;
            font-size: 16px;
        }

        .profile-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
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
        input[type="email"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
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
                padding: 0 15px;
            }

            .form-row {
                grid-template-columns: 1fr;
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
                padding: 0 10px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .profile-section {
                padding: 20px;
            }

            .page-header h2 {
                font-size: 22px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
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
                <h2>My Profile</h2>
            </div>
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

        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)); ?>
            </div>
            <div class="profile-name"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></div>
            <div class="profile-email"><?php echo htmlspecialchars($user['email']); ?></div>
        </div>

        <!-- Update Profile Information -->
        <div class="profile-section">
            <h2 class="section-title">Profile Information</h2>
            <form method="POST" action="<?php echo APP_URL; ?>update-profile">
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstname">First Name</label>
                        <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="lastname">Last Name</label>
                        <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <div class="phone-group">
                        <div>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Phone Number">
                        </div>
                        <div class="ext-wrapper">
                            <label for="ext">Ext</label>
                            <input type="text" id="ext" name="ext" value="<?php echo htmlspecialchars($user['ext'] ?? ''); ?>" placeholder="-">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="student_id">Student ID or Staff ID</label>
                    <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($user['student_id'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="vodafone">School Vodafone Number</label>
                    <input type="tel" id="vodafone" name="vodafone" value="<?php echo htmlspecialchars($user['vodafone'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn">Update Profile</button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="profile-section">
            <h2 class="section-title">Change Password</h2>
            <form method="POST" action="<?php echo APP_URL; ?>update-password">
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn">Change Password</button>
            </form>
        </div>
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
        });
    </script>
</body>

</html>
