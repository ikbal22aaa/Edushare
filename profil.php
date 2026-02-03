<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('connexion.php');
}

$page_title = "Mon profil";
$user = getCurrentUser();
$db = getDB();
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitizeInput($_POST['nom'] ?? '');
    $prenom = sanitizeInput($_POST['prenom'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $universite = sanitizeInput($_POST['universite'] ?? '');
    $specialite = sanitizeInput($_POST['specialite'] ?? '');
    $niveau = sanitizeInput($_POST['niveau'] ?? '');
    $bio = sanitizeInput($_POST['bio'] ?? '');
    
    // Validation
    if (empty($nom) || empty($prenom)) {
        $errors[] = "Le nom et le prénom sont requis";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    }
    
    // Vérifier si l'email existe déjà (pour un autre utilisateur)
    $stmt = $db->prepare("SELECT id FROM utilisateur WHERE email = ? AND id != ?");
    $stmt->execute([$email, $_SESSION['user_id']]);
    if ($stmt->fetch()) {
        $errors[] = "Cet email est déjà utilisé";
    }
    
    // Gestion de l'avatar
    $avatar_name = $user['avatar'];
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['avatar'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_ext, ALLOWED_IMAGE_EXTENSIONS)) {
            if (!file_exists(AVATAR_PATH)) {
                mkdir(AVATAR_PATH, 0777, true);
            }
            
            $avatar_name = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_ext;
            $avatar_path = AVATAR_PATH . $avatar_name;
            
            if (!move_uploaded_file($file['tmp_name'], $avatar_path)) {
                $errors[] = "Erreur lors du téléchargement de l'avatar";
                $avatar_name = $user['avatar'];
            }
        } else {
            $errors[] = "Format d'image non autorisé";
        }
    }
    
    if (empty($errors)) {
        try {
            $stmt = $db->prepare("
                UPDATE utilisateur 
                SET nom = ?, prenom = ?, email = ?, universite = ?, 
                    specialite = ?, niveau = ?, bio = ?, avatar = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $nom, $prenom, $email, $universite, 
                $specialite, $niveau, $bio, $avatar_name,
                $_SESSION['user_id']
            ]);
            
            $_SESSION['user_nom'] = $nom;
            $_SESSION['user_prenom'] = $prenom;
            $_SESSION['user_email'] = $email;
            
            $success = true;
            $user = getCurrentUser(); // Recharger les données
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la mise à jour: " . $e->getMessage();
        }
    }
}

// Statistiques de l'utilisateur
if (isEnseignant()) {
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM ressource WHERE auteur_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_ressources = $stmt->fetch()['total'];
} else {
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM telechargement WHERE utilisateur_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_telechargements = $stmt->fetch()['total'];
}

include 'includes/header.php';
?>

<div class="container py-5">
    
    <div class="row">
        
        <!-- Profile Sidebar -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <img src="<?php echo UPLOADS_URL . 'avatars/' . ($user['avatar'] ?: 'default-avatar.png'); ?>" 
                         class="avatar-xl rounded-circle mb-3" alt="Avatar">
                    <h4 class="mb-1"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></h4>
                    <p class="text-muted mb-2"><?php echo htmlspecialchars($user['email']); ?></p>
                    <span class="badge bg-primary"><?php echo ucfirst($user['role']); ?></span>
                    
                    <hr class="my-3">
                    
                    <div class="row text-center">
                        <?php if (isEnseignant()): ?>
                        <div class="col-6">
                            <h5><?php echo $total_ressources; ?></h5>
                            <small class="text-muted">Ressources</small>
                        </div>
                        <?php else: ?>
                        <div class="col-6">
                            <h5><?php echo $total_telechargements; ?></h5>
                            <small class="text-muted">Téléchargements</small>
                        </div>
                        <?php endif; ?>
                        <div class="col-6">
                            <h5><?php echo formatDate($user['date_inscription']); ?></h5>
                            <small class="text-muted">Membre depuis</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Profile Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>
                        Modifier mon profil
                    </h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Profil mis à jour avec succès
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="avatar" class="form-label">Photo de profil</label>
                            <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nom" name="nom" 
                                       value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="prenom" name="prenom" 
                                       value="<?php echo htmlspecialchars($user['prenom']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="mb-3">Informations académiques</h6>
                        
                        <div class="mb-3">
                            <label for="universite" class="form-label">Université</label>
                            <input type="text" class="form-control" id="universite" name="universite" 
                                   value="<?php echo htmlspecialchars($user['universite']); ?>">
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="specialite" class="form-label">Spécialité</label>
                                <input type="text" class="form-control" id="specialite" name="specialite" 
                                       value="<?php echo htmlspecialchars($user['specialite']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="niveau" class="form-label">Niveau</label>
                                <select class="form-select" id="niveau" name="niveau">
                                    <option value="">Sélectionner...</option>
                                    <option value="L1" <?php echo $user['niveau'] == 'L1' ? 'selected' : ''; ?>>Licence 1</option>
                                    <option value="L2" <?php echo $user['niveau'] == 'L2' ? 'selected' : ''; ?>>Licence 2</option>
                                    <option value="L3" <?php echo $user['niveau'] == 'L3' ? 'selected' : ''; ?>>Licence 3</option>
                                    <option value="M1" <?php echo $user['niveau'] == 'M1' ? 'selected' : ''; ?>>Master 1</option>
                                    <option value="M2" <?php echo $user['niveau'] == 'M2' ? 'selected' : ''; ?>>Master 2</option>
                                    <option value="Doctorat" <?php echo $user['niveau'] == 'Doctorat' ? 'selected' : ''; ?>>Doctorat</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="bio" class="form-label">Biographie</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3" 
                                      maxlength="500"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                            <small class="text-muted">Maximum 500 caractères</small>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Enregistrer les modifications
                            </button>
                            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                                Annuler
                            </a>
                        </div>
                        
                    </form>
                    
                </div>
            </div>
        </div>
        
    </div>
    
</div>

<?php include 'includes/footer.php'; ?>

