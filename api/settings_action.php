<?php
session_start();
require_once '../config/database.php';
require_once '../src/helpers.php';
require_once '../src/controllers/SettingsController.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'ADMIN') {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$settings = new SettingsController($pdo);

try {
    switch ($action) {
        // USERS
        case 'save_user':
            $settings->saveUser($input['data']);
            jsonResponse(['success' => true]);
            break;
        case 'delete_user':
            $settings->deleteUser($input['id']);
            jsonResponse(['success' => true]);
            break;

        // COUNTERS
        case 'save_counter':
            $settings->saveCounter($input['data']);
            jsonResponse(['success' => true]);
            break;
        case 'delete_counter':
            $settings->deleteCounter($input['id']);
            jsonResponse(['success' => true]);
            break;

        // PRIORITIES
        case 'save_priority':
            $settings->savePriority($input['data']);
            jsonResponse(['success' => true]);
            break;
        case 'delete_priority':
            $settings->deletePriority($input['id']);
            jsonResponse(['success' => true]);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
