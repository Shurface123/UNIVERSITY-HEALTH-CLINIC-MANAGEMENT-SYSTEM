<?php
/**
 * User Registration API Endpoint
 * POST /api/auth/register.php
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
    
    // Validate input
    $validator = new Validator();
    
    $validator->required('email', $input['email'] ?? '', 'Email');
    $validator->universityEmail('email', $input['email'] ?? '', 'Email');
    $validator->required('password', $input['password'] ?? '', 'Password');
    $validator->password('password', $input['password'] ?? '', 'Password');
    $validator->required('first_name', $input['first_name'] ?? '', 'First name');
    $validator->required('last_name', $input['last_name'] ?? '', 'Last name');
    
    // Role validation (default to patient)
    $role = $input['role'] ?? 'patient';
    $validator->enum('role', $role, ['patient', 'doctor', 'nurse', 'admin'], 'Role');
    
    if ($validator->fails()) {
        sendError("Validation failed", 400, $validator->getErrors());
    }
    
    // Additional data based on role
    $additionalData = [
        'first_name' => Security::sanitize($input['first_name']),
        'last_name' => Security::sanitize($input['last_name']),
        'phone' => Security::sanitize($input['phone'] ?? ''),
        'department' => Security::sanitize($input['department'] ?? '')
    ];
    
    if ($role === 'patient') {
        $additionalData['student_id'] = Security::sanitize($input['student_id'] ?? '');
        $additionalData['date_of_birth'] = $input['date_of_birth'] ?? null;
        $additionalData['gender'] = $input['gender'] ?? null;
        $additionalData['patient_type'] = $input['patient_type'] ?? 'student';
    } elseif (in_array($role, ['doctor', 'nurse'])) {
        $additionalData['specialization'] = Security::sanitize($input['specialization'] ?? '');
        $additionalData['license_number'] = Security::sanitize($input['license_number'] ?? '');
    }
    
    // Register user
    $auth = new Auth();
    $result = $auth->register(
        $input['email'],
        $input['password'],
        $role,
        $additionalData
    );
    
    sendSuccess("Registration successful. Please check your email to verify your account.", [
        'user_id' => $result['user_id'],
        'email' => $result['email']
    ], 201);
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
