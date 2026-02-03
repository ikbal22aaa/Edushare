<?php
/**
 * Recommandations Intelligentes de Ressources
 * Basées sur l'historique et les préférences de l'utilisateur
 */

require_once '../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$user_id = $_SESSION['user_id'];
$limit = $_GET['limit'] ?? 6;

try {
    $db = getDB();
    
    // Récupérer les matières favorites de l'utilisateur (basé sur ses téléchargements et favoris)
    $stmt = $db->prepare("
        SELECT DISTINCT r.matiere_id
        FROM ressource r
        LEFT JOIN telechargement t ON r.id = t.ressource_id
        LEFT JOIN favori f ON r.id = f.ressource_id
        WHERE t.utilisateur_id = ? OR f.utilisateur_id = ?
        LIMIT 3
    ");
    $stmt->execute([$user_id, $user_id]);
    $favorite_matieres = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Si pas d'historique, recommander les plus populaires
    if (empty($favorite_matieres)) {
        $stmt = $db->prepare("
            SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom,
                   c.nom as categorie_nom
            FROM ressource r
            LEFT JOIN matiere m ON r.matiere_id = m.id
            LEFT JOIN utilisateur u ON r.auteur_id = u.id
            LEFT JOIN categorie c ON m.categorie_id = c.id
            WHERE r.statut = 'approuve' AND r.visibilite = 'public'
            ORDER BY (r.note_moyenne * 0.4 + r.nb_telechargements * 0.6) DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
    } else {
        // Recommander des ressources similaires aux matières favorites
        $placeholders = implode(',', array_fill(0, count($favorite_matieres), '?'));
        $params = array_merge($favorite_matieres, [$user_id, $limit]);
        
        $stmt = $db->prepare("
            SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom,
                   c.nom as categorie_nom,
                   (r.note_moyenne * 0.3 + r.nb_telechargements * 0.3 + r.nb_vues * 0.4) as score
            FROM ressource r
            LEFT JOIN matiere m ON r.matiere_id = m.id
            LEFT JOIN utilisateur u ON r.auteur_id = u.id
            LEFT JOIN categorie c ON m.categorie_id = c.id
            WHERE r.matiere_id IN ($placeholders)
            AND r.statut = 'approuve' 
            AND r.visibilite = 'public'
            AND r.id NOT IN (
                SELECT ressource_id FROM telechargement WHERE utilisateur_id = ?
            )
            ORDER BY score DESC
            LIMIT ?
        ");
        $stmt->execute($params);
    }
    
    $recommendations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'recommendations' => $recommendations,
        'count' => count($recommendations)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>




