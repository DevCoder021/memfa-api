<?php
// admin/helpers/NotificationHelper.php

class NotificationHelper {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Crée une notification
     */
    public function createNotification($title, $message, $type = 'info', $link = null) {
        try {
            $query = "INSERT INTO notifications (title, message, type, link, created_at) 
                      VALUES (:title, :message, :type, :link, NOW())";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':message', $message);
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':link', $link);
            
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Erreur création notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Notification pour une nouvelle actualité
     */
    public function notifyNewActualite($titre, $slug) {
        return $this->createNotification(
            'Nouvelle actualité publiée',
            "L'actualité \"$titre\" a été publiée",
            'info',
            "view_actualite.php?slug=$slug"
        );
    }
    
    /**
     * Notification pour un nouveau message
     */
    public function notifyNewMessage($nom, $email) {
        return $this->createNotification(
            'Nouveau message reçu',
            "Message de $nom ($email)",
            'warning',
            'messages.php'
        );
    }
    
    /**
     * Notification pour un nouveau live
     */
    public function notifyNewLive($titre) {
        return $this->createNotification(
            'Nouveau direct démarré',
            "Le direct \"$titre\" est maintenant actif",
            'error',
            'toggle_live.php'
        );
    }
    
    /**
     * Notification pour un nouvel audio
     */
    public function notifyNewAudio($titre, $speaker) {
        return $this->createNotification(
            'Nouvel audio publié',
            "\"$titre\" par $speaker a été ajouté",
            'success',
            'media-manager.php?type=audios'
        );
    }
    
    /**
     * Notification pour un nouveau livre
     */
    public function notifyNewLivre($titre, $auteur) {
        return $this->createNotification(
            'Nouveau livre publié',
            "\"$titre\" par $auteur a été ajouté",
            'success',
            'media-manager.php?type=books'
        );
    }
}
?>
