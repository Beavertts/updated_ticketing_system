<?php
/**
 * Password Reset Feature - Verification Script
 * This script checks if all components are properly installed
 */

$checks = [];
$allPassed = true;

// Color helpers
function success($text) { return "<span style='color: green; font-weight: bold;'>✓ $text</span>"; }
function fail($text) { return "<span style='color: red; font-weight: bold;'>✗ $text</span>"; }
function warning($text) { return "<span style='color: orange; font-weight: bold;'>⚠ $text</span>"; }
function info($text) { return "<span style='color: #666;'>ℹ $text</span>"; }

?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Verification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 { color: #333; margin-bottom: 30px; }
        h2 { color: #667eea; margin-top: 25px; margin-bottom: 15px; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
        .check-item {
            padding: 10px 15px;
            margin: 8px 0;
            background: #f9f9f9;
            border-left: 4px solid #ddd;
            border-radius: 4px;
        }
        .check-item.pass {
            background: #d4edda;
            border-left-color: #28a745;
        }
        .check-item.fail {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .check-item.warn {
            background: #fff3cd;
            border-left-color: #ffc107;
        }
        .status-box {
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }
        .status-box.ready {
            background: #d4edda;
            color: #155724;
            border: 2px solid #28a745;
        }
        .status-box.not-ready {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #dc3545;
        }
        .code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .stat {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Password Reset Feature - Installation Verification</h1>

        <?php
        // Get root path
        $rootPath = dirname(dirname(__FILE__));
        
        // FILE CHECKS
        echo "<h2>📁 File Verification</h2>";
        
        $files = [
            'app/views/reset-password.php' => 'Public password reset page',
            'public/migrate.php' => 'Database migration runner',
            'PASSWORD_RESET_GUIDE.md' => 'Technical documentation',
            'PASSWORD_RESET_QUICK_START.md' => 'Quick reference guide',
            'PASSWORD_RESET_ARCHITECTURE.md' => 'Architecture documentation',
            'PASSWORD_RESET_TESTING.md' => 'Testing procedures',
            'PASSWORD_RESET_SUMMARY.md' => 'Implementation summary',
            'PASSWORD_RESET_IMPLEMENTATION.md' => 'Complete implementation guide',
        ];
        
        $filesPass = 0;
        foreach ($files as $file => $desc) {
            $path = $rootPath . '/' . $file;
            if (file_exists($path)) {
                echo "<div class='check-item pass'>" . 
                     success("File exists") . " - <code class='code'>$file</code><br>" .
                     "<small>$desc</small></div>";
                $filesPass++;
            } else {
                echo "<div class='check-item fail'>" . 
                     fail("File missing") . " - <code class='code'>$file</code></div>";
                $allPassed = false;
            }
        }
        echo "<p><strong>Files: $filesPass/" . count($files) . " present</strong></p>";
        
        // CODE CHECKS
        echo "<h2>💻 Code Changes Verification</h2>";
        
        // Check AdminController has methods
        $adminPath = $rootPath . '/app/controllers/AdminController.php';
        if (file_exists($adminPath)) {
            $adminCode = file_get_contents($adminPath);
            
            $hasReset = strpos($adminCode, 'function resetAgentPassword') !== false;
            $hasSend = strpos($adminCode, 'function sendResetLink') !== false;
            
            echo "<div class='check-item " . ($hasReset ? 'pass' : 'fail') . "'>";
            echo ($hasReset ? success("Method found") : fail("Method missing")) . 
                 " - <code class='code'>AdminController::resetAgentPassword()</code></div>";
            
            echo "<div class='check-item " . ($hasSend ? 'pass' : 'fail') . "'>";
            echo ($hasSend ? success("Method found") : fail("Method missing")) . 
                 " - <code class='code'>AdminController::sendResetLink()</code></div>";
            
            $allPassed = $allPassed && $hasReset && $hasSend;
        }
        
        // Check routes
        $indexPath = $rootPath . '/public/index.php';
        if (file_exists($indexPath)) {
            $indexCode = file_get_contents($indexPath);
            $hasRoute = strpos($indexCode, "case 'reset-password'") !== false;
            
            echo "<div class='check-item " . ($hasRoute ? 'pass' : 'fail') . "'>";
            echo ($hasRoute ? success("Route configured") : fail("Route missing")) . 
                 " - <code class='code'>/reset-password</code> route</div>";
            
            $allPassed = $allPassed && $hasRoute;
        }
        
        // DATABASE CHECKS
        echo "<h2>🗄️ Database Verification</h2>";
        
        require_once($rootPath . '/config/Database.php');
        
        $dbConnected = false;
        $hasColumns = false;
        $hasIndex = false;
        
        try {
            $db = new Database();
            $pdo = $db->connect();
            $dbConnected = true;
            
            echo "<div class='check-item pass'>" . 
                 success("Database connected") . 
                 " - <code class='code'>ticketing_system</code></div>";
            
            // Check columns
            try {
                $result = $pdo->query("SHOW COLUMNS FROM users LIKE 'reset_token%'");
                $columns = $result->fetchAll(PDO::FETCH_ASSOC);
                
                $hasReset = false;
                $hasExpiry = false;
                
                foreach ($columns as $col) {
                    if ($col['Field'] === 'reset_token') $hasReset = true;
                    if ($col['Field'] === 'reset_token_expires') $hasExpiry = true;
                }
                
                if ($hasReset && $hasExpiry) {
                    $hasColumns = true;
                    echo "<div class='check-item pass'>" . 
                         success("Columns added") . 
                         " - <code class='code'>reset_token</code> and <code class='code'>reset_token_expires</code></div>";
                } else {
                    echo "<div class='check-item fail'>" . 
                         fail("Columns missing") . 
                         " - Run migration: <code class='code'>/migrate.php</code></div>";
                    $allPassed = false;
                }
            } catch (Exception $e) {
                echo "<div class='check-item fail'>" . 
                     fail("Column check failed") . ": " . $e->getMessage() . "</div>";
            }
            
            // Check index
            try {
                $result = $pdo->query("SHOW INDEX FROM users WHERE Key_name = 'idx_reset_token'");
                $index = $result->fetch(PDO::FETCH_ASSOC);
                
                if ($index) {
                    $hasIndex = true;
                    echo "<div class='check-item pass'>" . 
                         success("Index created") . 
                         " - <code class='code'>idx_reset_token</code></div>";
                } else {
                    echo "<div class='check-item warn'>" . 
                         warning("Index missing") . 
                         " - Run migration for optimal performance</div>";
                }
            } catch (Exception $e) {
                echo "<div class='check-item warn'>" . 
                     warning("Index check failed") . ": " . htmlspecialchars($e->getMessage()) . "</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='check-item fail'>" . 
                 fail("Database connection failed") . ": " . htmlspecialchars($e->getMessage()) . "</div>";
            $allPassed = false;
        }
        
        // CONFIG CHECKS
        echo "<h2>⚙️ Configuration Verification</h2>";
        
        $configPath = $rootPath . '/config/Config.php';
        if (file_exists($configPath)) {
            $config = file_get_contents($configPath);
            
            // Check for APP_URL
            if (strpos($config, 'APP_URL') !== false) {
                echo "<div class='check-item pass'>" . 
                     success("APP_URL configured") . "</div>";
            } else {
                echo "<div class='check-item warn'>" . 
                     warning("APP_URL may need configuration") . "</div>";
            }
            
            // Check for APP_NAME
            if (strpos($config, 'APP_NAME') !== false) {
                echo "<div class='check-item pass'>" . 
                     success("APP_NAME configured") . "</div>";
            } else {
                echo "<div class='check-item warn'>" . 
                     warning("APP_NAME may need configuration") . "</div>";
            }
        }
        
        // PHP VERSION
        echo "<h2>✨ Requirements Verification</h2>";
        
        $phpVersion = phpversion();
        echo "<div class='check-item pass'>" . 
             success("PHP version: " . $phpVersion) . "</div>";
        
        // Password hashing
        if (function_exists('password_hash')) {
            echo "<div class='check-item pass'>" . 
                 success("password_hash() available") . "</div>";
        } else {
            echo "<div class='check-item fail'>" . 
                 fail("password_hash() not available - PHP 5.5+ required") . "</div>";
            $allPassed = false;
        }
        
        // Random bytes
        if (function_exists('random_bytes')) {
            echo "<div class='check-item pass'>" . 
                 success("random_bytes() available") . "</div>";
        } else {
            echo "<div class='check-item fail'>" . 
                 fail("random_bytes() not available - PHP 7.0+ required") . "</div>";
            $allPassed = false;
        }
        
        // Mail function
        if (function_exists('mail')) {
            echo "<div class='check-item pass'>" . 
                 success("mail() function available") . "</div>";
        } else {
            echo "<div class='check-item fail'>" . 
                 fail("mail() function not available - check SMTP config") . "</div>";
        }
        
        // SESSION
        if (session_status() !== PHP_SESSION_DISABLED) {
            echo "<div class='check-item pass'>" . 
                 success("Sessions enabled") . "</div>";
        } else {
            echo "<div class='check-item fail'>" . 
                 fail("Sessions disabled - required for authentication") . "</div>";
            $allPassed = false;
        }
        
        // SUMMARY
        echo "<h2>📊 Summary</h2>";
        
        echo "<div class='summary'>";
        echo "<div class='stat'><div class='stat-number'>" . count($files) . "</div><div class='stat-label'>Documentation Files</div></div>";
        echo "<div class='stat'><div class='stat-number'>2</div><div class='stat-label'>New Methods</div></div>";
        echo "<div class='stat'><div class='stat-number'>2</div><div class='stat-label'>New Columns</div></div>";
        echo "<div class='stat'><div class='stat-number'>1</div><div class='stat-label'>New Index</div></div>";
        echo "</div>";
        
        // STATUS
        echo "<div class='status-box " . ($allPassed ? 'ready' : 'not-ready') . "'>";
        if ($allPassed) {
            echo "✅ All checks passed - Feature is ready to use!";
        } else {
            if (!$hasColumns) {
                echo "⚠️ Database migration required - Visit /migrate.php";
            } else {
                echo "✅ Core feature ready, but check warnings above";
            }
        }
        echo "</div>";
        
        // NEXT STEPS
        echo "<h2>🚀 Next Steps</h2>";
        if (!$hasColumns) {
            echo "<p><strong>1. Run database migration:</strong></p>";
            echo "<p>Visit: <code class='code'>http://localhost/ticketing-system/public/migrate.php</code></p>";
        } else {
            echo "<p><strong>1. Database migration:</strong> ✓ Already completed</p>";
        }
        
        echo "<p><strong>2. Test the feature:</strong></p>";
        echo "<ul>";
        echo "<li>Login as ADMIN user</li>";
        echo "<li>Navigate to: Admin → Users</li>";
        echo "<li>Click 'Reset Password' on any agent</li>";
        echo "<li>Test both methods (Manual and Email)</li>";
        echo "</ul>";
        
        echo "<p><strong>3. Review documentation:</strong></p>";
        echo "<ul>";
        echo "<li>Quick reference: <code class='code'>PASSWORD_RESET_QUICK_START.md</code></li>";
        echo "<li>Full guide: <code class='code'>PASSWORD_RESET_GUIDE.md</code></li>";
        echo "<li>Testing: <code class='code'>PASSWORD_RESET_TESTING.md</code></li>";
        echo "</ul>";
        
        ?>

    </div>
</body>
</html>
