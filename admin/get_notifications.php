<?php
// admin/get_notifications.php
header('Content-Type: application/json');
session_start();

// Sécurité : Vérifier la connexion
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupérer les paramètres
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $only_unread = isset($_GET['only_unread']) && $_GET['only_unread'] === 'true' ? true : false;
    
    // Récupérer les notifications triées par date décroissante
    $where_clause = $only_unread ? "WHERE is_read = 0" : "";
    
    $query = "SELECT id, type, title as titre, message as contenu, is_read, created_at 
              FROM notifications 
              $where_clause
              ORDER BY created_at DESC 
              LIMIT :limit OFFSET :offset";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Compter le total des notifications
    $count_query = "SELECT COUNT(*) as total FROM notifications " . ($only_unread ? "WHERE is_read = 0" : "");
    $count_stmt = $db->prepare($count_query);
    $count_stmt->execute();
    $total = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Compter les notifications non lues
    $unread_query = "SELECT COUNT(*) as total FROM notifications WHERE is_read = 0";
    $unread_stmt = $db->prepare($unread_query);
    $unread_stmt->execute();
    $unread_count = $unread_stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo json_encode([
        'success' => true,
        'notifications' => $notifications,
        'total' => $total,
        'unread_count' => $unread_count,
        'limit' => $limit,
        'offset' => $offset
    ]);
    
} catch (Exception $e) {
    error_log("Erreur get_notifications: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}
?>
