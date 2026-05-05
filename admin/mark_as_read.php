<?php
// admin/mark_as_replied.php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$id = isset($data['id']) ? intval($data['id']) : 0;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Marquer comme répondu (sans envoyer d'email)
    $query = "UPDATE messages 
              SET reponse = 'Réponse envoyée via client mail', 
                  repondu_le = NOW(), 
                  repondu_par = :admin 
              WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':admin', $_SESSION['admin_username'] ?? 'Admin');
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Message marqué comme répondu.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?>