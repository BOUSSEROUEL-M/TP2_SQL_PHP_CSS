-- Base de données du forum de discussion
CREATE DATABASE IF NOT EXISTS forum_maisonneuve
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE forum_maisonneuve;

-- Table Utilisateur
CREATE TABLE IF NOT EXISTS utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    nom_utilisateur VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_naissance DATE NOT NULL
) ENGINE=InnoDB;

-- Table Forum (articles)
CREATE TABLE IF NOT EXISTS forum (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    article TEXT NOT NULL,
    date_publication DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur_id INT NOT NULL,
    CONSTRAINT fk_forum_utilisateur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Utilisateur de test (mot de passe: test1234, à régénérer avec password_hash en PHP)
-- INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_naissance)
-- VALUES ('Étudiant Test', 'etest', '$2y$10$exempleHashRemplaceParVraiHash', '2000-01-01');
