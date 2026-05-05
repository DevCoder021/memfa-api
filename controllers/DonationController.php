<?php
// controllers/DonationController.php

require_once __DIR__ . '/../models/Donation.php';

class DonationController {
    private $db;
    private $donation;

    public function __construct($db) {
        $this->db = $db;
        $this->donation = new Donation($db);
    }

    // Enregistrer un nouveau don
    public function createDonation($data) {
        if(
            isset($data->donor_name) && 
            isset($data->amount) && 
            isset($data->payment_method)
        ) {
            if($this->donation->create(
                $data->donor_name,
                $data->amount,
                $data->payment_method,
                isset($data->transaction_id) ? $data->transaction_id : '',
                isset($data->message) ? $data->message : ''
            )) {
                http_response_code(201);
                echo json_encode(array("message" => "Don enregistré avec succès."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Impossible d'enregistrer le don."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Données incomplètes."));
        }
    }

    // Récupérer la liste des dons (pour l'admin)
    public function getDonations() {
        $result = $this->donation->getAll();
        $num = $result->rowCount();

        if($num > 0) {
            $donations_arr = array();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                array_push($donations_arr, $row);
            }
            http_response_code(200);
            echo json_encode($donations_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucun don trouvé."));
        }
    }
}
?>