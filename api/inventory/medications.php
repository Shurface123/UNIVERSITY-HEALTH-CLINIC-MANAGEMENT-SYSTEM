<?php
/**
 * Inventory API - Get Medications List
 * GET /api/inventory/medications.php
 */

require_once __DIR__ . '/../config.php';

Auth::requireAuth();
$currentUser = Auth::getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError("Method not allowed", 405);
}

try {
    $db = Database::getInstance();
    
    $sql = "SELECT m.*, 
                   COALESCE(SUM(i.quantity), 0) as total_stock,
                   MIN(i.expiry_date) as nearest_expiry
            FROM medications m
            LEFT JOIN inventory i ON m.id = i.medication_id
            GROUP BY m.id
            ORDER BY m.name ASC";
    
    $medications = $db->fetchAll($sql);
    
    // Add stock status
    foreach ($medications as &$med) {
        if ($med['total_stock'] <= 0) {
            $med['stock_status'] = 'out_of_stock';
        } elseif ($med['total_stock'] <= LOW_STOCK_THRESHOLD) {
            $med['stock_status'] = 'low_stock';
        } else {
            $med['stock_status'] = 'in_stock';
        }
        
        // Check expiry
        if ($med['nearest_expiry']) {
            $daysToExpiry = (strtotime($med['nearest_expiry']) - time()) / (60 * 60 * 24);
            $med['expiry_status'] = $daysToExpiry <= EXPIRY_ALERT_DAYS ? 'expiring_soon' : 'ok';
        }
    }
    
    sendSuccess("Medications retrieved successfully", ['medications' => $medications]);
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
