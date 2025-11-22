<?php
// scripts/migrate_virtual_queue.php
require_once __DIR__ . '/../config/database.php';

try {
    // 1. Add virtual queue columns to queue_entries
    echo "Adding virtual queue columns...\n";
    
    $alterations = [
        "ALTER TABLE queue_entries ADD COLUMN is_virtual BOOLEAN DEFAULT 0",
        "ALTER TABLE queue_entries ADD COLUMN customer_phone VARCHAR(20)",
        "ALTER TABLE queue_entries ADD COLUMN customer_email VARCHAR(255)",
        "ALTER TABLE queue_entries ADD COLUMN customer_name VARCHAR(255)",
        "ALTER TABLE queue_entries ADD COLUMN checkin_code VARCHAR(10) UNIQUE",
        "ALTER TABLE queue_entries ADD COLUMN qr_code_path VARCHAR(255)",
        "ALTER TABLE queue_entries ADD COLUMN estimated_arrival DATETIME",
        "ALTER TABLE queue_entries ADD COLUMN checked_in BOOLEAN DEFAULT 0",
        "ALTER TABLE queue_entries ADD COLUMN checkin_time DATETIME",
        "ALTER TABLE queue_entries ADD COLUMN auto_cancelled BOOLEAN DEFAULT 0"
    ];
    
    foreach ($alterations as $sql) {
        try {
            $pdo->exec($sql);
            echo "✓ " . substr($sql, 0, 50) . "...\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') !== false) {
                echo "⚠ Column already exists\n";
            } else {
                throw $e;
            }
        }
    }
    
    // 2. Create customer_accounts table
    echo "\nCreating customer_accounts table...\n";
    $sql = "CREATE TABLE IF NOT EXISTS customer_accounts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        phone VARCHAR(20) UNIQUE,
        email VARCHAR(255) UNIQUE,
        full_name VARCHAR(255),
        password_hash VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL,
        is_active BOOLEAN DEFAULT 1
    )";
    $pdo->exec($sql);
    echo "✓ Customer accounts table created\n";
    
    // 3. Create notification_queue table
    echo "\nCreating notification_queue table...\n";
    $sql = "CREATE TABLE IF NOT EXISTS notification_queue (
        id INT PRIMARY KEY AUTO_INCREMENT,
        queue_entry_id INT NOT NULL,
        notification_type ENUM('TICKET_CREATED', 'TURN_SOON', 'NOW_SERVING', 'AUTO_CANCEL') NOT NULL,
        channel ENUM('EMAIL', 'SMS', 'PUSH') NOT NULL,
        recipient VARCHAR(255) NOT NULL,
        message TEXT,
        status ENUM('PENDING', 'SENT', 'FAILED') DEFAULT 'PENDING',
        sent_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (queue_entry_id) REFERENCES queue_entries(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "✓ Notification queue table created\n";
    
    // 4. Create operator_performance_logs table
    echo "\nCreating operator_performance_logs table...\n";
    $sql = "CREATE TABLE IF NOT EXISTS operator_performance_logs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        operator_id INT NOT NULL,
        date DATE NOT NULL,
        tickets_served INT DEFAULT 0,
        total_service_time INT DEFAULT 0,
        avg_service_time DECIMAL(10,2) DEFAULT 0,
        idle_time INT DEFAULT 0,
        avg_rating DECIMAL(3,2) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_operator_date (operator_id, date),
        FOREIGN KEY (operator_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "✓ Operator performance logs table created\n";
    
    echo "\n✅ All migrations completed successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>
