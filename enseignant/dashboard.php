<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isEnseignant()) {
    redirect('../connexion.php');
}

$page_title = "Tableau de bord - Enseignant";
$user = getCurrentUser();
$db = getDB();

// Statistiques de l'enseignant
$stmt = $db->prepare("SELECT COUNT(*) as total FROM ressource WHERE auteur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_ressources = $stmt->fetch()['total'];

$stmt = $db->prepare("
    SELECT SUM(nb_telechargements) as total 
    FROM ressource 
    WHERE auteur_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$total_telechargements = $stmt->fetch()['total'] ?? 0;

$stmt = $db->prepare("
    SELECT AVG(note_moyenne) as moyenne 
    FROM ressource 
    WHERE auteur_id = ? AND nb_evaluations > 0
");
$stmt->execute([$_SESSION['user_id']]);
$note_moyenne = $stmt->fetch()['moyenne'] ?? 0;

$stmt = $db->prepare("SELECT COUNT(*) as total FROM collection WHERE createur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_collections = $stmt->fetch()['total'];

// Ressources récentes
$stmt = $db->prepare("
    SELECT r.*, m.nom as matiere_nom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    WHERE r.auteur_id = ?
    ORDER BY r.date_publication DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$ressources_recentes = $stmt->fetchAll();

// Ressources en attente de validation
$stmt = $db->prepare("
    SELECT r.*, m.nom as matiere_nom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    WHERE r.auteur_id = ? AND r.statut = 'en_attente'
    ORDER BY r.date_publication DESC
");
$stmt->execute([$_SESSION['user_id']]);
$ressources_en_attente = $stmt->fetchAll();

// Statistiques par matière
$stmt = $db->prepare("
    SELECT m.nom as matiere, COUNT(r.id) as total,
           SUM(r.nb_telechargements) as telechargements
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    WHERE r.auteur_id = ?
    GROUP BY m.id
    ORDER BY total DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$stats_matieres = $stmt->fetchAll();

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
                <p class="text-muted">Gérez vos ressources pédagogiques et suivez leur performance</p>
            </div>
            
            <!-- Quick Actions -->
            <div class="mb-4">
                <a href="publier-ressource.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Publier une ressource
                </a>
                <a href="creer-collection.php" class="btn btn-outline-primary">
                    <i class="fas fa-folder-plus me-2"></i>Créer une collection
                </a>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card primary border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Ressources publiées</p>
                                    <h3 class="mb-0"><?php echo $total_ressources; ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 rounded p-3">
                                    <i class="fas fa-book text-primary fa-2x"></i>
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
                                    <p class="text-muted mb-1 small">Téléchargements</p>
                                    <h3 class="mb-0"><?php echo $total_telechargements; ?></h3>
                                </div>
                                <div class="bg-success bg-opacity-10 rounded p-3">
                                    <i class="fas fa-download text-success fa-2x"></i>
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
                                    <p class="text-muted mb-1 small">Note moyenne</p>
                                    <h3 class="mb-0"><?php echo number_format($note_moyenne, 1); ?>/5</h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 rounded p-3">
                                    <i class="fas fa-star text-warning fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card stat-card info border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Collections</p>
                                    <h3 class="mb-0"><?php echo $total_collections; ?></h3>
                                </div>
                                <div class="bg-info bg-opacity-10 rounded p-3">
                                    <i class="fas fa-folder text-info fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($ressources_en_attente)): ?>
            <!-- Pending Resources Alert -->
            <div class="alert alert-warning mb-4">
                <i class="fas fa-clock me-2"></i>
                Vous avez <strong><?php echo count($ressources_en_attente); ?></strong> 
                ressource(s) en attente de validation.
            </div>
            <?php endif; ?>
            
            <div class="row">
                
                <!-- Recent Resources -->
                <div class="col-lg-7 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-file me-2"></i>
                                Mes ressources récentes
                            </h5>
                            <a href="mes-ressources.php" class="btn btn-sm btn-outline-primary">
                                Voir tout
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if (empty($ressources_recentes)): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>Vous n'avez pas encore publié de ressources</p>
                                    <a href="publier-ressource.php" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-2"></i>Publier votre première ressource
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Titre</th>
                                                <th>Matière</th>
                                                <th>Statut</th>
                                                <th class="text-center">Téléch.</th>
                                                <th class="text-center">Note</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($ressources_recentes as $res): ?>
                                            <tr>
                                                <td>
                                                    <a href="../ressource-detail.php?id=<?php echo $res['id']; ?>" 
                                                       class="text-decoration-none">
                                                        <?php echo htmlspecialchars($res['titre']); ?>
                                                    </a>
                                                </td>
                                                <td><?php echo htmlspecialchars($res['matiere_nom']); ?></td>
                                                <td>
                                                    <?php if ($res['statut'] == 'approuve'): ?>
                                                        <span class="badge bg-success">Approuvé</span>
                                                    <?php elseif ($res['statut'] == 'en_attente'): ?>
                                                        <span class="badge bg-warning">En attente</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Rejeté</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center"><?php echo $res['nb_telechargements']; ?></td>
                                                <td class="text-center">
                                                    <span class="text-warning">
                                                        <i class="fas fa-star"></i>
                                                        <?php echo number_format($res['note_moyenne'], 1); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="modifier-ressource.php?id=<?php echo $res['id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics by Subject -->
                <div class="col-lg-5 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Ressources par matière
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($stats_matieres)): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                    <p>Aucune donnée disponible</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($stats_matieres as $stat): ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span><?php echo htmlspecialchars($stat['matiere'] ?: 'Non classée'); ?></span>
                                        <span class="text-muted"><?php echo $stat['total']; ?> ressource(s)</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary" 
                                             style="width: <?php echo ($stat['total'] / $total_ressources) * 100; ?>%"></div>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-download"></i> 
                                        <?php echo $stat['telechargements']; ?> téléchargements
                                    </small>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>

