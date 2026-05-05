-- Ajouter des notifications de test
INSERT INTO `notifications` (`title`, `message`, `type`, `is_read`, `created_at`) VALUES
('Nouvelle actualité publiée', 'Jeûne et Prière : Un temps de consécration pour le Nord a été publiée', 'info', 0, NOW()),
('Nouveau message reçu', 'Vous avez reçu un nouveau message de contact', 'warning', 0, DATE_SUB(NOW(), INTERVAL 5 MINUTE)),
('Direct terminé', 'Le direct a été fermé avec succès', 'success', 1, DATE_SUB(NOW(), INTERVAL 30 MINUTE));
