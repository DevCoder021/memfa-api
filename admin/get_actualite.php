<?php
// admin/get_actualite.php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$response = ['success' => false, 'data' => null];

if ($id > 0) {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->prepare("SELECT titre, contenu, image_url FROM actualites WHERE id = ?");
        $stmt->execute([$id]);
        $actualite = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($actualite) {
            $response['success'] = true;
            $response['data'] = $actualite;
        } else {
            $response['message'] = 'Article non trouvé.';
        }
    } catch (PDOException $e) {
        $response['message'] = 'Erreur DB: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>