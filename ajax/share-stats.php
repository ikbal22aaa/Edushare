<?php
/**
 * Enregistrer les Partages Sociaux
 */

require_once '../config/config.php';

header('Content-Type: application/json');

$ressource_id = $_POST['ressource_id'] ?? null;
$platform = $_POST['platform'] ?? null;

if (!$ressource_id || !$platform) {
    echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    exit;
}

try {
    $db = getDB();
    
    // Créer la table si elle n'existe pas
    $db->exec("
        CREATE TABLE IF NOT EXISTS partage_social (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ressource_id INT NOT NULL,
            utilisateur_id INT,
            platform VARCHAR(50) NOT NULL,
            date_partage TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (ressource_id) REFERENCES ressource(id) ON DELETE CASCADE,
            FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE SET NULL,
            INDEX idx_ressource (ressource_id),
            INDEX idx_platform (platform)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    // Enregistrer le partage
    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
    $stmt = $db->prepare("INSERT INTO partage_social (ressource_id, utilisateur_id, platform) VALUES (?, ?, ?)");
    $stmt->execute([$ressource_id, $user_id, $platform]);
    
    // Compter les partages
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM partage_social WHERE ressource_id = ?");
    $stmt->execute([$ressource_id]);
    $count = $stmt->fetch()['count'];
    
    echo json_encode([
        'success' => true,
        'share_count' => $count
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>




