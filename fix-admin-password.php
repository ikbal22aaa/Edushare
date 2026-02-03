<?php
/**
 * Correction du Mot de Passe Administrateur
 * Force le mot de passe à 'admin123'
 */

echo "<!DOCTYPE html>";
echo "<html lang='fr'><head>";
echo "<meta charset='UTF-8'>";
echo "<title>Correction Mot de Passe Admin - EduShare</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 2rem; }";
echo ".fix-card { background: white; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 800px; margin: 0 auto; padding: 2rem; }";
echo "</style>";
echo "</head><body>";

echo "<div class='fix-card'>";
echo "<h2 class='mb-4 text-center'><i class='fas fa-wrench text-primary me-2'></i>Correction du Mot de Passe Admin</h2>";

try {
    require_once 'config/config.php';
    $db = getDB();
    
    echo "<div class='alert alert-info'>";
    echo "<i class='fas fa-info-circle me-2'></i>";
    echo "Connexion à la base de données établie...";
    echo "</div>";
    
    // Vérifier si le compte admin existe
    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute(['admin@edushare.dz']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<div class='alert alert-warning'>";
        echo "<i class='fas fa-user me-2'></i>";
        echo "<strong>Compte admin trouvé :</strong><br>";
        echo "Email : " . htmlspecialchars($admin['email']) . "<br>";
        echo "Statut actuel : " . htmlspecialchars($admin['statut']);
        echo "</div>";
        
        // Générer un nouveau hash pour 'admin123'
        $new_password = 'admin123';
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        
        echo "<div class='alert alert-info'>";
        echo "<i class='fas fa-key me-2'></i>";
        echo "Génération d'un nouveau hash pour le mot de passe '<strong>admin123</strong>'...";
        echo "</div>";
        
        // Tester le nouveau hash
        if (password_verify($new_password, $new_hash)) {
            echo "<div class='alert alert-success'>";
            echo "<i class='fas fa-check-circle me-2'></i>";
            echo "✅ Nouveau hash vérifié avec succès";
            echo "</div>";
            
            // Mettre à jour le mot de passe dans la base de données
            $stmt = $db->prepare("UPDATE utilisateur SET mot_de_passe = ?, statut = 'actif' WHERE email = ?");
            $result = $stmt->execute([$new_hash, 'admin@edushare.dz']);
            
            if ($result) {
                echo "<div class='alert alert-success'>";
                echo "<h5><i class='fas fa-check-circle me-2'></i>Mot de passe mis à jour avec succès !</h5>";
                echo "<ul class='mb-0'>";
                echo "<li><strong>Email :</strong> admin@edushare.dz</li>";
                echo "<li><strong>Mot de passe :</strong> admin123</li>";
                echo "<li><strong>Statut :</strong> actif</li>";
                echo "</ul>";
                echo "</div>";
                
                // Test final
                $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ?");
                $stmt->execute(['admin@edushare.dz']);
                $updated_admin = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify('admin123', $updated_admin['mot_de_passe'])) {
                    echo "<div class='alert alert-success'>";
                    echo "<h5><i class='fas fa-check-double me-2'></i>Vérification Finale</h5>";
                    echo "<p class='mb-0'>✅ Le mot de passe 'admin123' fonctionne correctement !</p>";
                    echo "</div>";
                } else {
                    echo "<div class='alert alert-danger'>";
                    echo "<i class='fas fa-exclamation-triangle me-2'></i>";
                    echo "❌ Erreur lors de la vérification finale du mot de passe";
                    echo "</div>";
                }
                
            } else {
                echo "<div class='alert alert-danger'>";
                echo "<i class='fas fa-times-circle me-2'></i>";
                echo "❌ Erreur lors de la mise à jour du mot de passe";
                echo "</div>";
            }
            
        } else {
            echo "<div class='alert alert-danger'>";
            echo "<i class='fas fa-times-circle me-2'></i>";
            echo "❌ Erreur lors de la vérification du nouveau hash";
            echo "</div>";
        }
        
    } else {
        echo "<div class='alert alert-danger'>";
        echo "<h5><i class='fas fa-times-circle me-2'></i>Compte admin non trouvé</h5>";
        echo "<p>Le compte admin@edushare.dz n'existe pas dans la base de données.</p>";
        echo "</div>";
        
        echo "<div class='alert alert-warning'>";
        echo "<h6><i class='fas fa-lightbulb me-2'></i>Solution :</h6>";
        echo "<p class='mb-0'>Exécutez la réparation complète pour créer le compte admin.</p>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<h5><i class='fas fa-exclamation-triangle me-2'></i>Erreur</h5>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
    
    echo "<div class='alert alert-warning'>";
    echo "<h6><i class='fas fa-lightbulb me-2'></i>Solution :</h6>";
    echo "<p class='mb-0'>La base de données n'est probablement pas configurée. Utilisez la réparation complète.</p>";
    echo "</div>";
}

// Boutons d'action
echo "<hr class='my-4'>";
echo "<div class='d-grid gap-2'>";
echo "<a href='connexion.php' class='btn btn-success btn-lg'>";
echo "<i class='fas fa-sign-in-alt me-2'></i>Tester la Connexion";
echo "</a>";
echo "<a href='test-password.php' class='btn btn-info btn-lg'>";
echo "<i class='fas fa-vial me-2'></i>Tester les Mots de Passe";
echo "</a>";
echo "<a href='REPARATION-COMPLETE.php' class='btn btn-primary btn-lg'>";
echo "<i class='fas fa-tools me-2'></i>Réparation Complète";
echo "</a>";
echo "<a href='INDEX-REPARATION.html' class='btn btn-outline-secondary btn-lg'>";
echo "<i class='fas fa-home me-2'></i>Retour à l'Index";
echo "</a>";
echo "</div>";

echo "</div>";
echo "</body></html>";
?>





