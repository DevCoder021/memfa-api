<?php
// admin/toggle_live.php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // 1. Vérifier le statut actuel du live
    $query = "SELECT is_active FROM lives WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $current = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$current) {
        echo json_encode(['success' => false, 'message' => 'Live non trouvé']);
        exit();
    }

    $isActive = $current['is_active'];

    // 2. Logique de basculement
    if ($isActive == 1) {
        // C'est actuellement EN LIGNE -> On le met HORS LIGNE
        $query = "UPDATE lives SET is_active = 0 WHERE id = :id";
    } else {
        // C'est actuellement HORS LIGNE -> On le met EN LIGNE
        
        // D'abord, on désactive TOUS les autres lives pour qu'il n'y en ait qu'un seul actif
        $deactivateAll = $db->prepare("UPDATE lives SET is_active = 0");
        $deactivateAll->execute();

        // Ensuite, on active celui-ci
        $query = "UPDATE lives SET is_active = 1 WHERE id = :id";
    }

    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Statut mis à jour']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur DB']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?>