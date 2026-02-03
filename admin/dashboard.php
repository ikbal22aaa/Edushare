<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../connexion.php');
}

$page_title = "Administration - Tableau de bord";
$db = getDB();

// Statistiques générales
$stmt = $db->query("SELECT COUNT(*) as total FROM utilisateur WHERE statut = 'actif'");
$total_utilisateurs = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM ressource");
$total_ressources = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM ressource WHERE statut = 'en_attente'");
$ressources_en_attente = $stmt->fetch()['total'];

$stmt = $db->query("SELECT SUM(nb_telechargements) as total FROM ressource");
$total_telechargements = $stmt->fetch()['total'] ?? 0;

$stmt = $db->query("SELECT COUNT(*) as total FROM evaluation");
$total_evaluations = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM categorie");
$total_categories = $stmt->fetch()['total'];

// Ressources en attente de validation
$stmt = $db->query("
    SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE r.statut = 'en_attente'
    ORDER BY r.date_publication DESC
    LIMIT 10
");
$ressources_validation = $stmt->fetchAll();

// Nouveaux utilisateurs
$stmt = $db->query("
    SELECT * FROM utilisateur 
    WHERE statut = 'actif'
    ORDER BY date_inscription DESC 
    LIMIT 5
");
$nouveaux_utilisateurs = $stmt->fetchAll();

// Activité récente
$stmt = $db->query("
    SELECT 'telechargement' as type, r.titre, u.nom, u.prenom, t.date_telechargement as date
    FROM telechargement t
    JOIN ressource r ON t.ressource_id = r.id
    LEFT JOIN utilisateur u ON t.utilisateur_id = u.id
    ORDER BY t.date_telechargement DESC
    LIMIT 10
");
$activites = $stmt->fetchAll();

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
                <h2 class="mb-2">Tableau de bord administrateur</h2>
                <p class="text-muted">Vue d'ensemble de la plateforme EduShare</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card stat-card primary border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Utilisateurs actifs</p>
                                    <h3 class="mb-0"><?php echo $total_utilisateurs; ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 rounded p-3">
                                    <i class="fas fa-users text-primary fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card stat-card success border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Ressources</p>
                                    <h3 class="mb-0"><?php echo $total_ressources; ?></h3>
                                </div>
                                <div class="bg-success bg-opacity-10 rounded p-3">
                                    <i class="fas fa-book text-success fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card stat-card warning border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">En attente</p>
                                    <h3 class="mb-0"><?php echo $ressources_en_attente; ?></h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 rounded p-3">
                                    <i class="fas fa-clock text-warning fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card stat-card info border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Téléchargements</p>
                                    <h3 class="mb-0"><?php echo number_format($total_telechargements); ?></h3>
                                </div>
                                <div class="bg-info bg-opacity-10 rounded p-3">
                                    <i class="fas fa-download text-info fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card stat-card danger border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Évaluations</p>
                                    <h3 class="mb-0"><?php echo $total_evaluations; ?></h3>
                                </div>
                                <div class="bg-danger bg-opacity-10 rounded p-3">
                                    <i class="fas fa-star text-danger fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card stat-card primary border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Catégories</p>
                                    <h3 class="mb-0"><?php echo $total_categories; ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 rounded p-3">
                                    <i class="fas fa-folder text-primary fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if ($ressources_en_attente > 0): ?>
            <!-- Pending Resources Alert -->
            <div class="alert alert-warning mb-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong><?php echo $ressources_en_attente; ?></strong> 
                ressource(s) en attente de validation.
                <a href="validation-ressources.php" class="alert-link ms-2">Voir maintenant</a>
            </div>
            <?php endif; ?>
            
            <div class="row">
                
                <!-- Pending Resources -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-hourglass-half me-2"></i>
                                Ressources en attente de validation
                            </h5>
                            <a href="validation-ressources.php" class="btn btn-sm btn-outline-primary">
                                Voir tout
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if (empty($ressources_validation)): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                                    <p>Aucune ressource en attente</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Titre</th>
                                                <th>Auteur</th>
                                                <th>Matière</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($ressources_validation as $res): ?>
                                            <tr>
                                                <td>
                                                    <a href="../ressource-detail.php?id=<?php echo $res['id']; ?>" 
                                                       class="text-decoration-none">
                                                        <?php echo htmlspecialchars($res['titre']); ?>
                                                    </a>
                                                </td>
                                                <td><?php echo htmlspecialchars($res['auteur_prenom'] . ' ' . $res['auteur_nom']); ?></td>
                                                <td><?php echo htmlspecialchars($res['matiere_nom']); ?></td>
                                                <td><?php echo formatDate($res['date_publication']); ?></td>
                                                <td>
                                                    <form method="POST" action="traiter-ressource.php" class="d-inline">
                                                        <input type="hidden" name="ressource_id" value="<?php echo $res['id']; ?>">
                                                        <button type="submit" name="action" value="approuver" 
                                                                class="btn btn-sm btn-success">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button type="submit" name="action" value="rejeter" 
                                                                class="btn btn-sm btn-danger">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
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
                
                <!-- New Users -->
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">
                                <i class="fas fa-user-plus me-2"></i>
                                Nouveaux utilisateurs
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <?php foreach ($nouveaux_utilisateurs as $user): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></h6>
                                            <small class="text-muted">
                                                <span class="badge bg-<?php echo $user['role'] == 'enseignant' ? 'primary' : 'secondary'; ?>">
                                                    <?php echo ucfirst($user['role']); ?>
                                                </span>
                                            </small>
                                        </div>
                                        <small class="text-muted">
                                            <?php echo timeAgo($user['date_inscription']); ?>
                                        </small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>

