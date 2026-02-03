<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('connexion.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ressource_id = $_POST['ressource_id'] ?? 0;
    $note = $_POST['note'] ?? 0;
    $commentaire = sanitizeInput($_POST['commentaire'] ?? '');
    
    // Validation
    if ($note < 1 || $note > 5) {
        $_SESSION['error_message'] = "Note invalide";
        redirect('ressource-detail.php?id=' . $ressource_id);
    }
    
    $db = getDB();
    
    // Vérifier que la ressource existe et est approuvée
    $stmt = $db->prepare("SELECT id, auteur_id, titre FROM ressource WHERE id = ? AND statut = 'approuve'");
    $stmt->execute([$ressource_id]);
    $ressource = $stmt->fetch();
    
    if (!$ressource) {
        $_SESSION['error_message'] = "Ressource introuvable";
        redirect('ressources.php');
    }
    
    // Vérifier que l'utilisateur n'a pas déjà évalué
    $stmt = $db->prepare("SELECT id FROM evaluation WHERE ressource_id = ? AND utilisateur_id = ?");
    $stmt->execute([$ressource_id, $_SESSION['user_id']]);
    
    if ($stmt->fetch()) {
        $_SESSION['warning_message'] = "Vous avez déjà évalué cette ressource";
        redirect('ressource-detail.php?id=' . $ressource_id);
    }
    
    // Insérer l'évaluation
    try {
        $stmt = $db->prepare("
            INSERT INTO evaluation (ressource_id, utilisateur_id, note, commentaire)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$ressource_id, $_SESSION['user_id'], $note, $commentaire]);
        
        // Créer une notification pour l'auteur
        if ($ressource['auteur_id'] != $_SESSION['user_id']) {
            createNotification(
                $ressource['auteur_id'],
                'nouvelle_evaluation',
                'Nouvelle évaluation',
                'Votre ressource "' . $ressource['titre'] . '" a reçu une nouvelle évaluation.',
                'ressource-detail.php?id=' . $ressource_id
            );
        }
        
        $_SESSION['success_message'] = "Évaluation ajoutée avec succès";
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Erreur lors de l'ajout de l'évaluation";
    }
}

redirect('ressource-detail.php?id=' . $ressource_id);
?>

