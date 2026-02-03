<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isEnseignant()) {
    redirect('../connexion.php');
}

$page_title = "Publier une ressource";
$db = getDB();
$errors = [];
$success = false;

// Récupérer les matières et catégories
$matieres = $db->query("SELECT * FROM matiere ORDER BY nom")->fetchAll();
$categories = $db->query("SELECT * FROM categorie ORDER BY nom")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = sanitizeInput($_POST['titre'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $type_ressource = sanitizeInput($_POST['type_ressource'] ?? '');
    $matiere_id = $_POST['matiere_id'] ?? null;
    $niveau = sanitizeInput($_POST['niveau'] ?? '');
    $annee_academique = sanitizeInput($_POST['annee_academique'] ?? '');
    $langue = sanitizeInput($_POST['langue'] ?? 'francais');
    $mots_cles = sanitizeInput($_POST['mots_cles'] ?? '');
    $visibilite = sanitizeInput($_POST['visibilite'] ?? 'public');
    
    // Validation
    if (empty($titre)) {
        $errors[] = "Le titre est requis";
    }
    
    if (empty($description)) {
        $errors[] = "La description est requise";
    }
    
    if (empty($type_ressource)) {
        $errors[] = "Le type de ressource est requis";
    }
    
    // Gestion du fichier
    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['fichier'];
        $file_name = $file['name'];
        $file_size = $file['size'];
        $file_tmp = $file['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Vérifier l'extension
        if (!in_array($file_ext, ALLOWED_EXTENSIONS)) {
            $errors[] = "Extension de fichier non autorisée";
        }
        
        // Vérifier la taille
        if ($file_size > MAX_FILE_SIZE) {
            $errors[] = "Le fichier est trop volumineux (max " . formatFileSize(MAX_FILE_SIZE) . ")";
        }
        
        if (empty($errors)) {
            // Créer le dossier uploads s'il n'existe pas
            if (!file_exists(UPLOAD_PATH)) {
                mkdir(UPLOAD_PATH, 0777, true);
            }
            
            // Générer un nom unique
            $new_file_name = uniqid() . '_' . time() . '.' . $file_ext;
            $file_path = UPLOAD_PATH . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $file_path)) {
                // Insérer dans la base de données
                try {
                    $stmt = $db->prepare("
                        INSERT INTO ressource (titre, description, type_ressource, fichier, 
                                             taille_fichier, extension, matiere_id, auteur_id, 
                                             niveau, annee_academique, langue, mots_cles, visibilite)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    
                    $stmt->execute([
                        $titre, $description, $type_ressource, $new_file_name,
                        $file_size, $file_ext, $matiere_id, $_SESSION['user_id'],
                        $niveau, $annee_academique, $langue, $mots_cles, $visibilite
                    ]);
                    
                    $success = true;
                    
                    // Notification pour l'admin
                    $admin_stmt = $db->query("SELECT id FROM utilisateur WHERE role = 'admin' LIMIT 1");
                    $admin = $admin_stmt->fetch();
                    if ($admin) {
                        createNotification(
                            $admin['id'],
                            'nouvelle_ressource',
                            'Nouvelle ressource à valider',
                            'Une nouvelle ressource "' . $titre . '" a été publiée et attend validation.',
                            'admin/validation-ressources.php'
                        );
                    }
                    
                    header("refresh:2;url=mes-ressources.php");
                } catch (PDOException $e) {
                    $errors[] = "Erreur lors de l'enregistrement: " . $e->getMessage();
                }
            } else {
                $errors[] = "Erreur lors du téléchargement du fichier";
            }
        }
    } else {
        $errors[] = "Veuillez sélectionner un fichier";
    }
}

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        
        <div class="col-md-3 col-lg-2">
            <?php include 'sidebar.php'; ?>
        </div>
        
        <div class="col-md-9 col-lg-10">
            
            <div class="mb-4">
                <h2>Publier une nouvelle ressource</h2>
                <p class="text-muted">Partagez vos supports pédagogiques avec la communauté</p>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    Ressource publiée avec succès ! Elle sera visible après validation par un administrateur.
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
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        
                        <!-- Basic Info -->
                        <h5 class="mb-3">Informations générales</h5>
                        
                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="titre" name="titre" 
                                   value="<?php echo htmlspecialchars($_POST['titre'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="type_ressource" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="type_ressource" name="type_ressource" required>
                                    <option value="">Sélectionner...</option>
                                    <option value="cours">Cours</option>
                                    <option value="exercice">Exercice</option>
                                    <option value="examen">Examen</option>
                                    <option value="td">TD (Travaux Dirigés)</option>
                                    <option value="tp">TP (Travaux Pratiques)</option>
                                    <option value="memoire">Mémoire</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="matiere_id" class="form-label">Matière</label>
                                <select class="form-select" id="matiere_id" name="matiere_id">
                                    <option value="">Sélectionner...</option>
                                    <?php foreach ($matieres as $matiere): ?>
                                    <option value="<?php echo $matiere['id']; ?>">
                                        <?php echo htmlspecialchars($matiere['nom']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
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
                            
                            <div class="col-md-4">
                                <label for="annee_academique" class="form-label">Année académique</label>
                                <input type="text" class="form-control" id="annee_academique" name="annee_academique" 
                                       placeholder="2024-2025">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="langue" class="form-label">Langue</label>
                                <select class="form-select" id="langue" name="langue">
                                    <option value="francais">Français</option>
                                    <option value="arabe">Arabe</option>
                                    <option value="anglais">Anglais</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="mots_cles" class="form-label">Mots-clés</label>
                            <input type="text" class="form-control" id="mots_cles" name="mots_cles" 
                                   placeholder="Séparer par des virgules">
                            <small class="text-muted">Ex: algorithme, programmation, java</small>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- File Upload -->
                        <h5 class="mb-3">Fichier</h5>
                        
                        <div class="mb-3">
                            <label for="fichier" class="form-label">Fichier <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="fichier" name="fichier" required>
                            <small class="text-muted">
                                Formats acceptés: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, ZIP, RAR
                                (Max: <?php echo formatFileSize(MAX_FILE_SIZE); ?>)
                            </small>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Visibility -->
                        <h5 class="mb-3">Visibilité</h5>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibilite" 
                                       id="visibilite_public" value="public" checked>
                                <label class="form-check-label" for="visibilite_public">
                                    <strong>Public</strong> - Visible par tous les utilisateurs
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="visibilite" 
                                       id="visibilite_prive" value="prive">
                                <label class="form-check-label" for="visibilite_prive">
                                    <strong>Privé</strong> - Visible uniquement par vous
                                </label>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Publier la ressource
                            </button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">
                                Annuler
                            </a>
                        </div>
                        
                    </form>
                    
                </div>
            </div>
            <?php endif; ?>
            
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>

