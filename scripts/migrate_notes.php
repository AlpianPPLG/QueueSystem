<?php
require_once 'config/database.php';

try {
    echo "Attempting to add 'notes' column to call_logs table...\n";
    $pdo->exec("ALTER TABLE call_logs ADD COLUMN notes TEXT NULL");
    echo "Success: Column 'notes' added.\n";
} catch (PDOException $e) {
    // Check if error is "Duplicate column name" (Code 42S21)
    if ($e->getCode() == '42S21') {
        echo "Info: Column 'notes' already exists.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>
