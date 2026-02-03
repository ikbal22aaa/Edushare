<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../connexion.php');
}

$page_title = "Validation des ressources";
$db = getDB();

// Récupérer toutes les ressources en attente
$stmt = $db->query("
    SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom, u.email as auteur_email
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE r.statut = 'en_attente'
    ORDER BY r.date_publication ASC
");
$ressources_en_attente = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        
        <div class="col-md-3 col-lg-2">
            <?php include 'sidebar.php'; ?>
        </div>
        
        <div class="col-md-9 col-lg-10">
            
            <div class="mb-4">
                <h2>Validation des ressources</h2>
                <p class="text-muted">Approuver ou rejeter les ressources en attente</p>
            </div>
            
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (empty($ressources_en_attente)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                        <h4>Aucune ressource en attente</h4>
                        <p class="text-muted">Toutes les ressources ont été traitées</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Type</th>
                                        <th>Matière</th>
                                        <th>Auteur</th>
                                        <th>Date</th>
                                        <th>Taille</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ressources_en_attente as $res): ?>
                                    <tr>
                                        <td>
                                            <a href="../ressource-detail.php?id=<?php echo $res['id']; ?>" 
                                               target="_blank" class="text-decoration-none">
                                                <i class="<?php echo getFileIcon($res['extension']); ?> me-2"></i>
                                                <?php echo htmlspecialchars($res['titre']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo ucfirst($res['type_ressource']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($res['matiere_nom']); ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($res['auteur_prenom'] . ' ' . $res['auteur_nom']); ?>
                                            <br>
                                            <small class="text-muted"><?php echo htmlspecialchars($res['auteur_email']); ?></small>
                                        </td>
                                        <td><?php echo formatDate($res['date_publication']); ?></td>
                                        <td><?php echo formatFileSize($res['taille_fichier']); ?></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <form method="POST" action="traiter-ressource.php" class="d-inline">
                                                    <input type="hidden" name="ressource_id" value="<?php echo $res['id']; ?>">
                                                    <button type="submit" name="action" value="approuver" 
                                                            class="btn btn-success" title="Approuver">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-danger" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#rejectModal<?php echo $res['id']; ?>"
                                                        title="Rejeter">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Reject Modal -->
                                    <div class="modal fade" id="rejectModal<?php echo $res['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Rejeter la ressource</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="traiter-ressource.php">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="ressource_id" value="<?php echo $res['id']; ?>">
                                                        <input type="hidden" name="action" value="rejeter">
                                                        <div class="mb-3">
                                                            <label class="form-label">Raison du rejet</label>
                                                            <textarea name="raison" class="form-control" rows="3" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            Annuler
                                                        </button>
                                                        <button type="submit" class="btn btn-danger">
                                                            Rejeter
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>

