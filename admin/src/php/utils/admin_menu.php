<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" >Admin</a>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="index_.php?page=admin_dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="index_.php?page=admin_voitures.php"> Voitures</a></li>
            <li class="nav-item"><a class="nav-link" href="index_.php?page=admin_commandes.php">Commandes</a></li>
            <li class="nav-item"><a class="nav-link" href="index_.php?page=utilisateurs.php">Utilisateurs</a></li>


        </ul>

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link disabled">Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?></a>

            </li>
            <li class="nav-item"><a class="nav-link" href="../index_.php?page=logout.php">Déconnexion</a></li>
        </ul>
    </div>
</nav>
