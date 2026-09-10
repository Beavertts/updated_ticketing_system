<?php
/**
 * Run Guest Tickets Table Migration
 */

require_once __DIR__ . '/../config/Database.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "=== Creating Guest Tickets Table ===\n\n";
    
    // Read and execute the migration file
    $migrationFile = __DIR__ . '/migrations-guest-tickets-table.sql';
    
    if (!file_exists($migrationFile)) {
        die("Error: Migration file not found: $migrationFile\n");
    }
    
    $sql = file_get_contents($migrationFile);
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        if (empty($statement)) continue;
        
        try {
            $pdo->exec($statement);
            echo "✓ " . substr($statement, 0, 80) . "...\n";
            $successCount++;
        } catch (PDOException $e) {
            echo "✗ Error: " . $e->getMessage() . "\n";
            echo "  Statement: " . substr($statement, 0, 80) . "...\n";
            $errorCount++;
        }
    }
    
    echo "\n=== Migration Summary ===\n";
    echo "Successful: $successCount statements\n";
    echo "Failed: $errorCount statements\n";
    
    if ($errorCount === 0) {
        echo "\n✓ Migration completed successfully!\n";
        echo "Guest tickets table created with columns:\n";
        echo "  - ticket_id (reference to main ticket)\n";
        echo "  - email\n";
        echo "  - fullname\n";
        echo "  - phone\n";
        echo "  - ext\n";
        echo "  - student_id\n";
        echo "  - vodafone\n";
        echo "  - category\n";
        echo "  - title\n";
        echo "  - description\n";
        echo "  - priority\n";
    }
    
} catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
}
?>
