<?php
/**
 * User Logout API Endpoint
 * POST /api/auth/logout.php
 */

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("Method not allowed", 405);
}

try {
    $auth = new Auth();
    $auth->logout();
    
    sendSuccess("Logout successful");
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
