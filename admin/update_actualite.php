<?php
// admin/update_actualite.php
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
    $contenu = isset($_POST['contenu']) ? $_POST['contenu'] : '';
    // Récupération de la date de l'événement
    $date_evenement = isset($_POST['date_evenement']) && !empty($_POST['date_evenement']) 
                      ? $_POST['date_evenement'] 
                      : date('Y-m-d');

    if (!$id || empty($titre) || empty($contenu)) {
        $response['message'] = 'Données invalides.';
        echo json_encode($response);
        exit();
    }

    // Gestion optionnelle de la nouvelle image
    $image_url = null;
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../public/uploads/news/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $file_tmp = $_FILES['cover_image']['tmp_name'];
        $file_ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
        $new_filename = 'news_' . time() . '.' . $file_ext;
        $destination = $upload_dir . $new_filename;

        if (move_uploaded_file($file_tmp, $destination)) {
            $image_url = 'uploads/news/' . $new_filename;
        }
    }

    try {
        $database = new Database();
        $db = $database->getConnection();

        if ($image_url) {
            // Update AVEC nouvelle image
            $query = "UPDATE actualites SET titre=:titre, contenu=:contenu, image_url=:image_url, date_evenement=:date_evenement WHERE id=:id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':image_url', $image_url);
        } else {
            // Update SANS changer l'image
            $query = "UPDATE actualites SET titre=:titre, contenu=:contenu, date_evenement=:date_evenement WHERE id=:id";
            $stmt = $db->prepare($query);
        }

        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':contenu', $contenu);
        $stmt->bindParam(':date_evenement', $date_evenement);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Article mis à jour avec succès !';
        } else {
            $response['message'] = 'Erreur lors de la mise à jour.';
        }

    } catch (PDOException $e) {
        $response['message'] = 'Erreur DB: ' . $e->getMessage();
    }

} else {
    $response['message'] = 'Méthode non autorisée.';
}

echo json_encode($response);
?>