<?php
/**
 * Marquer une Notification comme Lue
 */

require_once '../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$notification_id = $_POST['notification_id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$notification_id) {
    echo json_encode(['success' => false, 'message' => 'ID de notification manquant']);
    exit;
}

$db = getDB();

// Marquer comme lue (vérifier que c'est bien la notification de l'utilisateur)
$stmt = $db->prepare("UPDATE notification SET lu = 1 WHERE id = ? AND utilisateur_id = ?");
$result = $stmt->execute([$notification_id, $user_id]);

echo json_encode(['success' => $result]);
?>





