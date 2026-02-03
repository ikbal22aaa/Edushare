<?php
/**
 * Vérification et Réparation Automatique
 * Ce fichier vérifie si la base de données est configurée
 * et redirige vers la réparation si nécessaire
 */

// Configuration
$db_host = 'localhost';
$db_name = 'edushare';
$db_user = 'root';
$db_pass = '';

$needs_repair = false;
$error_message = '';

// Test 1 : Connexion MySQL
try {
    $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $needs_repair = true;
    $error_message = "Impossible de se connecter à MySQL : " . $e->getMessage();
}

// Test 2 : Base de données existe
if (!$needs_repair) {
    try {
        $pdo->exec("USE `$db_name`");
    } catch (PDOException $e) {
        $needs_repair = true;
        $error_message = "Base de données '$db_name' introuvable";
    }
}

// Test 3 : Table ressource existe
if (!$needs_repair) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'ressource'");
        if ($stmt->rowCount() == 0) {
            $needs_repair = true;
            $error_message = "Table 'ressource' introuvable";
        }
    } catch (PDOException $e) {
        $needs_repair = true;
        $error_message = "Erreur lors de la vérification des tables : " . $e->getMessage();
    }
}

// Test 4 : Compte admin existe
if (!$needs_repair) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
        $stmt->execute(['admin@edushare.dz']);
        if (!$stmt->fetch()) {
            $needs_repair = true;
            $error_message = "Compte administrateur introuvable";
        }
    } catch (PDOException $e) {
        $needs_repair = true;
        $error_message = "Erreur lors de la vérification du compte admin : " . $e->getMessage();
    }
}

// Si réparation nécessaire, afficher la page
if ($needs_repair) {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration Requise - EduShare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .setup-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        .icon-warning {
            font-size: 5rem;
            color: #ffc107;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .btn-repair {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            transition: transform 0.3s;
        }
        .btn-repair:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="setup-card p-5 text-center">
        <i class="fas fa-exclamation-triangle icon-warning mb-4"></i>
        
        <h1 class="mb-4">Configuration Requise</h1>
        
        <div class="alert alert-warning text-start">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Problème détecté :</strong>
            <p class="mb-0 mt-2"><?php echo htmlspecialchars($error_message); ?></p>
        </div>
        
        <p class="lead mb-4">
            L'application EduShare nécessite une configuration initiale.<br>
            Cliquez sur le bouton ci-dessous pour une réparation automatique.
        </p>
        
        <div class="alert alert-info text-start">
            <strong><i class="fas fa-magic me-2"></i>La réparation automatique va :</strong>
            <ul class="mb-0 mt-2">
                <li>Créer la base de données</li>
                <li>Importer toutes les tables</li>
                <li>Créer le compte administrateur</li>
                <li>Vérifier que tout fonctionne</li>
            </ul>
        </div>
        
        <div class="d-grid gap-3 mt-4">
            <a href="REPARATION-COMPLETE.php" class="btn btn-repair btn-lg">
                <i class="fas fa-tools me-2"></i>
                Lancer la Réparation Automatique
            </a>
            
            <a href="debug-connexion.php" class="btn btn-outline-secondary">
                <i class="fas fa-bug me-2"></i>
                Diagnostic Détaillé
            </a>
        </div>
        
        <hr class="my-4">
        
        <p class="text-muted small mb-0">
            <i class="fas fa-clock me-1"></i>
            La réparation prend moins de 30 secondes
        </p>
    </div>
    
    <script>
        // Auto-redirection après 5 secondes (optionnel)
        // setTimeout(() => {
        //     window.location.href = 'REPARATION-COMPLETE.php';
        // }, 5000);
    </script>
</body>
</html>
<?php
    exit;
}

// Si tout est OK, retourner true
return true;
?>





