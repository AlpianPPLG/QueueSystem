<?php
session_start();
require_once '../config/database.php';
require_once '../src/helpers.php';
require_once '../src/controllers/AdminController.php';
require_once '../src/controllers/QueueController.php';

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$admin = new AdminController($pdo);
$queue = new QueueController($pdo);

try {
    switch ($action) {
        case 'assign_operator':
            $admin->assignOperator($input['operator_id'], $input['counter_id']);
            jsonResponse(['success' => true]);
            break;
            
        case 'unassign_operator':
             $admin->unassignOperator($input['operator_id']);
             jsonResponse(['success' => true]);
             break;

        case 'admin_transfer':
            $targetName = $queue->transfer($input['queue_id'], $input['target_counter_id'], $_SESSION['user_id']);
            jsonResponse(['success' => true, 'target_name' => $targetName]);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
