<?php
/**
 * Diagnostic de Connexion - EduShare
 * Ce script diagnostique les problèmes de connexion
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Diagnostic Connexion - EduShare</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 2rem; }";
echo ".result-card { background: white; border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }";
echo "</style>";
echo "</head><body>";
echo "<div class='container'>";
echo "<div class='row justify-content-center'>";
echo "<div class='col-lg-10'>";

echo "<div class='result-card p-4'>";
echo "<h2 class='mb-4 text-center'><i class='fas fa-bug text-primary me-2'></i>Diagnostic de Connexion</h2>";

// Test 1: Vérifier les fichiers de configuration
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-cog me-2'></i>Test 1: Fichiers de Configuration</h5>";

$config_files = [
    'config/config.php' => 'Configuration principale',
    'config/database.php' => 'Configuration base de données',
    'includes/header.php' => 'Header',
    'includes/footer.php' => 'Footer'
];

foreach ($config_files as $file => $description) {
    if (file_exists($file)) {
        echo "<div class='alert alert-success'>";
        echo "<i class='fas fa-check-circle me-2'></i>";
        echo "<strong>$description:</strong> <code>$file</code> ✅";
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger'>";
        echo "<i class='fas fa-times-circle me-2'></i>";
        echo "<strong>$description:</strong> <code>$file</code> ❌ MANQUANT";
        echo "</div>";
    }
}

// Test 2: Vérifier la connexion à la base de données
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-database me-2'></i>Test 2: Connexion Base de Données</h5>";

try {
    require_once 'config/config.php';
    $db = getDB();
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>";
    echo "Connexion à la base de données réussie ✅";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur de connexion : " . htmlspecialchars($e->getMessage()) . " ❌";
    echo "</div>";
}

// Test 3: Vérifier les tables
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-table me-2'></i>Test 3: Tables de la Base de Données</h5>";

try {
    $db = getDB();
    $stmt = $db->prepare("SHOW TABLES");
    $stmt->execute();
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<div class='alert alert-info'>";
    echo "<i class='fas fa-info-circle me-2'></i>";
    echo "Tables trouvées : " . count($tables);
    echo "</div>";
    
    foreach ($tables as $table) {
        echo "<div class='alert alert-success'>";
        echo "<i class='fas fa-table me-2'></i>";
        echo "Table : <code>$table</code> ✅";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur : " . htmlspecialchars($e->getMessage()) . " ❌";
    echo "</div>";
}

// Test 4: Vérifier le compte admin
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-user-shield me-2'></i>Test 4: Compte Administrateur</h5>";

try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<div class='alert alert-success'>";
        echo "<i class='fas fa-check-circle me-2'></i>";
        echo "Compte admin trouvé ✅";
        echo "</div>";
        
        echo "<div class='alert alert-info'>";
        echo "<strong>Détails du compte :</strong><br>";
        echo "Nom : " . htmlspecialchars($admin['nom']) . "<br>";
        echo "Prénom : " . htmlspecialchars($admin['prenom']) . "<br>";
        echo "Email : " . htmlspecialchars($admin['email']) . "<br>";
        echo "Rôle : " . htmlspecialchars($admin['role']) . "<br>";
        echo "Statut : " . htmlspecialchars($admin['statut']) . "<br>";
        echo "</div>";
        
        // Test du mot de passe
        if (password_verify('admin123', $admin['mot_de_passe'])) {
            echo "<div class='alert alert-success'>";
            echo "<i class='fas fa-key me-2'></i>";
            echo "Mot de passe 'admin123' correct ✅";
            echo "</div>";
        } else {
            echo "<div class='alert alert-danger'>";
            echo "<i class='fas fa-key me-2'></i>";
            echo "Mot de passe 'admin123' incorrect ❌";
            echo "</div>";
        }
        
    } else {
        echo "<div class='alert alert-danger'>";
        echo "<i class='fas fa-times-circle me-2'></i>";
        echo "Compte admin non trouvé ❌";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur : " . htmlspecialchars($e->getMessage()) . " ❌";
    echo "</div>";
}

// Test 5: Vérifier les sessions PHP
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-session me-2'></i>Test 5: Sessions PHP</h5>";

if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>";
    echo "Sessions PHP actives ✅";
    echo "</div>";
} else {
    echo "<div class='alert alert-warning'>";
    echo "<i class='fas fa-exclamation-triangle me-2'></i>";
    echo "Sessions PHP non initialisées ⚠️";
    echo "</div>";
}

// Test 6: Vérifier les fonctions de redirection
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-arrow-right me-2'></i>Test 6: Fonctions de Redirection</h5>";

if (function_exists('redirect')) {
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>";
    echo "Fonction redirect() disponible ✅";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Fonction redirect() manquante ❌";
    echo "</div>";
}

// Test 7: Simuler une connexion
echo "<div class='mb-4'>";
echo "<h5><i class='fas fa-sign-in-alt me-2'></i>Test 7: Simulation de Connexion</h5>";

try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ? AND statut = 'actif'");
    $stmt->execute(['admin@edushare.dz']);
    $user = $stmt->fetch();
    
    if ($user && password_verify('admin123', $user['mot_de_passe'])) {
        echo "<div class='alert alert-success'>";
        echo "<i class='fas fa-check-circle me-2'></i>";
        echo "Simulation de connexion réussie ✅";
        echo "</div>";
        
        echo "<div class='alert alert-info'>";
        echo "L'utilisateur serait redirigé vers : ";
        switch ($user['role']) {
            case 'admin':
                echo "<code>admin/dashboard.php</code>";
                break;
            case 'enseignant':
                echo "<code>enseignant/dashboard.php</code>";
                break;
            case 'etudiant':
                echo "<code>etudiant/dashboard.php</code>";
                break;
        }
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger'>";
        echo "<i class='fas fa-times-circle me-2'></i>";
        echo "Simulation de connexion échouée ❌";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>";
    echo "Erreur de simulation : " . htmlspecialchars($e->getMessage()) . " ❌";
    echo "</div>";
}

// Recommandations
echo "<div class='alert alert-warning'>";
echo "<h5><i class='fas fa-lightbulb me-2'></i>Recommandations</h5>";
echo "<ol>";
echo "<li>Si la base de données est vide → Exécuter <code>import-database.php</code></li>";
echo "<li>Si le compte admin n'existe pas → Exécuter <code>create-admin-account.php</code></li>";
echo "<li>Si les sessions ne fonctionnent pas → Vérifier la configuration PHP</li>";
echo "<li>Si les redirections échouent → Vérifier les URLs dans config.php</li>";
echo "</ol>";
echo "</div>";

// Boutons d'action
echo "<div class='d-grid gap-2 mt-4'>";
echo "<a href='import-database.php' class='btn btn-primary btn-lg'>";
echo "<i class='fas fa-database me-2'></i>Importer la Base de Données";
echo "</a>";
echo "<a href='create-admin-account.php' class='btn btn-success btn-lg'>";
echo "<i class='fas fa-user-plus me-2'></i>Créer le Compte Admin";
echo "</a>";
echo "<a href='connexion.php' class='btn btn-outline-primary btn-lg'>";
echo "<i class='fas fa-sign-in-alt me-2'></i>Tester la Connexion";
echo "</a>";
echo "</div>";

echo "</div>";
echo "</div></div></div>";
echo "</body></html>";
?>





