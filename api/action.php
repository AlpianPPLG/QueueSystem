<?php
session_start();
require_once '../config/database.php';
require_once '../src/helpers.php';
require_once '../src/controllers/QueueController.php';

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$queue = new QueueController($pdo);
$user_id = $_SESSION['user_id'];

try {
    switch ($action) {
        case 'call_next':
            $ticket = $queue->callNext($user_id, $input['counter_id']);
            if ($ticket) {
                jsonResponse(['success' => true, 'ticket' => $ticket]);
            } else {
                jsonResponse(['success' => false, 'message' => 'No tickets waiting']);
            }
            break;

        case 'update_status':
            $queue->setStatus($input['queue_id'], $input['status'], $user_id);
            jsonResponse(['success' => true]);
            break;

        case 'transfer':
            $targetName = $queue->transfer($input['queue_id'], $input['target_counter_id'], $user_id);
            jsonResponse(['success' => true, 'target_name' => $targetName]);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
