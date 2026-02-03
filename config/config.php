<?php
/**
 * Configuration générale - EduShare
 */

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fuseau horaire
date_default_timezone_set('Africa/Algiers');

// Configuration du site
define('SITE_NAME', 'EduShare');
define('SITE_URL', 'http://localhost/edushare');
define('SITE_DESCRIPTION', 'Plateforme de partage de ressources éducatives');

// Chemins
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads/');
define('AVATAR_PATH', ROOT_PATH . '/uploads/avatars/');

// URLs - Get the base directory
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';
$base_dir = dirname($script_name);
// Handle root directory
if ($base_dir === '/' || $base_dir === '\\') {
    $base_dir = '';
}
$base_dir = str_replace('\\', '/', $base_dir);

define('BASE_URL', $base_dir . '/');
define('ASSETS_URL', BASE_URL . 'assets/');
define('UPLOADS_URL', BASE_URL . 'uploads/');

// Configuration des uploads
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50 MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip', 'rar']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Pagination
define('ITEMS_PER_PAGE', 12);

// Sécurité
define('PASSWORD_MIN_LENGTH', 6);

// Inclure la connexion à la base de données
require_once __DIR__ . '/database.php';

// Fonctions utilitaires
function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

function isEnseignant() {
    return isLoggedIn() && $_SESSION['user_role'] === 'enseignant';
}

function isEtudiant() {
    return isLoggedIn() && $_SESSION['user_role'] === 'etudiant';
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM utilisateur WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

function formatDateTime($date) {
    return date('d/m/Y H:i', strtotime($date));
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' octets';
    }
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function getFileIcon($extension) {
    $icons = [
        'pdf' => 'fas fa-file-pdf text-danger',
        'doc' => 'fas fa-file-word text-primary',
        'docx' => 'fas fa-file-word text-primary',
        'ppt' => 'fas fa-file-powerpoint text-warning',
        'pptx' => 'fas fa-file-powerpoint text-warning',
        'xls' => 'fas fa-file-excel text-success',
        'xlsx' => 'fas fa-file-excel text-success',
        'zip' => 'fas fa-file-archive text-secondary',
        'rar' => 'fas fa-file-archive text-secondary',
    ];
    
    return $icons[$extension] ?? 'fas fa-file text-muted';
}

function createNotification($user_id, $type, $titre, $message, $lien = '') {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO notification (utilisateur_id, type_notification, titre, message, lien) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$user_id, $type, $titre, $message, $lien]);
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return "À l'instant";
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return "Il y a " . $mins . " minute" . ($mins > 1 ? "s" : "");
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "Il y a " . $hours . " heure" . ($hours > 1 ? "s" : "");
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "Il y a " . $days . " jour" . ($days > 1 ? "s" : "");
    } else {
        return formatDate($datetime);
    }
}
?>

