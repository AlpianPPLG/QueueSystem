<?php
// app/helpers.php - Helper Functions

/**
 * Get environment variable
 */
function env($key, $default = null) {
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

/**
 * Get configuration value
 */
function config($key, $default = null) {
    static $config = null;
    
    if ($config === null) {
        $config = require CONFIG_PATH . '/app.php';
    }
    
    $keys = explode('.', $key);
    $value = $config;
    
    foreach ($keys as $k) {
        if (!isset($value[$k])) {
            return $default;
        }
        $value = $value[$k];
    }
    
    return $value;
}

/**
 * Redirect to URL
 */
function redirect($url, $statusCode = 302) {
    header("Location: $url", true, $statusCode);
    exit;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Require authentication
 */
function requireAuth() {
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

/**
 * Require specific role
 */
function requireRole($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        http_response_code(403);
        die('Access denied');
    }
}

/**
 * Sanitize output
 */
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * JSON response
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Render view
 */
function view($viewPath, $data = []) {
    extract($data);
    $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $viewPath) . '.php';
    
    if (!file_exists($viewFile)) {
        die("View not found: $viewPath");
    }
    
    require $viewFile;
}

/**
 * Render view with layout
 */
function viewWithLayout($viewPath, $data = [], $layout = 'app') {
    $data['contentView'] = $viewPath;
    view("layouts.$layout", $data);
}

/**
 * Get asset URL
 */
function asset($path) {
    $baseUrl = rtrim(config('url'), '/');
    return $baseUrl . '/public/' . ltrim($path, '/');
}

/**
 * Generate URL
 */
function url($path = '') {
    $baseUrl = rtrim(config('url'), '/');
    return $baseUrl . '/' . ltrim($path, '/');
}

/**
 * Old input (for form repopulation)
 */
function old($key, $default = '') {
    return $_SESSION['old_input'][$key] ?? $default;
}

/**
 * Flash message
 */
function flash($key, $message = null) {
    if ($message === null) {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }
    
    $_SESSION['flash'][$key] = $message;
}

/**
 * CSRF token generation
 */
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * CSRF field for forms
 */
function csrf_field() {
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

/**
 * Verify CSRF token
 */
function csrf_verify() {
    $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    
    if (!$token || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        die('CSRF token mismatch');
    }
}

/**
 * Trigger display board update
 */
function triggerUpdate($pdo, $event = 'UPDATE') {
    $stmt = $pdo->prepare("UPDATE public_call_status SET latest_update_time = NOW() WHERE id = 1");
    $stmt->execute();
}

/**
 * Log to file
 */
function logMessage($message, $level = 'info') {
    $logFile = STORAGE_PATH . '/logs/' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] [$level] $message" . PHP_EOL;
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

/**
 * Debug dump and die
 */
function dd(...$vars) {
    echo '<pre>';
    foreach ($vars as $var) {
        var_dump($var);
    }
    echo '</pre>';
    die();
}
?>
