<?php
/**
 * Database Setup Script
 * Imports the enhanced schema to initialize the database with all necessary tables
 */

// Get database configuration
require_once __DIR__ . '/../config/Database.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "=== Database Setup ===\n\n";
    
    // Read the enhanced schema file
    $schemaFile = __DIR__ . '/enhanced-schema.sql';
    
    if (!file_exists($schemaFile)) {
        die("Error: Schema file not found: $schemaFile\n");
    }
    
    $sql = file_get_contents($schemaFile);
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $successCount = 0;
    $errorCount = 0;
    $errors = [];
    
    echo "Executing " . count($statements) . " SQL statements...\n\n";
    
    foreach ($statements as $i => $statement) {
        if (empty($statement)) continue;
        
        try {
            $pdo->exec($statement);
            $preview = substr($statement, 0, 60);
            echo "[" . ($i + 1) . "] ✓ " . $preview . (strlen($statement) > 60 ? "..." : "") . "\n";
            $successCount++;
        } catch (PDOException $e) {
            $errorCount++;
            $errors[] = [
                'statement' => substr($statement, 0, 100),
                'error' => $e->getMessage()
            ];
            $preview = substr($statement, 0, 60);
            echo "[" . ($i + 1) . "] ✗ " . $preview . (strlen($statement) > 60 ? "..." : "") . "\n";
        }
    }
    
    echo "\n=== Setup Summary ===\n";
    echo "Successful: $successCount statements\n";
    echo "Failed: $errorCount statements\n";
    
    if (!empty($errors)) {
        echo "\n=== Errors ===\n";
        foreach ($errors as $error) {
            echo "Statement: " . $error['statement'] . "...\n";
            echo "Error: " . $error['error'] . "\n\n";
        }
    }
    
    if ($errorCount === 0) {
        echo "\n✓ Database setup completed successfully!\n";
        echo "All tables have been created and sample data inserted.\n";
    } else {
        echo "\n✗ Some errors occurred during setup.\n";
        echo "Please review the errors above and try again.\n";
    }
    
} catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
}
?>
