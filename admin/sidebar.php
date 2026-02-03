<div class="sidebar">
    <nav class="nav flex-column">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
           href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i>
            Tableau de bord
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'validation-ressources.php' ? 'active' : ''; ?>" 
           href="validation-ressources.php">
            <i class="fas fa-check-circle"></i>
            Valider ressources
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'gestion-ressources.php' ? 'active' : ''; ?>" 
           href="gestion-ressources.php">
            <i class="fas fa-book"></i>
            Gérer ressources
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'gestion-utilisateurs.php' ? 'active' : ''; ?>" 
           href="gestion-utilisateurs.php">
            <i class="fas fa-users"></i>
            Gérer utilisateurs
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'gestion-categories.php' ? 'active' : ''; ?>" 
           href="gestion-categories.php">
            <i class="fas fa-folder"></i>
            Gérer catégories
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'gestion-matieres.php' ? 'active' : ''; ?>" 
           href="gestion-matieres.php">
            <i class="fas fa-list"></i>
            Gérer matières
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'statistiques.php' ? 'active' : ''; ?>" 
           href="statistiques.php">
            <i class="fas fa-chart-bar"></i>
            Statistiques
        </a>
        <hr>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'parametres.php' ? 'active' : ''; ?>" 
           href="parametres.php">
            <i class="fas fa-cog"></i>
            Paramètres
        </a>
        <a class="nav-link text-danger" href="../deconnexion.php">
            <i class="fas fa-sign-out-alt"></i>
            Déconnexion
        </a>
    </nav>
</div>

