<?php
// controllers/MediaController.php
require_once __DIR__ . '/../models/Media.php';

class MediaController {
    private $db;
    private $media;

    public function __construct($db) {
        $this->db = $db;
        $this->media = new Media($db);
    }

    // Renvoie la liste des actualités en JSON
    public function getActualites() {
        $query = "SELECT id, titre, slug, contenu, image_url, date_evenement, date_publication 
                  FROM actualites 
                  WHERE is_published = 1 
                  ORDER BY date_evenement DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $actualites = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($actualites);
    }

    public function getActualiteById($id) {
        $result = $this->media->getActualiteById($id);
        $num = $result->rowCount();
        
        if($num == 1) {
            $row = $result->fetch(PDO::FETCH_ASSOC);
            extract($row);
            
            $actualite_item = array(
                "id" => $id,
                "titre" => $titre,
                "contenu" => html_entity_decode($contenu),
                "image_url" => $image_url,
                "date_evenement" => $date_evenement,
                "date_publication" => $date_publication
            );
            
            http_response_code(200);
            echo json_encode($actualite_item);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Actualité non trouvée."));
        }
    }

    public function getLiveStatus() {
        $result = $this->media->getActiveLive();
        $num = $result->rowCount();
        
        if($num > 0) {
            $row = $result->fetch(PDO::FETCH_ASSOC);
            http_response_code(200);
            echo json_encode($row);
        } else {
            http_response_code(200);
            echo json_encode(array("is_active" => false, "message" => "Aucun direct en cours."));
        }
    }

    public function getAllLives() {
        try {
            $query = "SELECT id, titre, video_url, is_active, scheduled_for, created_at, updated_at 
                      FROM lives 
                      ORDER BY created_at DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            $lives_arr = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($lives_arr, $row);
            }
            
            http_response_code(200);
            echo json_encode($lives_arr);
        } catch(PDOException $e) {
            http_response_code(500);
            echo json_encode(array("message" => "Erreur: " . $e->getMessage()));
        }
    }

    public function getAudios() {
        $result = $this->media->getAllAudios();
        $num = $result->rowCount();
        
        if($num > 0) {
            $audios_arr = array();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                array_push($audios_arr, $row);
            }
            
            http_response_code(200);
            echo json_encode($audios_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucun audio trouvé."));
        }
    }

    public function getLivres() {
        $result = $this->media->getAllLivres();
        $num = $result->rowCount();
        
        if($num > 0) {
            $livres_arr = array();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                array_push($livres_arr, $row);
            }
            
            http_response_code(200);
            echo json_encode($livres_arr);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Aucun livre trouvé."));
        }
    }
}
?>