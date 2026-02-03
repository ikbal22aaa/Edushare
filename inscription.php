<?php
require_once 'config/config.php';

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitizeInput($_POST['nom'] ?? '');
    $prenom = sanitizeInput($_POST['prenom'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';
    $role = sanitizeInput($_POST['role'] ?? 'etudiant');
    $universite = sanitizeInput($_POST['universite'] ?? '');
    $specialite = sanitizeInput($_POST['specialite'] ?? '');
    $niveau = sanitizeInput($_POST['niveau'] ?? '');
    
    // Validation
    if (empty($nom)) {
        $errors[] = "Le nom est requis";
    }
    
    if (empty($prenom)) {
        $errors[] = "Le prénom est requis";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    }
    
    if (strlen($mot_de_passe) < PASSWORD_MIN_LENGTH) {
        $errors[] = "Le mot de passe doit contenir au moins " . PASSWORD_MIN_LENGTH . " caractères";
    }
    
    if ($mot_de_passe !== $confirmation) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }
    
    if (!in_array($role, ['etudiant', 'enseignant'])) {
        $errors[] = "Rôle invalide";
    }
    
    // Vérifier si l'email existe déjà
    if (empty($errors)) {
        $db = getDB();
        $stmt = $db->prepare("SELECT id FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Cet email est déjà utilisé";
        }
    }
    
    // Insertion dans la base de données
    if (empty($errors)) {
        $db = getDB();
        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        
        try {
            $stmt = $db->prepare("
                INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, universite, specialite, niveau)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $nom, $prenom, $email, $hashed_password, $role, 
                $universite, $specialite, $niveau
            ]);
            
            $success = true;
            
            // Redirection après 2 secondes
            header("refresh:2;url=connexion.php");
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'inscription: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>Inscription sur EduShare
                    </h3>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Inscription réussie ! Vous allez être redirigé vers la page de connexion...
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
                    
                    <?php if (!$success): ?>
                    <form method="POST" action="">
                        
                        <!-- Type de compte -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Type de compte <span class="text-danger">*</span></label>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="role" id="role_etudiant" value="etudiant" checked>
                                    <label class="btn btn-outline-primary w-100" for="role_etudiant">
                                        <i class="fas fa-user-graduate d-block mb-2" style="font-size: 2rem;"></i>
                                        Étudiant
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="role" id="role_enseignant" value="enseignant">
                                    <label class="btn btn-outline-primary w-100" for="role_enseignant">
                                        <i class="fas fa-chalkboard-teacher d-block mb-2" style="font-size: 2rem;"></i>
                                        Enseignant
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Informations personnelles -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nom" name="nom" 
                                       value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="prenom" name="prenom" 
                                       value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="mot_de_passe" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                                <small class="text-muted">Au moins <?php echo PASSWORD_MIN_LENGTH; ?> caractères</small>
                            </div>
                            <div class="col-md-6">
                                <label for="confirmation" class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="confirmation" name="confirmation" required>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Informations académiques -->
                        <div class="mb-3">
                            <label for="universite" class="form-label">Université</label>
                            <input type="text" class="form-control" id="universite" name="universite" 
                                   value="<?php echo htmlspecialchars($_POST['universite'] ?? ''); ?>" 
                                   placeholder="Université Djillali Liabès de Sidi Bel Abbès">
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="specialite" class="form-label">Spécialité</label>
                                <input type="text" class="form-control" id="specialite" name="specialite" 
                                       value="<?php echo htmlspecialchars($_POST['specialite'] ?? ''); ?>" 
                                       placeholder="Ex: Informatique">
                            </div>
                            <div class="col-md-6">
                                <label for="niveau" class="form-label">Niveau</label>
                                <select class="form-select" id="niveau" name="niveau">
                                    <option value="">Sélectionner...</option>
                                    <option value="L1">Licence 1</option>
                                    <option value="L2">Licence 2</option>
                                    <option value="L3">Licence 3</option>
                                    <option value="M1">Master 1</option>
                                    <option value="M2">Master 2</option>
                                    <option value="Doctorat">Doctorat</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>S'inscrire
                            </button>
                        </div>
                    </form>
                    <?php endif; ?>
                    
                </div>
                <div class="card-footer text-center bg-light">
                    <p class="mb-0">
                        Vous avez déjà un compte ? 
                        <a href="connexion.php" class="text-decoration-none">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

