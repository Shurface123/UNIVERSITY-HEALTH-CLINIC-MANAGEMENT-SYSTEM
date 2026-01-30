<?php
/**
 * Password Reset Request API Endpoint
 * POST /api/auth/reset-password.php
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
    
    // Check if this is a reset request or password reset
    if (isset($input['email'])) {
        // Password reset request
        $validator = new Validator();
        $validator->required('email', $input['email'] ?? '', 'Email');
        $validator->email('email', $input['email'] ?? '', 'Email');
        
        if ($validator->fails()) {
            sendError("Validation failed", 400, $validator->getErrors());
        }
        
        $auth = new Auth();
        $result = $auth->requestPasswordReset($input['email']);
        
        sendSuccess("If an account exists with this email, a password reset link has been sent.");
        
    } elseif (isset($input['token']) && isset($input['new_password'])) {
        // Reset password with token
        $validator = new Validator();
        $validator->required('token', $input['token'] ?? '', 'Reset token');
        $validator->required('new_password', $input['new_password'] ?? '', 'New password');
        $validator->password('new_password', $input['new_password'] ?? '', 'New password');
        
        if ($validator->fails()) {
            sendError("Validation failed", 400, $validator->getErrors());
        }
        
        $auth = new Auth();
        $auth->resetPassword($input['token'], $input['new_password']);
        
        sendSuccess("Password has been reset successfully. You can now login with your new password.");
        
    } else {
        sendError("Invalid request. Provide either email for reset request or token and new_password for reset.");
    }
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
