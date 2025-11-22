<?php
require_once '../config/database.php';
require_once '../src/helpers.php';
require_once '../src/controllers/QueueController.php';

$input = json_decode(file_get_contents('php://input'), true);
$queue = new QueueController($pdo);

try {
    if (isset($input['counter_id']) && isset($input['priority_id'])) {
        $ticket = $queue->generateTicket($input['counter_id'], $input['priority_id']);
        jsonResponse(['success' => true, 'ticket' => $ticket]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Missing parameters'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
