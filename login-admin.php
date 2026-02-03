<?php
/**
 * Connexion Automatique Admin - Pour Test Uniquement
 * ⚠️ NE PAS UTILISER EN PRODUCTION
 */

require_once 'config/config.php';

// Vérifier si déjà connecté
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('index.php');
    }
}

// Connexion auto admin
$email = 'admin@edushare.dz';
$mot_de_passe = 'admin123';

$db = getDB();
$stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ? AND statut = 'actif'");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
    // Connexion réussie
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nom'] = $user['nom'];
    $_SESSION['user_prenom'] = $user['prenom'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    
    // Mettre à jour la dernière connexion
    $stmt = $db->prepare("UPDATE utilisateur SET derniere_connexion = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);
    
    // Rediriger vers admin
    redirect('admin/dashboard.php');
} else {
    echo "<!DOCTYPE html>";
    echo "<html lang='fr'><head><meta charset='UTF-8'>";
    echo "<title>Erreur - Connexion Admin</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body>";
    echo "<div class='container py-5'>";
    echo "<div class='alert alert-danger'>";
    echo "<h4>❌ Erreur de Connexion</h4>";
    echo "<p>Le compte admin n'existe pas ou le mot de passe est incorrect.</p>";
    echo "<hr>";
    echo "<h5>Solution:</h5>";
    echo "<ol>";
    echo "<li>Assurez-vous que la base de données <code>edushare</code> est importée</li>";
    echo "<li>Vérifiez que le compte admin existe dans la table <code>utilisateur</code></li>";
    echo "<li>Ou créez le compte admin via phpMyAdmin</li>";
    echo "</ol>";
    echo "<a href='connexion.php' class='btn btn-primary mt-3'>Aller à la page de connexion</a>";
    echo "</div></div></body></html>";
}
?>






