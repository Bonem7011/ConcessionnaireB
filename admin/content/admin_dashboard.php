<?php

require_once(__DIR__ . '/../src/php/utils/all_includes.php');
require_once(__DIR__ . '/../src/php/utils/check_connection.php');


?>
<pre>
</pre>

<div class="container">
    <h1>Bienvenue dans l'espace administrateur <strong><?= htmlspecialchars($_SESSION['prenom']) ?></strong> !</h1>
    <p>Que souhaitez-vous gérer ?</p>

    <div class="list-group">
        <a href="index_.php?page=admin_voitures.php" class="list-group-item list-group-item-action">Voitures</a>
        <a href="index_.php?page=utilisateurs.php" class="list-group-item list-group-item-action">Utilisateurs</a>
        <a href="index_.php?page=admin_commandes.php" class="list-group-item list-group-item-action">Commandes</a>

    </div>
</div>

<a href="../index_.php?page=accueil.php" class="btn btn-outline-secondary mt-4">← Site public</a>




