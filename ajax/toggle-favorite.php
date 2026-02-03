<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$ressource_id = $_POST['resource_id'] ?? 0;

if (!$ressource_id) {
    echo json_encode(['success' => false, 'message' => 'ID invalide']);
    exit;
}

$db = getDB();

// Vérifier si le favori existe déjà
$stmt = $db->prepare("SELECT id FROM favori WHERE utilisateur_id = ? AND ressource_id = ?");
$stmt->execute([$_SESSION['user_id'], $ressource_id]);
$favori = $stmt->fetch();

try {
    if ($favori) {
        // Supprimer le favori
        $stmt = $db->prepare("DELETE FROM favori WHERE id = ?");
        $stmt->execute([$favori['id']]);
        echo json_encode(['success' => true, 'action' => 'removed']);
    } else {
        // Ajouter le favori
        $stmt = $db->prepare("INSERT INTO favori (utilisateur_id, ressource_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $ressource_id]);
        echo json_encode(['success' => true, 'action' => 'added']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
}
?>

