-- ================================================================
-- Base de données EduShare - Version Corrigée et Améliorée
-- Plateforme de partage de ressources éducatives
-- ================================================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS edushare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edushare;

-- Suppression des tables existantes (dans le bon ordre pour respecter les contraintes)
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS collection_ressource;
DROP TABLE IF EXISTS favori;
DROP TABLE IF EXISTS telechargement;
DROP TABLE IF EXISTS evaluation;
DROP TABLE IF EXISTS commentaire;
DROP TABLE IF EXISTS notification;
DROP TABLE IF EXISTS collection;
DROP TABLE IF EXISTS ressource;
DROP TABLE IF EXISTS matiere;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS utilisateur;

SET FOREIGN_KEY_CHECKS = 1;

-- ================================================================
-- TABLES PRINCIPALES
-- ================================================================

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
    INDEX idx_role (role),
    INDEX idx_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des catégories
CREATE TABLE categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    icone VARCHAR(50),
    ordre_affichage INT DEFAULT 0,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ordre (ordre_affichage)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des matières
CREATE TABLE matiere (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE,
    categorie_id INT,
    description TEXT,
    niveau VARCHAR(50),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE SET NULL,
    INDEX idx_categorie (categorie_id),
    INDEX idx_nom (nom)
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
    note_moyenne DECIMAL(3,2) DEFAULT 0.00,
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
    INDEX idx_visibilite (visibilite),
    INDEX idx_date (date_publication),
    FULLTEXT idx_recherche (titre, description, mots_cles)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des commentaires
CREATE TABLE commentaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ressource_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    contenu TEXT NOT NULL,
    date_commentaire TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    INDEX idx_ressource (ressource_id),
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_date (date_commentaire)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des évaluations
CREATE TABLE evaluation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ressource_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    note INT NOT NULL CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT,
    date_evaluation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evaluation (ressource_id, utilisateur_id),
    INDEX idx_ressource (ressource_id),
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_note (note)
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
    INDEX idx_createur (createur_id),
    INDEX idx_visibilite (visibilite)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison collection-ressource
CREATE TABLE collection_ressource (
    collection_id INT NOT NULL,
    ressource_id INT NOT NULL,
    ordre_affichage INT DEFAULT 0,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (collection_id, ressource_id),
    FOREIGN KEY (collection_id) REFERENCES collection(id) ON DELETE CASCADE,
    FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE,
    INDEX idx_ordre (ordre_affichage)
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
    INDEX idx_ressource (ressource_id),
    INDEX idx_date (date_ajout)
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
    INDEX idx_lu (lu),
    INDEX idx_type (type_notification),
    INDEX idx_date (date_creation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- DONNÉES INITIALES
-- ================================================================

-- Compte Administrateur
-- Email: admin@edushare.dz
-- Mot de passe: admin123
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut, bio) VALUES
('Admin', 'EduShare', 'admin@edushare.dz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'actif', 'Administrateur de la plateforme EduShare');

-- Utilisateurs de test
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut, universite, specialite) VALUES
('Benali', 'Mohammed', 'mohammed.benali@univ.dz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enseignant', 'actif', 'Université d\'Alger', 'Informatique'),
('Brahimi', 'Fatima', 'fatima.brahimi@univ.dz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enseignant', 'actif', 'Université d\'Oran', 'Mathématiques'),
('Kaddour', 'Ahmed', 'ahmed.kaddour@etud.dz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant', 'actif', 'Université d\'Alger', 'Informatique'),
('Meziane', 'Sarah', 'sarah.meziane@etud.dz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant', 'actif', 'Université de Constantine', 'Sciences');

-- Catégories principales
INSERT INTO categorie (nom, description, icone, ordre_affichage) VALUES
('Sciences Exactes', 'Mathématiques, Physique, Chimie', 'fas fa-flask', 1),
('Informatique', 'Programmation, Réseaux, IA, Base de données', 'fas fa-laptop-code', 2),
('Sciences Humaines', 'Histoire, Géographie, Philosophie', 'fas fa-book', 3),
('Langues', 'Français, Anglais, Arabe', 'fas fa-language', 4),
('Sciences Économiques', 'Économie, Gestion, Finance', 'fas fa-chart-line', 5),
('Médecine', 'Anatomie, Pharmacologie, Chirurgie', 'fas fa-heartbeat', 6);

-- Matières
INSERT INTO matiere (nom, code, categorie_id, description, niveau) VALUES
('Mathématiques', 'MATH-001', 1, 'Algèbre, Analyse, Géométrie', 'Licence'),
('Physique', 'PHYS-001', 1, 'Mécanique, Électromagnétisme, Thermodynamique', 'Licence'),
('Chimie', 'CHIM-001', 1, 'Chimie organique, Chimie minérale', 'Licence'),
('Programmation', 'INFO-PROG', 2, 'Python, Java, C++, JavaScript', 'Licence'),
('Base de Données', 'INFO-BD', 2, 'SQL, MySQL, PostgreSQL, Oracle', 'Licence'),
('Algorithmique', 'INFO-ALGO', 2, 'Structures de données, Complexité', 'Licence'),
('Réseaux Informatiques', 'INFO-RES', 2, 'TCP/IP, Sécurité réseau, Administration', 'Licence'),
('Intelligence Artificielle', 'INFO-IA', 2, 'Machine Learning, Deep Learning, NLP', 'Master'),
('Développement Web', 'INFO-WEB', 2, 'HTML, CSS, JavaScript, PHP, React', 'Licence'),
('Français', 'LANG-FR', 4, 'Grammaire, Littérature, Expression écrite', 'Licence'),
('Anglais', 'LANG-EN', 4, 'Grammar, Literature, Business English', 'Licence'),
('Arabe', 'LANG-AR', 4, 'Grammaire arabe, Littérature classique', 'Licence'),
('Économie', 'ECO-001', 5, 'Microéconomie, Macroéconomie', 'Licence'),
('Gestion', 'GEST-001', 5, 'Management, Comptabilité, Finance', 'Licence');

-- Ressources de test
INSERT INTO ressource (titre, description, type_ressource, fichier, taille_fichier, extension, matiere_id, auteur_id, niveau, annee_academique, langue, mots_cles, statut, visibilite) VALUES
('Introduction à la Programmation Python', 'Cours complet sur les bases de Python pour débutants', 'cours', 'python_intro.pdf', 2457600, 'pdf', 4, 2, 'L1', '2024-2025', 'francais', 'python, programmation, débutant, variables, fonctions', 'approuve', 'public'),
('Exercices de Mathématiques - Analyse', 'Série d\'exercices corrigés sur l\'analyse mathématique', 'exercice', 'math_analyse_ex.pdf', 1536000, 'pdf', 1, 3, 'L2', '2024-2025', 'francais', 'mathématiques, analyse, exercices, intégrales, dérivées', 'approuve', 'public'),
('Examen Base de Données 2023', 'Sujet et corrigé de l\'examen de BD', 'examen', 'exam_bd_2023.pdf', 512000, 'pdf', 5, 2, 'L3', '2023-2024', 'francais', 'base de données, SQL, examen, corrigé', 'approuve', 'public'),
('TP Réseaux - Configuration Router', 'Travaux pratiques sur la configuration des routeurs', 'tp', 'tp_reseaux.pdf', 3072000, 'pdf', 7, 2, 'L3', '2024-2025', 'francais', 'réseaux, routeur, cisco, configuration, tp', 'approuve', 'public'),
('Cours Intelligence Artificielle', 'Introduction au Machine Learning et Deep Learning', 'cours', 'cours_ia.pdf', 5242880, 'pdf', 8, 2, 'M1', '2024-2025', 'francais', 'IA, machine learning, deep learning, neural networks', 'approuve', 'public');

-- Évaluations de test
INSERT INTO evaluation (ressource_id, utilisateur_id, note, commentaire) VALUES
(1, 4, 5, 'Excellent cours pour débuter en Python !'),
(1, 5, 4, 'Très bien expliqué, merci !'),
(2, 4, 5, 'Exercices très utiles pour la préparation'),
(3, 5, 4, 'Bon sujet d\'examen'),
(4, 4, 5, 'TP très pratique et bien détaillé');

-- Commentaires de test
INSERT INTO commentaire (ressource_id, utilisateur_id, contenu) VALUES
(1, 4, 'Merci pour ce cours ! Très utile pour comprendre les bases.'),
(1, 5, 'Est-ce qu\'il y a une suite à ce cours ?'),
(2, 4, 'Les exercices sont parfaits pour réviser avant l\'examen.'),
(4, 5, 'Pourriez-vous ajouter plus de configurations avancées ?');

-- Favoris de test
INSERT INTO favori (utilisateur_id, ressource_id) VALUES
(4, 1),
(4, 2),
(4, 4),
(5, 1),
(5, 3);

-- Notifications de test
INSERT INTO notification (utilisateur_id, type_notification, titre, message, lien, lu) VALUES
(2, 'nouvelle_evaluation', 'Nouvelle évaluation', 'Votre ressource "Introduction à la Programmation Python" a reçu une nouvelle note de 5/5', 'ressource-detail.php?id=1', 0),
(2, 'nouveau_commentaire', 'Nouveau commentaire', 'Un nouveau commentaire a été ajouté sur votre ressource', 'ressource-detail.php?id=1', 0),
(4, 'ressource_approuvee', 'Ressource approuvée', 'Votre ressource a été approuvée par l\'administrateur', 'ressource-detail.php?id=1', 1);

-- ================================================================
-- TRIGGERS
-- ================================================================

-- Suppression des triggers existants
DROP TRIGGER IF EXISTS update_note_moyenne;
DROP TRIGGER IF EXISTS update_note_moyenne_modif;
DROP TRIGGER IF EXISTS update_note_moyenne_suppr;

-- Trigger pour mettre à jour la note moyenne après insertion d'évaluation
DELIMITER $$
CREATE TRIGGER update_note_moyenne AFTER INSERT ON evaluation
FOR EACH ROW
BEGIN
    UPDATE ressource 
    SET note_moyenne = (
        SELECT ROUND(AVG(note), 2) FROM evaluation WHERE ressource_id = NEW.ressource_id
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
        SELECT ROUND(AVG(note), 2) FROM evaluation WHERE ressource_id = NEW.ressource_id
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
        SELECT ROUND(AVG(note), 2) FROM evaluation WHERE ressource_id = OLD.ressource_id
    ), 0),
    nb_evaluations = (
        SELECT COUNT(*) FROM evaluation WHERE ressource_id = OLD.ressource_id
    )
    WHERE id = OLD.ressource_id;
END$$
DELIMITER ;

-- ================================================================
-- VUES UTILES
-- ================================================================

-- Vue pour les statistiques des ressources
CREATE OR REPLACE VIEW v_statistiques_ressources AS
SELECT 
    r.id,
    r.titre,
    r.type_ressource,
    m.nom as matiere,
    c.nom as categorie,
    CONCAT(u.prenom, ' ', u.nom) as auteur,
    r.nb_telechargements,
    r.nb_vues,
    r.note_moyenne,
    r.nb_evaluations,
    r.statut,
    r.date_publication
FROM ressource r
LEFT JOIN matiere m ON r.matiere_id = m.id
LEFT JOIN categorie c ON m.categorie_id = c.id
LEFT JOIN utilisateur u ON r.auteur_id = u.id;

-- Vue pour les ressources populaires
CREATE OR REPLACE VIEW v_ressources_populaires AS
SELECT 
    r.*,
    m.nom as matiere_nom,
    c.nom as categorie_nom,
    CONCAT(u.prenom, ' ', u.nom) as auteur_nom
FROM ressource r
LEFT JOIN matiere m ON r.matiere_id = m.id
LEFT JOIN categorie c ON m.categorie_id = c.id
LEFT JOIN utilisateur u ON r.auteur_id = u.id
WHERE r.statut = 'approuve' AND r.visibilite = 'public'
ORDER BY (r.nb_telechargements * 0.5 + r.nb_vues * 0.3 + r.note_moyenne * 0.2) DESC
LIMIT 10;

-- ================================================================
-- INDEXES ADDITIONNELS POUR PERFORMANCE
-- ================================================================

ALTER TABLE ressource ADD INDEX idx_note (note_moyenne DESC);
ALTER TABLE ressource ADD INDEX idx_telechargements (nb_telechargements DESC);
ALTER TABLE ressource ADD INDEX idx_vues (nb_vues DESC);

-- ================================================================
-- FIN DU SCRIPT
-- ================================================================

-- Afficher un message de succès
SELECT 'Base de données EduShare créée avec succès !' AS Message,
       (SELECT COUNT(*) FROM utilisateur) AS Utilisateurs,
       (SELECT COUNT(*) FROM categorie) AS Categories,
       (SELECT COUNT(*) FROM matiere) AS Matieres,
       (SELECT COUNT(*) FROM ressource) AS Ressources;





