<?php
// config/db.php

class Database {
    private $host = "localhost";
    private $db_name = "memfa_db";
    private $username = "root";
    private $password = ""; // Par défaut vide sur XAMPP
    public $conn;

    // Méthode pour obtenir la connexion PDO
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            // Configuration importante pour la sécurité et l'encodage
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Utilise les vraies requêtes préparées
            
            // Force l'encodage UTF-8 pour éviter les problèmes d'accents
            $this->conn->exec("SET NAMES utf8mb4");

        } catch(PDOException $exception) {
            // En production, on ne montre pas l'erreur exacte pour la sécurité
            error_log("Erreur de connexion: " . $exception->getMessage());
            echo json_encode(["error" => "Erreur de connexion à la base de données."]);
            exit();
        }

        return $this->conn;
    }
}
?>