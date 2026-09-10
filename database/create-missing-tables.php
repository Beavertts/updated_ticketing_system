<?php

// Load configuration
require_once(__DIR__ . '/../config/Config.php');
require_once(__DIR__ . '/../config/Database.php');

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "Creating missing tables...\n\n";
    
    // Create department_agents table
    $sql1 = "CREATE TABLE IF NOT EXISTS department_agents (
        id INT PRIMARY KEY AUTO_INCREMENT,
        department_id INT NOT NULL,
        agent_id INT NOT NULL,
        is_manager BOOLEAN DEFAULT FALSE,
        added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
        FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_dept_agent (department_id, agent_id),
        INDEX idx_department_id (department_id),
        INDEX idx_agent_id (agent_id)
    )";
    
    $pdo->exec($sql1);
    echo "✓ Created department_agents table\n";
    
    // Create department_help_topics table
    $sql2 = "CREATE TABLE IF NOT EXISTS department_help_topics (
        id INT PRIMARY KEY AUTO_INCREMENT,
        department_id INT NOT NULL,
        help_topic_id INT NOT NULL,
        is_default BOOLEAN DEFAULT FALSE,
        added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
        FOREIGN KEY (help_topic_id) REFERENCES help_topics(id) ON DELETE CASCADE,
        UNIQUE KEY unique_dept_topic (department_id, help_topic_id),
        INDEX idx_department_id (department_id),
        INDEX idx_help_topic_id (help_topic_id)
    )";
    
    $pdo->exec($sql2);
    echo "✓ Created department_help_topics table\n";
    
    // Create notifications table if it doesn't exist
    $sql3 = "CREATE TABLE IF NOT EXISTS notifications (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        type VARCHAR(50) NOT NULL,
        title VARCHAR(255) NOT NULL,
        message TEXT,
        related_ticket_id INT,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (related_ticket_id) REFERENCES tickets(id) ON DELETE SET NULL,
        INDEX idx_user_id (user_id),
        INDEX idx_is_read (is_read),
        INDEX idx_created_at (created_at)
    )";
    
    $pdo->exec($sql3);
    echo "✓ Created notifications table\n";
    
    // Create activity_logs table if it doesn't exist
    $sql4 = "CREATE TABLE IF NOT EXISTS activity_logs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        ticket_id INT,
        user_id INT,
        action VARCHAR(100) NOT NULL,
        description TEXT,
        old_value VARCHAR(255),
        new_value VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE SET NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        INDEX idx_ticket_id (ticket_id),
        INDEX idx_user_id (user_id),
        INDEX idx_created_at (created_at)
    )";
    
    $pdo->exec($sql4);
    echo "✓ Created activity_logs table\n";
    
    echo "\n✓ All missing tables created successfully!\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
