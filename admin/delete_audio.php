<?php
// admin/delete_audio.php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

$response = ['success' => false, 'message' => ''];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $id = intval($_GET['id']);
    
    // Récupérer le chemin du fichier avant suppression
    $query = "SELECT file_path FROM audios WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $audio = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Supprimer le fichier
        if ($audio['file_path']) {
            $file_path = __DIR__ . '/../public/' . $audio['file_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // Supprimer l'entrée en base de données
        $query = "DELETE FROM audios WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Audio supprimé avec succès !';
        } else {
            $response['message'] = 'Erreur lors de la suppression.';
        }
    } else {
        $response['message'] = 'Audio non trouvé.';
    }
    
} catch (PDOException $e) {
    $response['message'] = 'Erreur DB: ' . $e->getMessage();
}

echo json_encode($response);
?>