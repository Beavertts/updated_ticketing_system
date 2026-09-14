<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">
    <style>
        .forgot-container { width: min(100% - 28px, 440px); background: #fff; padding: 34px; border-radius: 8px; border-top: 4px solid var(--ui-primary); box-shadow: var(--ui-shadow); }
        .forgot-container h1 { margin: 0 0 10px; }
        .forgot-container p { color: var(--ui-muted); margin: 0 0 24px; }
        .forgot-container .form-group { margin-bottom: 18px; }
        .forgot-container input { width: 100%; padding: 12px; }
        .forgot-container .btn { width: 100%; }
        .forgot-links { margin-top: 18px; text-align: center; }
        .forgot-links a { font-weight: 600; text-decoration: none; }

        body { display: flex; justify-content: center; align-items: center; height: 100vh; background: var(--ui-background); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <main class="forgot-container">
        <h1>Forgot password?</h1>
        <p>Enter your account email and we will send you a secure password reset link.</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo APP_URL; ?>forgot-password">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>

        <div class="forgot-links">
            <a href="<?php echo APP_URL; ?>login">Back to Login</a>
        </div>
    </main>
</body>
</html>