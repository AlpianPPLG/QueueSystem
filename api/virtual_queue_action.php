<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../src/helpers.php';
require_once '../src/controllers/VirtualQueueController.php';

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

$vq = new VirtualQueueController($pdo);

try {
    switch ($action) {
        case 'generate_virtual':
            $ticket = $vq->generateVirtualTicket([
                'name' => $input['name'],
                'phone' => $input['phone'],
                'email' => $input['email'] ?? null,
                'counter_id' => $input['counter_id'],
                'priority_id' => $input['priority_id'],
                'estimated_arrival' => $input['estimated_arrival'] ?? null
            ]);
            jsonResponse(['success' => true, 'ticket' => $ticket]);
            break;

        case 'checkin':
            $ticket = $vq->checkIn($input['code']);
            jsonResponse(['success' => true, 'ticket' => $ticket]);
            break;

        case 'get_status':
            $status = $vq->getTicketStatus($input['ticket_id']);
            jsonResponse(['success' => true, 'status' => $status]);
            break;

        case 'estimate_wait':
            $estimate = $vq->estimateWaitTime($input['counter_id']);
            jsonResponse(['success' => true, 'estimate' => $estimate]);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
