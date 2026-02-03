<?php
/**
 * Système de Badges et Récompenses
 * Gamification de la plateforme
 */

require_once '../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDB();
    
    // Créer la table des badges si elle n'existe pas
    $db->exec("
        CREATE TABLE IF NOT EXISTS badge_utilisateur (
            id INT AUTO_INCREMENT PRIMARY KEY,
            utilisateur_id INT NOT NULL,
            badge_type VARCHAR(50) NOT NULL,
            badge_nom VARCHAR(100) NOT NULL,
            badge_description TEXT,
            badge_icone VARCHAR(50),
            date_obtention TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE,
            INDEX idx_utilisateur (utilisateur_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    // Définir les badges possibles
    $badges_definitions = [
        'premiere_ressource' => [
            'nom' => 'Premier Partage',
            'description' => 'A partagé sa première ressource',
            'icone' => 'fas fa-star',
            'condition' => 'SELECT COUNT(*) FROM ressource WHERE auteur_id = ?',
            'threshold' => 1
        ],
        'contributeur_actif' => [
            'nom' => 'Contributeur Actif',
            'description' => 'A partagé 10 ressources ou plus',
            'icone' => 'fas fa-fire',
            'condition' => 'SELECT COUNT(*) FROM ressource WHERE auteur_id = ?',
            'threshold' => 10
        ],
        'expert' => [
            'nom' => 'Expert',
            'description' => 'A partagé 50 ressources ou plus',
            'icone' => 'fas fa-trophy',
            'condition' => 'SELECT COUNT(*) FROM ressource WHERE auteur_id = ?',
            'threshold' => 50
        ],
        'populaire' => [
            'nom' => 'Populaire',
            'description' => 'Ressources téléchargées plus de 100 fois',
            'icone' => 'fas fa-heart',
            'condition' => 'SELECT SUM(nb_telechargements) FROM ressource WHERE auteur_id = ?',
            'threshold' => 100
        ],
        'bien_note' => [
            'nom' => 'Bien Noté',
            'description' => 'Note moyenne supérieure à 4/5',
            'icone' => 'fas fa-thumbs-up',
            'condition' => 'SELECT AVG(note_moyenne) FROM ressource WHERE auteur_id = ? AND nb_evaluations > 0',
            'threshold' => 4
        ],
        'commentateur' => [
            'nom' => 'Commentateur',
            'description' => 'A laissé 20 commentaires ou plus',
            'icone' => 'fas fa-comment',
            'condition' => 'SELECT COUNT(*) FROM commentaire WHERE utilisateur_id = ?',
            'threshold' => 20
        ],
        'evaluateur' => [
            'nom' => 'Évaluateur',
            'description' => 'A évalué 10 ressources ou plus',
            'icone' => 'fas fa-star-half-alt',
            'condition' => 'SELECT COUNT(*) FROM evaluation WHERE utilisateur_id = ?',
            'threshold' => 10
        ]
    ];
    
    // Vérifier et attribuer les badges
    $new_badges = [];
    foreach ($badges_definitions as $type => $badge) {
        // Vérifier si l'utilisateur a déjà ce badge
        $stmt = $db->prepare("SELECT id FROM badge_utilisateur WHERE utilisateur_id = ? AND badge_type = ?");
        $stmt->execute([$user_id, $type]);
        $has_badge = $stmt->fetch();
        
        if (!$has_badge) {
            // Vérifier si l'utilisateur mérite ce badge
            $stmt = $db->prepare($badge['condition']);
            $stmt->execute([$user_id]);
            $value = $stmt->fetchColumn();
            
            if ($value >= $badge['threshold']) {
                // Attribuer le badge
                $stmt = $db->prepare("
                    INSERT INTO badge_utilisateur (utilisateur_id, badge_type, badge_nom, badge_description, badge_icone)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $user_id,
                    $type,
                    $badge['nom'],
                    $badge['description'],
                    $badge['icone']
                ]);
                
                $new_badges[] = $badge['nom'];
                
                // Créer une notification
                $stmt = $db->prepare("
                    INSERT INTO notification (utilisateur_id, type_notification, titre, message, lien)
                    VALUES (?, 'badge', ?, ?, ?)
                ");
                $stmt->execute([
                    $user_id,
                    'Nouveau Badge !',
                    'Vous avez obtenu le badge : ' . $badge['nom'],
                    'profil.php'
                ]);
            }
        }
    }
    
    // Récupérer tous les badges de l'utilisateur
    $stmt = $db->prepare("SELECT * FROM badge_utilisateur WHERE utilisateur_id = ? ORDER BY date_obtention DESC");
    $stmt->execute([$user_id]);
    $user_badges = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'badges' => $user_badges,
        'new_badges' => $new_badges,
        'total_badges' => count($user_badges)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>




