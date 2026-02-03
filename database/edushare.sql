-- Base de données EduShare
-- Plateforme de partage de ressources éducatives

CREATE DATABASE IF NOT EXISTS edushare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edushare;

-- Table des utilisateurs
CREATE TABLE utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('etudiant', 'enseignant', 'admin') DEFAULT 'etudiant',
    universite VARCHAR(150),
    specialite VARCHAR(100),
    niveau VARCHAR(50),
    bio TEXT,
    avatar VARCHAR(255) DEFAULT 'default-avatar.png',
    statut ENUM('actif', 'inactif', 'suspendu') DEFAULT 'actif',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des catégories
CREATE TABLE categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    icone VARCHAR(50),
    ordre_affichage INT DEFAULT 0,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des matières
CREATE TABLE matiere (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    code VARCHAR(20),
    categorie_id INT,
    description TEXT,
    niveau VARCHAR(50),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE SET NULL,
    INDEX idx_categorie (categorie_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des ressources
CREATE TABLE ressource (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    type_ressource ENUM('cours', 'exercice', 'examen', 'td', 'tp', 'memoire', 'autre') NOT NULL,
    fichier VARCHAR(255) NOT NULL,
    taille_fichier BIGINT,
    extension VARCHAR(10),
    matiere_id INT,
    auteur_id INT NOT NULL,
    niveau VARCHAR(50),
    annee_academique VARCHAR(20),
    langue ENUM('francais', 'arabe', 'anglais') DEFAULT 'francais',
    mots_cles TEXT,
    nb_telechargements INT DEFAULT 0,
    nb_vues INT DEFAULT 0,
    note_moyenne DECIMAL(3,2) DEFAULT 0,
    nb_evaluations INT DEFAULT 0,
    statut ENUM('en_attente', 'approuve', 'rejete') DEFAULT 'en_attente',
    raison_rejet TEXT,
    visibilite ENUM('public', 'prive') DEFAULT 'public',
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matiere_id) REFERENCES matiere(id) ON DELETE SET NULL,
    FOREIGN KEY (auteur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_matiere (matiere_id),
    INDEX idx_auteur (auteur_id),
    INDEX idx_statut (statut),
    INDEX idx_type (type_ressource),
    FULLTEXT idx_recherche (titre, description, mots_cles)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des évaluations
CREATE TABLE evaluation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ressource_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    note INT CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT,
    date_evaluation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evaluation (ressource_id, utilisateur_id),
    INDEX idx_ressource (ressource_id),
    INDEX idx_utilisateur (utilisateur_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des téléchargements
CREATE TABLE telechargement (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ressource_id INT NOT NULL,
    utilisateur_id INT,
    ip_address VARCHAR(45),
    date_telechargement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE SET NULL,
    INDEX idx_ressource (ressource_id),
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_date (date_telechargement)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des collections
CREATE TABLE collection (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    createur_id INT NOT NULL,
    visibilite ENUM('public', 'prive') DEFAULT 'prive',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (createur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_createur (createur_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison collection-ressource
CREATE TABLE collection_ressource (
    collection_id INT NOT NULL,
    ressource_id INT NOT NULL,
    ordre_affichage INT DEFAULT 0,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (collection_id, ressource_id),
    FOREIGN KEY (collection_id) REFERENCES collection(id) ON DELETE CASCADE,
    FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des favoris
CREATE TABLE favori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    ressource_id INT NOT NULL,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favori (utilisateur_id, ressource_id),
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_ressource (ressource_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des notifications
CREATE TABLE notification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    type_notification VARCHAR(50),
    titre VARCHAR(255),
    message TEXT,
    lien VARCHAR(255),
    lu BOOLEAN DEFAULT FALSE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_lu (lu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de données initiales

-- Administrateur par défaut (mot de passe: admin123)
-- Compte Admin par défaut
-- Email: admin@edushare.dz
-- Mot de passe: admin123
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut) VALUES
('Admin', 'EduShare', 'admin@edushare.dz', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin', 'actif');

-- Catégories principales
INSERT INTO categorie (nom, description, icone, ordre_affichage) VALUES
('Sciences Exactes', 'Mathématiques, Physique, Chimie', 'fas fa-flask', 1),
('Informatique', 'Programmation, Réseaux, IA', 'fas fa-laptop-code', 2),
('Sciences Humaines', 'Histoire, Géographie, Philosophie', 'fas fa-book', 3),
('Langues', 'Français, Anglais, Arabe', 'fas fa-language', 4),
('Sciences Économiques', 'Économie, Gestion, Finance', 'fas fa-chart-line', 5);

-- Matières
INSERT INTO matiere (nom, code, categorie_id, description, niveau) VALUES
('Mathématiques', 'MATH', 1, 'Algèbre, Analyse, Géométrie', 'Licence'),
('Physique', 'PHYS', 1, 'Mécanique, Électromagnétisme, Thermodynamique', 'Licence'),
('Programmation', 'INFO-PROG', 2, 'Python, Java, C++', 'Licence'),
('Base de Données', 'INFO-BD', 2, 'SQL, MySQL, Oracle', 'Licence'),
('Algorithmique', 'INFO-ALGO', 2, 'Structures de données, Complexité', 'Licence'),
('Réseaux Informatiques', 'INFO-RES', 2, 'TCP/IP, Sécurité réseau', 'Licence'),
('Intelligence Artificielle', 'INFO-IA', 2, 'Machine Learning, Deep Learning', 'Master'),
('Français', 'LANG-FR', 4, 'Grammaire, Littérature', 'Licence'),
('Anglais', 'LANG-EN', 4, 'Grammar, Literature', 'Licence');

-- Trigger pour mettre à jour la note moyenne des ressources
DELIMITER $$
CREATE TRIGGER update_note_moyenne AFTER INSERT ON evaluation
FOR EACH ROW
BEGIN
    UPDATE ressource 
    SET note_moyenne = (
        SELECT AVG(note) FROM evaluation WHERE ressource_id = NEW.ressource_id
    ),
    nb_evaluations = (
        SELECT COUNT(*) FROM evaluation WHERE ressource_id = NEW.ressource_id
    )
    WHERE id = NEW.ressource_id;
END$$
DELIMITER ;

-- Trigger pour mettre à jour après modification d'évaluation
DELIMITER $$
CREATE TRIGGER update_note_moyenne_modif AFTER UPDATE ON evaluation
FOR EACH ROW
BEGIN
    UPDATE ressource 
    SET note_moyenne = (
        SELECT AVG(note) FROM evaluation WHERE ressource_id = NEW.ressource_id
    ),
    nb_evaluations = (
        SELECT COUNT(*) FROM evaluation WHERE ressource_id = NEW.ressource_id
    )
    WHERE id = NEW.ressource_id;
END$$
DELIMITER ;

-- Trigger pour mettre à jour après suppression d'évaluation
DELIMITER $$
CREATE TRIGGER update_note_moyenne_suppr AFTER DELETE ON evaluation
FOR EACH ROW
BEGIN
    UPDATE ressource 
    SET note_moyenne = COALESCE((
        SELECT AVG(note) FROM evaluation WHERE ressource_id = OLD.ressource_id
    ), 0),
    nb_evaluations = (
        SELECT COUNT(*) FROM evaluation WHERE ressource_id = OLD.ressource_id
    )
    WHERE id = OLD.ressource_id;
END$$
DELIMITER ;

