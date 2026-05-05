<?php
// admin/update_audio.php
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
    $speaker = isset($_POST['speaker']) ? trim($_POST['speaker']) : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $duration = isset($_POST['duration']) ? trim($_POST['duration']) : '';
    
    if (!$id || empty($titre)) {
        $response['message'] = 'Données invalides.';
        echo json_encode($response);
        exit();
    }

    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Gestion du nouveau fichier audio (si upload)
        $file_path = null;
        if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../public/uploads/audios/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

            $file_tmp = $_FILES['audio_file']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION));
            $allowed_types = ['mp3', 'wav', 'ogg', 'm4a', 'aac'];
            
            if (!in_array($file_ext, $allowed_types)) {
                throw new Exception("Format audio non autorisé.");
            }
            
            $new_filename = 'audio_' . time() . '_' . uniqid() . '.' . $file_ext;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $destination)) {
                $file_path = 'uploads/audios/' . $new_filename;
                
                // Supprimer l'ancien fichier
                $query = "SELECT file_path FROM audios WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $old_file = __DIR__ . '/../public/' . $row['file_path'];
                    if (file_exists($old_file)) {
                        unlink($old_file);
                    }
                }
            }
        }

        // Mise à jour
        if ($file_path) {
            $query = "UPDATE audios SET titre=:titre, speaker=:speaker, description=:description, 
                      file_path=:file_path, duration=:duration WHERE id=:id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':file_path', $file_path);
        } else {
            $query = "UPDATE audios SET titre=:titre, speaker=:speaker, description=:description, 
                      duration=:duration WHERE id=:id";
            $stmt = $db->prepare($query);
        }
        
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':speaker', $speaker);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':duration', $duration);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Audio mis à jour avec succès !';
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