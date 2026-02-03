<?php
require_once 'config/config.php';

$ressource_id = $_GET['id'] ?? 0;
$db = getDB();

// Récupérer la ressource
$stmt = $db->prepare("
    SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom, 
           u.email as auteur_email, c.nom as categorie_nom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN categorie c ON m.categorie_id = c.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE r.id = ?
");
$stmt->execute([$ressource_id]);
$ressource = $stmt->fetch();

if (!$ressource) {
    redirect('ressources.php');
}

// Vérifier les droits d'accès
if ($ressource['statut'] !== 'approuve' && (!isLoggedIn() || ($_SESSION['user_id'] != $ressource['auteur_id'] && !isAdmin()))) {
    redirect('ressources.php');
}

// Incrémenter le nombre de vues
$stmt = $db->prepare("UPDATE ressource SET nb_vues = nb_vues + 1 WHERE id = ?");
$stmt->execute([$ressource_id]);

// Vérifier si l'utilisateur a mis en favori
$is_favorite = false;
if (isLoggedIn()) {
    $stmt = $db->prepare("SELECT id FROM favori WHERE utilisateur_id = ? AND ressource_id = ?");
    $stmt->execute([$_SESSION['user_id'], $ressource_id]);
    $is_favorite = $stmt->fetch() !== false;
}

// Récupérer les évaluations
$stmt = $db->prepare("
    SELECT e.*, u.nom, u.prenom, u.avatar
    FROM evaluation e
    JOIN utilisateur u ON e.utilisateur_id = u.id
    WHERE e.ressource_id = ?
    ORDER BY e.date_evaluation DESC
");
$stmt->execute([$ressource_id]);
$evaluations = $stmt->fetchAll();

// Vérifier si l'utilisateur a déjà évalué
$user_evaluation = null;
if (isLoggedIn()) {
    $stmt = $db->prepare("SELECT * FROM evaluation WHERE ressource_id = ? AND utilisateur_id = ?");
    $stmt->execute([$ressource_id, $_SESSION['user_id']]);
    $user_evaluation = $stmt->fetch();
}

// Ressources similaires
$stmt = $db->prepare("
    SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE r.matiere_id = ? AND r.id != ? AND r.statut = 'approuve'
    ORDER BY r.note_moyenne DESC
    LIMIT 3
");
$stmt->execute([$ressource['matiere_id'], $ressource_id]);
$ressources_similaires = $stmt->fetchAll();

$page_title = $ressource['titre'];
include 'includes/header.php';
?>

<div class="container py-5">
    
    <div class="row">
        
        <!-- Main Content -->
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    
                    <!-- Resource Header -->
                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <i class="<?php echo getFileIcon($ressource['extension']); ?> me-3" style="font-size: 3rem;"></i>
                            <div class="flex-grow-1">
                                <h2 class="mb-2"><?php echo htmlspecialchars($ressource['titre']); ?></h2>
                                <div class="mb-2">
                                    <span class="badge bg-primary me-2"><?php echo ucfirst($ressource['type_ressource']); ?></span>
                                    <?php if ($ressource['niveau']): ?>
                                    <span class="badge bg-secondary me-2"><?php echo $ressource['niveau']; ?></span>
                                    <?php endif; ?>
                                    <?php if ($ressource['statut'] === 'en_attente'): ?>
                                    <span class="badge bg-warning">En attente de validation</span>
                                    <?php elseif ($ressource['statut'] === 'rejete'): ?>
                                    <span class="badge bg-danger">Rejeté</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (isLoggedIn()): ?>
                            <button class="btn btn-<?php echo $is_favorite ? 'danger' : 'outline-danger'; ?> btn-favorite" 
                                    data-resource-id="<?php echo $ressource_id; ?>">
                                <i class="<?php echo $is_favorite ? 'fas' : 'far'; ?> fa-heart"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Stats -->
                        <div class="d-flex gap-4 text-muted small mb-3">
                            <div>
                                <i class="fas fa-star text-warning"></i>
                                <?php echo number_format($ressource['note_moyenne'], 1); ?>/5
                                <span>(<?php echo $ressource['nb_evaluations']; ?> avis)</span>
                            </div>
                            <div>
                                <i class="fas fa-download"></i>
                                <?php echo $ressource['nb_telechargements']; ?> téléchargements
                            </div>
                            <div>
                                <i class="fas fa-eye"></i>
                                <?php echo $ressource['nb_vues']; ?> vues
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Description -->
                    <div class="mb-4">
                        <h5>Description</h5>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($ressource['description'])); ?></p>
                    </div>
                    
                    <!-- Metadata -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <strong>Matière:</strong>
                            <span class="text-muted"><?php echo htmlspecialchars($ressource['matiere_nom']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Catégorie:</strong>
                            <span class="text-muted"><?php echo htmlspecialchars($ressource['categorie_nom']); ?></span>
                        </div>
                        <?php if ($ressource['annee_academique']): ?>
                        <div class="col-md-6">
                            <strong>Année académique:</strong>
                            <span class="text-muted"><?php echo htmlspecialchars($ressource['annee_academique']); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="col-md-6">
                            <strong>Langue:</strong>
                            <span class="text-muted"><?php echo ucfirst($ressource['langue']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Format:</strong>
                            <span class="text-muted"><?php echo strtoupper($ressource['extension']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Taille:</strong>
                            <span class="text-muted"><?php echo formatFileSize($ressource['taille_fichier']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Publié le:</strong>
                            <span class="text-muted"><?php echo formatDateTime($ressource['date_publication']); ?></span>
                        </div>
                    </div>
                    
                    <?php if ($ressource['mots_cles']): ?>
                    <div class="mb-4">
                        <strong>Mots-clés:</strong>
                        <div class="mt-2">
                            <?php foreach (explode(',', $ressource['mots_cles']) as $mot_cle): ?>
                            <span class="badge bg-light text-dark me-1"><?php echo htmlspecialchars(trim($mot_cle)); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <!-- Download Button -->
                    <div class="d-grid">
                        <?php if (isLoggedIn() && ($ressource['statut'] === 'approuve' || $_SESSION['user_id'] == $ressource['auteur_id'] || isAdmin())): ?>
                        <a href="telecharger.php?id=<?php echo $ressource_id; ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-download me-2"></i>Télécharger la ressource
                        </a>
                        <?php else: ?>
                        <a href="connexion.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Connectez-vous pour télécharger
                        </a>
                        <?php endif; ?>
                    </div>
                    
                </div>
            </div>
            
            <!-- Evaluations Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-comments me-2"></i>
                        Évaluations (<?php echo count($evaluations); ?>)
                    </h5>
                </div>
                <div class="card-body">
                    
                    <!-- Add Evaluation Form -->
                    <?php if (isLoggedIn() && !$user_evaluation && $ressource['statut'] === 'approuve'): ?>
                    <div class="mb-4 p-3 bg-light rounded">
                        <h6>Laisser une évaluation</h6>
                        <form method="POST" action="ajouter-evaluation.php">
                            <input type="hidden" name="ressource_id" value="<?php echo $ressource_id; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <div class="rating-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="far fa-star" data-rating="<?php echo $i; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <input type="hidden" name="note" id="note" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Commentaire</label>
                                <textarea name="commentaire" class="form-control" rows="3" 
                                          placeholder="Partagez votre avis sur cette ressource..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Publier
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Evaluations List -->
                    <?php if (empty($evaluations)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-comments fa-3x mb-3"></i>
                            <p>Aucune évaluation pour le moment</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($evaluations as $eval): ?>
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex">
                                <img src="<?php echo UPLOADS_URL . 'avatars/' . ($eval['avatar'] ?: 'default-avatar.png'); ?>" 
                                     class="avatar me-3" alt="Avatar">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($eval['prenom'] . ' ' . $eval['nom']); ?></h6>
                                        <small class="text-muted"><?php echo timeAgo($eval['date_evaluation']); ?></small>
                                    </div>
                                    <div class="mb-2">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $eval['note'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <?php if ($eval['commentaire']): ?>
                                    <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($eval['commentaire'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                </div>
            </div>
            
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            
            <!-- Author Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        Publié par
                    </h6>
                </div>
                <div class="card-body text-center">
                    <h5><?php echo htmlspecialchars($ressource['auteur_prenom'] . ' ' . $ressource['auteur_nom']); ?></h5>
                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($ressource['auteur_email']); ?></p>
                </div>
            </div>
            
            <!-- Similar Resources -->
            <?php if (!empty($ressources_similaires)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-book me-2"></i>
                        Ressources similaires
                    </h6>
                </div>
                <div class="card-body">
                    <?php foreach ($ressources_similaires as $sim): ?>
                    <div class="mb-3 pb-3 border-bottom">
                        <h6 class="mb-1">
                            <a href="ressource-detail.php?id=<?php echo $sim['id']; ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($sim['titre']); ?>
                            </a>
                        </h6>
                        <small class="text-muted d-block">
                            <?php echo htmlspecialchars($sim['matiere_nom']); ?>
                        </small>
                        <small class="text-muted">
                            <i class="fas fa-star text-warning"></i>
                            <?php echo number_format($sim['note_moyenne'], 1); ?>
                        </small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
        </div>
        
    </div>
    
</div>

<?php include 'includes/footer.php'; ?>

