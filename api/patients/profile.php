<?php
/**
 * Patients API - Get Patient Profile
 * GET /api/patients/profile.php
 */

require_once __DIR__ . '/../config.php';

Auth::requireAuth();
$currentUser = Auth::getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError("Method not allowed", 405);
}

try {
    $db = Database::getInstance();
    $rbac = new RBAC();
    
    $patientId = $_GET['patient_id'] ?? null;
    
    // If no patient_id provided, get current user's profile
    if (!$patientId) {
        $patientId = $rbac->getPatientId($currentUser['id']);
    }
    
    if (!$patientId) {
        sendError("Patient not found");
    }
    
    // Check access permission
    if (!$rbac->canAccessPatientRecord($currentUser['id'], $patientId)) {
        sendError("You do not have permission to access this patient record", 403);
    }
    
    $sql = "SELECT p.*, u.email, u.status as account_status
            FROM patients p
            JOIN users u ON p.user_id = u.id
            WHERE p.id = :patient_id";
    
    $patient = $db->fetchOne($sql, [':patient_id' => $patientId]);
    
    if (!$patient) {
        sendError("Patient not found");
    }
    
    // Get emergency contacts
    $contactsSql = "SELECT * FROM emergency_contacts WHERE patient_id = :patient_id ORDER BY is_primary DESC";
    $contacts = $db->fetchAll($contactsSql, [':patient_id' => $patientId]);
    
    $patient['emergency_contacts'] = $contacts;
    
    // Remove sensitive data if not own record
    if ($currentUser['role'] === 'patient' && $rbac->getPatientId($currentUser['id']) !== $patientId) {
        unset($patient['password_hash']);
    }
    
    sendSuccess("Patient profile retrieved successfully", ['patient' => $patient]);
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
