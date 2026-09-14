<?php
// Prevent direct access
if (!defined('APP_NAME')) {
    http_response_code(403);
    die('Direct access not permitted');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Settings - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/mobile-responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; }
        .container { display: flex; height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 0; box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); }
        .sidebar-brand { padding: 0 20px; margin-bottom: 30px; font-size: 20px; font-weight: bold; }
        .sidebar-menu { list-style: none; }
        .sidebar-menu li { border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .sidebar-menu a { display: block; padding: 15px 20px; color: white; text-decoration: none; transition: background 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255, 255, 255, 0.2); }
        
        /* Main Content */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .top-bar { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        .top-bar h1 { font-size: 24px; color: #333; }
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        
        /* Settings Container */
        .settings-container { max-width: 1200px; margin: 0 auto; }
        .section { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); margin-bottom: 20px; }
        .section h2 { margin-bottom: 20px; color: #333; font-size: 20px; display: flex; align-items: center; gap: 10px; }
        
        /* Provider Cards */
        .providers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .provider-card { background: white; border: 2px solid #e0e0e0; border-radius: 10px; padding: 20px; cursor: pointer; transition: all 0.3s; position: relative; }
        .provider-card:hover { border-color: #667eea; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2); }
        .provider-card.active { border-color: #667eea; background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%); }
        .provider-card .badge { position: absolute; top: 10px; right: 10px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
        .badge.active { background: #d4edda; color: #155724; }
        .badge.inactive { background: #f8d7da; color: #721c24; }
        .badge.test { background: #fff3cd; color: #856404; }
        .provider-icon { font-size: 32px; margin-bottom: 10px; }
        .provider-name { font-size: 18px; font-weight: 600; color: #333; margin-bottom: 5px; }
        .provider-info { font-size: 13px; color: #666; }
        .provider-actions { margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap; }
        
        /* Buttons */
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s; font-size: 14px; }
        .btn-sm { padding: 6px 14px; font-size: 12px; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #5568d3; }
        .btn-success { background: #27ae60; color: white; }
        .btn-success:hover { background: #229954; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        .btn-secondary { background: #95a5a6; color: white; }
        .btn-secondary:hover { background: #7f8c8d; }
        .btn-outline { background: white; border: 2px solid #667eea; color: #667eea; }
        .btn-outline:hover { background: #667eea; color: white; }
        
        /* Form */
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #333; font-weight: 600; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border 0.3s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #667eea; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; }
        .checkbox-group input[type="checkbox"] { width: auto; }
        
        /* Modal */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 50px auto; padding: 0; border-radius: 12px; width: 90%; max-width: 700px; max-height: 90vh; overflow-y: auto; }
        .modal-header { padding: 20px 30px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
        .modal-header h3 { font-size: 20px; color: #333; }
        .modal-body { padding: 30px; }
        .modal-footer { padding: 20px 30px; border-top: 1px solid #e0e0e0; display: flex; justify-content: flex-end; gap: 10px; }
        .close { font-size: 28px; font-weight: bold; cursor: pointer; color: #999; }
        .close:hover { color: #333; }
        
        /* Alert */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        
        /* Info Box */
        .info-box { background: #f0f7ff; border-left: 4px solid #667eea; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .info-box h4 { color: #667eea; margin-bottom: 8px; font-size: 14px; }
        .info-box ul { margin-left: 20px; color: #666; font-size: 13px; line-height: 1.8; }
        
        .logout { color: #667eea; text-decoration: none; font-weight: 600; }
    </style>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>css/style.css">

<script src="<?php echo APP_URL; ?>js/loading-indicator.js"></script>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand"><?php echo APP_NAME; ?></div>
            <ul class="sidebar-menu">
                <li><a href="<?php echo APP_URL; ?>admin/dashboard">Dashboard</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/tickets">All Tickets</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/users">Users</a></li>
                <?php if (Auth::isAdmin() || Auth::isDepartmentManager()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/departments">Departments</a></li>
                <?php endif; ?>
                <?php if (Auth::isAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/help-topics">Help Topics</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>admin/canned-responses">Canned Responses</a></li>
                <?php if (Auth::isAdmin()): ?>
                <li><a href="<?php echo APP_URL; ?>admin/email-settings" class="active">Email Settings</a></li>
                <li><a href="<?php echo APP_URL; ?>admin/activity-logs">Activity Logs</a></li>
                <?php endif; ?>
                <li><a href="<?php echo APP_URL; ?>logout">Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <h1>📧 Email Settings</h1>
                <a href="<?php echo APP_URL; ?>logout" class="logout">Logout</a>
            </div>
            
            <div class="content">
                <div class="settings-container">
                    <!-- Info Box -->
                    <div class="info-box">
                        <h4>💡 Email Configuration</h4>
                        <ul>
                            <li>Configure different email providers (MailHog for testing, Gmail for production, or custom SMTP)</li>
                            <li>Only one configuration can be active at a time</li>
                            <li>Test your settings before activating to ensure they work correctly</li>
                            <li>Password fields are encrypted and stored securely</li>
                        </ul>
                    </div>
                    
                    <!-- Add New Provider Button -->
                    <div style="margin-bottom: 20px;">
                        <button class="btn btn-primary" onclick="openNewProviderModal()">
                            <i class="fas fa-plus"></i> Add New Email Provider
                        </button>
                        <button class="btn btn-outline" onclick="loadQuickPreset()">
                            <i class="fas fa-magic"></i> Quick Setup (Preset Templates)
                        </button>
                    </div>
                    
                    <!-- Providers Grid -->
                    <div class="section">
                        <h2><i class="fas fa-server"></i> Email Providers</h2>
                        <div class="providers-grid" id="providersContainer">
                            <?php if (!empty($settings)): ?>
                                <?php foreach ($settings as $setting): ?>
                                    <div class="provider-card <?php echo $setting['is_active'] ? 'active' : ''; ?>" data-id="<?php echo $setting['id']; ?>">
                                        <span class="badge <?php echo $setting['is_active'] ? 'active' : ($setting['test_mode'] ? 'test' : 'inactive'); ?>">
                                            <?php echo $setting['is_active'] ? '✓ Active' : ($setting['test_mode'] ? '🧪 Test' : 'Inactive'); ?>
                                        </span>
                                        <div class="provider-icon">
                                            <?php 
                                            if (strpos(strtolower($setting['provider_name']), 'mailhog') !== false) echo '📬';
                                            elseif (strpos(strtolower($setting['provider_name']), 'gmail') !== false) echo '📨';
                                            else echo '📧';
                                            ?>
                                        </div>
                                        <div class="provider-name"><?php echo htmlspecialchars($setting['provider_name']); ?></div>
                                        <div class="provider-info">
                                            <?php echo htmlspecialchars($setting['smtp_host']); ?>:<?php echo $setting['smtp_port']; ?><br>
                                            From: <?php echo htmlspecialchars($setting['from_email']); ?>
                                        </div>
                                        <div class="provider-actions">
                                            <?php if (!$setting['is_active']): ?>
                                                <button class="btn btn-sm btn-success" onclick="activateProvider(<?php echo $setting['id']; ?>)">
                                                    <i class="fas fa-check"></i> Activate
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-primary" onclick="editProvider(<?php echo $setting['id']; ?>)">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn btn-sm btn-secondary" onclick="testProvider(<?php echo $setting['id']; ?>)">
                                                <i class="fas fa-vial"></i> Test
                                            </button>
                                            <?php if (!$setting['is_active']): ?>
                                                <button class="btn btn-sm btn-danger" onclick="deleteProvider(<?php echo $setting['id']; ?>)">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p style="color: #999; text-align: center; grid-column: 1/-1;">No email providers configured yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Edit/Create Provider Modal -->
    <div id="providerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add Email Provider</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="providerForm">
                    <input type="hidden" id="provider_id" name="id">
                    
                    <div class="form-group">
                        <label>Provider Name *</label>
                        <input type="text" name="provider_name" id="provider_name" required placeholder="e.g., Gmail, MailHog, Custom SMTP">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>SMTP Host *</label>
                            <input type="text" name="smtp_host" id="smtp_host" required placeholder="smtp.gmail.com">
                        </div>
                        <div class="form-group">
                            <label>SMTP Port *</label>
                            <input type="number" name="smtp_port" id="smtp_port" required value="587">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>SMTP Username</label>
                            <input type="text" name="smtp_username" id="smtp_username" placeholder="your-email@example.com">
                        </div>
                        <div class="form-group">
                            <label>SMTP Password</label>
                            <input type="password" name="smtp_password" id="smtp_password" placeholder="Leave empty to keep current">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Encryption</label>
                        <select name="smtp_encryption" id="smtp_encryption">
                            <option value="none">None</option>
                            <option value="tls" selected>TLS</option>
                            <option value="ssl">SSL</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>From Email *</label>
                            <input type="email" name="from_email" id="from_email" required placeholder="noreply@example.com">
                        </div>
                        <div class="form-group">
                            <label>From Name *</label>
                            <input type="text" name="from_name" id="from_name" required value="Ticketing System">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Reply To Email</label>
                            <input type="email" name="reply_to_email" id="reply_to_email" placeholder="support@example.com">
                        </div>
                        <div class="form-group">
                            <label>Reply To Name</label>
                            <input type="text" name="reply_to_name" id="reply_to_name" value="Support Team">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" name="is_active" id="is_active">
                                <label style="margin: 0;">Set as Active</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" name="test_mode" id="test_mode">
                                <label style="margin: 0;">Test Mode (Don't send real emails)</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveProvider()">Save Settings</button>
            </div>
        </div>
    </div>
    
    <!-- Preset Templates Modal -->
    <div id="presetModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Quick Setup - Choose a Preset</h3>
                <span class="close" onclick="closePresetModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div style="display: grid; gap: 15px;">
                    <div class="provider-card" onclick="applyPreset('mailhog')" style="cursor: pointer;">
                        <div class="provider-icon">📬</div>
                        <div class="provider-name">MailHog (Development)</div>
                        <div class="provider-info">localhost:1025 - For testing emails locally</div>
                    </div>
                    
                    <div class="provider-card" onclick="applyPreset('gmail')" style="cursor: pointer;">
                        <div class="provider-icon">📨</div>
                        <div class="provider-name">Gmail</div>
                        <div class="provider-info">smtp.gmail.com:587 - Requires App Password</div>
                    </div>
                    
                    <div class="provider-card" onclick="applyPreset('outlook')" style="cursor: pointer;">
                        <div class="provider-icon">📮</div>
                        <div class="provider-name">Outlook / Office 365</div>
                        <div class="provider-info">smtp.office365.com:587</div>
                    </div>
                    
                    <div class="provider-card" onclick="applyPreset('sendgrid')" style="cursor: pointer;">
                        <div class="provider-icon">📧</div>
                        <div class="provider-name">SendGrid</div>
                        <div class="provider-info">smtp.sendgrid.net:587 - API Key required</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Open modal for new provider
        function openNewProviderModal() {
            document.getElementById('modalTitle').textContent = 'Add New Email Provider';
            document.getElementById('providerForm').reset();
            document.getElementById('provider_id').value = '';
            document.getElementById('providerModal').style.display = 'block';
        }
        
        // Edit provider
        function editProvider(id) {
            fetch('?action=get-settings')
                .then(response => response.json())
                .then(data => {
                    const provider = data.settings.find(s => s.id == id);
                    if (provider) {
                        document.getElementById('modalTitle').textContent = 'Edit Email Provider';
                        document.getElementById('provider_id').value = provider.id;
                        document.getElementById('provider_name').value = provider.provider_name;
                        document.getElementById('smtp_host').value = provider.smtp_host;
                        document.getElementById('smtp_port').value = provider.smtp_port;
                        document.getElementById('smtp_username').value = provider.smtp_username || '';
                        document.getElementById('smtp_encryption').value = provider.smtp_encryption;
                        document.getElementById('from_email').value = provider.from_email;
                        document.getElementById('from_name').value = provider.from_name;
                        document.getElementById('reply_to_email').value = provider.reply_to_email || '';
                        document.getElementById('reply_to_name').value = provider.reply_to_name || '';
                        document.getElementById('is_active').checked = provider.is_active == 1;
                        document.getElementById('test_mode').checked = provider.test_mode == 1;
                        document.getElementById('providerModal').style.display = 'block';
                    }
                });
        }
        
        // Save provider
        function saveProvider() {
            const form = document.getElementById('providerForm');
            const formData = new FormData(form);
            
            fetch('?action=save-settings', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    closeModal();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save settings');
            });
        }
        
        // Activate provider
        function activateProvider(id) {
            if (confirm('Activate this email provider? This will deactivate the current active provider.')) {
                const formData = new FormData();
                formData.append('id', id);
                
                fetch('?action=activate-settings', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
        
        // Test provider connection
        function testProvider(id) {
            if (confirm('Send a test email using this configuration?')) {
                const formData = new FormData();
                formData.append('id', id);
                if (window.LoadingIndicator) LoadingIndicator.showOverlay('Testing connection...');
                fetch('?action=test-connection', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message + '\n\nCheck your inbox or MailHog interface!');
                    } else {
                        alert('❌ ' + data.message);
                    }
                })
                .finally(() => {
                    if (window.LoadingIndicator) LoadingIndicator.hideOverlay();
                });
            }
        }
        
        // Delete provider
        function deleteProvider(id) {
            if (confirm('Are you sure you want to delete this email provider?')) {
                const formData = new FormData();
                formData.append('id', id);
                
                fetch('?action=delete-settings', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
        
        // Close modal
        function closeModal() {
            document.getElementById('providerModal').style.display = 'none';
        }
        
        // Preset templates
        function loadQuickPreset() {
            document.getElementById('presetModal').style.display = 'block';
        }
        
        function closePresetModal() {
            document.getElementById('presetModal').style.display = 'none';
        }
        
        function applyPreset(type) {
            const presets = {
                mailhog: {
                    provider_name: 'MailHog (Development)',
                    smtp_host: 'localhost',
                    smtp_port: 1025,
                    smtp_username: '',
                    smtp_encryption: 'none',
                    from_email: 'noreply@ticketing-system.local',
                    from_name: 'Ticketing System',
                    reply_to_email: 'support@ticketing-system.local',
                    reply_to_name: 'Support Team'
                },
                gmail: {
                    provider_name: 'Gmail',
                    smtp_host: 'smtp.gmail.com',
                    smtp_port: 587,
                    smtp_username: 'your-email@gmail.com',
                    smtp_encryption: 'tls',
                    from_email: 'your-email@gmail.com',
                    from_name: 'Ticketing System',
                    reply_to_email: 'your-email@gmail.com',
                    reply_to_name: 'Support Team'
                },
                outlook: {
                    provider_name: 'Outlook / Office 365',
                    smtp_host: 'smtp.office365.com',
                    smtp_port: 587,
                    smtp_username: 'your-email@outlook.com',
                    smtp_encryption: 'tls',
                    from_email: 'your-email@outlook.com',
                    from_name: 'Ticketing System',
                    reply_to_email: 'your-email@outlook.com',
                    reply_to_name: 'Support Team'
                },
                sendgrid: {
                    provider_name: 'SendGrid',
                    smtp_host: 'smtp.sendgrid.net',
                    smtp_port: 587,
                    smtp_username: 'apikey',
                    smtp_encryption: 'tls',
                    from_email: 'noreply@yourdomain.com',
                    from_name: 'Ticketing System',
                    reply_to_email: 'support@yourdomain.com',
                    reply_to_name: 'Support Team'
                }
            };
            
            const preset = presets[type];
            if (preset) {
                document.getElementById('provider_name').value = preset.provider_name;
                document.getElementById('smtp_host').value = preset.smtp_host;
                document.getElementById('smtp_port').value = preset.smtp_port;
                document.getElementById('smtp_username').value = preset.smtp_username;
                document.getElementById('smtp_encryption').value = preset.smtp_encryption;
                document.getElementById('from_email').value = preset.from_email;
                document.getElementById('from_name').value = preset.from_name;
                document.getElementById('reply_to_email').value = preset.reply_to_email;
                document.getElementById('reply_to_name').value = preset.reply_to_name;
                closePresetModal();
                document.getElementById('providerModal').style.display = 'block';
                document.getElementById('modalTitle').textContent = 'Configure ' + preset.provider_name;
            }
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
