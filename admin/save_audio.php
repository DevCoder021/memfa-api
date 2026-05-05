<?php
// admin/save_audio.php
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
    $speaker = isset($_POST['speaker']) ? trim($_POST['speaker']) : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $duration = isset($_POST['duration']) ? trim($_POST['duration']) : '';
    
    if (empty($titre)) {
        $response['message'] = 'Le titre est obligatoire.';
        echo json_encode($response);
        exit();
    }

    try {
        $database = new Database();
        $db = $database->getConnection();

        // Gestion du fichier audio (Obligatoire)
        $file_path = null;
        if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../public/uploads/audios/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

            $file_tmp = $_FILES['audio_file']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION));
            
            // Vérifier que c'est bien un fichier audio
            $allowed_types = ['mp3', 'wav', 'ogg', 'm4a', 'aac'];
            if (!in_array($file_ext, $allowed_types)) {
                throw new Exception("Format audio non autorisé. Utilisez MP3, WAV, OGG, M4A ou AAC.");
            }
            
            $new_filename = 'audio_' . time() . '_' . uniqid() . '.' . $file_ext;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $file_path = 'uploads/audios/' . $new_filename;
            } else {
                throw new Exception("Erreur lors de l'upload du fichier audio.");
            }
        } else {
            throw new Exception("Le fichier audio est obligatoire.");
        }

        // Insertion en base de données
        $query = "INSERT INTO audios (titre, speaker, description, file_path, duration) 
                  VALUES (:titre, :speaker, :description, :file_path, :duration)";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':speaker', $speaker);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':file_path', $file_path);
        $stmt->bindParam(':duration', $duration);

        if ($stmt->execute()) {
            // Créer une notification
            require_once __DIR__ . '/helpers/NotificationHelper.php';
            $helper = new NotificationHelper($db);
            $helper->notifyNewAudio($titre, $speaker ?: 'Anonyme');
            
            $response['success'] = true;
            $response['message'] = 'Audio ajouté avec succès !';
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