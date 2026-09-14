<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Help Topic - <?php echo APP_NAME; ?></title>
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
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #764ba2; }
        .btn-secondary { background: #ddd; color: #333; }
        .btn-secondary:hover { background: #ccc; }
        .button-group { display: flex; gap: 10px; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .logout { color: #667eea; text-decoration: none; font-weight: 600; }

        /* RESPONSIVE MEDIA QUERIES */
        @media (max-width: 767px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; padding: 15px 0; height: auto; }
            .sidebar-menu { display: flex; flex-wrap: wrap; }
            .sidebar-menu li { flex: 1; min-width: 100px; }
            .top-bar { padding: 15px; flex-direction: column; gap: 10px; }
            .content { padding: 15px; }
            .form-section { padding: 15px; max-width: 100%; }
            .button-group { flex-direction: column; }
            .btn { width: 100%; }
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-brand"><?php echo APP_NAME; ?></div>
            <ul class="sidebar-menu">
                <li><a href="<?php echo APP_URL; ?>admin/dashboard">Dashboard</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/tickets">All Tickets</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics" class="active">Help Topics</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <h1>Edit Help Topic</h1>
                <a href="<?php echo APP_URL; ?>logout" class="logout">Logout</a>
            </div>

            <div class="content">
                <?php if ($error = getSessionMessage('error')): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="form-section">
                    <form method="POST" action="<?php echo APP_URL; ?>admin/update-help-topic">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($topic['id']); ?>">
                        
                        <div class="form-group">
                            <label for="name">Topic Name *</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($topic['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"><?php echo htmlspecialchars($topic['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">Update Topic</button>
                            <a href="<?php echo APP_URL; ?>admin/help-topics" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
