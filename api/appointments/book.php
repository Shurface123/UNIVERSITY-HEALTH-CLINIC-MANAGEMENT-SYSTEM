<?php
/**
 * Appointments API - Book Appointment
 * POST /api/appointments/book.php
 */

require_once __DIR__ . '/../config.php';

Auth::requireAuth();
$currentUser = Auth::getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("Method not allowed", 405);
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $validator = new Validator();
    $validator->required('staff_id', $input['staff_id'] ?? '', 'Doctor/Nurse');
    $validator->uuid('staff_id', $input['staff_id'] ?? '', 'Doctor/Nurse');
    $validator->required('appointment_date', $input['appointment_date'] ?? '', 'Appointment date');
    $validator->date('appointment_date', $input['appointment_date'] ?? '', 'Y-m-d', 'Appointment date');
    $validator->required('appointment_time', $input['appointment_time'] ?? '', 'Appointment time');
    
    if ($validator->fails()) {
        sendError("Validation failed", 400, $validator->getErrors());
    }
    
    $db = Database::getInstance();
    $rbac = new RBAC();
    $security = new Security();
    
    // Get patient ID
    $patientId = $rbac->getPatientId($currentUser['id']);
    if (!$patientId) {
        sendError("Patient profile not found");
    }
    
    // Check for conflicts
    $conflictSql = "SELECT id FROM appointments 
                    WHERE staff_id = :staff_id 
                    AND appointment_date = :date 
                    AND appointment_time = :time 
                    AND status NOT IN ('cancelled', 'no-show')";
    
    $conflict = $db->fetchOne($conflictSql, [
        ':staff_id' => $input['staff_id'],
        ':date' => $input['appointment_date'],
        ':time' => $input['appointment_time']
    ]);
    
    if ($conflict) {
        sendError("This time slot is already booked. Please choose another time.");
    }
    
    // Create appointment
    $appointmentData = [
        'patient_id' => $patientId,
        'staff_id' => $input['staff_id'],
        'appointment_date' => $input['appointment_date'],
        'appointment_time' => $input['appointment_time'],
        'appointment_type' => $input['appointment_type'] ?? 'scheduled',
        'reason' => Security::sanitize($input['reason'] ?? ''),
        'status' => 'scheduled'
    ];
    
    $appointmentId = $db->insert('appointments', $appointmentData);
    
    // Create notification
    $db->insert('notifications', [
        'user_id' => $currentUser['id'],
        'type' => 'appointment_confirmation',
        'title' => 'Appointment Confirmed',
        'message' => "Your appointment on {$input['appointment_date']} at {$input['appointment_time']} has been confirmed.",
        'priority' => 'normal',
        'related_id' => $appointmentId
    ]);
    
    $security->logAudit($currentUser['id'], 'APPOINTMENT_BOOKED', 'appointments', $appointmentId);
    
    sendSuccess("Appointment booked successfully", ['appointment_id' => $appointmentId], 201);
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
