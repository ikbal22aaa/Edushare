<?php
require_once '../config/config.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (strlen($query) < 2) {
    echo json_encode(['ressources' => [], 'users' => [], 'categories' => []]);
    exit;
}

$db = getDB();
$search_term = "%$query%";

// Recherche de ressources
$stmt = $db->prepare("
    SELECT r.id, r.titre, r.type_ressource, r.note_moyenne, r.nb_telechargements,
           m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE (r.titre LIKE ? OR r.description LIKE ? OR r.mots_cles LIKE ?) 
    AND r.statut = 'approuve' 
    AND r.visibilite = 'public'
    ORDER BY r.note_moyenne DESC, r.nb_telechargements DESC
    LIMIT 5
");
$stmt->execute([$search_term, $search_term, $search_term]);
$ressources = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recherche d'utilisateurs (enseignants)
$stmt = $db->prepare("
    SELECT id, nom, prenom, email, role, avatar
    FROM utilisateur
    WHERE (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)
    AND role IN ('enseignant', 'admin')
    AND statut = 'actif'
    LIMIT 3
");
$stmt->execute([$search_term, $search_term, $search_term]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recherche de catégories/matières
$stmt = $db->prepare("
    SELECT id, nom, description
    FROM categorie
    WHERE nom LIKE ? OR description LIKE ?
    LIMIT 3
");
$stmt->execute([$search_term, $search_term]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'ressources' => $ressources,
    'users' => $users,
    'categories' => $categories
]);
?>

