<?php
/**
 * Page des Notifications
 * Affiche toutes les notifications de l'utilisateur
 */

require_once 'config/config.php';

// Vérifier l'authentification
if (!isLoggedIn()) {
    redirect('connexion.php');
}

$user_id = $_SESSION['user_id'];
$db = getDB();

// Récupérer toutes les notifications
$stmt = $db->prepare("
    SELECT * FROM notification
    WHERE utilisateur_id = ?
    ORDER BY date_creation DESC
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();

// Marquer toutes comme lues
$db->prepare("UPDATE notification SET lu = 1 WHERE utilisateur_id = ?")->execute([$user_id]);

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-bell me-2 text-primary"></i>Notifications</h2>
                <div>
                    <span class="badge bg-primary"><?php echo count($notifications); ?> au total</span>
                </div>
            </div>
            
            <?php if (empty($notifications)): ?>
                
                <!-- Aucune notification -->
                <div class="text-center py-5">
                    <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucune notification</h4>
                    <p class="text-muted">Vous serez notifié ici pour toute nouvelle activité</p>
                    <a href="index.php" class="btn btn-primary mt-3">
                        <i class="fas fa-home me-2"></i>Retour à l'accueil
                    </a>
                </div>
                
            <?php else: ?>
                
                <!-- Liste des notifications -->
                <div class="list-group">
                    <?php foreach ($notifications as $notif): 
                        $isUnread = $notif['lu'] == 0;
                        $bgClass = $isUnread ? 'bg-light' : '';
                        
                        // Déterminer l'icône selon le type
                        $iconMap = [
                            'nouveau_commentaire' => 'fa-comment text-primary',
                            'nouvelle_evaluation' => 'fa-star text-warning',
                            'ressource_approuvee' => 'fa-check-circle text-success',
                            'ressource_rejetee' => 'fa-times-circle text-danger',
                            'nouveau_telechargement' => 'fa-download text-info',
                            'mention' => 'fa-at text-purple',
                            'message' => 'fa-envelope text-primary',
                            'badge' => 'fa-award text-warning'
                        ];
                        
                        $iconClass = $iconMap[$notif['type_notification']] ?? 'fa-bell text-secondary';
                    ?>
                    
                    <a href="<?php echo htmlspecialchars($notif['lien'] ?? '#'); ?>" 
                       class="list-group-item list-group-item-action <?php echo $bgClass; ?> border-0 mb-2 rounded shadow-sm">
                        <div class="d-flex align-items-start">
                            <div class="me-3 fs-4">
                                <i class="fas <?php echo $iconClass; ?>"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($notif['titre']); ?></h6>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php 
                                            $time = strtotime($notif['date_creation']);
                                            echo timeAgo($time);
                                        ?>
                                    </small>
                                </div>
                                <p class="mb-1 text-muted"><?php echo htmlspecialchars($notif['message']); ?></p>
                                <?php if ($isUnread): ?>
                                    <span class="badge bg-primary">Nouveau</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                    
                    <?php endforeach; ?>
                </div>
                
            <?php endif; ?>
            
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<?php
// Fonction helper pour afficher le temps écoulé
function timeAgo($timestamp) {
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return "Il y a quelques secondes";
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "Il y a $minutes minute" . ($minutes > 1 ? 's' : '');
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "Il y a $hours heure" . ($hours > 1 ? 's' : '');
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "Il y a $days jour" . ($days > 1 ? 's' : '');
    } else {
        return date('d/m/Y à H:i', $timestamp);
    }
}
?>





