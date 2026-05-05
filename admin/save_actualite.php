<?php
// admin/save_actualite.php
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
    $contenu = isset($_POST['contenu']) ? $_POST['contenu'] : '';
    // Récupération de la date de l'événement (si vide, on met la date du jour par défaut)
    $date_evenement = isset($_POST['date_evenement']) && !empty($_POST['date_evenement']) 
                      ? $_POST['date_evenement'] 
                      : date('Y-m-d');

    if (empty($titre) || empty($contenu)) {
        $response['message'] = 'Le titre et le contenu sont obligatoires.';
        echo json_encode($response);
        exit();
    }

    // Gestion de l'image
    $image_url = null;
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../public/uploads/news/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_tmp = $_FILES['cover_image']['tmp_name'];
        $file_ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
        $new_filename = 'news_' . time() . '.' . $file_ext;
        $destination = $upload_dir . $new_filename;

        if (move_uploaded_file($file_tmp, $destination)) {
            $image_url = 'uploads/news/' . $new_filename;
        } else {
            $response['message'] = 'Erreur lors de l\'upload de l\'image.';
            echo json_encode($response);
            exit();
        }
    }

    try {
        $database = new Database();
        $db = $database->getConnection();

        $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9 ]/', '', $titre)));

        // INSERT avec date_evenement
        $query = "INSERT INTO actualites (titre, slug, contenu, image_url, date_evenement, is_published) VALUES (:titre, :slug, :contenu, :image_url, :date_evenement, 1)";
        $stmt = $db->prepare($query);

        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':contenu', $contenu);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':date_evenement', $date_evenement);

        if ($stmt->execute()) {
            // Créer une notification
            require_once __DIR__ . '/helpers/NotificationHelper.php';
            $helper = new NotificationHelper($db);
            $helper->notifyNewActualite($titre, $slug);
            
            $response['success'] = true;
            $response['message'] = 'Actualité publiée avec succès !';
        } else {
            $response['message'] = 'Erreur lors de l\'enregistrement en base de données.';
        }

    } catch (PDOException $e) {
        $response['message'] = 'Erreur DB: ' . $e->getMessage();
    }

} else {
    $response['message'] = 'Méthode non autorisée.';
}

echo json_encode($response);
?>