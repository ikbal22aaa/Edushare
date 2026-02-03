<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('connexion.php');
}

$ressource_id = $_GET['id'] ?? 0;
$db = getDB();

// Récupérer la ressource
$stmt = $db->prepare("
    SELECT r.*, u.id as auteur_id
    FROM ressource r
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE r.id = ?
");
$stmt->execute([$ressource_id]);
$ressource = $stmt->fetch();

if (!$ressource) {
    die("Ressource introuvable");
}

// Vérifier les permissions
if ($ressource['statut'] !== 'approuve' && $_SESSION['user_id'] != $ressource['auteur_id'] && !isAdmin()) {
    die("Accès non autorisé");
}

// Enregistrer le téléchargement
$stmt = $db->prepare("
    INSERT INTO telechargement (ressource_id, utilisateur_id, ip_address)
    VALUES (?, ?, ?)
");
$stmt->execute([$ressource_id, $_SESSION['user_id'], $_SERVER['REMOTE_ADDR']]);

// Incrémenter le compteur
$stmt = $db->prepare("UPDATE ressource SET nb_telechargements = nb_telechargements + 1 WHERE id = ?");
$stmt->execute([$ressource_id]);

// Télécharger le fichier
$file_path = UPLOAD_PATH . $ressource['fichier'];

if (file_exists($file_path)) {
    // Headers pour le téléchargement
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($ressource['titre'] . '.' . $ressource['extension']) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    
    // Lire et envoyer le fichier
    readfile($file_path);
    exit;
} else {
    die("Fichier introuvable sur le serveur");
}
?>

