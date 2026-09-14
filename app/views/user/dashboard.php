<?php
$userName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tickets - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">
    <style>
        .user-dashboard { max-width: 1100px; margin: 0 auto; padding: 32px 20px; }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 28px; }
        .dashboard-header h1 { margin: 0 0 6px; }
        .dashboard-header p { color: var(--ui-muted); margin: 0; }
        .dashboard-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .ticket-list { display: grid; gap: 14px; }
        .ticket-item { display: grid; grid-template-columns: 1fr auto; gap: 18px; align-items: center; background: var(--ui-surface); border: 1px solid var(--ui-line); border-radius: var(--ui-radius); padding: 20px; box-shadow: var(--ui-shadow); }
        .ticket-number { color: var(--ui-primary); font-size: 13px; font-weight: 700; }
        .ticket-title { margin: 5px 0 8px; font-size: 18px; font-weight: 700; }
        .ticket-meta { color: var(--ui-muted); font-size: 13px; }
        .ticket-status { display: inline-block; border-radius: 999px; padding: 5px 10px; background: #e8f0ef; color: var(--ui-ink); font-size: 12px; font-weight: 700; text-transform: capitalize; }
        .empty-state { background: var(--ui-surface); border: 1px dashed var(--ui-line); border-radius: var(--ui-radius); padding: 42px 20px; text-align: center; color: var(--ui-muted); }
        @media (max-width: 640px) { .dashboard-header, .ticket-item { display: block; } .dashboard-actions { margin-top: 18px; } .ticket-item .btn { margin-top: 16px; } }
    </style>

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <nav class="navbar">
        <a class="navbar-brand" href="<?php echo APP_URL; ?>dashboard"><?php echo APP_NAME; ?></a>
        <ul class="navbar-menu">
            <li><a href="<?php echo APP_URL; ?>dashboard">My Tickets</a></li>
            <li><a href="<?php echo APP_URL; ?>create-ticket">Create Ticket</a></li>
            <li><a href="<?php echo APP_URL; ?>profile">Profile</a></li>
            <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
        </ul>
    </nav>

    <main class="user-dashboard">
        <header class="dashboard-header">
            <div>
                <h1>My Tickets</h1>
                <p>Welcome, <?php echo htmlspecialchars($userName); ?>. View and follow your support requests.</p>
            </div>
            <div class="dashboard-actions">
                <a class="btn" href="<?php echo APP_URL; ?>create-ticket">Create Ticket</a>
                <a class="btn btn-secondary" href="<?php echo APP_URL; ?>profile">My Profile</a>
            </div>
        </header>

        <?php if (empty($tickets)): ?>
            <div class="empty-state">
                <h2>No tickets yet</h2>
                <p>Create a ticket and it will appear here.</p>
                <a class="btn" href="<?php echo APP_URL; ?>create-ticket">Create your first ticket</a>
            </div>
        <?php else: ?>
            <section class="ticket-list" aria-label="Your tickets">
                <?php foreach ($tickets as $ticket): ?>
                    <article class="ticket-item">
                        <div>
                            <div class="ticket-number"><?php echo htmlspecialchars($ticket['ticket_number']); ?></div>
                            <div class="ticket-title"><?php echo htmlspecialchars($ticket['title']); ?></div>
                            <div class="ticket-meta">
                                <?php echo htmlspecialchars($ticket['category']); ?> · <?php echo htmlspecialchars(date('M j, Y', strtotime($ticket['created_at']))); ?>
                            </div>
                        </div>
                        <div>
                            <span class="ticket-status"><?php echo htmlspecialchars(str_replace('_', ' ', $ticket['status'])); ?></span>
                            <a class="btn btn-secondary" href="<?php echo APP_URL; ?>ticket?id=<?php echo (int) $ticket['id']; ?>">View Ticket</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>