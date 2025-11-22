<?php
// src/helpers.php

function jsonResponse($data, $status = 200) {
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireAuth() {
    if (!isLoggedIn()) {
        redirect('/Q-Lite/login.php');
    }
}

function requireRole($role) {
    if (!isLoggedIn() || $_SESSION['role'] !== $role) {
        // If logged in but wrong role, maybe redirect to dashboard or 403
        if (isLoggedIn()) {
            redirect('/Q-Lite/dashboard.php');
        } else {
            redirect('/Q-Lite/login.php');
        }
    }
}

// Update the public_call_status table to trigger long polling updates
function triggerUpdate($pdo, $event = 'UPDATE') {
    // Using latest_update_time to match original schema
    $stmt = $pdo->prepare("UPDATE public_call_status SET latest_update_time = NOW() WHERE id = 1");
    $stmt->execute();
}
?>
