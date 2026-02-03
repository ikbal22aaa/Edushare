<?php
/**
 * Récupération des Notifications
 * API AJAX pour charger les notifications de l'utilisateur
 */

require_once '../config/config.php';

header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$user_id = $_SESSION['user_id'];
$db = getDB();

// Récupérer les notifications non lues
$stmt = $db->prepare("
    SELECT id, type_notification, titre, message, lien, lu, date_creation
    FROM notification
    WHERE utilisateur_id = ?
    ORDER BY date_creation DESC
    LIMIT 10
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Compter les non lues
$stmt = $db->prepare("SELECT COUNT(*) as count FROM notification WHERE utilisateur_id = ? AND lu = 0");
$stmt->execute([$user_id]);
$unread_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

echo json_encode([
    'success' => true,
    'notifications' => $notifications,
    'unread_count' => $unread_count
]);
?>





