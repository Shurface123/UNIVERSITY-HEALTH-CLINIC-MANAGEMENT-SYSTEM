-- ============================================
-- SAMPLE TEST DATA FOR DEVELOPMENT
-- University Health Clinic Management System
-- ============================================

-- Note: Passwords are hashed using bcrypt with cost 12
-- Default password for all test accounts: "Password123!"
-- Hash: $2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG

-- ============================================
-- USERS
-- ============================================

-- Admin User
INSERT INTO users (id, email, password_hash, role, status, email_verified) VALUES
('a0000000-0000-0000-0000-000000000001', 'admin@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'admin', 'active', TRUE);

-- Doctors
INSERT INTO users (id, email, password_hash, role, status, email_verified) VALUES
('d0000000-0000-0000-0000-000000000001', 'dr.smith@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'doctor', 'active', TRUE),
('d0000000-0000-0000-0000-000000000002', 'dr.johnson@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'doctor', 'active', TRUE);

-- Nurses
INSERT INTO users (id, email, password_hash, role, status, email_verified) VALUES
('e0000000-0000-0000-0000-000000000001', 'nurse.williams@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'nurse', 'active', TRUE),
('e0000000-0000-0000-0000-000000000002', 'nurse.brown@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'nurse', 'active', TRUE);

-- Patients
INSERT INTO users (id, email, password_hash, role, status, email_verified) VALUES
('b0000000-0000-0000-0000-000000000001', 'john.doe@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'patient', 'active', TRUE),
('b0000000-0000-0000-0000-000000000002', 'jane.smith@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'patient', 'active', TRUE),
('b0000000-0000-0000-0000-000000000003', 'mike.wilson@university.edu', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYqR3p0W7bG', 'patient', 'active', TRUE);

-- ============================================
-- MEDICAL STAFF
-- ============================================

INSERT INTO medical_staff (id, user_id, first_name, last_name, staff_type, specialization, license_number, phone, department) VALUES
('d0000000-0000-0000-0000-000000000001', 'd0000000-0000-0000-0000-000000000001', 'Sarah', 'Smith', 'doctor', 'General Practice', 'MD-2024-001', '+1-555-0101', 'General Medicine'),
('d0000000-0000-0000-0000-000000000002', 'd0000000-0000-0000-0000-000000000002', 'Michael', 'Johnson', 'doctor', 'Internal Medicine', 'MD-2024-002', '+1-555-0102', 'Internal Medicine'),
('e0000000-0000-0000-0000-000000000001', 'e0000000-0000-0000-0000-000000000001', 'Emily', 'Williams', 'nurse', 'Registered Nurse', 'RN-2024-001', '+1-555-0103', 'General Care'),
('e0000000-0000-0000-0000-000000000002', 'e0000000-0000-0000-0000-000000000002', 'David', 'Brown', 'nurse', 'Registered Nurse', 'RN-2024-002', '+1-555-0104', 'General Care');

-- ============================================
-- PATIENTS
-- ============================================

INSERT INTO patients (id, user_id, student_id, first_name, last_name, date_of_birth, gender, phone, address, blood_type, allergies, patient_type, department) VALUES
('b0000000-0000-0000-0000-000000000001', 'b0000000-0000-0000-0000-000000000001', 'STU2024001', 'John', 'Doe', '2002-05-15', 'male', '+1-555-1001', '123 Campus Drive, Dorm A', 'O+', 'Penicillin', 'student', 'Computer Science'),
('b0000000-0000-0000-0000-000000000002', 'b0000000-0000-0000-0000-000000000002', 'STU2024002', 'Jane', 'Smith', '2001-08-22', 'female', '+1-555-1002', '456 University Ave, Dorm B', 'A+', 'None', 'student', 'Biology'),
('b0000000-0000-0000-0000-000000000003', 'b0000000-0000-0000-0000-000000000003', 'FAC2024001', 'Mike', 'Wilson', '1985-03-10', 'male', '+1-555-1003', '789 Faculty Housing', 'B+', 'Latex', 'faculty', 'Mathematics');

-- ============================================
-- EMERGENCY CONTACTS
-- ============================================

INSERT INTO emergency_contacts (patient_id, name, relationship, phone, email, is_primary, can_access_records) VALUES
('b0000000-0000-0000-0000-000000000001', 'Mary Doe', 'Mother', '+1-555-2001', 'mary.doe@email.com', TRUE, TRUE),
('b0000000-0000-0000-0000-000000000001', 'Robert Doe', 'Father', '+1-555-2002', 'robert.doe@email.com', FALSE, TRUE),
('b0000000-0000-0000-0000-000000000002', 'Patricia Smith', 'Mother', '+1-555-2003', 'patricia.smith@email.com', TRUE, TRUE),
('b0000000-0000-0000-0000-000000000003', 'Linda Wilson', 'Spouse', '+1-555-2004', 'linda.wilson@email.com', TRUE, TRUE);

-- ============================================
-- MEDICATIONS
-- ============================================

INSERT INTO medications (id, name, generic_name, description, dosage_form, strength, unit_type, manufacturer, requires_prescription) VALUES
('c0000000-0000-0000-0000-000000000001', 'Amoxicillin', 'Amoxicillin', 'Antibiotic for bacterial infections', 'Capsule', '500', 'mg', 'PharmaCorp', TRUE),
('c0000000-0000-0000-0000-000000000002', 'Ibuprofen', 'Ibuprofen', 'Pain reliever and anti-inflammatory', 'Tablet', '200', 'mg', 'MediPharm', FALSE),
('c0000000-0000-0000-0000-000000000003', 'Paracetamol', 'Acetaminophen', 'Pain reliever and fever reducer', 'Tablet', '500', 'mg', 'HealthMeds', FALSE),
('c0000000-0000-0000-0000-000000000004', 'Cetirizine', 'Cetirizine HCl', 'Antihistamine for allergies', 'Tablet', '10', 'mg', 'AllergyRelief Inc', FALSE),
('c0000000-0000-0000-0000-000000000005', 'Omeprazole', 'Omeprazole', 'Proton pump inhibitor for acid reflux', 'Capsule', '20', 'mg', 'GastroMed', TRUE),
('c0000000-0000-0000-0000-000000000006', 'Salbutamol Inhaler', 'Salbutamol', 'Bronchodilator for asthma', 'Inhaler', '100', 'mcg', 'RespiraCare', TRUE),
('c0000000-0000-0000-0000-000000000007', 'Multivitamin', 'Multivitamin Complex', 'Daily vitamin supplement', 'Tablet', 'Standard', 'dose', 'VitaHealth', FALSE),
('c0000000-0000-0000-0000-000000000008', 'Azithromycin', 'Azithromycin', 'Antibiotic for respiratory infections', 'Tablet', '250', 'mg', 'PharmaCorp', TRUE);

-- ============================================
-- INVENTORY
-- ============================================

INSERT INTO inventory (medication_id, batch_number, quantity, reorder_level, expiry_date, location) VALUES
('c0000000-0000-0000-0000-000000000001', 'AMOX-2024-001', 500, 100, '2025-12-31', 'Shelf A1'),
('c0000000-0000-0000-0000-000000000002', 'IBU-2024-001', 1000, 200, '2026-06-30', 'Shelf A2'),
('c0000000-0000-0000-0000-000000000003', 'PARA-2024-001', 800, 150, '2026-03-31', 'Shelf A3'),
('c0000000-0000-0000-0000-000000000004', 'CET-2024-001', 300, 75, '2025-09-30', 'Shelf B1'),
('c0000000-0000-0000-0000-000000000005', 'OMEP-2024-001', 200, 50, '2025-11-30', 'Shelf B2'),
('c0000000-0000-0000-0000-000000000006', 'SALB-2024-001', 150, 30, '2026-01-31', 'Refrigerator R1'),
('c0000000-0000-0000-0000-000000000007', 'MULTI-2024-001', 600, 100, '2026-08-31', 'Shelf C1'),
('c0000000-0000-0000-0000-000000000008', 'AZI-2024-001', 250, 60, '2025-10-31', 'Shelf B3');

-- ============================================
-- APPOINTMENTS
-- ============================================

INSERT INTO appointments (id, patient_id, staff_id, appointment_date, appointment_time, appointment_type, status, reason) VALUES
('ab000000-0000-0000-0000-000000000001', 'b0000000-0000-0000-0000-000000000001', 'd0000000-0000-0000-0000-000000000001', '2026-01-28', '09:00:00', 'scheduled', 'scheduled', 'Annual checkup'),
('ab000000-0000-0000-0000-000000000002', 'b0000000-0000-0000-0000-000000000002', 'd0000000-0000-0000-0000-000000000002', '2026-01-28', '10:00:00', 'scheduled', 'scheduled', 'Flu symptoms'),
('ab000000-0000-0000-0000-000000000003', 'b0000000-0000-0000-0000-000000000003', 'd0000000-0000-0000-0000-000000000001', '2026-01-29', '14:00:00', 'scheduled', 'scheduled', 'Follow-up consultation'),
('ab000000-0000-0000-0000-000000000004', 'b0000000-0000-0000-0000-000000000001', 'd0000000-0000-0000-0000-000000000001', '2026-01-20', '11:00:00', 'scheduled', 'completed', 'Headache'),
('ab000000-0000-0000-0000-000000000005', 'b0000000-0000-0000-0000-000000000002', 'd0000000-0000-0000-0000-000000000002', '2026-01-22', '15:00:00', 'walk-in', 'completed', 'Allergic reaction');

-- ============================================
-- VISITS
-- ============================================

INSERT INTO visits (id, appointment_id, patient_id, staff_id, visit_date, chief_complaint, symptoms, vital_signs, diagnosis, treatment_plan, outcome) VALUES
('f0000000-0000-0000-0000-000000000001', 'ab000000-0000-0000-0000-000000000004', 'b0000000-0000-0000-0000-000000000001', 'd0000000-0000-0000-0000-000000000001', '2026-01-20 11:00:00', 'Severe headache', 'Headache, sensitivity to light, nausea', '{"temperature": "98.6", "blood_pressure": "120/80", "heart_rate": "72", "respiratory_rate": "16"}', 'Tension headache', 'Rest, hydration, pain relief medication', 'improved'),
('f0000000-0000-0000-0000-000000000002', 'ab000000-0000-0000-0000-000000000005', 'b0000000-0000-0000-0000-000000000002', 'd0000000-0000-0000-0000-000000000002', '2026-01-22 15:00:00', 'Skin rash', 'Itchy rash on arms, mild swelling', '{"temperature": "98.4", "blood_pressure": "118/76", "heart_rate": "68"}', 'Allergic dermatitis', 'Antihistamine, topical cream, avoid allergen', 'recovered');

-- ============================================
-- PRESCRIPTIONS
-- ============================================

INSERT INTO prescriptions (visit_id, patient_id, medication_id, prescribed_by, dosage, frequency, duration, quantity, instructions, dispensed, dispensed_by, dispensed_at) VALUES
('f0000000-0000-0000-0000-000000000001', 'b0000000-0000-0000-0000-000000000001', 'c0000000-0000-0000-0000-000000000002', 'd0000000-0000-0000-0000-000000000001', '200mg', 'Three times daily', '5 days', 15, 'Take with food', TRUE, 'e0000000-0000-0000-0000-000000000001', '2026-01-20 11:30:00'),
('f0000000-0000-0000-0000-000000000002', 'b0000000-0000-0000-0000-000000000002', 'c0000000-0000-0000-0000-000000000004', 'd0000000-0000-0000-0000-000000000002', '10mg', 'Once daily', '7 days', 7, 'Take before bedtime', TRUE, 'e0000000-0000-0000-0000-000000000002', '2026-01-22 15:30:00');

-- ============================================
-- ANNOUNCEMENTS
-- ============================================

INSERT INTO announcements (title, content, announcement_type, priority, target_audience, published_by) VALUES
('Flu Vaccination Campaign', 'The annual flu vaccination campaign will run from February 1-28. All students, staff, and faculty are encouraged to get vaccinated. Walk-ins welcome!', 'vaccination', 'high', 'all', 'a0000000-0000-0000-0000-000000000001'),
('Extended Clinic Hours', 'Starting next week, the clinic will be open until 8 PM on Wednesdays to better serve our community.', 'clinic_hours', 'normal', 'all', 'a0000000-0000-0000-0000-000000000001'),
('Health and Wellness Workshop', 'Join us for a free workshop on stress management and mental health on February 15th at 3 PM in the Student Center.', 'general', 'normal', 'students', 'a0000000-0000-0000-0000-000000000001');

-- ============================================
-- NOTIFICATIONS
-- ============================================

INSERT INTO notifications (user_id, type, title, message, priority, related_id) VALUES
('b0000000-0000-0000-0000-000000000001', 'appointment_reminder', 'Appointment Reminder', 'You have an appointment tomorrow at 9:00 AM with Dr. Smith', 'high', 'ab000000-0000-0000-0000-000000000001'),
('b0000000-0000-0000-0000-000000000002', 'appointment_reminder', 'Appointment Reminder', 'You have an appointment tomorrow at 10:00 AM with Dr. Johnson', 'high', 'ab000000-0000-0000-0000-000000000002'),
('b0000000-0000-0000-0000-000000000003', 'appointment_confirmation', 'Appointment Confirmed', 'Your appointment on Jan 29 at 2:00 PM has been confirmed', 'normal', 'ab000000-0000-0000-0000-000000000003');

-- ============================================
-- AUDIT LOGS (Sample)
-- ============================================

INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address) VALUES
('a0000000-0000-0000-0000-000000000001', 'CREATE_USER', 'users', 'd0000000-0000-0000-0000-000000000001', '192.168.1.100'),
('d0000000-0000-0000-0000-000000000001', 'CREATE_PRESCRIPTION', 'prescriptions', 'f0000000-0000-0000-0000-000000000001', '192.168.1.101'),
('e0000000-0000-0000-0000-000000000001', 'DISPENSE_MEDICATION', 'prescriptions', 'f0000000-0000-0000-0000-000000000001', '192.168.1.102');
