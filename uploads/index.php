<?php
// Empêcher l'accès direct au dossier uploads
header('HTTP/1.0 403 Forbidden');
echo 'Accès interdit';
exit;
?>

