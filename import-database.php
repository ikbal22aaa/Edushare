<?php
/**
 * Import Automatique de la Base de Données - EduShare
 * Ce script importe automatiquement le fichier SQL
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Import Base de Données - EduShare</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 2rem; }";
echo ".result-card { background: white; border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }";
echo ".progress { height: 25px; }";
echo ".progress-bar { font-size: 14px; line-height: 25px; }";
echo "</style>";
echo "</head><body>";
echo "<div class='container'>";
echo "<div class='row justify-content-center'>";
echo "<div class='col-lg-8'>";

// Configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "edushare";
$sql_file = "database/edushare.sql";

echo "<div class='result-card p-4'>";
echo "<h2 class='mb-4 text-center'><i class='fas fa-database text-primary me-2'></i>Import Base de Données</h2>";

// Étape 1: Vérifier le fichier SQL
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-file-code me-2'></i>Étape 1: Vérification du fichier SQL</h5>";

if (file_exists($sql_file)) {
    $file_size = filesize($sql_file);
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>";
    echo "Fichier trouvé : <code>$sql_file</code> (" . number_format($file_size) . " octets)";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-exclamation-triangle me-2'></i>";
    echo "Fichier non trouvé : <code>$sql_file</code>";
    echo "</div>";
    echo "</div></div></div></div></body></html>";
    exit;
}

// Étape 2: Connexion à MySQL
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-plug me-2'></i>Étape 2: Connexion à MySQL</h5>";

try {
    $conn = new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>";
    echo "Connexion à MySQL réussie";
    echo "</div>";
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());
    echo "</div>";
    echo "</div></div></div></div></body></html>";
    exit;
}

// Étape 3: Créer la base de données
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-plus-circle me-2'></i>Étape 3: Création de la base de données</h5>";

try {
    // Supprimer l'ancienne base si elle existe
    $conn->exec("DROP DATABASE IF EXISTS `$dbname`");
    
    // Créer la nouvelle base
    $conn->exec("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>";
    echo "Base de données <code>$dbname</code> créée avec succès";
    echo "</div>";
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur lors de la création : " . htmlspecialchars($e->getMessage());
    echo "</div>";
    echo "</div></div></div></div></body></html>";
    exit;
}

// Étape 4: Import du fichier SQL
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-upload me-2'></i>Étape 4: Import du fichier SQL</h5>";

try {
    // Lire le fichier SQL
    $sql_content = file_get_contents($sql_file);
    
    if ($sql_content === false) {
        throw new Exception("Impossible de lire le fichier SQL");
    }
    
    // Sélectionner la base de données
    $conn->exec("USE `$dbname`");
    
    // Diviser le contenu en requêtes individuelles
    $queries = explode(';', $sql_content);
    $total_queries = count($queries);
    $executed_queries = 0;
    
    echo "<div class='progress mb-3'>";
    echo "<div class='progress-bar progress-bar-striped progress-bar-animated' role='progressbar' style='width: 0%' id='progress-bar'>0%</div>";
    echo "</div>";
    
    foreach ($queries as $query) {
        $query = trim($query);
        
        if (!empty($query) && !preg_match('/^--/', $query)) {
            try {
                $conn->exec($query);
                $executed_queries++;
                
                // Mettre à jour la barre de progression
                $progress = round(($executed_queries / $total_queries) * 100);
                echo "<script>document.getElementById('progress-bar').style.width = '$progress%'; document.getElementById('progress-bar').textContent = '$progress%';</script>";
                
            } catch (PDOException $e) {
                // Ignorer les erreurs de requêtes vides ou commentaires
                if (!empty(trim($query))) {
                    echo "<div class='alert alert-warning'>";
                    echo "<i class='fas fa-exclamation-triangle me-2'></i>";
                    echo "Requête ignorée : " . htmlspecialchars(substr($query, 0, 50)) . "...";
                    echo "</div>";
                }
            }
        }
    }
    
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>";
    echo "Import terminé : $executed_queries requêtes exécutées";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur lors de l'import : " . htmlspecialchars($e->getMessage());
    echo "</div>";
}

// Étape 5: Vérification
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-search me-2'></i>Étape 5: Vérification</h5>";

try {
    // Vérifier les tables créées
    $stmt = $conn->prepare("SHOW TABLES");
    $stmt->execute();
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<div class='alert alert-info'>";
    echo "<i class='fas fa-table me-2'></i>";
    echo "Tables créées : " . count($tables) . " (" . implode(', ', $tables) . ")";
    echo "</div>";
    
    // Vérifier le compte admin
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<div class='alert alert-success'>";
        echo "<i class='fas fa-user-shield me-2'></i>";
        echo "Compte admin trouvé : " . $admin['prenom'] . " " . $admin['nom'];
        echo "</div>";
    } else {
        echo "<div class='alert alert-warning'>";
        echo "<i class='fas fa-user-times me-2'></i>";
        echo "Compte admin non trouvé";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur de vérification : " . htmlspecialchars($e->getMessage());
    echo "</div>";
}

// Résultat final
echo "<div class='alert alert-success'>";
echo "<h4 class='mb-3'><i class='fas fa-check-double me-2'></i>Import Réussi !</h4>";
echo "<p class='mb-3'>La base de données EduShare a été importée avec succès.</p>";
echo "<div class='row'>";
echo "<div class='col-md-6'>";
echo "<strong>📧 Email Admin :</strong><br>";
echo "<code>admin@edushare.dz</code>";
echo "</div>";
echo "<div class='col-md-6'>";
echo "<strong>🔑 Mot de passe :</strong><br>";
echo "<code>admin123</code>";
echo "</div>";
echo "</div>";
echo "</div>";

// Boutons d'action
echo "<div class='d-grid gap-2 mt-4'>";
echo "<a href='create-admin-account.php' class='btn btn-primary btn-lg'>";
echo "<i class='fas fa-user-plus me-2'></i>Configurer le Compte Admin";
echo "</a>";
echo "<a href='login-admin.php' class='btn btn-success btn-lg'>";
echo "<i class='fas fa-rocket me-2'></i>Connexion Automatique";
echo "</a>";
echo "<a href='connexion.php' class='btn btn-outline-primary btn-lg'>";
echo "<i class='fas fa-sign-in-alt me-2'></i>Page de Connexion";
echo "</a>";
echo "</div>";

echo "</div>";
echo "</div></div></div>";
echo "</body></html>";
?>





