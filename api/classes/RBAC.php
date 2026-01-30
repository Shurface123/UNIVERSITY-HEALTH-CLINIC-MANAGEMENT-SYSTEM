<?php
/**
 * RBAC (Role-Based Access Control) Class
 * Manages permissions and access control based on user roles
 */

require_once __DIR__ . '/../config.php';

class RBAC {
    private $db;
    private $security;
    
    // Define role hierarchy (higher number = more privileges)
    private const ROLE_HIERARCHY = [
        'patient' => 1,
        'nurse' => 2,
        'doctor' => 3,
        'admin' => 4
    ];
    
    // Define permissions for each role
    private const PERMISSIONS = [
        'admin' => [
            'manage_users',
            'manage_staff',
            'view_all_patients',
            'manage_inventory',
            'generate_reports',
            'manage_announcements',
            'view_audit_logs',
            'manage_system_settings'
        ],
        'doctor' => [
            'view_patients',
            'manage_appointments',
            'document_visits',
            'prescribe_medication',
            'view_medical_records',
            'handle_emergencies',
            'create_referrals'
        ],
        'nurse' => [
            'view_patients',
            'assist_visits',
            'dispense_medication',
            'record_vitals',
            'manage_walkins',
            'view_appointments'
        ],
        'patient' => [
            'view_own_records',
            'book_appointments',
            'view_own_appointments',
            'manage_emergency_contacts',
            'view_prescriptions'
        ]
    ];
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->security = new Security();
    }
    
    /**
     * Check if user has permission
     */
    public function hasPermission($userId, $permission) {
        $user = $this->getUserRole($userId);
        
        if (!$user) {
            return false;
        }
        
        $role = $user['role'];
        
        if (!isset(self::PERMISSIONS[$role])) {
            return false;
        }
        
        return in_array($permission, self::PERMISSIONS[$role]);
    }
    
    /**
     * Check if user has role
     */
    public function hasRole($userId, $role) {
        $user = $this->getUserRole($userId);
        return $user && $user['role'] === $role;
    }
    
    /**
     * Check if user has any of the specified roles
     */
    public function hasAnyRole($userId, $roles) {
        $user = $this->getUserRole($userId);
        return $user && in_array($user['role'], $roles);
    }
    
    /**
     * Check if user has minimum role level
     */
    public function hasMinimumRole($userId, $minimumRole) {
        $user = $this->getUserRole($userId);
        
        if (!$user) {
            return false;
        }
        
        $userLevel = self::ROLE_HIERARCHY[$user['role']] ?? 0;
        $requiredLevel = self::ROLE_HIERARCHY[$minimumRole] ?? 0;
        
        return $userLevel >= $requiredLevel;
    }
    
    /**
     * Get user role
     */
    private function getUserRole($userId) {
        $sql = "SELECT id, role, status FROM users WHERE id = :user_id";
        return $this->db->fetchOne($sql, [':user_id' => $userId]);
    }
    
    /**
     * Require permission (throws exception if not authorized)
     */
    public function requirePermission($userId, $permission) {
        if (!$this->hasPermission($userId, $permission)) {
            $this->security->logAudit($userId, 'UNAUTHORIZED_ACCESS_ATTEMPT', null, null, null, ['permission' => $permission]);
            throw new Exception("You do not have permission to perform this action");
        }
        return true;
    }
    
    /**
     * Require role (throws exception if not authorized)
     */
    public function requireRole($userId, $role) {
        if (!$this->hasRole($userId, $role)) {
            $this->security->logAudit($userId, 'UNAUTHORIZED_ACCESS_ATTEMPT', null, null, null, ['required_role' => $role]);
            throw new Exception("You do not have the required role to perform this action");
        }
        return true;
    }
    
    /**
     * Require any of specified roles
     */
    public function requireAnyRole($userId, $roles) {
        if (!$this->hasAnyRole($userId, $roles)) {
            $this->security->logAudit($userId, 'UNAUTHORIZED_ACCESS_ATTEMPT', null, null, null, ['required_roles' => $roles]);
            throw new Exception("You do not have the required role to perform this action");
        }
        return true;
    }
    
    /**
     * Check if user can access patient record
     */
    public function canAccessPatientRecord($userId, $patientId) {
        $user = $this->getUserRole($userId);
        
        if (!$user) {
            return false;
        }
        
        // Admins can access all records
        if ($user['role'] === 'admin') {
            return true;
        }
        
        // Doctors and nurses can access patient records
        if (in_array($user['role'], ['doctor', 'nurse'])) {
            return true;
        }
        
        // Patients can only access their own records
        if ($user['role'] === 'patient') {
            $sql = "SELECT id FROM patients WHERE user_id = :user_id AND id = :patient_id";
            $result = $this->db->fetchOne($sql, [
                ':user_id' => $userId,
                ':patient_id' => $patientId
            ]);
            return $result !== false;
        }
        
        return false;
    }
    
    /**
     * Check if user can modify appointment
     */
    public function canModifyAppointment($userId, $appointmentId) {
        $user = $this->getUserRole($userId);
        
        if (!$user) {
            return false;
        }
        
        // Admins can modify all appointments
        if ($user['role'] === 'admin') {
            return true;
        }
        
        // Get appointment details
        $sql = "SELECT a.patient_id, a.staff_id, p.user_id as patient_user_id 
                FROM appointments a 
                LEFT JOIN patients p ON a.patient_id = p.id 
                WHERE a.id = :appointment_id";
        $appointment = $this->db->fetchOne($sql, [':appointment_id' => $appointmentId]);
        
        if (!$appointment) {
            return false;
        }
        
        // Medical staff can modify appointments they're assigned to
        if (in_array($user['role'], ['doctor', 'nurse'])) {
            $sql = "SELECT id FROM medical_staff WHERE user_id = :user_id AND id = :staff_id";
            $staff = $this->db->fetchOne($sql, [
                ':user_id' => $userId,
                ':staff_id' => $appointment['staff_id']
            ]);
            return $staff !== false;
        }
        
        // Patients can modify their own appointments
        if ($user['role'] === 'patient') {
            return $appointment['patient_user_id'] === $userId;
        }
        
        return false;
    }
    
    /**
     * Get user permissions
     */
    public function getUserPermissions($userId) {
        $user = $this->getUserRole($userId);
        
        if (!$user) {
            return [];
        }
        
        return self::PERMISSIONS[$user['role']] ?? [];
    }
    
    /**
     * Middleware to check authentication and authorization
     */
    public static function middleware($requiredRole = null, $requiredPermission = null) {
        // Check authentication
        if (!Auth::isAuthenticated()) {
            http_response_code(401);
            sendError("Authentication required", 401);
        }
        
        $currentUser = Auth::getCurrentUser();
        $rbac = new self();
        
        // Check role if specified
        if ($requiredRole !== null) {
            if (is_array($requiredRole)) {
                $rbac->requireAnyRole($currentUser['id'], $requiredRole);
            } else {
                $rbac->requireRole($currentUser['id'], $requiredRole);
            }
        }
        
        // Check permission if specified
        if ($requiredPermission !== null) {
            $rbac->requirePermission($currentUser['id'], $requiredPermission);
        }
        
        return $currentUser;
    }
    
    /**
     * Check if user is admin
     */
    public static function isAdmin($userId) {
        $rbac = new self();
        return $rbac->hasRole($userId, 'admin');
    }
    
    /**
     * Check if user is medical staff
     */
    public static function isMedicalStaff($userId) {
        $rbac = new self();
        return $rbac->hasAnyRole($userId, ['doctor', 'nurse']);
    }
    
    /**
     * Check if user is patient
     */
    public static function isPatient($userId) {
        $rbac = new self();
        return $rbac->hasRole($userId, 'patient');
    }
    
    /**
     * Get staff ID for medical staff user
     */
    public function getStaffId($userId) {
        $sql = "SELECT id FROM medical_staff WHERE user_id = :user_id";
        $staff = $this->db->fetchOne($sql, [':user_id' => $userId]);
        return $staff ? $staff['id'] : null;
    }
    
    /**
     * Get patient ID for patient user
     */
    public function getPatientId($userId) {
        $sql = "SELECT id FROM patients WHERE user_id = :user_id";
        $patient = $this->db->fetchOne($sql, [':user_id' => $userId]);
        return $patient ? $patient['id'] : null;
    }
}
