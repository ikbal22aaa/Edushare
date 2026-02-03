<?php
require_once 'config/config.php';

// Si l'utilisateur est connecté, rediriger vers son tableau de bord
if (isLoggedIn()) {
    switch ($_SESSION['user_role']) {
        case 'admin':
            redirect('admin/dashboard.php');
            break;
        case 'enseignant':
            redirect('enseignant/dashboard.php');
            break;
        case 'etudiant':
            redirect('etudiant/dashboard.php');
            break;
    }
}

// Vérifier la base de données et récupérer les ressources
$ressources_populaires = [];
$categories = [];
$total_ressources = 0;
$total_utilisateurs = 0;
$total_telechargements = 0;
$db_error = false;

try {
    $db = getDB();
    
    // Récupérer les ressources populaires
    $stmt = $db->query("
        SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom,
               c.nom as categorie_nom
        FROM ressource r
        LEFT JOIN matiere m ON r.matiere_id = m.id
        LEFT JOIN utilisateur u ON r.auteur_id = u.id
        LEFT JOIN categorie c ON m.categorie_id = c.id
        WHERE r.statut = 'approuve' AND r.visibilite = 'public'
        ORDER BY r.nb_telechargements DESC
        LIMIT 6
    ");
    $ressources_populaires = $stmt->fetchAll();

    // Récupérer les catégories
    $stmt = $db->query("SELECT * FROM categorie ORDER BY ordre_affichage");
    $categories = $stmt->fetchAll();

    // Statistiques
    $stmt = $db->query("SELECT COUNT(*) as total FROM ressource WHERE statut = 'approuve'");
    $total_ressources = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateur WHERE statut = 'actif'");
    $total_utilisateurs = $stmt->fetch()['total'];

    $stmt = $db->query("SELECT SUM(nb_telechargements) as total FROM ressource");
    $total_telechargements = $stmt->fetch()['total'] ?? 0;
    
} catch (PDOException $e) {
    $db_error = true;
    $error_message = $e->getMessage();
    
    // Rediriger vers la page de réparation si la table n'existe pas
    if (strpos($error_message, "doesn't exist") !== false || strpos($error_message, "Base table or view not found") !== false) {
        header('Location: check-and-repair.php');
        exit;
    }
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Bienvenue sur EduShare</h1>
                <p class="lead mb-4">
                    La plateforme collaborative de partage de ressources éducatives pour la communauté universitaire algérienne
                </p>
                <div class="d-flex gap-3">
                    <a href="inscription.php" class="btn btn-light btn-lg">
                        <i class="fas fa-user-plus me-2"></i>S'inscrire
                    </a>
                    <a href="connexion.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <i class="fas fa-graduation-cap" style="font-size: 15rem; opacity: 0.2;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Statistiques -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="fas fa-book-open text-primary mb-3" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold"><?php echo number_format($total_ressources); ?></h3>
                        <p class="text-muted mb-0">Ressources disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="fas fa-users text-success mb-3" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold"><?php echo number_format($total_utilisateurs); ?></h3>
                        <p class="text-muted mb-0">Membres actifs</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="fas fa-download text-info mb-3" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold"><?php echo number_format($total_telechargements); ?></h3>
                        <p class="text-muted mb-0">Téléchargements</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Catégories -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Explorer par catégorie</h2>
        <div class="row g-4">
            <?php foreach ($categories as $categorie): ?>
            <div class="col-md-6 col-lg-4">
                <a href="ressources.php?categorie=<?php echo $categorie['id']; ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100 hover-shadow transition">
                        <div class="card-body text-center p-4">
                            <i class="<?php echo $categorie['icone']; ?> text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title"><?php echo htmlspecialchars($categorie['nom']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($categorie['description']); ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Ressources populaires -->
<?php if (!empty($ressources_populaires)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Ressources les plus populaires</h2>
        <div class="row g-4">
            <?php foreach ($ressources_populaires as $ressource): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow transition">
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <i class="<?php echo getFileIcon($ressource['extension']); ?> me-3" style="font-size: 2rem;"></i>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1">
                                    <a href="ressource-detail.php?id=<?php echo $ressource['id']; ?>" class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($ressource['titre']); ?>
                                    </a>
                                </h5>
                                <small class="text-muted"><?php echo htmlspecialchars($ressource['matiere_nom']); ?></small>
                            </div>
                        </div>
                        <p class="card-text text-muted small">
                            <?php echo mb_substr(htmlspecialchars($ressource['description']), 0, 100) . '...'; ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <span class="badge bg-primary"><?php echo ucfirst($ressource['type_ressource']); ?></span>
                            </div>
                            <div class="text-muted small">
                                <i class="fas fa-star text-warning"></i>
                                <?php echo number_format($ressource['note_moyenne'], 1); ?>
                                <span class="ms-2">
                                    <i class="fas fa-download"></i>
                                    <?php echo $ressource['nb_telechargements']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0">
                        <small class="text-muted">
                            <i class="fas fa-user"></i>
                            <?php echo htmlspecialchars($ressource['auteur_prenom'] . ' ' . $ressource['auteur_nom']); ?>
                        </small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="ressources.php" class="btn btn-primary btn-lg">
                <i class="fas fa-search me-2"></i>Voir toutes les ressources
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Fonctionnalités -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Pourquoi choisir EduShare ?</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 2rem;"></i>
                    </div>
                    <h5>Partage facile</h5>
                    <p class="text-muted">Partagez vos ressources en quelques clics</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-search text-success" style="font-size: 2rem;"></i>
                    </div>
                    <h5>Recherche avancée</h5>
                    <p class="text-muted">Trouvez rapidement ce dont vous avez besoin</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-star text-warning" style="font-size: 2rem;"></i>
                    </div>
                    <h5>Évaluation communautaire</h5>
                    <p class="text-muted">Notez et commentez les ressources</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-lock text-info" style="font-size: 2rem;"></i>
                    </div>
                    <h5>Sécurisé</h5>
                    <p class="text-muted">Vos données sont protégées</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-gradient-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Rejoignez la communauté EduShare dès aujourd'hui</h2>
        <p class="lead mb-4">Partagez vos connaissances et accédez à des milliers de ressources éducatives</p>
        <a href="inscription.php" class="btn btn-light btn-lg">
            <i class="fas fa-user-plus me-2"></i>Créer un compte gratuitement
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

