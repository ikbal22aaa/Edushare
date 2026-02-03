<?php
require_once 'config/config.php';

$page_title = "Ressources éducatives";
$db = getDB();

// Filtres
$search = $_GET['search'] ?? '';
$categorie_id = $_GET['categorie'] ?? '';
$matiere_id = $_GET['matiere'] ?? '';
$type = $_GET['type'] ?? '';
$niveau = $_GET['niveau'] ?? '';

// Pagination
$page = $_GET['page'] ?? 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Construction de la requête
$where_conditions = ["r.statut = 'approuve'", "r.visibilite = 'public'"];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(r.titre LIKE ? OR r.description LIKE ? OR r.mots_cles LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($categorie_id)) {
    $where_conditions[] = "c.id = ?";
    $params[] = $categorie_id;
}

if (!empty($matiere_id)) {
    $where_conditions[] = "r.matiere_id = ?";
    $params[] = $matiere_id;
}

if (!empty($type)) {
    $where_conditions[] = "r.type_ressource = ?";
    $params[] = $type;
}

if (!empty($niveau)) {
    $where_conditions[] = "r.niveau = ?";
    $params[] = $niveau;
}

$where_sql = implode(' AND ', $where_conditions);

// Compter le total
$count_sql = "
    SELECT COUNT(DISTINCT r.id) as total
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN categorie c ON m.categorie_id = c.id
    WHERE $where_sql
";
$stmt = $db->prepare($count_sql);
$stmt->execute($params);
$total_ressources = $stmt->fetch()['total'];
$total_pages = ceil($total_ressources / $limit);

// Récupérer les ressources
$sql = "
    SELECT r.*, m.nom as matiere_nom, u.nom as auteur_nom, u.prenom as auteur_prenom,
           c.nom as categorie_nom
    FROM ressource r
    LEFT JOIN matiere m ON r.matiere_id = m.id
    LEFT JOIN categorie c ON m.categorie_id = c.id
    LEFT JOIN utilisateur u ON r.auteur_id = u.id
    WHERE $where_sql
    ORDER BY r.date_publication DESC
    LIMIT $limit OFFSET $offset
";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$ressources = $stmt->fetchAll();

// Récupérer les filtres disponibles
$categories = $db->query("SELECT * FROM categorie ORDER BY nom")->fetchAll();
$matieres = $db->query("SELECT * FROM matiere ORDER BY nom")->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5">
    
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-2">Ressources éducatives</h2>
            <p class="text-muted">Explorez et téléchargez des ressources pédagogiques</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="text-muted"><?php echo $total_ressources; ?> ressource(s) trouvée(s)</span>
        </div>
    </div>
    
    <!-- Search and Filters -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="" id="filterForm">
                <div class="row g-3">
                    
                    <!-- Search -->
                    <div class="col-md-12">
                        <div class="search-bar">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Rechercher une ressource..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    
                    <!-- Category -->
                    <div class="col-md-3">
                        <select name="categorie" class="form-select">
                            <option value="">Toutes les catégories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo $categorie_id == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nom']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Subject -->
                    <div class="col-md-3">
                        <select name="matiere" class="form-select">
                            <option value="">Toutes les matières</option>
                            <?php foreach ($matieres as $mat): ?>
                            <option value="<?php echo $mat['id']; ?>" 
                                    <?php echo $matiere_id == $mat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($mat['nom']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Type -->
                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">Tous les types</option>
                            <option value="cours" <?php echo $type == 'cours' ? 'selected' : ''; ?>>Cours</option>
                            <option value="exercice" <?php echo $type == 'exercice' ? 'selected' : ''; ?>>Exercice</option>
                            <option value="examen" <?php echo $type == 'examen' ? 'selected' : ''; ?>>Examen</option>
                            <option value="td" <?php echo $type == 'td' ? 'selected' : ''; ?>>TD</option>
                            <option value="tp" <?php echo $type == 'tp' ? 'selected' : ''; ?>>TP</option>
                            <option value="memoire" <?php echo $type == 'memoire' ? 'selected' : ''; ?>>Mémoire</option>
                        </select>
                    </div>
                    
                    <!-- Level -->
                    <div class="col-md-3">
                        <select name="niveau" class="form-select">
                            <option value="">Tous les niveaux</option>
                            <option value="L1" <?php echo $niveau == 'L1' ? 'selected' : ''; ?>>Licence 1</option>
                            <option value="L2" <?php echo $niveau == 'L2' ? 'selected' : ''; ?>>Licence 2</option>
                            <option value="L3" <?php echo $niveau == 'L3' ? 'selected' : ''; ?>>Licence 3</option>
                            <option value="M1" <?php echo $niveau == 'M1' ? 'selected' : ''; ?>>Master 1</option>
                            <option value="M2" <?php echo $niveau == 'M2' ? 'selected' : ''; ?>>Master 2</option>
                        </select>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>Filtrer
                        </button>
                        <a href="ressources.php" class="btn btn-outline-secondary">
                            <i class="fas fa-redo me-2"></i>Réinitialiser
                        </a>
                    </div>
                    
                </div>
            </form>
        </div>
    </div>
    
    <!-- Resources Grid -->
    <?php if (empty($ressources)): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h4>Aucune ressource trouvée</h4>
            <p class="text-muted">Essayez de modifier vos critères de recherche</p>
        </div>
    <?php else: ?>
        <div class="row g-4 resources-container">
            <?php foreach ($ressources as $res): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card resource-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <i class="<?php echo getFileIcon($res['extension']); ?> me-3" style="font-size: 2.5rem;"></i>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1">
                                    <a href="ressource-detail.php?id=<?php echo $res['id']; ?>" 
                                       class="text-decoration-none text-dark stretched-link">
                                        <?php echo htmlspecialchars($res['titre']); ?>
                                    </a>
                                </h5>
                                <small class="text-muted"><?php echo htmlspecialchars($res['matiere_nom']); ?></small>
                            </div>
                        </div>
                        
                        <p class="card-text text-muted small mb-3">
                            <?php echo mb_substr(htmlspecialchars($res['description']), 0, 100) . '...'; ?>
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary"><?php echo ucfirst($res['type_ressource']); ?></span>
                            <?php if ($res['niveau']): ?>
                            <span class="badge bg-secondary"><?php echo $res['niveau']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center text-muted small">
                            <div>
                                <i class="fas fa-star text-warning"></i>
                                <?php echo number_format($res['note_moyenne'], 1); ?>
                                <span class="ms-2">
                                    <i class="fas fa-download"></i>
                                    <?php echo $res['nb_telechargements']; ?>
                                </span>
                            </div>
                            <div>
                                <?php echo timeAgo($res['date_publication']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0">
                        <small class="text-muted">
                            <i class="fas fa-user"></i>
                            <?php echo htmlspecialchars($res['auteur_prenom'] . ' ' . $res['auteur_nom']); ?>
                        </small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page-1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page'=>''])); ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page'=>''])); ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page+1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page'=>''])); ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
    
</div>

<?php include 'includes/footer.php'; ?>

