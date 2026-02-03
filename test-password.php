<?php
/**
 * Test de Vérification du Mot de Passe
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<title>Test Mot de Passe - EduShare</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 2rem; }";
echo ".test-card { background: white; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 800px; margin: 0 auto; padding: 2rem; }";
echo "</style>";
echo "</head><body>";

echo "<div class='test-card'>";
echo "<h2 class='mb-4'><i class='fas fa-key text-primary me-2'></i>Test de Mot de Passe</h2>";

// Hash stocké dans la base de données
$stored_hash = '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm';

// Mots de passe à tester
$passwords_to_test = ['admin123', 'password', 'admin', 'Password', 'Admin123'];

echo "<div class='alert alert-info'>";
echo "<strong>Hash stocké dans la base :</strong><br>";
echo "<code>" . htmlspecialchars($stored_hash) . "</code>";
echo "</div>";

echo "<h5 class='mt-4 mb-3'>Tests de vérification :</h5>";

foreach ($passwords_to_test as $password) {
    $is_valid = password_verify($password, $stored_hash);
    
    if ($is_valid) {
        echo "<div class='alert alert-success'>";
        echo "<i class='fas fa-check-circle me-2'></i>";
        echo "✅ Le mot de passe '<strong>$password</strong>' est CORRECT";
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger'>";
        echo "<i class='fas fa-times-circle me-2'></i>";
        echo "❌ Le mot de passe '<strong>$password</strong>' est INCORRECT";
        echo "</div>";
    }
}

// Générer un nouveau hash correct
echo "<hr class='my-4'>";
echo "<h5 class='mb-3'>Nouveau Hash pour 'admin123' :</h5>";

$new_hash = password_hash('admin123', PASSWORD_DEFAULT);
echo "<div class='alert alert-warning'>";
echo "<strong>Nouveau hash généré :</strong><br>";
echo "<code>" . htmlspecialchars($new_hash) . "</code>";
echo "</div>";

// Test du nouveau hash
$test_new = password_verify('admin123', $new_hash);
echo "<div class='alert alert-" . ($test_new ? 'success' : 'danger') . "'>";
echo "<i class='fas fa-" . ($test_new ? 'check' : 'times') . "-circle me-2'></i>";
echo ($test_new ? '✅ Le nouveau hash fonctionne correctement' : '❌ Le nouveau hash ne fonctionne pas');
echo "</div>";

// Test de connexion à la base de données
echo "<hr class='my-4'>";
echo "<h5 class='mb-3'>Test de Connexion à la Base :</h5>";

try {
    require_once 'config/config.php';
    $db = getDB();
    
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-check-circle me-2'></i>Connexion à la base de données réussie";
    echo "</div>";
    
    // Vérifier le compte admin
    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<div class='alert alert-info'>";
        echo "<h6>Compte Admin trouvé :</h6>";
        echo "<ul class='mb-0'>";
        echo "<li><strong>Email :</strong> " . htmlspecialchars($admin['email']) . "</li>";
        echo "<li><strong>Nom :</strong> " . htmlspecialchars($admin['nom']) . "</li>";
        echo "<li><strong>Prénom :</strong> " . htmlspecialchars($admin['prenom']) . "</li>";
        echo "<li><strong>Rôle :</strong> " . htmlspecialchars($admin['role']) . "</li>";
        echo "<li><strong>Statut :</strong> " . htmlspecialchars($admin['statut']) . "</li>";
        echo "<li><strong>Hash actuel :</strong> <code>" . htmlspecialchars($admin['mot_de_passe']) . "</code></li>";
        echo "</ul>";
        echo "</div>";
        
        // Tester tous les mots de passe avec le hash de la base
        echo "<h6 class='mt-3'>Test avec le hash de la base de données :</h6>";
        
        foreach ($passwords_to_test as $password) {
            $is_valid = password_verify($password, $admin['mot_de_passe']);
            
            if ($is_valid) {
                echo "<div class='alert alert-success'>";
                echo "<i class='fas fa-check-circle me-2'></i>";
                echo "✅ Le mot de passe '<strong>$password</strong>' fonctionne";
                echo "</div>";
            } else {
                echo "<div class='alert alert-danger'>";
                echo "<i class='fas fa-times-circle me-2'></i>";
                echo "❌ Le mot de passe '<strong>$password</strong>' ne fonctionne pas";
                echo "</div>";
            }
        }
        
    } else {
        echo "<div class='alert alert-danger'>";
        echo "<i class='fas fa-times-circle me-2'></i>Compte admin NON TROUVÉ";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-times-circle me-2'></i>Erreur : " . htmlspecialchars($e->getMessage());
    echo "</div>";
}

// Bouton de réparation
echo "<hr class='my-4'>";
echo "<div class='d-grid gap-2'>";
echo "<a href='fix-admin-password.php' class='btn btn-primary btn-lg'>";
echo "<i class='fas fa-wrench me-2'></i>Corriger le Mot de Passe Admin";
echo "</a>";
echo "<a href='REPARATION-COMPLETE.php' class='btn btn-success btn-lg'>";
echo "<i class='fas fa-tools me-2'></i>Réparation Complète";
echo "</a>";
echo "</div>";

echo "</div>";
echo "</body></html>";
?>





