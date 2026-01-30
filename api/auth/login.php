<?php
/**
 * User Login API Endpoint
 * POST /api/auth/login.php
 */

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("Method not allowed", 405);
}

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendError("Invalid JSON input");
    }
    
    // Rate limiting
    if (!Security::checkRateLimit('login_' . getClientIP(), 5, 300)) {
        sendError("Too many login attempts. Please try again later.", 429);
    }
    
    // Validate input
    $validator = new Validator();
    $validator->required('email', $input['email'] ?? '', 'Email');
    $validator->email('email', $input['email'] ?? '', 'Email');
    $validator->required('password', $input['password'] ?? '', 'Password');
    
    if ($validator->fails()) {
        sendError("Validation failed", 400, $validator->getErrors());
    }
    
    // Attempt login
    $auth = new Auth();
    $result = $auth->login($input['email'], $input['password']);
    
    sendSuccess("Login successful", [
        'user' => [
            'id' => $result['user_id'],
            'email' => $result['email'],
            'role' => $result['role']
        ],
        'token' => $result['token']
    ]);
    
} catch (Exception $e) {
    sendError($e->getMessage(), 401);
}
