<?php
// admin/PHPMailerConfig.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ============================================================================
// CONFIGURATION PHPMAILER + BREVO
// ============================================================================

// Charger PHPMailer (via Composer ou manuel)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    // Installation via Composer
    require __DIR__ . '/../vendor/autoload.php';
} else {
    // Installation manuelle - ajuste les chemins selon ton dossier PHPMailer
    require __DIR__ . '/../PHPMailer/src/Exception.php';
    require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
    require __DIR__ . '/../PHPMailer/src/SMTP.php';
}

/**
 * Envoie un email via Brevo (SMTP)
 * 
 * @param string $to Destinataire
 * @param string $subject Sujet de l'email
 * @param string $body Corps du message (texte simple)
 * @param string|null $replyTo Email de réponse (optionnel)
 * @return array ['success' => bool, 'message' => string]
 */
function sendEmail($to, $subject, $body, $replyTo = null) {
    $mail = new PHPMailer(true);
    
    try {
        // ─── Configuration du serveur SMTP Brevo ───
        $mail->isSMTP();
        $mail->Host = 'smtp-relay.brevo.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'a9a92e001@smtp-brevo.com';
        $mail->Password = $_ENV['SMTP_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // ─── Encodage et format ───
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(false); // Texte simple pour compatibilité
        
        // ─── Expéditeur ───
        $mail->setFrom('noreply@memfa.org', 'MEMFA - Équipe');
        $mail->addReplyTo($replyTo ?? 'contact@memfa.org', 'MEMFA Support');
        
        // ─── Destinataire ───
        $mail->addAddress($to);
        
        // ─── Contenu ───
        $mail->Subject = $subject;
        $mail->Body = $body;
        
        // ─── Envoi ───
        $mail->send();
        return ['success' => true, 'message' => 'Email envoyé avec succès'];
        
    } catch (Exception $e) {
        // Log l'erreur pour débogage
        error_log("Erreur email Brevo: {$mail->ErrorInfo}");
        return ['success' => false, 'message' => "Erreur d'envoi: {$mail->ErrorInfo}"];
    }
}
?>