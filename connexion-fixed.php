<?php
/**
 * Page de Connexion - EduShare (Version Corrigée)
 * Gestion améliorée des erreurs et diagnostics
 */

// Démarrer la session si pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/config.php';

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';
$debug_info = [];

// Gestion du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    
    // Validation des champs
    if (empty($email) || empty($mot_de_passe)) {
        $error = "Veuillez remplir tous les champs";
    } else {
        try {
            $db = getDB();
            
            // Rechercher l'utilisateur
            $stmt = $db->prepare("SELECT * FROM utilisateur WHERE email = ? AND statut = 'actif'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Vérifier le mot de passe
                if (password_verify($mot_de_passe, $user['mot_de_passe'])) {
                    // Connexion réussie
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nom'] = $user['nom'];
                    $_SESSION['user_prenom'] = $user['prenom'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    // Mettre à jour la dernière connexion
                    $stmt = $db->prepare("UPDATE utilisateur SET derniere_connexion = NOW() WHERE id = ?");
                    $stmt->execute([$user['id']]);
                    
                    // Rediriger selon le rôle
                    switch ($user['role']) {
                        case 'admin':
                            redirect('admin/dashboard.php');
                            break;
                        case 'enseignant':
                            redirect('enseignant/dashboard.php');
                            break;
                        case 'etudiant':
                            redirect('etudiant/dashboard.php');
                            break;
                        default:
                            redirect('index.php');
                    }
                } else {
                    $error = "Mot de passe incorrect";
                    $debug_info[] = "Mot de passe fourni : " . $mot_de_passe;
                    $debug_info[] = "Hash stocké : " . $user['mot_de_passe'];
                }
            } else {
                $error = "Email incorrect ou compte inactif";
                $debug_info[] = "Email recherché : " . $email;
            }
            
        } catch (Exception $e) {
            $error = "Erreur de connexion : " . $e->getMessage();
            $debug_info[] = "Exception : " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-sign-in-alt me-2"></i>Connexion
                    </h3>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo $error; ?>
                        </div>
                        
                        <?php if (!empty($debug_info) && isset($_GET['debug'])): ?>
                            <div class="alert alert-info">
                                <h6><i class="fas fa-bug me-2"></i>Informations de débogage :</h6>
                                <ul class="mb-0">
                                    <?php foreach ($debug_info as $info): ?>
                                        <li><?php echo htmlspecialchars($info); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                       placeholder="votre@email.com" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="mot_de_passe" class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" 
                                       placeholder="••••••••" required>
                            </div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="se_souvenir">
                            <label class="form-check-label" for="se_souvenir">
                                Se souvenir de moi
                            </label>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted mb-2">Connexion rapide pour test :</p>
                        <small class="text-muted">Admin: admin@edushare.dz / admin123</small>
                    </div>
                    
                    <!-- Boutons de diagnostic -->
                    <div class="mt-3 text-center">
                        <a href="debug-connexion.php" class="btn btn-outline-info btn-sm me-2">
                            <i class="fas fa-bug me-1"></i>Diagnostic
                        </a>
                        <a href="?debug=1" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-info-circle me-1"></i>Mode Debug
                        </a>
                    </div>
                    
                </div>
                <div class="card-footer text-center bg-light">
                    <p class="mb-0">
                        Vous n'avez pas de compte ? 
                        <a href="inscription.php" class="text-decoration-none">S'inscrire</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>





