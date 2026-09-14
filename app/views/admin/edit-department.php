<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Department - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/mobile-responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; }
        .container { display: flex; height: 100vh; }
        .sidebar { width: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 0; box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); }
        .sidebar-brand { padding: 0 20px; margin-bottom: 30px; font-size: 20px; font-weight: bold; }
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .sidebar-menu a { display: block; padding: 15px 20px; color: white; text-decoration: none; transition: background 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255, 255, 255, 0.2); }
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .top-bar { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        .top-bar h1 { font-size: 24px; color: #333; }
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        .form-section { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); max-width: 500px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit; }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #764ba2; }
        .btn-secondary { background: #ddd; color: #333; }
        .btn-secondary:hover { background: #ccc; }
        .button-group { display: flex; gap: 10px; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .logout { color: #667eea; text-decoration: none; font-weight: 600; }

        /* RESPONSIVE MEDIA QUERIES */
        @media (max-width: 1199px) and (min-width: 768px) {
            .sidebar { width: 200px; padding: 20px 0; }
            .sidebar-brand { font-size: 16px; padding: 0 15px; margin-bottom: 20px; }
            .sidebar-menu a { padding: 12px 15px; font-size: 13px; }
            .top-bar { padding: 15px 20px; }
            .top-bar h1 { font-size: 20px; }
            .content { padding: 20px; }
            .form-section { padding: 20px; max-width: 100%; }
            .btn { padding: 8px 16px; font-size: 12px; }
        }

        @media (max-width: 767px) and (min-width: 480px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; padding: 15px 0; height: auto; display: flex; justify-content: space-between; align-items: center; }
            .sidebar-brand { padding: 0 15px; margin-bottom: 0; font-size: 16px; }
            .sidebar-menu { display: flex; flex-direction: row; flex: 1; margin-left: 20px; }
            .sidebar-menu li { border-bottom: none; border-right: 1px solid rgba(255, 255, 255, 0.1); }
            .sidebar-menu li:last-child { border-right: none; }
            .sidebar-menu a { padding: 12px 12px; font-size: 12px; }
            .top-bar { padding: 15px; flex-direction: column; gap: 10px; }
            .top-bar h1 { font-size: 18px; }
            .content { padding: 15px; }
            .form-section { padding: 15px; max-width: 100%; }
            .form-group { margin-bottom: 15px; }
            .form-group input, .form-group textarea { padding: 8px; }
            .button-group { flex-wrap: wrap; gap: 8px; }
            .btn { padding: 8px 16px; font-size: 12px; }
        }

        @media (max-width: 479px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; padding: 12px 0; height: auto; display: flex; flex-wrap: wrap; justify-content: center; }
            .sidebar-brand { width: 100%; padding: 10px; margin-bottom: 0; font-size: 14px; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
            .sidebar-menu { width: 100%; display: flex; flex-direction: row; }
            .sidebar-menu li { flex: 1; border-right: 1px solid rgba(255, 255, 255, 0.1); border-bottom: none; }
            .sidebar-menu li:last-child { border-right: none; }
            .sidebar-menu a { padding: 10px 8px; font-size: 11px; text-align: center; }
            .top-bar { padding: 12px; flex-direction: column; gap: 8px; }
            .top-bar h1 { font-size: 16px; }
            .content { padding: 12px; }
            .form-section { padding: 12px; max-width: 100%; }
            .form-group { margin-bottom: 12px; }
            .form-group label { font-size: 14px; margin-bottom: 6px; }
            .form-group input, .form-group textarea { padding: 8px; font-size: 14px; }
            .form-group textarea { min-height: 80px; }
            .button-group { flex-direction: column; gap: 8px; }
            .btn { width: 100%; padding: 10px 12px; font-size: 12px; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { animation: none !important; transition: none !important; }
        }

        @media print {
            .sidebar, .top-bar { display: none; }
            .content { padding: 0; }
            .form-section { page-break-inside: avoid; box-shadow: none; border: 1px solid #ddd; }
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
                <li><a href="<?php echo APP_URL; ?>admin/tickets">All Tickets</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/departments" class="active">Departments</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <h1>Edit Department</h1>
                <a href="<?php echo APP_URL; ?>logout" class="logout">Logout</a>
            </div>

            <div class="content">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); ?></div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <div class="form-section">
                    <form method="POST" action="<?php echo APP_URL; ?>admin/edit-department?id=<?php echo $department['id']; ?>">
                        <div class="form-group">
                            <label for="name">Department Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($department['name'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"><?php echo htmlspecialchars($department['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($department['email'] ?? ''); ?>">
                        </div>

                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">Update Department</button>
                            <a href="<?php echo APP_URL; ?>admin/departments" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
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
        });
    </script>
</body>
</html>
