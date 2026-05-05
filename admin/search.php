<?php
// admin/search.php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode(['success' => false, 'message' => 'Requête trop courte']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $results = [
        'actualites' => [],
        'livres' => [],
        'audios' => [],
        'lives' => [],
        'messages' => []
    ];
    
    // Rechercher dans les actualités
    $stmt = $db->prepare("SELECT id, titre, date_evenement FROM actualites WHERE titre LIKE :q OR contenu LIKE :q LIMIT 5");
    $stmt->execute(['q' => "%$query%"]);
    $results['actualites'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Rechercher dans les livres
    $stmt = $db->prepare("SELECT id, titre, auteur FROM livres WHERE titre LIKE :q OR auteur LIKE :q LIMIT 5");
    $stmt->execute(['q' => "%$query%"]);
    $results['livres'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Rechercher dans les audios
    $stmt = $db->prepare("SELECT id, titre, speaker FROM audios WHERE titre LIKE :q OR speaker LIKE :q LIMIT 5");
    $stmt->execute(['q' => "%$query%"]);
    $results['audios'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Rechercher dans les lives
    $stmt = $db->prepare("SELECT id, titre FROM lives WHERE titre LIKE :q LIMIT 5");
    $stmt->execute(['q' => "%$query%"]);
    $results['lives'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Rechercher dans les messages
    $stmt = $db->prepare("SELECT id, nom, email, message FROM messages WHERE nom LIKE :q OR email LIKE :q OR message LIKE :q LIMIT 5");
    $stmt->execute(['q' => "%$query%"]);
    $results['messages'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'results' => $results,
        'total' => array_sum(array_map('count', $results))
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>