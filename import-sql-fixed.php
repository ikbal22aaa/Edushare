<?php
/**
 * Import Automatique - Base de Données EduShare (Version Corrigée)
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Import SQL Corrigé - EduShare</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 2rem; }";
echo ".import-card { background: white; border-radius: 1.5rem; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 900px; margin: 0 auto; }";
echo ".step { padding: 1rem; margin: 0.5rem 0; border-radius: 0.5rem; border-left: 4px solid; }";
echo ".step-success { background: #d4edda; border-color: #28a745; }";
echo ".step-error { background: #f8d7da; border-color: #dc3545; }";
echo ".step-info { background: #d1ecf1; border-color: #17a2b8; }";
echo ".step-warning { background: #fff3cd; border-color: #ffc107; }";
echo "</style>";
echo "</head><body>";

echo "<div class='import-card'>";
echo "<div class='p-5'>";

echo "<h1 class='text-center mb-4'><i class='fas fa-database text-primary me-3'></i>Import SQL Corrigé</h1>";

// Configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'edushare';
$sql_file = __DIR__ . '/database/edushare_fixed.sql';

// Vérifier que le fichier existe
if (!file_exists($sql_file)) {
    echo "<div class='alert alert-danger'>";
    echo "<h5><i class='fas fa-exclamation-triangle me-2'></i>Erreur</h5>";
    echo "<p>Le fichier SQL n'existe pas : <code>$sql_file</code></p>";
    echo "</div>";
    echo "</div></div></body></html>";
    exit;
}

echo "<div class='step step-info'>";
echo "<h5><i class='fas fa-file me-2'></i>Fichier SQL Détecté</h5>";
echo "<p class='mb-0'>Fichier : <code>" . basename($sql_file) . "</code></p>";
echo "<p class='mb-0'>Taille : " . number_format(filesize($sql_file) / 1024, 2) . " KB</p>";
echo "</div>";

// Connexion MySQL
echo "<div class='step step-info'>";
echo "<h5><i class='fas fa-plug me-2'></i>Connexion au Serveur MySQL</h5>";

try {
    $conn = new mysqli($db_host, $db_user, $db_pass);
    
    if ($conn->connect_error) {
        throw new Exception($conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    echo "<p class='mb-0'><i class='fas fa-check-circle text-success me-2'></i>Connexion réussie à MySQL</p>";
} catch (Exception $e) {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div></div></div></body></html>";
    exit;
}
echo "</div>";

// Lecture du fichier SQL
echo "<div class='step step-info'>";
echo "<h5><i class='fas fa-file-code me-2'></i>Lecture du Fichier SQL</h5>";

$sql_content = file_get_contents($sql_file);

if (!$sql_content) {
    echo "<p class='mb-0'><i class='fas fa-times-circle text-danger me-2'></i>Impossible de lire le fichier</p>";
    echo "</div></div></div></body></html>";
    exit;
}

echo "<p class='mb-0'><i class='fas fa-check-circle text-success me-2'></i>Fichier lu avec succès</p>";
echo "</div>";

// Exécution des requêtes
echo "<div class='step step-info'>";
echo "<h5><i class='fas fa-cogs me-2'></i>Exécution des Requêtes SQL</h5>";

// Compter les requêtes
$query_count = 0;
$success_count = 0;
$error_count = 0;
$errors = [];

// Exécution multi-requêtes
if ($conn->multi_query($sql_content)) {
    do {
        $query_count++;
        
        // Récupérer le résultat
        if ($result = $conn->store_result()) {
            // Si c'est un SELECT, afficher le résultat
            if ($row = $result->fetch_assoc()) {
                if (isset($row['Message'])) {
                    echo "<div class='alert alert-success mt-2'>";
                    echo "<strong>" . htmlspecialchars($row['Message']) . "</strong><br>";
                    if (isset($row['Utilisateurs'])) {
                        echo "Utilisateurs : " . $row['Utilisateurs'] . "<br>";
                        echo "Catégories : " . $row['Categories'] . "<br>";
                        echo "Matières : " . $row['Matieres'] . "<br>";
                        echo "Ressources : " . $row['Ressources'];
                    }
                    echo "</div>";
                }
            }
            $result->free();
        }
        
        // Vérifier les erreurs
        if ($conn->errno) {
            $error_count++;
            $errors[] = $conn->error;
        } else {
            $success_count++;
        }
        
    } while ($conn->more_results() && $conn->next_result());
}

echo "<p><i class='fas fa-check-circle text-success me-2'></i>Requêtes traitées : <strong>$query_count</strong></p>";
echo "<p><i class='fas fa-check text-success me-2'></i>Succès : <strong>$success_count</strong></p>";

if ($error_count > 0) {
    echo "<p><i class='fas fa-exclamation-triangle text-warning me-2'></i>Erreurs : <strong>$error_count</strong></p>";
    echo "<div class='alert alert-warning mt-2'>";
    echo "<strong>Détails des erreurs :</strong><ul class='mb-0'>";
    foreach (array_unique($errors) as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul></div>";
}

echo "</div>";

// Vérification finale
echo "<div class='step step-success'>";
echo "<h5><i class='fas fa-check-double me-2'></i>Vérification Finale</h5>";

// Vérifier les tables
$conn->select_db($db_name);

$tables_required = [
    'utilisateur', 'categorie', 'matiere', 'ressource', 'commentaire',
    'evaluation', 'telechargement', 'collection', 'collection_ressource',
    'favori', 'notification'
];

$tables_found = [];
$result = $conn->query("SHOW TABLES");

while ($row = $result->fetch_array()) {
    $tables_found[] = $row[0];
}

$all_tables_exist = true;
foreach ($tables_required as $table) {
    if (in_array($table, $tables_found)) {
        echo "<p class='mb-0'><i class='fas fa-check text-success me-2'></i>Table <code>$table</code> ✅</p>";
    } else {
        echo "<p class='mb-0'><i class='fas fa-times text-danger me-2'></i>Table <code>$table</code> ❌</p>";
        $all_tables_exist = false;
    }
}

echo "</div>";

// Statistiques
echo "<div class='step step-info'>";
echo "<h5><i class='fas fa-chart-bar me-2'></i>Statistiques de la Base</h5>";

$stats = [
    'Utilisateurs' => 'utilisateur',
    'Catégories' => 'categorie',
    'Matières' => 'matiere',
    'Ressources' => 'ressource',
    'Commentaires' => 'commentaire',
    'Évaluations' => 'evaluation',
    'Favoris' => 'favori',
    'Notifications' => 'notification'
];

echo "<div class='row'>";
foreach ($stats as $label => $table) {
    $result = $conn->query("SELECT COUNT(*) as count FROM $table");
    $count = $result->fetch_assoc()['count'];
    
    echo "<div class='col-md-6 mb-2'>";
    echo "<div class='alert alert-light mb-0'>";
    echo "<strong>$label :</strong> <span class='badge bg-primary'>$count</span>";
    echo "</div>";
    echo "</div>";
}
echo "</div>";

echo "</div>";

// Test connexion admin
echo "<div class='step step-success'>";
echo "<h5><i class='fas fa-user-shield me-2'></i>Test Compte Administrateur</h5>";

$result = $conn->query("SELECT * FROM utilisateur WHERE email = 'admin@edushare.dz'");
$admin = $result->fetch_assoc();

if ($admin) {
    echo "<p><i class='fas fa-check-circle text-success me-2'></i>Compte admin trouvé</p>";
    
    echo "<div class='alert alert-info'>";
    echo "<strong>Informations du compte :</strong><br>";
    echo "Nom : " . htmlspecialchars($admin['nom']) . " " . htmlspecialchars($admin['prenom']) . "<br>";
    echo "Email : " . htmlspecialchars($admin['email']) . "<br>";
    echo "Rôle : " . htmlspecialchars($admin['role']) . "<br>";
    echo "Statut : " . htmlspecialchars($admin['statut']);
    echo "</div>";
    
    // Test du mot de passe
    if (password_verify('admin123', $admin['mot_de_passe'])) {
        echo "<p><i class='fas fa-key text-success me-2'></i>Mot de passe 'admin123' ✅ Correct</p>";
    } else {
        echo "<p><i class='fas fa-key text-danger me-2'></i>Mot de passe 'admin123' ❌ Incorrect</p>";
    }
} else {
    echo "<p><i class='fas fa-times-circle text-danger me-2'></i>Compte admin non trouvé</p>";
}

echo "</div>";

// Résultat final
if ($all_tables_exist && $admin && password_verify('admin123', $admin['mot_de_passe'])) {
    echo "<div class='alert alert-success text-center'>";
    echo "<h3><i class='fas fa-check-circle me-2'></i>Import Réussi !</h3>";
    echo "<p class='mb-0'>La base de données EduShare a été importée avec succès</p>";
    echo "</div>";
} else {
    echo "<div class='alert alert-warning text-center'>";
    echo "<h3><i class='fas fa-exclamation-triangle me-2'></i>Import Partiel</h3>";
    echo "<p class='mb-0'>L'import s'est terminé mais certains éléments peuvent manquer</p>";
    echo "</div>";
}

// Boutons d'action
echo "<div class='d-grid gap-2 mt-4'>";
echo "<a href='connexion.php' class='btn btn-success btn-lg'>";
echo "<i class='fas fa-sign-in-alt me-2'></i>Se Connecter (admin@edushare.dz / admin123)";
echo "</a>";
echo "<a href='index.php' class='btn btn-primary btn-lg'>";
echo "<i class='fas fa-home me-2'></i>Aller à l'Accueil";
echo "</a>";
echo "<a href='debug-connexion.php' class='btn btn-outline-info btn-lg'>";
echo "<i class='fas fa-bug me-2'></i>Diagnostic Complet";
echo "</a>";
echo "</div>";

// Fermeture connexion
$conn->close();

echo "</div>";
echo "</div>";
echo "</body></html>";
?>





