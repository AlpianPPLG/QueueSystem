<?php
require_once 'config/database.php';

try {
    $pdo->exec("ALTER TABLE call_logs ADD COLUMN notes TEXT NULL");
    echo "Migration Successful: Column 'notes' added to call_logs.";
} catch (PDOException $e) {
    echo "Migration Status: " . $e->getMessage();
}
?>
