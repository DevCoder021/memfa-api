<?php
// public/index.php

require_once __DIR__ . '/../config/env.php';

// 1. Gestion des Headers CORS (Indispensable pour le frontend)
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowed_origins = array_filter(array_map(
    'trim',
    explode(',', getenv('FRONTEND_URLS') ?: 'http://localhost:3000,https://memfa.vercel.app')
));

if ($origin !== '' && in_array($origin, $allowed_origins, true)) {
    header("Access-Control-Allow-Origin: " . $origin);
    header("Vary: Origin");
}

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Si c'est une requête "preflight" OPTIONS, on arrête ici
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 2. Chargement des dépendances
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/MediaController.php';
require_once __DIR__ . '/../controllers/DonationController.php';

// 3. Initialisation de la BDD
$database = new Database();
$db = $database->getConnection();

// 4. Récupération de l'action demandée
$action = isset($_GET['action']) ? $_GET['action'] : '';
$method = $_SERVER['REQUEST_METHOD'];

// 5. Routage Simple
switch ($action) {
    // --- ACTUALITÉS ---
    case 'getActualites':
        if ($method === 'GET') {
            $controller = new MediaController($db);
            $controller->getActualites();
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
        break;
        
    case 'getActualiteById':
        if ($method === 'GET' && isset($_GET['id'])) {
            $controller = new MediaController($db);
            $controller->getActualiteById($_GET['id']);
        } else {
            http_response_code(400);
            echo json_encode(["error" => "ID manquant"]);
        }
        break;
        
    // --- LIVES (DIRECT) ---
    case 'getLiveStatus':
        if ($method === 'GET') {
            $controller = new MediaController($db);
            $controller->getLiveStatus();
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
        break;
        
    case 'getAllLives':
        if ($method === 'GET') {
            $controller = new MediaController($db);
            $controller->getAllLives();
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
        break;
        
    // --- AUDIOS / PODCASTS ---
    case 'getAudios':
        if ($method === 'GET') {
            $controller = new MediaController($db);
            $controller->getAudios();
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
        break;
        
    // --- LIVRES / BIBLIOTHÈQUE ---
    case 'getLivres':
        if ($method === 'GET') {
            $controller = new MediaController($db);
            $controller->getLivres();
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
        break;
        
    // --- DONS ---
    case 'createDonation':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents("php://input"));
            $controller = new DonationController($db);
            $controller->createDonation($data);
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
        break;
        
    case 'getDonations':
        if ($method === 'GET') {
            $controller = new DonationController($db);
            $controller->getDonations();
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
        break;
        
    default:
        http_response_code(404);
        echo json_encode(["error" => "Route non trouvée. Action: " . $action]);
        break;
}
?>