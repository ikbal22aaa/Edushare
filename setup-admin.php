<?php
/**
 * Configuration du Compte Admin - EduShare
 * Ce script crée ou met à jour le compte administrateur
 */

require_once 'config/config.php';

// Générer le hash pour le nouveau mot de passe
$nouveau_mot_de_passe = 'admin123';
$hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Configuration Admin - EduShare</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 2rem; }";
echo ".result-card { background: white; border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }";
echo "</style>";
echo "</head><body>";
echo "<div class='container'>";
echo "<div class='row justify-content-center'>";
echo "<div class='col-lg-8'>";

try {
    $db = getDB();
    
    // Vérifier si le compte admin existe
    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = 'admin@edushare.dz'");
    $stmt->execute();
    $admin_existe = $stmt->fetch();
    
    if ($admin_existe) {
        // Mettre à jour le mot de passe
        $stmt = $db->prepare("UPDATE utilisateur SET mot_de_passe = ?, statut = 'actif' WHERE email = 'admin@edushare.dz'");
        $stmt->execute([$hash]);
        
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4><i class='fas fa-check-circle me-2'></i>Compte Admin Mis à Jour !</h4>";
        echo "<p class='mb-0'>Le mot de passe a été changé avec succès.</p>";
        echo "</div>";
        echo "</div>";
    } else {
        // Créer le compte admin
        $stmt = $db->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut, date_inscription) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute(['Admin', 'EduShare', 'admin@edushare.dz', $hash, 'admin', 'actif']);
        
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4><i class='fas fa-check-circle me-2'></i>Compte Admin Créé !</h4>";
        echo "<p class='mb-0'>Le compte administrateur a été créé avec succès.</p>";
        echo "</div>";
        echo "</div>";
    }
    
    // Afficher les identifiants
    echo "<div class='result-card p-4 mb-4'>";
    echo "<h3 class='mb-4'><i class='fas fa-key text-primary me-2'></i>Identifiants Admin</h3>";
    
    echo "<div class='alert alert-info'>";
    echo "<h5 class='mb-3'>Utilisez ces identifiants pour vous connecter :</h5>";
    
    echo "<div class='row'>";
    echo "<div class='col-md-6 mb-3'>";
    echo "<label class='fw-bold'>📧 Email :</label>";
    echo "<div class='input-group mt-2'>";
    echo "<input type='text' class='form-control form-control-lg' value='admin@edushare.dz' id='email' readonly>";
    echo "<button class='btn btn-outline-primary' onclick='copyText(\"email\")'><i class='fas fa-copy'></i></button>";
    echo "</div>";
    echo "</div>";
    
    echo "<div class='col-md-6 mb-3'>";
    echo "<label class='fw-bold'>🔑 Mot de passe :</label>";
    echo "<div class='input-group mt-2'>";
    echo "<input type='text' class='form-control form-control-lg' value='admin123' id='password' readonly>";
    echo "<button class='btn btn-outline-primary' onclick='copyText(\"password\")'><i class='fas fa-copy'></i></button>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
    
    // Vérification
    echo "<div class='alert alert-warning'>";
    echo "<h5><i class='fas fa-check-double me-2'></i>Vérification :</h5>";
    echo "<p class='mb-2'>Je vérifie que le mot de passe fonctionne...</p>";
    
    if (password_verify('admin123', $hash)) {
        echo "<div class='alert alert-success mb-0'>";
        echo "<i class='fas fa-check-circle me-2'></i>";
        echo "<strong>✅ Parfait !</strong> Le mot de passe <code>admin123</code> est correctement configuré.";
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger mb-0'>";
        echo "<i class='fas fa-exclamation-triangle me-2'></i>";
        echo "<strong>❌ Erreur !</strong> Problème de vérification du mot de passe.";
        echo "</div>";
    }
    echo "</div>";
    
    // Boutons d'action
    echo "<div class='d-grid gap-2 mt-4'>";
    echo "<a href='connexion.php' class='btn btn-primary btn-lg'>";
    echo "<i class='fas fa-sign-in-alt me-2'></i>Aller à la page de connexion";
    echo "</a>";
    echo "<a href='login-admin.php' class='btn btn-success btn-lg'>";
    echo "<i class='fas fa-rocket me-2'></i>Connexion automatique Admin";
    echo "</a>";
    echo "</div>";
    
    echo "</div>";
    
    // Informations techniques
    echo "<div class='result-card p-4 mt-4'>";
    echo "<h5><i class='fas fa-info-circle text-info me-2'></i>Informations Techniques</h5>";
    echo "<div class='alert alert-secondary mb-0'>";
    echo "<small>";
    echo "<strong>Hash généré :</strong><br>";
    echo "<code style='word-break: break-all;'>" . htmlspecialchars($hash) . "</code><br><br>";
    echo "<strong>Algorithme :</strong> bcrypt (PASSWORD_DEFAULT)<br>";
    echo "<strong>Status :</strong> Actif<br>";
    echo "<strong>Rôle :</strong> admin";
    echo "</small>";
    echo "</div>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='result-card p-4'>";
    echo "<div class='alert alert-danger'>";
    echo "<h4><i class='fas fa-exclamation-triangle me-2'></i>Erreur</h4>";
    echo "<p><strong>Message :</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<hr>";
    echo "<h5>Solutions :</h5>";
    echo "<ol>";
    echo "<li>Vérifiez que XAMPP MySQL est démarré</li>";
    echo "<li>Vérifiez que la base de données <code>edushare</code> existe</li>";
    echo "<li>Importez le fichier <code>database/edushare.sql</code> dans phpMyAdmin</li>";
    echo "<li>Vérifiez les paramètres de connexion dans <code>config/database.php</code></li>";
    echo "</ol>";
    echo "</div>";
    echo "</div>";
}

echo "</div></div></div>";

// Script pour copier le texte
echo "<script>";
echo "function copyText(id) {";
echo "  const input = document.getElementById(id);";
echo "  input.select();";
echo "  navigator.clipboard.writeText(input.value);";
echo "  const btn = event.target.closest('button');";
echo "  const originalHTML = btn.innerHTML;";
echo "  btn.innerHTML = '<i class=\"fas fa-check\"></i>';";
echo "  setTimeout(() => { btn.innerHTML = originalHTML; }, 1500);";
echo "}";
echo "</script>";

echo "</body></html>";
?>






