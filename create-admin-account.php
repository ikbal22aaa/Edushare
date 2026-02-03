<?php
/**
 * Création du Compte Admin - EduShare
 * Ce script crée le compte administrateur dans la base de données
 */

// Vérifier si la base de données existe et créer le compte admin
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "edushare";

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Création Compte Admin - EduShare</title>";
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
    // Connexion à MySQL
    $conn = new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Vérifier si la base de données existe
    $stmt = $conn->prepare("SHOW DATABASES LIKE ?");
    $stmt->execute([$dbname]);
    $db_exists = $stmt->fetch();
    
    if (!$db_exists) {
        // Créer la base de données
        $conn->exec("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4><i class='fas fa-database me-2'></i>Base de données créée !</h4>";
        echo "<p class='mb-0'>La base de données <strong>$dbname</strong> a été créée avec succès.</p>";
        echo "</div>";
        echo "</div>";
    } else {
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-info'>";
        echo "<h4><i class='fas fa-check-circle me-2'></i>Base de données existante</h4>";
        echo "<p class='mb-0'>La base de données <strong>$dbname</strong> existe déjà.</p>";
        echo "</div>";
        echo "</div>";
    }
    
    // Sélectionner la base de données
    $conn->exec("USE `$dbname`");
    
    // Vérifier si la table utilisateur existe
    $stmt = $conn->prepare("SHOW TABLES LIKE 'utilisateur'");
    $stmt->execute();
    $table_exists = $stmt->fetch();
    
    if (!$table_exists) {
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-warning'>";
        echo "<h4><i class='fas fa-exclamation-triangle me-2'></i>Table manquante</h4>";
        echo "<p>La table <code>utilisateur</code> n'existe pas. Vous devez importer le fichier SQL complet.</p>";
        echo "<div class='mt-3'>";
        echo "<h5>Solution :</h5>";
        echo "<ol>";
        echo "<li>Allez dans <strong>phpMyAdmin</strong></li>";
        echo "<li>Sélectionnez la base <code>$dbname</code></li>";
        echo "<li>Cliquez sur <strong>Importer</strong></li>";
        echo "<li>Choisissez le fichier <code>database/edushare.sql</code></li>";
        echo "<li>Cliquez sur <strong>Exécuter</strong></li>";
        echo "</ol>";
        echo "</div>";
        echo "<a href='http://localhost/phpmyadmin' class='btn btn-primary mt-3' target='_blank'>";
        echo "<i class='fas fa-external-link-alt me-2'></i>Ouvrir phpMyAdmin";
        echo "</a>";
        echo "</div>";
        echo "</div>";
        
        // Créer la table utilisateur de base
        $create_table_sql = "
        CREATE TABLE IF NOT EXISTS `utilisateur` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nom` varchar(100) NOT NULL,
            `prenom` varchar(100) NOT NULL,
            `email` varchar(255) NOT NULL UNIQUE,
            `mot_de_passe` varchar(255) NOT NULL,
            `role` enum('admin','enseignant','etudiant') NOT NULL DEFAULT 'etudiant',
            `statut` enum('actif','inactif','suspendu') NOT NULL DEFAULT 'actif',
            `date_inscription` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `derniere_connexion` timestamp NULL DEFAULT NULL,
            `avatar` varchar(255) DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        
        $conn->exec($create_table_sql);
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4><i class='fas fa-table me-2'></i>Table créée !</h4>";
        echo "<p class='mb-0'>La table <code>utilisateur</code> a été créée avec une structure de base.</p>";
        echo "</div>";
        echo "</div>";
    }
    
    // Vérifier si le compte admin existe déjà
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin_exists = $stmt->fetch();
    
    if ($admin_exists) {
        // Mettre à jour le mot de passe
        $new_password = 'admin123';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("UPDATE utilisateur SET mot_de_passe = ?, statut = 'actif' WHERE email = ?");
        $stmt->execute([$hashed_password, 'admin@edushare.dz']);
        
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4><i class='fas fa-user-edit me-2'></i>Compte Admin Mis à Jour !</h4>";
        echo "<p class='mb-0'>Le mot de passe du compte admin a été mis à jour avec succès.</p>";
        echo "</div>";
        echo "</div>";
    } else {
        // Créer le compte admin
        $new_password = 'admin123';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut, date_inscription) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute(['Admin', 'EduShare', 'admin@edushare.dz', $hashed_password, 'admin', 'actif']);
        
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4><i class='fas fa-user-plus me-2'></i>Compte Admin Créé !</h4>";
        echo "<p class='mb-0'>Le compte administrateur a été créé avec succès.</p>";
        echo "</div>";
        echo "</div>";
    }
    
    // Vérifier que le compte fonctionne
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify('admin123', $admin['mot_de_passe'])) {
        echo "<div class='result-card p-4 mb-4'>";
        echo "<h3 class='mb-4 text-success'><i class='fas fa-check-circle me-2'></i>Configuration Réussie !</h3>";
        
        echo "<div class='alert alert-success'>";
        echo "<h5 class='mb-3'>✅ Compte Admin Configuré Correctement</h5>";
        echo "<div class='row'>";
        echo "<div class='col-md-6'>";
        echo "<strong>📧 Email :</strong><br>";
        echo "<code class='fs-5'>admin@edushare.dz</code>";
        echo "</div>";
        echo "<div class='col-md-6'>";
        echo "<strong>🔑 Mot de passe :</strong><br>";
        echo "<code class='fs-5'>admin123</code>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
        
        // Boutons d'action
        echo "<div class='d-grid gap-2 mt-4'>";
        echo "<a href='login-admin.php' class='btn btn-success btn-lg'>";
        echo "<i class='fas fa-rocket me-2'></i>Connexion Automatique Admin";
        echo "</a>";
        echo "<a href='connexion.php' class='btn btn-primary btn-lg'>";
        echo "<i class='fas fa-sign-in-alt me-2'></i>Page de Connexion";
        echo "</a>";
        echo "<a href='acces-rapide.html' class='btn btn-outline-primary btn-lg'>";
        echo "<i class='fas fa-tachometer-alt me-2'></i>Interface d'Accès Rapide";
        echo "</a>";
        echo "</div>";
        
        echo "</div>";
        
    } else {
        echo "<div class='result-card p-4 mb-4'>";
        echo "<div class='alert alert-danger'>";
        echo "<h4><i class='fas fa-exclamation-triangle me-2'></i>Erreur de Vérification</h4>";
        echo "<p>Le compte a été créé mais la vérification du mot de passe a échoué.</p>";
        echo "</div>";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div class='result-card p-4'>";
    echo "<div class='alert alert-danger'>";
    echo "<h4><i class='fas fa-exclamation-triangle me-2'></i>Erreur de Connexion</h4>";
    echo "<p><strong>Message :</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<hr>";
    echo "<h5>Solutions :</h5>";
    echo "<ol>";
    echo "<li>Vérifiez que XAMPP MySQL est démarré</li>";
    echo "<li>Vérifiez que MySQL fonctionne sur le port 3306</li>";
    echo "<li>Vérifiez les paramètres de connexion</li>";
    echo "</ol>";
    echo "<a href='http://localhost/phpmyadmin' class='btn btn-primary mt-3' target='_blank'>";
    echo "<i class='fas fa-external-link-alt me-2'></i>Ouvrir phpMyAdmin";
    echo "</a>";
    echo "</div>";
    echo "</div>";
}

echo "</div></div></div>";
echo "</body></html>";
?>





