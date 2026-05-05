<?php
// admin/delete_livre.php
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
    
    // Récupérer les chemins des fichiers avant suppression
    $query = "SELECT file_path, cover_image FROM livres WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $livre = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Supprimer le PDF
        if ($livre['file_path']) {
            $pdf_path = __DIR__ . '/../public/' . $livre['file_path'];
            if (file_exists($pdf_path)) {
                unlink($pdf_path);
            }
        }
        
        // Supprimer la couverture
        if ($livre['cover_image']) {
            $cover_path = __DIR__ . '/../public/' . $livre['cover_image'];
            if (file_exists($cover_path)) {
                unlink($cover_path);
            }
        }
        
        // Supprimer l'entrée en base de données
        $query = "DELETE FROM livres WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Livre supprimé avec succès !';
        } else {
            $response['message'] = 'Erreur lors de la suppression.';
        }
    } else {
        $response['message'] = 'Livre non trouvé.';
    }
    
} catch (PDOException $e) {
    $response['message'] = 'Erreur DB: ' . $e->getMessage();
}

echo json_encode($response);
?>