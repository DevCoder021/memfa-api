<?php
// admin/update_livre.php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $auteur = isset($_POST['auteur']) ? trim($_POST['auteur']) : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    
    if (!$id || empty($titre)) {
        $response['message'] = 'Données invalides.';
        echo json_encode($response);
        exit();
    }

    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Gestion de la nouvelle couverture (si upload)
        $cover_image = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../public/uploads/books/covers/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

            $file_tmp = $_FILES['cover_image']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($file_ext, $allowed_types)) {
                throw new Exception("Format d'image non autorisé.");
            }
            
            $new_filename = 'cover_' . time() . '_' . uniqid() . '.' . $file_ext;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $cover_image = 'uploads/books/covers/' . $new_filename;
            }
        }

        // Mise à jour
        if ($cover_image) {
            // Update avec nouvelle image
            $query = "UPDATE livres SET titre=:titre, auteur=:auteur, description=:description, cover_image=:cover_image WHERE id=:id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':cover_image', $cover_image);
        } else {
            // Update sans changer l'image
            $query = "UPDATE livres SET titre=:titre, auteur=:auteur, description=:description WHERE id=:id";
            $stmt = $db->prepare($query);
        }
        
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':auteur', $auteur);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Livre mis à jour avec succès !';
        } else {
            $response['message'] = 'Erreur lors de la mise à jour.';
        }

    } catch (Exception $e) {
        $response['message'] = 'Erreur: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Méthode non autorisée.';
}

echo json_encode($response);
?>