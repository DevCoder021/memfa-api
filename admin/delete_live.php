<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged_in']) || !isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Erreur']);
    exit();
}

require_once __DIR__ . '/../config/db.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("DELETE FROM lives WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    
    echo json_encode(['success' => true, 'message' => 'Live supprimé']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>