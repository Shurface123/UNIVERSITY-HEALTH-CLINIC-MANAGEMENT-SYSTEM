<?php
/**
 * Configuration File
 * University Health Clinic Management System
 * 
 * This file contains all configuration settings for the application
 * including database connection, security settings, and system parameters
 */

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// ============================================
// DATABASE CONFIGURATION (SUPABASE)
// ============================================

define('DB_HOST', getenv('DB_HOST') ?: 'db.your-supabase-project.supabase.co');
define('DB_PORT', getenv('DB_PORT') ?: '5432');
define('DB_NAME', getenv('DB_NAME') ?: 'postgres');
define('DB_USER', getenv('DB_USER') ?: 'postgres');
define('DB_PASS', getenv('DB_PASS') ?: 'your-database-password');

// Supabase API Configuration
define('SUPABASE_URL', getenv('SUPABASE_URL') ?: 'https://your-project.supabase.co');
define('SUPABASE_ANON_KEY', getenv('SUPABASE_ANON_KEY') ?: 'your-anon-key');
define('SUPABASE_SERVICE_KEY', getenv('SUPABASE_SERVICE_KEY') ?: 'your-service-key');

// ============================================
// SECURITY CONFIGURATION
// ============================================

// Session Configuration
define('SESSION_LIFETIME', 1800); // 30 minutes in seconds
define('SESSION_NAME', 'UHCMS_SESSION');

// Password Configuration
define('PASSWORD_COST', 12); // bcrypt cost factor

// Account Security
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 900); // 15 minutes in seconds

// JWT Configuration (for API tokens)
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'your-secret-key-change-in-production');
define('JWT_EXPIRY', 3600); // 1 hour

// CSRF Token
define('CSRF_TOKEN_NAME', 'csrf_token');

// ============================================
// APPLICATION CONFIGURATION
// ============================================

define('APP_NAME', 'University Health Clinic Management System');
define('APP_URL', getenv('APP_URL') ?: 'http://localhost');
define('API_BASE_URL', APP_URL . '/api');

// University Email Domain
define('UNIVERSITY_EMAIL_DOMAIN', '@university.edu');

// File Upload Configuration
define('UPLOAD_MAX_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

// ============================================
// EMAIL CONFIGURATION
// ============================================

define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 587);
define('SMTP_USER', getenv('SMTP_USER') ?: 'noreply@university.edu');
define('SMTP_PASS', getenv('SMTP_PASS') ?: 'your-smtp-password');
define('SMTP_FROM_EMAIL', 'noreply@university.edu');
define('SMTP_FROM_NAME', 'University Health Clinic');

// ============================================
// CLINIC CONFIGURATION
// ============================================

define('CLINIC_NAME', 'University Health Clinic');
define('CLINIC_EMAIL', 'health@university.edu');
define('CLINIC_PHONE', '+1-555-0100');

// Appointment Settings
define('APPOINTMENT_SLOT_DURATION', 30); // minutes
define('CLINIC_OPEN_TIME', '08:00');
define('CLINIC_CLOSE_TIME', '17:00');
define('CLINIC_WORKING_DAYS', [1, 2, 3, 4, 5]); // Monday to Friday

// Inventory Settings
define('LOW_STOCK_THRESHOLD', 50);
define('EXPIRY_ALERT_DAYS', 30);

// ============================================
// CORS CONFIGURATION
// ============================================

define('ALLOWED_ORIGINS', [
    'http://localhost',
    'http://localhost:3000',
    APP_URL
]);

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Get environment variable with fallback
 */
function env($key, $default = null) {
    $value = getenv($key);
    return $value !== false ? $value : $default;
}

/**
 * Check if request is AJAX
 */
function isAjax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * Get client IP address
 */
function getClientIP() {
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    }
    return $ip;
}

/**
 * Send JSON response
 */
function sendJSON($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Send error response
 */
function sendError($message, $statusCode = 400, $errors = []) {
    sendJSON([
        'success' => false,
        'message' => $message,
        'errors' => $errors
    ], $statusCode);
}

/**
 * Send success response
 */
function sendSuccess($message, $data = [], $statusCode = 200) {
    sendJSON([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], $statusCode);
}

// ============================================
// AUTOLOADER
// ============================================

spl_autoload_register(function ($className) {
    $classPath = __DIR__ . '/classes/' . $className . '.php';
    if (file_exists($classPath)) {
        require_once $classPath;
    }
});

// ============================================
// SESSION CONFIGURATION
// ============================================

// Secure session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
ini_set('session.cookie_samesite', 'Strict');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
    
    // Regenerate session ID periodically
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } else if (time() - $_SESSION['created'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
    
    // Check session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_unset();
        session_destroy();
        session_start();
    }
    $_SESSION['last_activity'] = time();
}

// ============================================
// CORS HEADERS
// ============================================

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, ALLOWED_ORIGINS)) {
    header("Access-Control-Allow-Origin: $origin");
}
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
