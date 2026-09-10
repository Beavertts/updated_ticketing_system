<?php
/**
 * Database Migration Runner
 * Executes migration SQL files to set up database schema
 */

// Get database configuration
require_once __DIR__ . '/../config/Database.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "=== Department Relationships Migration ===\n\n";
    
    // Read and execute the migration file
    $migrationFile = __DIR__ . '/migrations-department-relationships.sql';
    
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
            echo "✓ Executed: " . substr($statement, 0, 80) . "...\n";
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
    }
    
} catch (Exception $e) {
    die("Fatal error: " . $e->getMessage() . "\n");
}
?>
