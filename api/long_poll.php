<?php
// api/long_poll.php
require_once '../config/database.php';
require_once '../src/helpers.php';

// Disable time limit for long polling
set_time_limit(40);

$last_client_timestamp = isset($_GET['timestamp']) ? $_GET['timestamp'] : null;

$start_time = time();

while (true) {
    // Check for updates
    $stmt = $pdo->query("SELECT latest_update_time FROM public_call_status WHERE id = 1");
    $status = $stmt->fetch();
    $server_timestamp = $status['latest_update_time'];

    // If client has no timestamp (first load) or server is newer
    if (!$last_client_timestamp || $server_timestamp > $last_client_timestamp) {
        
        // Fetch Data
        // 1. Active Counters (Serving)
        $sql = "SELECT c.name as counter_name, q.queue_number_full 
                FROM counters c 
                JOIN queue_entries q ON c.last_called_number = q.number_sequence AND q.counter_id = c.id
                WHERE c.current_status = 'SERVING' AND q.status = 'SERVING'"; // Only show serving
        // Actually, we should join queue_entries properly to get the exact serving ticket
        // A better query:
        $sql = "SELECT c.name as counter_name, q.queue_number_full 
                FROM queue_entries q
                JOIN counters c ON q.counter_id = c.id
                WHERE q.status = 'SERVING' OR q.status = 'CALLED'
                ORDER BY q.call_time DESC";
        
        $serving = $pdo->query($sql)->fetchAll();

        // 2. Last Called (The one to highlight)
        // Usually the top one of the list above
        $latest = $serving[0] ?? null;

        // 3. History (Last 5 called)
        $sqlHistory = "SELECT q.queue_number_full, c.name as counter_name
                       FROM queue_entries q
                       JOIN counters c ON q.counter_id = c.id
                       WHERE q.call_time IS NOT NULL
                       ORDER BY q.call_time DESC
                       LIMIT 5";
        $history = $pdo->query($sqlHistory)->fetchAll();

        jsonResponse([
            'success' => true,
            'timestamp' => $server_timestamp,
            'data' => [
                'serving' => $serving,
                'latest' => $latest,
                'history' => $history
            ]
        ]);
        break;
    }

    // Timeout check (25 seconds)
    if (time() - $start_time > 25) {
        jsonResponse(['success' => true, 'timestamp' => $server_timestamp, 'data' => null]); // No change
        break;
    }

    // Sleep
    sleep(1);
    
    // Clear cache to ensure we get fresh DB data
    clearstatcache();
}
?>
