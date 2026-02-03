<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../connexion.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ressource_id = $_POST['ressource_id'] ?? 0;
    $action = $_POST['action'] ?? '';
    
    $db = getDB();
    
    if ($action === 'approuver') {
        $stmt = $db->prepare("UPDATE ressource SET statut = 'approuve' WHERE id = ?");
        $stmt->execute([$ressource_id]);
        
        // Créer une notification pour l'auteur
        $stmt = $db->prepare("SELECT auteur_id, titre FROM ressource WHERE id = ?");
        $stmt->execute([$ressource_id]);
        $ressource = $stmt->fetch();
        
        if ($ressource) {
            createNotification(
                $ressource['auteur_id'],
                'ressource_approuvee',
                'Ressource approuvée',
                'Votre ressource "' . $ressource['titre'] . '" a été approuvée et est maintenant publique.',
                'ressource-detail.php?id=' . $ressource_id
            );
        }
        
        $_SESSION['success_message'] = "Ressource approuvée avec succès";
        
    } elseif ($action === 'rejeter') {
        $raison = $_POST['raison'] ?? 'Non conforme aux règles de la plateforme';
        
        $stmt = $db->prepare("UPDATE ressource SET statut = 'rejete', raison_rejet = ? WHERE id = ?");
        $stmt->execute([$raison, $ressource_id]);
        
        // Créer une notification pour l'auteur
        $stmt = $db->prepare("SELECT auteur_id, titre FROM ressource WHERE id = ?");
        $stmt->execute([$ressource_id]);
        $ressource = $stmt->fetch();
        
        if ($ressource) {
            createNotification(
                $ressource['auteur_id'],
                'ressource_rejetee',
                'Ressource rejetée',
                'Votre ressource "' . $ressource['titre'] . '" a été rejetée. Raison : ' . $raison,
                'ressource-detail.php?id=' . $ressource_id
            );
        }
        
        $_SESSION['warning_message'] = "Ressource rejetée";
    }
}

redirect('validation-ressources.php');
?>

