<?php
// S'assurer que la classe Utilisateur est bien disponible
require_once(__DIR__ . '/../admin/src/php/utils/all_includes.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="container mt-5">
    <div class="jumbotron">
        <img src="admin/assets/images/imageAccueil/Bannière charger.jpg" alt="Bannière" class="img-fluid w-100 mb-4 rounded shadow">

        <h1 class="display-4">Bienvenue chez Concessionnaire Bonem 🚗</h1>

        <?php if (isset($_SESSION['prenom']) && isset($_SESSION['role'])): ?>
            <p class="alert alert-success">
                Bonjour <strong><?= htmlspecialchars($_SESSION['prenom']) ?></strong> !
                Vous êtes connecté en tant que <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>.
            </p>
        <?php endif; ?>

        <p class="lead">Découvrez nos voitures neuves et d’occasion. Consultez notre catalogue ou connectez-vous pour accéder à votre espace.</p>
        <hr class="my-4">

        <?php
        //Afficher le bon bouton selon le rôle
        $role = $_SESSION['role'] ?? null;

        if ($role === 'admin'): ?>
            <a class="btn btn-primary btn-lg" href="admin/index_.php?page=admin_dashboard.php">Accéder au panneau admin</a>
        <?php elseif ($role === 'client'): ?>
            <a class="btn btn-secondary btn-lg" href="index_.php?page=voitures.php">Voir les voitures</a>
        <?php else: ?>
            <a class="btn btn-outline-secondary btn-lg" href="index_.php?page=login.php">Se connecter</a>
        <?php endif; ?>
    </div>

    <div class="row mt-5">
        <div class="col-md-6">
            <h3>Nos Services</h3>
            <ul>
                <li>Vente de véhicules neufs</li>
                <li>Occasions garanties</li>
                <li>Révisions & entretiens</li>
                <li>Service après-vente</li>
            </ul>
        </div>
        <div class="col-md-6">
            <img src="admin/assets/images/imageAccueil/BONEM CONCESSIONNAIRE.png" alt="Garage" class="img-fluid rounded shadow">
        </div>
    </div>
</div>
