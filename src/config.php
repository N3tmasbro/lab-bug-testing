<?php
/**
 * VulnShop Configuration
 * INTENTIONALLY VULNERABLE - DO NOT USE IN PRODUCTION
 */

// Error reporting (intentionally verbose for learning)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'mysql');
define('DB_NAME', getenv('DB_NAME') ?: 'vulnshop');
define('DB_USER', getenv('DB_USER') ?: 'vulnshop');
define('DB_PASS', getenv('DB_PASS') ?: 'vulnshop123');

// Application settings
define('APP_NAME', 'VulnShop');
define('APP_URL', 'http://localhost:8080');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Session configuration
session_start();

// Database connection (using mysqli for intentional SQLi vulnerabilities)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/**
 * Get current difficulty level
 */
function getDifficulty() {
    global $conn;
    $result = $conn->query("SELECT setting_value FROM settings WHERE setting_key = 'difficulty'");
    if ($row = $result->fetch_assoc()) {
        return $row['setting_value'];
    }
    return 'easy';
}

/**
 * Check if a vulnerability is enabled
 */
function isVulnEnabled($vuln_type) {
    global $conn;
    $key = $vuln_type . '_enabled';
    $result = $conn->query("SELECT setting_value FROM settings WHERE setting_key = '$key'");
    if ($row = $result->fetch_assoc()) {
        return $row['setting_value'] == '1';
    }
    return true;
}

/**
 * Log payload for learning purposes
 */
function logPayload($type, $endpoint, $payload) {
    global $conn;
    if (!isVulnEnabled('logging')) return;
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    // Use prepared statement for the logging (this should be secure)
    $stmt = $conn->prepare("INSERT INTO payload_logs (vulnerability_type, endpoint, payload, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $type, $endpoint, $payload, $ip, $ua);
    $stmt->execute();
    $stmt->close();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Redirect with optional message
 */
function redirect($url, $message = null, $type = 'info') {
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit();
}

/**
 * Display flash message
 */
function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        
        $class = 'alert-info';
        if ($type === 'error') $class = 'alert-danger';
        if ($type === 'success') $class = 'alert-success';
        if ($type === 'warning') $class = 'alert-warning';
        
        echo "<div class='alert $class'>$message</div>";
    }
}
?>
