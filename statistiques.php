<?php
/**
 * Page de Statistiques Avancées
 * Graphiques et données en temps réel
 */

require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('connexion.php');
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$db = getDB();

// Statistiques générales
if ($user_role === 'admin') {
    // Stats globales pour admin
    $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateur WHERE statut = 'actif'");
    $total_users = $stmt->fetch()['total'];
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM ressource WHERE statut = 'approuve'");
    $total_resources = $stmt->fetch()['total'];
    
    $stmt = $db->query("SELECT COUNT(*) as total FROM telechargement");
    $total_downloads = $stmt->fetch()['total'];
    
    $stmt = $db->query("SELECT AVG(note_moyenne) as avg FROM ressource WHERE nb_evaluations > 0");
    $avg_rating = $stmt->fetch()['avg'];
    
    // Ressources par catégorie
    $stmt = $db->query("
        SELECT c.nom, COUNT(r.id) as count
        FROM categorie c
        LEFT JOIN matiere m ON c.id = m.categorie_id
        LEFT JOIN ressource r ON m.id = r.matiere_id
        WHERE r.statut = 'approuve'
        GROUP BY c.id, c.nom
        ORDER BY count DESC
    ");
    $resources_by_category = $stmt->fetchAll();
    
    // Utilisateurs les plus actifs
    $stmt = $db->query("
        SELECT u.nom, u.prenom, u.avatar, COUNT(r.id) as resources_count
        FROM utilisateur u
        LEFT JOIN ressource r ON u.id = r.auteur_id
        WHERE u.role IN ('enseignant', 'admin')
        GROUP BY u.id
        ORDER BY resources_count DESC
        LIMIT 5
    ");
    $top_contributors = $stmt->fetchAll();
    
} else {
    // Stats personnelles
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM ressource WHERE auteur_id = ?");
    $stmt->execute([$user_id]);
    $my_resources = $stmt->fetch()['total'];
    
    $stmt = $db->prepare("SELECT SUM(nb_telechargements) as total FROM ressource WHERE auteur_id = ?");
    $stmt->execute([$user_id]);
    $my_downloads = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $db->prepare("SELECT AVG(note_moyenne) as avg FROM ressource WHERE auteur_id = ? AND nb_evaluations > 0");
    $stmt->execute([$user_id]);
    $my_avg_rating = $stmt->fetch()['avg'] ?? 0;
    
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM favori WHERE utilisateur_id = ?");
    $stmt->execute([$user_id]);
    $my_favorites = $stmt->fetch()['total'];
}

include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4">
        <i class="fas fa-chart-line me-2"></i>
        <?php echo $user_role === 'admin' ? 'Statistiques Globales' : 'Mes Statistiques'; ?>
    </h2>
    
    <?php if ($user_role === 'admin'): ?>
        
        <!-- Stats Globales -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-primary mb-3" style="animation: pulse 2s infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo $total_users; ?></h3>
                        <p class="text-muted mb-0">Utilisateurs Actifs</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-book fa-3x text-success mb-3" style="animation: float 3s infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo $total_resources; ?></h3>
                        <p class="text-muted mb-0">Ressources</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-download fa-3x text-info mb-3" style="animation: bounce 2s infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo $total_downloads; ?></h3>
                        <p class="text-muted mb-0">Téléchargements</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-star fa-3x text-warning mb-3" style="animation: rotate 5s linear infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo number_format($avg_rating, 1); ?></h3>
                        <p class="text-muted mb-0">Note Moyenne</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ressources par Catégorie -->
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Ressources par Catégorie</h5>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="100"></canvas>
            </div>
        </div>
        
        <!-- Top Contributeurs -->
        <div class="card shadow-lg">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-medal me-2"></i>Top Contributeurs</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <?php foreach ($top_contributors as $index => $contributor): ?>
                        <div class="list-group-item d-flex align-items-center">
                            <div class="me-3">
                                <span class="badge bg-primary" style="font-size: 1.2rem; width: 40px; height: 40px; line-height: 28px; border-radius: 50%;">
                                    <?php echo $index + 1; ?>
                                </span>
                            </div>
                            <img src="uploads/avatars/<?php echo htmlspecialchars($contributor['avatar']); ?>" 
                                 class="rounded-circle me-3" 
                                 width="50" height="50"
                                 onerror="this.src='uploads/avatars/default-avatar.png'">
                            <div class="flex-grow-1">
                                <h6 class="mb-0"><?php echo htmlspecialchars($contributor['prenom'] . ' ' . $contributor['nom']); ?></h6>
                                <small class="text-muted"><?php echo $contributor['resources_count']; ?> ressources partagées</small>
                            </div>
                            <?php if ($index === 0): ?>
                                <i class="fas fa-crown fa-2x text-warning" style="animation: bounce 2s infinite;"></i>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
    <?php else: ?>
        
        <!-- Stats Personnelles -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-file-upload fa-3x text-primary mb-3" style="animation: pulse 2s infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo $my_resources; ?></h3>
                        <p class="text-muted mb-0">Mes Ressources</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-download fa-3x text-success mb-3" style="animation: bounce 2s infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo $my_downloads; ?></h3>
                        <p class="text-muted mb-0">Téléchargements</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-star fa-3x text-warning mb-3" style="animation: rotate 5s linear infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo number_format($my_avg_rating, 1); ?></h3>
                        <p class="text-muted mb-0">Ma Note Moyenne</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stat-card text-center border-0 shadow-lg">
                    <div class="card-body">
                        <i class="fas fa-heart fa-3x text-danger mb-3" style="animation: float 3s infinite;"></i>
                        <h3 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><?php echo $my_favorites; ?></h3>
                        <p class="text-muted mb-0">Mes Favoris</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mes Badges -->
        <div class="card shadow-lg">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-award me-2"></i>Mes Badges</h5>
            </div>
            <div class="card-body">
                <div id="badgesContainer">
                    <div class="text-center py-3">
                        <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                        <p class="text-muted mt-2">Chargement des badges...</p>
                    </div>
                </div>
            </div>
        </div>
        
    <?php endif; ?>
</div>

<!-- Chart.js for graphs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
<?php if ($user_role === 'admin'): ?>
// Graphique des ressources par catégorie
const ctx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($resources_by_category, 'nom')); ?>,
        datasets: [{
            label: 'Ressources par Catégorie',
            data: <?php echo json_encode(array_column($resources_by_category, 'count')); ?>,
            backgroundColor: [
                'rgba(102, 126, 234, 0.8)',
                'rgba(118, 75, 162, 0.8)',
                'rgba(240, 147, 251, 0.8)',
                'rgba(79, 172, 254, 0.8)',
                'rgba(67, 233, 123, 0.8)',
                'rgba(250, 112, 154, 0.8)'
            ],
            borderColor: '#fff',
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    font: {
                        size: 14,
                        family: 'Poppins'
                    }
                }
            },
            title: {
                display: false
            }
        }
    }
});
<?php else: ?>
// Charger les badges
loadUserBadges();

