<?php
// models/Media.php

class Media {
    private $conn;
    private $table_actualites = "actualites";
    private $table_lives = "lives";
    private $table_audios = "audios";
    private $table_livres = "livres";

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- ACTUALITÉS ---
    public function getAllActualites() {
        $query = "SELECT id, titre, slug, contenu, image_url, date_publication 
                  FROM " . $this->table_actualites . " 
                  WHERE is_published = TRUE 
                  ORDER BY date_publication DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getActualiteById($id) {
        $query = "SELECT * FROM " . $this->table_actualites . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt;
    }

    public function createActualite($titre, $slug, $contenu, $image_url) {
        $query = "INSERT INTO " . $this->table_actualites . " SET titre=:titre, slug=:slug, contenu=:contenu, image_url=:image_url";
        $stmt = $this->conn->prepare($query);

        // Nettoyage des données
        $this->titre = htmlspecialchars(strip_tags($titre));
        $this->slug = htmlspecialchars(strip_tags($slug));
        $this->contenu = htmlspecialchars(strip_tags($contenu));
        $this->image_url = htmlspecialchars(strip_tags($image_url));

        $stmt->bindParam(":titre", $this->titre);
        $stmt->bindParam(":slug", $this->slug);
        $stmt->bindParam(":contenu", $this->contenu);
        $stmt->bindParam(":image_url", $this->image_url);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- LIVES ---
    public function getActiveLive() {
        $query = "SELECT * FROM " . $this->table_lives . " WHERE is_active = TRUE LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // --- AUDIOS ---
    public function getAllAudios() {
        $query = "SELECT * FROM " . $this->table_audios . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // --- LIVRES ---
    public function getAllLivres() {
        $query = "SELECT * FROM " . $this->table_livres . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>