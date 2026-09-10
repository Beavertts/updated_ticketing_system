<?php
/**
 * Automated Ticket Anonymization Cron Job
 * 
 * This script should be run daily via Windows Task Scheduler to automatically
 * anonymize tickets that meet the configured criteria.
 * 
 * Setup in Windows Task Scheduler:
 * - Trigger: Daily at 2:00 AM
 * - Action: C:\xampp\php\php.exe C:\xampp\htdocs\ticketing-system\app\cron\anonymize-tickets.php
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../../logs/anonymization.log');

// Start output buffering for logging
ob_start();

echo "[" . date('Y-m-d H:i:s') . "] Starting automated ticket anonymization\n";

// Load required files
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../models/Anonymization.php';

try {
    $anonModel = new Anonymization();
    
    // Check if auto-anonymization is enabled
    $autoEnabled = $anonModel->getSetting('auto_anonymize_enabled', '0');
    
    if ($autoEnabled !== '1') {
        echo "[" . date('Y-m-d H:i:s') . "] Auto-anonymization is disabled. Exiting.\n";
        logOutput();
        exit(0);
    }
    
    // Get eligible tickets
    $eligibleTickets = $anonModel->getEligibleTickets();
    $totalEligible = count($eligibleTickets);
    
    echo "[" . date('Y-m-d H:i:s') . "] Found {$totalEligible} ticket(s) eligible for anonymization\n";
    
    if ($totalEligible === 0) {
        echo "[" . date('Y-m-d H:i:s') . "] No tickets to anonymize. Exiting.\n";
        updateLastCronRun($anonModel);
        logOutput();
        exit(0);
    }
    
    // Process each ticket
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($eligibleTickets as $ticket) {
        $ticketId = $ticket['id'];
        $ticketNumber = $ticket['ticket_number'];
        $daysSinceClosed = $ticket['days_since_closed'];
        
        echo "[" . date('Y-m-d H:i:s') . "] Processing ticket #{$ticketNumber} (ID: {$ticketId}, closed {$daysSinceClosed} days ago)\n";
        
        // Anonymize the ticket (automated, so $userId = null)
        $result = $anonModel->anonymizeTicket($ticketId, null, false);
        
        if ($result) {
            $successCount++;
            echo "[" . date('Y-m-d H:i:s') . "] ✓ Successfully anonymized ticket #{$ticketNumber}\n";
        } else {
            $errorCount++;
            echo "[" . date('Y-m-d H:i:s') . "] ✗ Failed to anonymize ticket #{$ticketNumber}\n";
        }
    }
    
    // Summary
    echo "[" . date('Y-m-d H:i:s') . "] Anonymization complete:\n";
    echo "[" . date('Y-m-d H:i:s') . "] - Total processed: {$totalEligible}\n";
    echo "[" . date('Y-m-d H:i:s') . "] - Successful: {$successCount}\n";
    echo "[" . date('Y-m-d H:i:s') . "] - Failed: {$errorCount}\n";
    
    // Update last cron run timestamp
    updateLastCronRun($anonModel);
    
    // Send email notification if there were errors
    if ($errorCount > 0) {
        sendErrorNotification($totalEligible, $successCount, $errorCount);
    }
    
    logOutput();
    exit(0);
    
} catch (Exception $e) {
    echo "[" . date('Y-m-d H:i:s') . "] CRITICAL ERROR: " . $e->getMessage() . "\n";
    echo "[" . date('Y-m-d H:i:s') . "] Stack trace: " . $e->getTraceAsString() . "\n";
    
    sendErrorNotification(0, 0, 1, $e->getMessage());
    
    logOutput();
    exit(1);
}

/**
 * Update the last cron run timestamp
 */
function updateLastCronRun($anonModel)
{
    try {
        $anonModel->updateSetting('last_cron_run', date('Y-m-d H:i:s'), null);
        echo "[" . date('Y-m-d H:i:s') . "] Updated last cron run timestamp\n";
    } catch (Exception $e) {
        echo "[" . date('Y-m-d H:i:s') . "] Warning: Could not update last cron run timestamp: " . $e->getMessage() . "\n";
    }
}

/**
 * Send error notification email
 */
function sendErrorNotification($total, $success, $errors, $criticalMessage = null)
{
    try {
        // Get admin email from settings or use default
        $adminEmail = 'admin@example.com'; // TODO: Get from system settings
        
        $subject = "Ticket Anonymization Cron Job - " . ($criticalMessage ? "Critical Error" : "Errors Detected");
        
        $body = "Automated Ticket Anonymization Report\n";
        $body .= "Time: " . date('Y-m-d H:i:s') . "\n";
        $body .= "--------------------------------\n\n";
        
        if ($criticalMessage) {
            $body .= "CRITICAL ERROR:\n{$criticalMessage}\n\n";
            $body .= "The anonymization cron job failed to complete.\n";
            $body .= "Please check the logs at: app/cron/../../logs/anonymization.log\n";
        } else {
            $body .= "Total tickets processed: {$total}\n";
            $body .= "Successful: {$success}\n";
            $body .= "Failed: {$errors}\n\n";
            $body .= "Please review the anonymization logs for details.\n";
        }
        
        // Use mail() function - configure PHP to send emails
        // mail($adminEmail, $subject, $body, "From: noreply@ticketing-system.local");
        
        echo "[" . date('Y-m-d H:i:s') . "] Error notification prepared (email sending disabled in this version)\n";
        
    } catch (Exception $e) {
        echo "[" . date('Y-m-d H:i:s') . "] Warning: Could not send error notification: " . $e->getMessage() . "\n";
    }
}

/**
 * Log output to file
 */
function logOutput()
{
    $output = ob_get_clean();
    
    // Ensure logs directory exists
    $logDir = __DIR__ . '/../../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    // Append to log file
    $logFile = $logDir . '/anonymization.log';
    file_put_contents($logFile, $output, FILE_APPEND);
    
    // Also output to console for debugging
    echo $output;
}
