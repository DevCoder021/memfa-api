<?php
// admin/repondre_message.php
header('Content-Type: application/json');
session_start();

// Sécurité : Vérifier que l'admin est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

// Récupérer les données JSON envoyées
$data = json_decode(file_get_contents("php://input"), true);
$id = isset($data['id']) ? intval($data['id']) : 0;
$reponse = isset($data['reponse']) ? trim($data['reponse']) : '';

// Validation des données
if (!$id || empty($reponse)) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit();
}

// Chargement des dépendances
require_once __DIR__ . '/../config/db.php';

// Charger PHPMailer (Composer ou manuel)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
} else {
    require __DIR__ . '/../PHPMailer/src/Exception.php';
    require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
    require __DIR__ . '/../PHPMailer/src/SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupérer les infos du message original
    $query = "SELECT nom, email FROM messages WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $message = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$message) {
        echo json_encode(['success' => false, 'message' => 'Message non trouvé']);
        exit();
    }
    
    // ✅ CORRECTION : Variable intermédiaire pour bindParam
    $admin = $_SESSION['admin_username'] ?? 'Admin';
    
    // Mettre à jour la réponse dans la base de données
    $query = "UPDATE messages 
              SET reponse = :reponse, 
                  repondu_le = NOW(), 
                  repondu_par = :admin 
              WHERE id = :id";
    $stmt = $db->prepare($query);
    
    // ✅ Utiliser bindValue() au lieu de bindParam() pour les valeurs directes
    $stmt->bindValue(':reponse', $reponse, PDO::PARAM_STR);
    $stmt->bindValue(':admin', $admin, PDO::PARAM_STR);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        // ─── PRÉPARER L'EMAIL ─────────────────────────────────────────────
        $to = $message['email'];
        $subject = "Réponse à votre message - MEMFA";
        $emailBody = "Bonjour {$message['nom']},\n\n";
        $emailBody .= "Nous vous remercions pour votre message. Voici notre réponse :\n\n";
        $emailBody .= "─────────────────────────────\n";
        $emailBody .= "$reponse\n";
        $emailBody .= "─────────────────────────────\n\n";
        $emailBody .= "Cordialement,\n";
        $emailBody .= "L'équipe MEMFA\n";
        $emailBody .= "Mission Évangélique Maranatha Foi et Action\n";
        $emailBody .= "contact@memfa.org\n";
        
        // ─── ENVOYER L'EMAIL VIA BREVO ─────────────────────────────────────
        $mail = new PHPMailer(true);
        $emailSent = false;
        $emailError = '';
        
        try {
            // Configuration SMTP Brevo
            $mail->isSMTP();
            $mail->Host = 'smtp-relay.brevo.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'a9a92e001@smtp-brevo.com';
            $mail->Password = $_ENV['SMTP_PASSWORD'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            
            // Encodage et format
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(false);
            
            // Expéditeur
            $mail->setFrom('noreply@memfa.org', 'MEMFA - Équipe');
            $mail->addReplyTo('contact@memfa.org', 'MEMFA Support');
            
            // Destinataire
            $mail->addAddress($to);
            
            // Contenu
            $mail->Subject = $subject;
            $mail->Body = $emailBody;
            
            // Envoi
            $mail->send();
            $emailSent = true;
            
        } catch (Exception $e) {
            // Log l'erreur mais ne pas bloquer la réponse
            $emailError = $mail->ErrorInfo ?: $e->getMessage();
            error_log("Erreur email Brevo: $emailError");
            $emailSent = false;
        }
        
        // Réponse JSON
        if ($emailSent) {
            echo json_encode([
                'success' => true, 
                'message' => 'Réponse enregistrée et email envoyé avec succès !'
            ]);
        } else {
            // La réponse est enregistrée en base même si l'email échoue
            echo json_encode([
                'success' => true, 
                'message' => 'Réponse enregistrée. Email non envoyé : ' . ($emailError ?: 'Compte Brevo non activé'),
                'debug' => [
                    'to' => $to,
                    'error' => $emailError
                ]
            ]);
        }
        
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Erreur lors de l\'enregistrement en base de données'
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Database error in repondre_message.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur base de données: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Error in repondre_message.php: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur: ' . $e->getMessage()
    ]);
}
?>