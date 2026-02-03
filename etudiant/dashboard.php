<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isEtudiant()) {
    redirect('../connexion.php');
}

$page_title = "Tableau de bord - Étudiant";
$user = getCurrentUser();
$db = getDB();

// Statistiques de l'étudiant
$stmt = $db->prepare("SELECT COUNT(*) as total FROM telechargement WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_telechargements = $stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COUNT(*) as total FROM favori WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_favoris = $stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COUNT(*) as total FROM collection WHERE createur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_collections = $stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COUNT(*) as total FROM evaluation WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_evaluations = $stmt->fetch()['total'];

// Ressources récemment téléchargées
$stmt = $db->prepare("
    SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom,
           t.date_telechargement
    FROM telechargement t
    JOIN ressource r ON t.ressource_id = r.id
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE t.utilisateur_id = ?
    ORDER BY t.date_telechargement DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$telechargements_recents = $stmt->fetchAll();

// Ressources recommandées
$stmt = $db->query("
    SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE r.statut = 'approuve' AND r.visibilite = 'public'
    ORDER BY r.note_moyenne DESC, r.nb_telechargements DESC
    LIMIT 6
");
$ressources_recommandees = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2">
            <?php include 'sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            
            <!-- Welcome Section -->
            <div class="mb-4">
                <h2 class="mb-2">Bienvenue, <?php echo htmlspecialchars($user['prenom']); ?> !</h2>
                <p class="text-muted">Voici un aperçu de votre activité sur EduShare</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card primary border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Téléchargements</p>
                                    <h3 class="mb-0"><?php echo $total_telechargements; ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 rounded p-3">
                                    <i class="fas fa-download text-primary fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card danger border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Favoris</p>
                                    <h3 class="mb-0"><?php echo $total_favoris; ?></h3>
                                </div>
                                <div class="bg-danger bg-opacity-10 rounded p-3">
                                    <i class="fas fa-heart text-danger fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card warning border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Collections</p>
                                    <h3 class="mb-0"><?php echo $total_collections; ?></h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 rounded p-3">
                                    <i class="fas fa-folder text-warning fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card success border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Évaluations</p>
                                    <h3 class="mb-0"><?php echo $total_evaluations; ?></h3>
                                </div>
                                <div class="bg-success bg-opacity-10 rounded p-3">
                                    <i class="fas fa-star text-success fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                
                <!-- Recent Downloads -->
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">
                                <i class="fas fa-history me-2"></i>
                                Téléchargements récents
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($telechargements_recents)): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>Aucun téléchargement récent</p>
                                </div>
                            <?php else: ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($telechargements_recents as $tele): ?>
                                    <a href="../ressource-detail.php?id=<?php echo $tele['id']; ?>" 
                                       class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($tele['titre']); ?></h6>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars($tele['matiere_nom']); ?> - 
                                                    <?php echo htmlspecialchars($tele['auteur_prenom'] . ' ' . $tele['auteur_nom']); ?>
                                                </small>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo timeAgo($tele['date_telechargement']); ?>
                                            </small>
                                        </div>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="mes-telechargements.php" class="btn btn-sm btn-outline-primary">
                                        Voir tout
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Recommended Resources -->
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">
                                <i class="fas fa-fire me-2"></i>
                                Ressources populaires
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <?php foreach (array_slice($ressources_recommandees, 0, 5) as $res): ?>
                                <a href="../ressource-detail.php?id=<?php echo $res['id']; ?>" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($res['titre']); ?></h6>
                                            <small class="text-muted">
                                                <?php echo htmlspecialchars($res['matiere_nom']); ?>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-warning mb-1">
                                                <i class="fas fa-star"></i>
                                                <?php echo number_format($res['note_moyenne'], 1); ?>
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-download"></i>
                                                <?php echo $res['nb_telechargements']; ?>
                                            </small>
                                        </div>
                                    </div>
                                </a>
                                <?php endforeach; ?>
                            </div>
                            <div class="text-center mt-3">
                                <a href="../ressources.php" class="btn btn-sm btn-outline-primary">
                                    Explorer plus
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>

