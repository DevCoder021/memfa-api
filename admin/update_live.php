<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $titre = $_POST['titre'] ?? '';
    $video_url = $_POST['video_url'] ?? '';
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($titre) || empty($video_url)) {
        echo json_encode(['success' => false, 'message' => 'Titre et URL requis']);
        exit();
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Si activation, désactiver les autres
        if ($is_active) {
            $db->exec("UPDATE lives SET is_active = 0 WHERE id != $id");
        }
        
        $query = "UPDATE lives SET titre = :titre, video_url = :video_url, is_active = :is_active WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->execute([
            'id' => $id,
            'titre' => $titre,
            'video_url' => $video_url,
            'is_active' => $is_active
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Live mis à jour']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>