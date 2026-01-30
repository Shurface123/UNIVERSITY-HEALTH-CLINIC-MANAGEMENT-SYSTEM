<?php
/**
 * Authentication Class
 * Handles user registration, login, logout, and session management
 */

require_once __DIR__ . '/../config.php';

class Auth {
    private $db;
    private $security;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->security = new Security();
    }
    
    /**
     * Register new user
     */
    public function register($email, $password, $role = 'patient', $additionalData = []) {
        // Validate email
        if (!Security::validateUniversityEmail($email)) {
            throw new Exception("Invalid university email address");
        }
        
        // Check if email already exists
        if ($this->emailExists($email)) {
            throw new Exception("Email already registered");
        }
        
        // Validate password
        $passwordCheck = Security::validatePasswordStrength($password);
        if (!$passwordCheck['valid']) {
            throw new Exception($passwordCheck['message']);
        }
        
        // Validate role
        $allowedRoles = ['admin', 'doctor', 'nurse', 'patient'];
        if (!in_array($role, $allowedRoles)) {
            throw new Exception("Invalid role");
        }
        
        try {
            $this->db->beginTransaction();
            
            // Create user account
            $userData = [
                'email' => strtolower(trim($email)),
                'password_hash' => Security::hashPassword($password),
                'role' => $role,
                'status' => 'pending_verification',
                'email_verified' => false,
                'verification_token' => Security::generateToken()
            ];
            
            $userId = $this->db->insert('users', $userData);
            
            if (!$userId) {
                throw new Exception("Failed to create user account");
            }
            
            // Create role-specific profile
            if ($role === 'patient') {
                $patientData = array_merge([
                    'user_id' => $userId,
                    'first_name' => $additionalData['first_name'] ?? '',
                    'last_name' => $additionalData['last_name'] ?? '',
                    'date_of_birth' => $additionalData['date_of_birth'] ?? null,
                    'gender' => $additionalData['gender'] ?? null,
                    'phone' => $additionalData['phone'] ?? null,
                    'student_id' => $additionalData['student_id'] ?? null,
                    'patient_type' => $additionalData['patient_type'] ?? 'student',
                    'department' => $additionalData['department'] ?? null
                ]);
                
                $this->db->insert('patients', $patientData);
                
            } elseif (in_array($role, ['doctor', 'nurse'])) {
                $staffData = array_merge([
                    'user_id' => $userId,
                    'first_name' => $additionalData['first_name'] ?? '',
                    'last_name' => $additionalData['last_name'] ?? '',
                    'staff_type' => $role,
                    'specialization' => $additionalData['specialization'] ?? null,
                    'license_number' => $additionalData['license_number'] ?? '',
                    'phone' => $additionalData['phone'] ?? null,
                    'department' => $additionalData['department'] ?? null
                ]);
                
                $this->db->insert('medical_staff', $staffData);
            }
            
            // Log the registration
            $this->security->logAudit($userId, 'USER_REGISTERED', 'users', $userId);
            
            $this->db->commit();
            
            // TODO: Send verification email
            
            return [
                'user_id' => $userId,
                'email' => $email,
                'verification_token' => $userData['verification_token']
            ];
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    /**
     * Login user
     */
    public function login($email, $password) {
        $email = strtolower(trim($email));
        
        // Get user by email
        $sql = "SELECT * FROM users WHERE email = :email";
        $user = $this->db->fetchOne($sql, [':email' => $email]);
        
        if (!$user) {
            throw new Exception("Invalid email or password");
        }
        
        // Check if account is locked
        if ($this->security->isAccountLocked($user['id'])) {
            throw new Exception("Account is locked due to multiple failed login attempts. Please try again later.");
        }
        
        // Verify password
        if (!Security::verifyPassword($password, $user['password_hash'])) {
            $this->security->recordFailedLogin($user['id']);
            throw new Exception("Invalid email or password");
        }
        
        // Check account status
        if ($user['status'] === 'inactive') {
            throw new Exception("Account is inactive. Please contact administrator.");
        }
        
        if ($user['status'] === 'pending_verification') {
            throw new Exception("Please verify your email address before logging in.");
        }
        
        // Reset failed login attempts
        $this->security->resetFailedLogins($user['id']);
        
        // Create session
        $this->createSession($user);
        
        // Log successful login
        $this->security->logAudit($user['id'], 'USER_LOGIN', 'users', $user['id']);
        
        return [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'token' => Security::generateJWT([
                'user_id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role']
            ])
        ];
    }
    
    /**
     * Logout user
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->security->logAudit($_SESSION['user_id'], 'USER_LOGOUT', 'users', $_SESSION['user_id']);
        }
        
        session_unset();
        session_destroy();
        
        return true;
    }
    
    /**
     * Verify email
     */
    public function verifyEmail($token) {
        $sql = "SELECT id FROM users WHERE verification_token = :token AND status = 'pending_verification'";
        $user = $this->db->fetchOne($sql, [':token' => $token]);
        
        if (!$user) {
            throw new Exception("Invalid or expired verification token");
        }
        
        $this->db->update('users', [
            'email_verified' => true,
            'status' => 'active',
            'verification_token' => null
        ], 'id = :user_id', [':user_id' => $user['id']]);
        
        $this->security->logAudit($user['id'], 'EMAIL_VERIFIED', 'users', $user['id']);
        
        return true;
    }
    
    /**
     * Request password reset
     */
    public function requestPasswordReset($email) {
        $email = strtolower(trim($email));
        
        $sql = "SELECT id FROM users WHERE email = :email";
        $user = $this->db->fetchOne($sql, [':email' => $email]);
        
        if (!$user) {
            // Don't reveal if email exists
            return true;
        }
        
        $resetToken = Security::generateToken();
        $expiry = date('Y-m-d H:i:s', time() + 3600); // 1 hour
        
        $this->db->update('users', [
            'reset_token' => $resetToken,
            'reset_token_expiry' => $expiry
        ], 'id = :user_id', [':user_id' => $user['id']]);
        
        $this->security->logAudit($user['id'], 'PASSWORD_RESET_REQUESTED', 'users', $user['id']);
        
        // TODO: Send reset email
        
        return ['reset_token' => $resetToken];
    }
    
    /**
     * Reset password
     */
    public function resetPassword($token, $newPassword) {
        $sql = "SELECT id FROM users WHERE reset_token = :token AND reset_token_expiry > NOW()";
        $user = $this->db->fetchOne($sql, [':token' => $token]);
        
        if (!$user) {
            throw new Exception("Invalid or expired reset token");
        }
        
        $passwordCheck = Security::validatePasswordStrength($newPassword);
        if (!$passwordCheck['valid']) {
            throw new Exception($passwordCheck['message']);
        }
        
        $this->db->update('users', [
            'password_hash' => Security::hashPassword($newPassword),
            'reset_token' => null,
            'reset_token_expiry' => null
        ], 'id = :user_id', [':user_id' => $user['id']]);
        
        $this->security->logAudit($user['id'], 'PASSWORD_RESET', 'users', $user['id']);
        
        return true;
    }
    
    /**
     * Check if email exists
     */
    private function emailExists($email) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = :email";
        $result = $this->db->fetchOne($sql, [':email' => strtolower(trim($email))]);
        return $result['count'] > 0;
    }
    
    /**
     * Create user session
     */
    private function createSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        // Regenerate session ID for security
        session_regenerate_id(true);
    }
    
    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Get current user
     */
    public static function getCurrentUser() {
        if (!self::isAuthenticated()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'email' => $_SESSION['email'] ?? null,
            'role' => $_SESSION['role'] ?? null
        ];
    }
    
    /**
     * Require authentication
     */
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            http_response_code(401);
            sendError("Authentication required", 401);
        }
    }
    
    /**
     * Change password (for authenticated user)
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        $db = Database::getInstance();
        
        $sql = "SELECT password_hash FROM users WHERE id = :user_id";
        $user = $db->fetchOne($sql, [':user_id' => $userId]);
        
        if (!$user) {
            throw new Exception("User not found");
        }
        
        if (!Security::verifyPassword($currentPassword, $user['password_hash'])) {
            throw new Exception("Current password is incorrect");
        }
        
        $passwordCheck = Security::validatePasswordStrength($newPassword);
        if (!$passwordCheck['valid']) {
            throw new Exception($passwordCheck['message']);
        }
        
        $db->update('users', [
            'password_hash' => Security::hashPassword($newPassword)
        ], 'id = :user_id', [':user_id' => $userId]);
        
        $this->security->logAudit($userId, 'PASSWORD_CHANGED', 'users', $userId);
        
        return true;
    }
}
