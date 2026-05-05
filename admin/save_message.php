<?php
// admin/save_message.php
header('Content-Type: application/json');

// ✅ HEADERS CORS - INDISPENSABLE pour Next.js
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Gérer la requête preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$nom = isset($data['nom']) ? trim($data['nom']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';
$telephone = isset($data['telephone']) ? trim($data['telephone']) : '';
$message = isset($data['message']) ? trim($data['message']) : '';

if (empty($nom) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email invalide.']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO messages (nom, email, telephone, message, is_read) 
              VALUES (:nom, :email, :telephone, :message, 0)";
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':message', $message);
    
    if ($stmt->execute()) {
        // Créer une notification
        require_once __DIR__ . '/helpers/NotificationHelper.php';
        $helper = new NotificationHelper($db);
        $helper->notifyNewMessage($nom, $email);
        
        echo json_encode(['success' => true, 'message' => 'Message envoyé avec succès !']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?>