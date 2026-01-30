<?php
/**
 * Notifications API - Get User Notifications
 * GET /api/notifications/list.php
 */

require_once __DIR__ . '/../config.php';

Auth::requireAuth();
$currentUser = Auth::getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError("Method not allowed", 405);
}

try {
    $db = Database::getInstance();
    
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
    $unreadOnly = isset($_GET['unread_only']) && $_GET['unread_only'] === 'true';
    
    $sql = "SELECT * FROM notifications 
            WHERE user_id = :user_id";
    
    if ($unreadOnly) {
        $sql .= " AND read = FALSE";
    }
    
    $sql .= " ORDER BY created_at DESC LIMIT :limit";
    
    $stmt = $db->getConnection()->prepare($sql);
    $stmt->bindValue(':user_id', $currentUser['id']);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    
    $notifications = $stmt->fetchAll();
    
    // Get unread count
    $countSql = "SELECT COUNT(*) as count FROM notifications 
                 WHERE user_id = :user_id AND read = FALSE";
    $countResult = $db->fetchOne($countSql, [':user_id' => $currentUser['id']]);
    
    sendSuccess("Notifications retrieved successfully", [
        'notifications' => $notifications,
        'unread_count' => $countResult['count']
    ]);
    
} catch (Exception $e) {
    sendError($e->getMessage(), 400);
}
