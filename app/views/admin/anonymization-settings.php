<?php
/**
 * Anonymization Settings Page
 * Admin interface for configuring ticket anonymization
 */

if (!defined('INCLUDED')) {
    die('Direct access not permitted');
}

require_once __DIR__ . '/../../models/Anonymization.php';

$anonModel = new Anonymization();
$settings = $anonModel->getSettings();
$stats = $anonModel->getStatistics();

// Convert settings to easier format
$autoEnable = ($settings['auto_anonymize_enabled'] ?? '0') === '1';
$autoDays = (int)($settings['auto_anonymize_days'] ?? 10);
$allowPermanent = ($settings['allow_permanent_deletion'] ?? '0') === '1';
$anonName = $settings['anonymized_user_name'] ?? 'Anonymous User';
$anonEmail = $settings['anonymized_user_email'] ?? 'anonymized@system.local';
$lastCron = $settings['last_cron_run'] ?? 'Never';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anonymization Settings - Ticketing System</title>
    <style>
        .settings-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .settings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .settings-header h1 {
            margin: 0;
            color: #333;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        
        .stat-card.warning {
            border-left-color: #ffc107;
        }
        
        .stat-card.success {
            border-left-color: #28a745;
        }
        
        .stat-card.danger {
            border-left-color: #dc3545;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        
        .settings-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .form-section:last-child {
            border-bottom: none;
        }
        
        .form-section h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"] {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-group input[type="number"] {
            max-width: 150px;
        }
        
        .form-group .help-text {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: #28a745;
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        .toggle-group {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .cron-info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 4px;
            border-left: 4px solid #007bff;
        }
        
        .cron-info h3 {
            margin-top: 0;
            color: #004085;
        }
        
        .cron-info code {
            background: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="settings-container">
        <div class="settings-header">
            <h1>🔒 Ticket Anonymization Settings</h1>
            <a href="/ticketing_system/public/index.php?page=admin-dashboard" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            ✅ Settings saved successfully!
        </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            ❌ Error saving settings. Please try again.
        </div>
        <?php endif; ?>
        
        <!-- Statistics Dashboard -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Closed Tickets</div>
                <div class="stat-value"><?php echo number_format($stats['total_closed']); ?></div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-label">Anonymized Tickets</div>
                <div class="stat-value"><?php echo number_format($stats['anonymized_count']); ?></div>
            </div>
            
            <div class="stat-card warning">
                <div class="stat-label">Eligible for Anonymization</div>
                <div class="stat-value"><?php echo number_format($stats['eligible_count']); ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Protected from Anonymization</div>
                <div class="stat-value"><?php echo number_format($stats['prevented_count']); ?></div>
            </div>
        </div>
        
        <!-- Settings Form -->
        <form method="POST" action="<?php echo APP_URL; ?>admin/save-anonymization-settings" class="settings-form">
            <!-- Auto-Anonymization Settings -->
            <div class="form-section">
                <h2>📅 Automatic Anonymization</h2>
                
                <div class="form-group">
                    <div class="toggle-group">
                        <label class="toggle-switch">
                            <input type="checkbox" name="auto_anonymize_enabled" value="1" <?php echo $autoEnable ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                        <label style="margin: 0;">Enable automatic anonymization of closed tickets</label>
                    </div>
                    <div class="help-text">When enabled, the system will automatically anonymize tickets after the specified number of days.</div>
                </div>
                
                <div class="form-group">
                    <label for="auto_anonymize_days">Days after ticket closure to anonymize</label>
                    <input type="number" id="auto_anonymize_days" name="auto_anonymize_days" value="<?php echo $autoDays; ?>" min="1" max="365" required>
                    <div class="help-text">Tickets will be anonymized this many days after being closed or resolved.</div>
                </div>
            </div>
            
            <!-- Anonymization Format -->
            <div class="form-section">
                <h2>🎭 Anonymized User Information</h2>
                
                <div class="form-group">
                    <label for="anonymized_user_name">Anonymized user name</label>
                    <input type="text" id="anonymized_user_name" name="anonymized_user_name" value="<?php echo htmlspecialchars($anonName); ?>" required>
                    <div class="help-text">Display name for anonymized users (e.g., "Anonymous User")</div>
                </div>
                
                <div class="form-group">
                    <label for="anonymized_user_email">Anonymized email prefix</label>
                    <input type="text" id="anonymized_user_email" name="anonymized_user_email" value="<?php echo htmlspecialchars($anonEmail); ?>" required>
                    <div class="help-text">Email format for anonymized users (user ID will be appended for uniqueness)</div>
                </div>
            </div>
            
            <!-- Data Retention -->
            <div class="form-section">
                <h2>🗑️ Data Retention & Deletion</h2>
                
                <div class="form-group">
                    <div class="toggle-group">
                        <label class="toggle-switch">
                            <input type="checkbox" name="allow_permanent_deletion" value="1" <?php echo $allowPermanent ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                        <label style="margin: 0;">Allow permanent deletion of original user data</label>
                    </div>
                    <div class="help-text">When enabled, admins can permanently delete original data, making anonymization irreversible.</div>
                </div>
                
                <div class="alert alert-warning">
                    ⚠️ <strong>Warning:</strong> Permanently deleted data cannot be recovered. Ensure you understand your organization's data retention policies before enabling this feature.
                </div>
            </div>
            
            <!-- Cron Job Information -->
            <div class="form-section">
                <h2>⏰ Automation Status</h2>
                
                <div class="cron-info">
                    <h3>Last Automated Run</h3>
                    <p><strong><?php echo $lastCron === 'Never' ? 'Never' : date('F j, Y g:i A', strtotime($lastCron)); ?></strong></p>
                    
                    <h3>Eligible for Anonymization</h3>
                    <div style="background: <?php echo $eligibleCount > 0 ? '#fff3cd' : '#d4edda'; ?>; border: 1px solid <?php echo $eligibleCount > 0 ? '#ffc107' : '#c3e6cb'; ?>; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
                        <p style="margin: 0; font-size: 14px; color: #333;">
                            <?php if ($eligibleCount > 0): ?>
                                ⚠️ <strong><?php echo $eligibleCount; ?> ticket<?php echo $eligibleCount !== 1 ? 's are' : ' is'; ?></strong> currently eligible for anonymization based on your settings.
                                <br><small style="color: #666; margin-top: 5px; display: block;">
                                    (Closed/Resolved tickets older than <?php echo $autoDays; ?> day<?php echo $autoDays !== 1 ? 's' : ''; ?>)
                                </small>
                            <?php else: ?>
                                ✅ <strong>No tickets</strong> are currently eligible for anonymization.
                                <br><small style="color: #666; margin-top: 5px; display: block;">
                                    Tickets must be closed/resolved for more than <?php echo $autoDays; ?> day<?php echo $autoDays !== 1 ? 's' : ''; ?> to be eligible.
                                </small>
                            <?php endif; ?>
                        </p>
                    </div>
                    
                    <h3>Manual Trigger</h3>
                    <p>Test the anonymization process immediately for eligible tickets:</p>
                    <button type="button" onclick="runAnonymization()" class="btn btn-secondary" style="background: #28a745; margin-bottom: 15px;">
                        ▶️ Run Anonymization Now
                    </button>
                    <div id="runResult" style="display: none; padding: 10px; border-radius: 4px; margin-top: 10px;"></div>
                    
                    <h3>Windows Task Scheduler Setup</h3>
                    <p>To enable automated anonymization, set up a Windows scheduled task:</p>
                    <ol style="margin: 10px 0;">
                        <li>Open Task Scheduler</li>
                        <li>Create Basic Task: "Ticket Anonymization"</li>
                        <li>Trigger: Daily at 2:00 AM</li>
                        <li>Action: <code>C:\xampp\php\php.exe C:\xampp\htdocs\ticketing-system\app\cron\anonymize-tickets.php</code></li>
                    </ol>
                    <p>See <code>ANONYMIZATION_SETUP.md</code> for detailed instructions.</p>
                </div>
            </div>
            
            <!-- Save Button -->
            <div style="text-align: center; padding-top: 20px;">
                <button type="submit" class="btn btn-primary">💾 Save Settings</button>
            </div>
        </form>
    </div>
    
    <script>
        function runAnonymization() {
            const btn = event.target;
            const resultDiv = document.getElementById('runResult');
            
            btn.disabled = true;
            btn.innerHTML = '⏳ Running...';
            resultDiv.style.display = 'none';
            
            fetch('<?php echo APP_URL; ?>admin/run-anonymization', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = '▶️ Run Anonymization Now';
                
                if (data.success) {
                    resultDiv.style.display = 'block';
                    resultDiv.style.background = '#d4edda';
                    resultDiv.style.color = '#155724';
                    resultDiv.style.border = '1px solid #c3e6cb';
                    resultDiv.innerHTML = `
                        <strong>✅ Anonymization completed!</strong><br>
                        - Eligible tickets: ${data.total}<br>
                        - Successfully anonymized: ${data.success_count}<br>
                        - Failed: ${data.error_count}
                    `;
                } else {
                    resultDiv.style.display = 'block';
                    resultDiv.style.background = '#f8d7da';
                    resultDiv.style.color = '#721c24';
                    resultDiv.style.border = '1px solid #f5c6cb';
                    resultDiv.innerHTML = `<strong>❌ Error:</strong> ${data.message || 'Failed to run anonymization'}`;
                }
                
                // Reload page after 3 seconds to update stats
                setTimeout(() => location.reload(), 3000);
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = '▶️ Run Anonymization Now';
                resultDiv.style.display = 'block';
                resultDiv.style.background = '#f8d7da';
                resultDiv.style.color = '#721c24';
                resultDiv.style.border = '1px solid #f5c6cb';
                resultDiv.innerHTML = `<strong>❌ Error:</strong> ${error.message}`;
            });
        }
    </script>
</body>
</html>
