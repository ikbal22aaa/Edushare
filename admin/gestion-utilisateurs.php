<?php
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../connexion.php');
}

$page_title = "Gestion des utilisateurs";
$db = getDB();

// Filtres
$role = $_GET['role'] ?? '';
$statut = $_GET['statut'] ?? '';
$search = $_GET['search'] ?? '';

// Construction de la requête
$where_conditions = [];
$params = [];

if (!empty($role)) {
    $where_conditions[] = "role = ?";
    $params[] = $role;
}

if (!empty($statut)) {
    $where_conditions[] = "statut = ?";
    $params[] = $statut;
}

if (!empty($search)) {
    $where_conditions[] = "(nom LIKE ? OR prenom LIKE ? OR email LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

$where_sql = !empty($where_conditions) ? "WHERE " . implode(' AND ', $where_conditions) : '';

$stmt = $db->prepare("SELECT * FROM utilisateur $where_sql ORDER BY date_inscription DESC");
$stmt->execute($params);
$utilisateurs = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        
        <div class="col-md-3 col-lg-2">
            <?php include 'sidebar.php'; ?>
        </div>
        
        <div class="col-md-9 col-lg-10">
            
            <div class="mb-4">
                <h2>Gestion des utilisateurs</h2>
                <p class="text-muted">Administrer les comptes utilisateurs</p>
            </div>
            
            <!-- Filters -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Rechercher un utilisateur..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="role" class="form-select">
                                <option value="">Tous les rôles</option>
                                <option value="etudiant" <?php echo $role == 'etudiant' ? 'selected' : ''; ?>>Étudiant</option>
                                <option value="enseignant" <?php echo $role == 'enseignant' ? 'selected' : ''; ?>>Enseignant</option>
                                <option value="admin" <?php echo $role == 'admin' ? 'selected' : ''; ?>>Administrateur</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="statut" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="actif" <?php echo $statut == 'actif' ? 'selected' : ''; ?>>Actif</option>
                                <option value="inactif" <?php echo $statut == 'inactif' ? 'selected' : ''; ?>>Inactif</option>
                                <option value="suspendu" <?php echo $statut == 'suspendu' ? 'selected' : ''; ?>>Suspendu</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Users Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Utilisateur</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Statut</th>
                                    <th>Inscription</th>
                                    <th>Dernière connexion</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($utilisateurs as $user): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo UPLOADS_URL . 'avatars/' . ($user['avatar'] ?: 'default-avatar.png'); ?>" 
                                                 class="avatar me-2" alt="Avatar">
                                            <div>
                                                <strong><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></strong>
                                                <?php if ($user['universite']): ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($user['universite']); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'enseignant' ? 'primary' : 'secondary'); ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['statut'] == 'actif' ? 'success' : ($user['statut'] == 'suspendu' ? 'danger' : 'secondary'); ?>">
                                            <?php echo ucfirst($user['statut']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($user['date_inscription']); ?></td>
                                    <td>
                                        <?php echo $user['derniere_connexion'] ? timeAgo($user['derniere_connexion']) : 'Jamais'; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <button class="btn btn-outline-<?php echo $user['statut'] == 'actif' ? 'warning' : 'success'; ?>" 
                                                    title="<?php echo $user['statut'] == 'actif' ? 'Suspendre' : 'Activer'; ?>">
                                                <i class="fas fa-<?php echo $user['statut'] == 'actif' ? 'ban' : 'check'; ?>"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>

