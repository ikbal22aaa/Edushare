<div class="sidebar">
    <nav class="nav flex-column">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
           href="dashboard.php">
            <i class="fas fa-home"></i>
            Tableau de bord
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'publier-ressource.php' ? 'active' : ''; ?>" 
           href="publier-ressource.php">
            <i class="fas fa-plus-circle"></i>
            Publier une ressource
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mes-ressources.php' ? 'active' : ''; ?>" 
           href="mes-ressources.php">
            <i class="fas fa-book"></i>
            Mes ressources
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mes-collections.php' ? 'active' : ''; ?>" 
           href="mes-collections.php">
            <i class="fas fa-folder"></i>
            Mes collections
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'statistiques.php' ? 'active' : ''; ?>" 
           href="statistiques.php">
            <i class="fas fa-chart-bar"></i>
            Statistiques
        </a>
        <hr>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : ''; ?>" 
           href="../profil.php">
            <i class="fas fa-user"></i>
            Mon profil
        </a>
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

