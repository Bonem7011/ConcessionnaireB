<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/php/classes/Utilisateur.class.php';
require_once __DIR__ . '/../src/php/classes/UtilisateurDAO.class.php';


require_once(__DIR__ . '/../src/php/db/db_pg_connect.php');


if (session_status() === PHP_SESSION_NONE) {
    session_start();

    if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
        header("Location: /Techno%20internet/ConcessionnaireB/content/login.php");


        exit();
    }
}

$utilisateurDAO = new UtilisateurDAO();




// Supprimer utilisateur
if (isset($_GET["supprimer"])) {
    $stmt = $db->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = ?");
    $stmt->execute([$_GET["supprimer"]]);
    header("Location: index_.php?page=utilisateurs");
    exit();
}

// Modifier utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_utilisateur'])) {
    $utilisateur = $utilisateurDAO->getById($_POST['id_utilisateur']); // à créer si besoin

    if ($utilisateur) {
        $utilisateur->setNom($_POST['nom']);
        $utilisateur->setPrenom($_POST['prenom']);
        $utilisateur->setEmail($_POST['email']);
        $utilisateur->setTelephone($_POST['telephone']);
        // rôle éventuellement
        $utilisateurDAO->update($utilisateur);

        echo "modification réussie";
        // Redirection pour éviter le repost
        header("Location: index_.php?page=utilisateurs");
        exit;
    }
}


// Charger utilisateur à modifier
$modifie = null;
if (isset($_GET["modifier"])) {
    $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = ?");
    $stmt->execute([$_GET["modifier"]]);
    $modifie = $stmt->fetch(PDO::FETCH_ASSOC);
}



// Récupérer tous les utilisateurs
$utilisateurs = $utilisateurDAO->getAllUtilisateurs();
?>

<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Admin - Utilisateurs</title></head>
<body>

<h1>Gestion des utilisateurs</h1>

<?php if ($modifie): ?>
    <h2>Modifier un utilisateur</h2>
    <form method="POST">
        <input type="hidden" name="id_utilisateur"  value="<?= $modifie["id_utilisateur"] ?>">
        Nom : <input type="text" name="nom" value="<?= htmlspecialchars($modifie["nom"]) ?>" required><br>
        Prénom : <input type="text" name="prenom" value="<?= htmlspecialchars($modifie["prenom"]) ?>" required><br>
        Email : <input type="email" name="email" value="<?= htmlspecialchars($modifie["email"]) ?>" required><br>
        Téléphone : <input type="text" name="telephone" value="<?= htmlspecialchars($modifie["telephone"]) ?>"><br><br>
        <button type="submit" name="modifier">Mettre à jour</button>
    </form>
<?php endif; ?>

<h2>Liste des utilisateurs</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($utilisateurs as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u->getNom()) ?></td>
            <td><?= htmlspecialchars($u->getPrenom()) ?></td>
            <td><?= htmlspecialchars($u->getEmail()) ?></td>
            <td><?= htmlspecialchars($u->getTelephone()) ?></td>
            <td>
                <a href="?modifier=<?= $u->getId() ?>">Modifier</a> |
                <a href="?supprimer=<?= $u->getId() ?>" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<a href="../index_.php" class="btn btn-outline-secondary mt-4">← Retour au tableau de bord</a>
</body>
</html>
