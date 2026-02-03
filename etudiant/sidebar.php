<div class="sidebar">
    <nav class="nav flex-column">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
           href="dashboard.php">
            <i class="fas fa-home"></i>
            Tableau de bord
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'recherche.php' ? 'active' : ''; ?>" 
           href="recherche.php">
            <i class="fas fa-search"></i>
            Rechercher
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mes-favoris.php' ? 'active' : ''; ?>" 
           href="mes-favoris.php">
            <i class="fas fa-heart"></i>
            Mes favoris
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mes-collections.php' ? 'active' : ''; ?>" 
           href="mes-collections.php">
            <i class="fas fa-folder"></i>
            Mes collections
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mes-telechargements.php' ? 'active' : ''; ?>" 
           href="mes-telechargements.php">
            <i class="fas fa-download"></i>
            Téléchargements
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'mes-evaluations.php' ? 'active' : ''; ?>" 
           href="mes-evaluations.php">
            <i class="fas fa-star"></i>
            Mes évaluations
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

