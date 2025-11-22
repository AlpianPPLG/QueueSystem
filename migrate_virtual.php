<?php
session_start();
require_once 'config/database.php';
require_once 'src/helpers.php';

requireAuth();
requireRole('ADMIN');

$results = [];

try {
    // 1. Add virtual queue columns to queue_entries
    $results[] = "Adding virtual queue columns...";
    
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
            $results[] = "✓ " . substr($sql, 0, 60) . "...";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column') !== false) {
                $results[] = "⚠ Column already exists: " . substr($sql, 30, 30);
            } else {
                throw $e;
            }
        }
    }
    
    // 2. Create customer_accounts table
    $results[] = "<br>Creating customer_accounts table...";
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
    $results[] = "✓ Customer accounts table created";
    
    // 3. Create notification_queue table
    $results[] = "<br>Creating notification_queue table...";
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
    $results[] = "✓ Notification queue table created";
    
    // 4. Create operator_performance_logs table
    $results[] = "<br>Creating operator_performance_logs table...";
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
    $results[] = "✓ Operator performance logs table created";
    
    $results[] = "<br><strong>✅ All migrations completed successfully!</strong>";
    $success = true;
    
} catch (PDOException $e) {
    $results[] = "<br><strong>❌ Migration failed: " . $e->getMessage() . "</strong>";
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migration - Virtual Queue</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #1a202c;
            color: #e2e8f0;
            padding: 2rem;
            line-height: 1.8;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #2d3748;
            padding: 2rem;
            border-radius: 8px;
        }
        h1 { color: #4fd1c5; }
        .result { margin: 0.5rem 0; }
        .success { color: #48bb78; }
        .error { color: #f56565; }
        .warning { color: #ed8936; }
        a { color: #4fd1c5; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Virtual Queue Migration</h1>
        <div class="results">
            <?php foreach ($results as $result): ?>
                <div class="result <?= $success ? 'success' : 'error' ?>">
                    <?= $result ?>
                </div>
            <?php endforeach; ?>
        </div>
        <br><br>
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
</body>
</html>
