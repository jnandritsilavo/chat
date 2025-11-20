-- Mise à jour de la structure de la table messages
-- Ajout de la colonne is_read pour marquer les messages comme lus

ALTER TABLE `messages` 
ADD COLUMN `is_read` TINYINT(1) NOT NULL DEFAULT 0 AFTER `content`;

-- Ajout d'index pour améliorer les performances
ALTER TABLE `messages` 
ADD INDEX `idx_sender_receiver` (`sender_id`, `receiver_id`),
ADD INDEX `idx_receiver_sender` (`receiver_id`, `sender_id`),
ADD INDEX `idx_created_at` (`created_at`),
ADD INDEX `idx_is_read` (`is_read`);

-- Note: Ce système utilise la table system_user existante
-- avec uniqid comme identifiant utilisateur
-- Les colonnes utilisées sont:
-- - uniqid : identifiant unique de l'utilisateur
-- - first_name : prénom
-- - name : nom de famille
-- - email_address : adresse email
-- - profile_photo : photo de profil
-- - status : statut actif (1) ou inactif (0)
