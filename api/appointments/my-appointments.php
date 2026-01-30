<?php
/**
 * Appointments API - Get My Appointments
 * GET /api/appointments/my-appointments.php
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
    
    $sql = "";
    $params = [];
    
    if ($currentUser['role'] === 'patient') {
        // Get patient's appointments
        $patientId = $rbac->getPatientId($currentUser['id']);
        
        $sql = "SELECT a.*, 
                       ms.first_name || ' ' || ms.last_name as staff_name,
                       ms.staff_type,
                       ms.specialization
                FROM appointments a
                JOIN medical_staff ms ON a.staff_id = ms.id
                WHERE a.patient_id = :patient_id
                ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        
        $params = [':patient_id' => $patientId];
        
    } elseif (in_array($currentUser['role'], ['doctor', 'nurse'])) {
        // Get staff's appointments
        $staffId = $rbac->getStaffId($currentUser['id']);
        
        $sql = "SELECT a.*, 
                       p.first_name || ' ' || p.last_name as patient_name,
                       p.student_id,
                       p.patient_type
                FROM appointments a
                JOIN patients p ON a.patient_id = p.id
                WHERE a.staff_id = :staff_id
                ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        
        $params = [':staff_id' => $staffId];
        
    } elseif ($currentUser['role'] === 'admin') {
        // Get all appointments
        $sql = "SELECT a.*, 
                       p.first_name || ' ' || p.last_name as patient_name,
                       ms.first_name || ' ' || ms.last_name as staff_name
                FROM appointments a
                JOIN patients p ON a.patient_id = p.id
                JOIN medical_staff ms ON a.staff_id = ms.id
                ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    }
    
    $appointments = $db->fetchAll($sql, $params);
    
    sendSuccess("Appointments retrieved successfully", ['appointments' => $appointments]);
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
