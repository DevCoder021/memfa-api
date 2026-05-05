<?php
// admin/save_livre.php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $auteur = isset($_POST['auteur']) ? trim($_POST['auteur']) : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    
    if (empty($titre)) {
        $response['message'] = 'Le titre est obligatoire.';
        echo json_encode($response);
        exit();
    }

    try {
        $database = new Database();
        $db = $database->getConnection();

        // Gestion du PDF (Obligatoire)
        $file_path = null;
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../public/uploads/books/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_tmp = $_FILES['pdf_file']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));
            
            // Vérifier que c'est bien un PDF
            if ($file_ext !== 'pdf') {
                throw new Exception("Seuls les fichiers PDF sont autorisés.");
            }
            
            $new_filename = 'book_' . time() . '_' . uniqid() . '.' . $file_ext;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $file_path = 'uploads/books/' . $new_filename;
            } else {
                throw new Exception("Erreur lors de l'upload du PDF.");
            }
        } else {
            throw new Exception("Le fichier PDF est obligatoire. Erreur: " . $_FILES['pdf_file']['error']);
        }

        // Gestion de la Couverture (Optionnel)
        $cover_image = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../public/uploads/books/covers/';
            
            // Créer le dossier s'il n'existe pas
            if (!is_dir($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    throw new Exception("Impossible de créer le dossier de couvertures.");
                }
            }

            $file_tmp = $_FILES['cover_image']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
            
            // Vérifier que c'est une image
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($file_ext, $allowed_types)) {
                throw new Exception("Format d'image non autorisé. Utilisez JPG, PNG, GIF ou WebP.");
            }
            
            $new_filename = 'cover_' . time() . '_' . uniqid() . '.' . $file_ext;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $cover_image = 'uploads/books/covers/' . $new_filename;
            } else {
                throw new Exception("Erreur lors de l'upload de la couverture.");
            }
        }

        // Insertion en base de données
        $query = "INSERT INTO livres (titre, auteur, description, file_path, cover_image) 
                  VALUES (:titre, :auteur, :description, :file_path, :cover_image)";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':auteur', $auteur);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':file_path', $file_path);
        $stmt->bindParam(':cover_image', $cover_image);

        if ($stmt->execute()) {
            // Créer une notification
            require_once __DIR__ . '/helpers/NotificationHelper.php';
            $helper = new NotificationHelper($db);
            $helper->notifyNewLivre($titre, $auteur ?: 'Anonyme');
            
            $response['success'] = true;
            $response['message'] = 'Livre ajouté avec succès !';
        } else {
            $response['message'] = 'Erreur lors de l\'enregistrement en base de données.';
        }

    } catch (Exception $e) {
        $response['message'] = 'Erreur: ' . $e->getMessage();
    }

} else {
    $response['message'] = 'Méthode non autorisée.';
}

echo json_encode($response);
?>