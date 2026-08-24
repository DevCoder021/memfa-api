<?php
// config/db.php

require_once __DIR__ . '/env.php';

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->db_name = getenv('DB_NAME') ?: 'memfa_db';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASSWORD') ?: '';
    }

    // Méthode pour obtenir la connexion PDO
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            
            // Configuration importante pour la sécurité et l'encodage
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Utilise les vraies requêtes préparées
            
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