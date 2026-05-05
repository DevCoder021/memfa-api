<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            $db->exec("UPDATE lives SET is_active = 0");
        }
        
        $query = "INSERT INTO lives (titre, video_url, is_active) VALUES (:titre, :video_url, :is_active)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            'titre' => $titre,
            'video_url' => $video_url,
            'is_active' => $is_active
        ]);
        
        // Créer une notification si le live est activé
        if ($is_active) {
            require_once __DIR__ . '/helpers/NotificationHelper.php';
            $helper = new NotificationHelper($db);
            $helper->notifyNewLive($titre);
        }
        
        echo json_encode(['success' => true, 'message' => 'Live créé avec succès']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>