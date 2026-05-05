<?php
// admin/delete_actualite.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Supprimer l'image associée si elle existe (optionnel mais propre)
        $stmt = $db->prepare("SELECT image_url FROM actualites WHERE id = ?");
        $stmt->execute([$id]);
        $actualite = $stmt->fetch();
        
        if ($actualite && $actualite['image_url']) {
            $image_path = __DIR__ . '/../public/' . $actualite['image_url'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        // Supprimer la ligne en BDD
        $stmt = $db->prepare("DELETE FROM actualites WHERE id = ?");
        $stmt->execute([$id]);
        
    } catch (PDOException $e) {
        die("Erreur: " . $e->getMessage());
    }
}

header("Location: media-manager.php?type=news");
exit();
?>