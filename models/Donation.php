<?php
// models/Donation.php

class Donation {
    private $conn;
    private $table = "donations";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Créer un don
    public function create($donor_name, $amount, $payment_method, $transaction_id, $message) {
        $query = "INSERT INTO " . $this->table . " SET donor_name=:donor_name, amount=:amount, payment_method=:payment_method, transaction_id=:transaction_id, message=:message";

        $stmt = $this->conn->prepare($query);

        // Nettoyage des données
        $this->donor_name = htmlspecialchars(strip_tags($donor_name));
        $this->amount = htmlspecialchars(strip_tags($amount));
        $this->payment_method = htmlspecialchars(strip_tags($payment_method));
        $this->transaction_id = htmlspecialchars(strip_tags($transaction_id));
        $this->message = htmlspecialchars(strip_tags($message));

        $stmt->bindParam(":donor_name", $this->donor_name);
        $stmt->bindParam(":amount", $this->amount);
        $stmt->bindParam(":payment_method", $this->payment_method);
        $stmt->bindParam(":transaction_id", $this->transaction_id);
        $stmt->bindParam(":message", $this->message);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Récupérer tous les dons
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>