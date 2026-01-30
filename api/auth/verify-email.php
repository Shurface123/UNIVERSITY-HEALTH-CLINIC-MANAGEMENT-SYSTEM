<?php
/**
 * Email Verification API Endpoint
 * POST /api/auth/verify-email.php
 */

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("Method not allowed", 405);
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendError("Invalid JSON input");
    }
    
    $validator = new Validator();
    $validator->required('token', $input['token'] ?? '', 'Verification token');
    
    if ($validator->fails()) {
        sendError("Validation failed", 400, $validator->getErrors());
    }
    
    $auth = new Auth();
    $auth->verifyEmail($input['token']);
    
    sendSuccess("Email verified successfully. You can now login to your account.");
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
