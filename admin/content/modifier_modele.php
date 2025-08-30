<?php
// admin/modifier_modele.php
require_once(__DIR__ . '/../src/php/utils/all_includes.php');
require_once(__DIR__ . '/../src/php/utils/check_connection.php');

$db = getConnection();

// Récupérer toutes les marques et modèles
$marques = $db->query("SELECT * FROM marque ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

$modele_infos = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rechercher'])) {
    $id_marque = $_POST['id_marque'];
    $nom_modele = $_POST['nom_modele'];

    $stmt = $db->prepare("SELECT * FROM modele WHERE nom_modele = ? AND id_marque = ?");
    $stmt->execute([$nom_modele, $id_marque]);
    $modele_infos = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$modele_infos) {
        setFlash("Modèle non trouvé.", "danger");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier'])) {
    $id_modele = $_POST['id_modele'];
    $nouveau_prix = $_POST['prix'];
    $nouvelle_description = $_POST['description'];

    $stmt = $db->prepare("UPDATE modele SET prix = ?, description = ? WHERE id_modele = ?");
    $stmt->execute([$nouveau_prix, $nouvelle_description, $id_modele]);

    setFlash("Modèle mis à jour avec succès !");
    header("Location: index_.php?page=admin_voitures.php");
    exit;
}
?>

<div class="container py-5">
    <h2 class="mb-4">Modifier un modèle existant</h2>

    <form method="POST" class="mb-5">
        <div class="row mb-3">
            <div class="col-md-4">
                <label>Marque</label>
                <select name="id_marque" class="form-select" required>
                    <?php foreach ($marques as $marque): ?>
                        <option value="<?= $marque['id'] ?>"><?= htmlspecialchars($marque['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label>Nom du modèle</label>
                <input type="text" name="nom_modele" class="form-control" required>
            </div>
            <div class="col-md-4 align-self-end">
                <button type="submit" name="rechercher" class="btn btn-primary">Rechercher</button>
            </div>
        </div>
    </form>

    <?php if ($modele_infos): ?>
        <form method="POST">
            <input type="hidden" name="id_modele" value="<?= $modele_infos['id_modele'] ?>">

            <div class="mb-3">
                <label>Nouveau prix (en €)</label>
                <input type="number" step="0.01" name="prix" value="<?= htmlspecialchars($modele_infos['prix']) ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nouvelle description</label>
                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($modele_infos['description']) ?></textarea>
            </div>

            <button type="submit" name="modifier" class="btn btn-success">Enregistrer les modifications</button>
        </form>
    <?php endif; ?>
</div>
