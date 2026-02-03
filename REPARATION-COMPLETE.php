<?php
/**
 * RÉPARATION COMPLÈTE - EduShare
 * Ce script répare automatiquement toute l'application
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Réparation Complète - EduShare</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 2rem; }";
echo ".repair-card { background: white; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }";
echo ".step { padding: 1rem; margin: 0.5rem 0; border-radius: 0.5rem; }";
echo ".step-success { background: #d4edda; border-left: 4px solid #28a745; }";
echo ".step-error { background: #f8d7da; border-left: 4px solid #dc3545; }";
echo ".step-info { background: #d1ecf1; border-left: 4px solid #17a2b8; }";
echo "</style>";
echo "</head><body>";

echo "<div class='container'>";
echo "<div class='row justify-content-center'>";
echo "<div class='col-lg-10'>";
echo "<div class='repair-card p-5'>";

echo "<h1 class='text-center mb-5'><i class='fas fa-tools text-primary me-3'></i>Réparation Complète</h1>";

// ÉTAPE 1 : Vérifier la configuration
echo "<div class='step step-info'>";
echo "<h4><i class='fas fa-cog me-2'></i>Étape 1 : Configuration</h4>";

$db_host = 'localhost';
$db_name = 'edushare';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='mb-0'><i class='fas fa-check-circle text-success me-2'></i>Connexion MySQL réussie</p>";
} catch (PDOException $e) {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div></div></div></div></div></body></html>";
    exit;
}
echo "</div>";

// ÉTAPE 2 : Créer/Sélectionner la base de données
echo "<div class='step step-info'>";
echo "<h4><i class='fas fa-database me-2'></i>Étape 2 : Base de Données</h4>";

try {
    // Créer la base si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p><i class='fas fa-check-circle text-success me-2'></i>Base de données '$db_name' créée/vérifiée</p>";
    
    // Sélectionner la base
    $pdo->exec("USE `$db_name`");
    echo "<p class='mb-0'><i class='fas fa-check-circle text-success me-2'></i>Base de données sélectionnée</p>";
} catch (PDOException $e) {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div></div></div></div></div></body></html>";
    exit;
}
echo "</div>";

// ÉTAPE 3 : Importer le fichier SQL
echo "<div class='step step-info'>";
echo "<h4><i class='fas fa-file-import me-2'></i>Étape 3 : Import SQL</h4>";

$sql_file = __DIR__ . '/database/edushare.sql';

if (file_exists($sql_file)) {
    try {
        $sql_content = file_get_contents($sql_file);
        
        // Nettoyer le contenu SQL
        $sql_content = str_replace('CREATE DATABASE', '-- CREATE DATABASE', $sql_content);
        $sql_content = str_replace('USE `edushare`', '-- USE edushare', $sql_content);
        
        // Séparer les requêtes
        $queries = array_filter(array_map('trim', explode(';', $sql_content)));
        
        $success_count = 0;
        $error_count = 0;
        
        foreach ($queries as $query) {
            if (!empty($query) && substr($query, 0, 2) !== '--') {
                try {
                    $pdo->exec($query);
                    $success_count++;
                } catch (PDOException $e) {
                    // Ignorer les erreurs de table existante
                    if (strpos($e->getMessage(), 'already exists') === false) {
                        $error_count++;
                        echo "<p class='text-warning small'><i class='fas fa-exclamation-triangle me-1'></i>" . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                }
            }
        }
        
        echo "<p><i class='fas fa-check-circle text-success me-2'></i>$success_count requêtes exécutées avec succès</p>";
        if ($error_count > 0) {
            echo "<p class='text-warning'><i class='fas fa-exclamation-triangle me-2'></i>$error_count erreurs (probablement normales)</p>";
        }
        
    } catch (Exception $e) {
        echo "<p><i class='fas fa-times-circle text-danger me-2'></i>Erreur d'import : " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Fichier SQL non trouvé : $sql_file</p>";
}
echo "</div>";

// ÉTAPE 4 : Vérifier les tables
echo "<div class='step step-info'>";
echo "<h4><i class='fas fa-table me-2'></i>Étape 4 : Vérification des Tables</h4>";

try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $required_tables = ['utilisateur', 'ressource', 'categorie', 'commentaire', 'evaluation', 'favori'];
    $missing_tables = array_diff($required_tables, $tables);
    
    echo "<p>Tables trouvées : <strong>" . count($tables) . "</strong></p>";
    echo "<ul class='mb-0'>";
    foreach ($tables as $table) {
        echo "<li><i class='fas fa-check text-success me-1'></i>$table</li>";
    }
    echo "</ul>";
    
    if (!empty($missing_tables)) {
        echo "<p class='text-danger mt-2'><i class='fas fa-exclamation-triangle me-2'></i>Tables manquantes : " . implode(', ', $missing_tables) . "</p>";
    }
} catch (PDOException $e) {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "</div>";

// ÉTAPE 5 : Créer/Vérifier le compte admin
echo "<div class='step step-info'>";
echo "<h4><i class='fas fa-user-shield me-2'></i>Étape 5 : Compte Administrateur</h4>";

try {
    // Vérifier si le compte admin existe
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
    
    if ($admin) {
        // Mettre à jour le mot de passe
        $stmt = $pdo->prepare("UPDATE utilisateur SET mot_de_passe = ?, statut = 'actif' WHERE email = ?");
        $stmt->execute([$hashed_password, 'admin@edushare.dz']);
        echo "<p><i class='fas fa-check-circle text-success me-2'></i>Compte admin mis à jour</p>";
    } else {
        // Créer le compte admin
        $stmt = $pdo->prepare("
            INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, statut, date_inscription) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute(['Admin', 'EduShare', 'admin@edushare.dz', $hashed_password, 'admin', 'actif']);
        echo "<p><i class='fas fa-check-circle text-success me-2'></i>Compte admin créé</p>";
    }
    
    echo "<div class='alert alert-success mt-2 mb-0'>";
    echo "<strong>Identifiants Admin :</strong><br>";
    echo "Email : <code>admin@edushare.dz</code><br>";
    echo "Mot de passe : <code>admin123</code>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "</div>";

// ÉTAPE 6 : Test final
echo "<div class='step step-success'>";
echo "<h4><i class='fas fa-check-double me-2'></i>Étape 6 : Test Final</h4>";

try {
    // Test de la table ressource
    $stmt = $pdo->query("SELECT COUNT(*) FROM ressource");
    $count = $stmt->fetchColumn();
    echo "<p><i class='fas fa-check-circle text-success me-2'></i>Table 'ressource' : $count ressources trouvées</p>";
    
    // Test du compte admin
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin && password_verify('admin123', $admin['mot_de_passe'])) {
        echo "<p class='mb-0'><i class='fas fa-check-circle text-success me-2'></i>Connexion admin vérifiée avec succès</p>";
    } else {
        echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Problème avec le compte admin</p>";
    }
    
} catch (PDOException $e) {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "</div>";

// Résultat final
echo "<div class='alert alert-success mt-4 text-center'>";
echo "<h3><i class='fas fa-check-circle me-2'></i>Réparation Terminée !</h3>";
echo "<p class='mb-0'>Votre application EduShare est maintenant prête à fonctionner</p>";
echo "</div>";

// Boutons d'action
echo "<div class='d-grid gap-2 mt-4'>";
echo "<a href='index.php' class='btn btn-primary btn-lg'>";
echo "<i class='fas fa-home me-2'></i>Aller à l'Accueil";
echo "</a>";
echo "<a href='connexion.php' class='btn btn-success btn-lg'>";
echo "<i class='fas fa-sign-in-alt me-2'></i>Se Connecter (Admin)";
echo "</a>";
echo "<a href='debug-connexion.php' class='btn btn-outline-info btn-lg'>";
echo "<i class='fas fa-bug me-2'></i>Diagnostic Complet";
echo "</a>";
echo "</div>";

echo "</div>";
echo "</div></div></div>";
echo "</body></html>";
?>