function loadUserBadges() {
    $.ajax({
        url: 'ajax/get-user-badges.php',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            const container = $('#badgesContainer');
            container.empty();
            
            if (data.success && data.badges.length > 0) {
                let html = '<div class="row g-4">';
                data.badges.forEach(function(badge) {
                    html += '<div class="col-md-4">';
                    html += '<div class="card text-center border-0 shadow" style="animation: zoomIn 0.5s ease-out;">';
                    html += '<div class="card-body">';
                    html += '<i class="' + badge.badge_icone + ' fa-4x text-warning mb-3" style="animation: float 3s infinite;"></i>';
                    html += '<h5 class="fw-bold">' + badge.badge_nom + '</h5>';
                    html += '<p class="text-muted small">' + badge.badge_description + '</p>';
                    html += '<small class="text-muted">Obtenu le ' + new Date(badge.date_obtention).toLocaleDateString('fr-FR') + '</small>';
                    html += '</div></div></div>';
                });
                html += '</div>';
                container.html(html);
            } else {
                container.html('<div class="text-center py-5"><i class="fas fa-award fa-4x text-muted mb-3" style="opacity: 0.3;"></i><h5 class="text-muted">Aucun badge pour le moment</h5><p class="text-muted">Continuez à contribuer pour débloquer des badges !</p></div>');
            }
            
            // Afficher les nouveaux badges
            if (data.new_badges && data.new_badges.length > 0) {
                data.new_badges.forEach(function(badgeName) {
                    showNotification('🏆 Nouveau badge débloqué : ' + badgeName, 'success');
                });
            }
        }
    });
}

// Rafraîchir les badges toutes les minutes
setInterval(loadUserBadges, 60000);
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>




