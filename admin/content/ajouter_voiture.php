<?php

require_once(__DIR__ . '/../src/php/utils/all_includes.php');
require_once(__DIR__ . '/../src/php/utils/check_connection.php');

$db = getConnection();

// Récupérer les marques
$marques = $db->query("SELECT * FROM marque ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_voiture'])) {
    $id_marque = $_POST['id_marque'];
    $nom_modele = trim($_POST['nom_modele']);
    $motorisation = trim($_POST['motorisation']);
    $couleur = trim($_POST['couleur']);
    $immatriculation = trim($_POST['immatriculation']);
    $prix = $_POST['prix'];
    $description = $_POST['description'];


    $image_nom = null;
    if (!empty($_FILES['image']['name'])) {
        $image_nom = basename($_FILES['image']['name']);
        $chemin_cible = __DIR__ . '/../assets/images/modeles/' . $image_nom;
        move_uploaded_file($_FILES['image']['tmp_name'], $chemin_cible);
    }

    $disponible = isset($_POST['disponible']) ? true : false;

    // Vérifie si le modèle existe déjà
    $stmt = $db->prepare("SELECT id_modele FROM modele WHERE nom_modele = ? AND id_marque = ? AND motorisation = ?");
    $stmt->execute([$nom_modele, $id_marque, $motorisation]);
    $modele_existant = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($modele_existant) {
        setFlash("❌ Ce modèle est déjà présent dans la concession.", "danger");
    } else {
        // Ajouter le modèle
        $stmt = $db->prepare("INSERT INTO modele (nom_modele, id_marque, motorisation, image, prix, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom_modele, $id_marque, $motorisation, $image_nom, $prix, $description]);

        // Récupérer l'id du modèle nouvellement créé
        $id_modele = $db->lastInsertId('modele_id_modele_seq');

        // Ajouter la voiture
        $stmt = $db->prepare("INSERT INTO voiture (id_modele, couleur, immatriculation, disponible)
                              VALUES (:id_modele, :couleur, :immatriculation, :disponible)");
        $stmt->execute([
            'id_modele' => $id_modele,
            'couleur' => $couleur,
            'immatriculation' => $immatriculation,
            'disponible' => $disponible ? 'true' : 'false'
        ]);

        setFlash("🚗 Voiture ajoutée avec succès !");
    }

    header('Location: index_.php?page=admin_voitures.php');
    exit;
}

?>

<h1>Ajouter une voiture</h1>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="id_marque">Marque</label>
        <select name="id_marque" id="id_marque" class="form-control" required>
            <option value="">Choisir une marque</option>
            <?php foreach ($marques as $marque): ?>
                <option value="<?= $marque['id'] ?>"><?= htmlspecialchars($marque['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="nom_modele">Nom du modèle</label>
        <input type="text" name="nom_modele" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="motorisation">Motorisation</label>
        <input type="text" name="motorisation" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="image">Image du modèle</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="mb-3">
        <label for="couleur">Couleur</label>
        <input type="text" name="couleur" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="immatriculation">Immatriculation</label>
        <input type="text" name="immatriculation" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="prix">Prix (€)</label>
        <input type="number" step="0.01" class="form-control" name="prix" required>
    </div>

    <div class="mb-3">
        <label for="description">Description du modèle</label>
        <textarea class="form-control" name="description" rows="4"></textarea>
    </div>


    <div class="form-check mb-3">
        <input type="checkbox" name="disponible" class="form-check-input" id="disponible">
        <label for="disponible" class="form-check-label">Disponible</label>
    </div>

    <button type="submit" name="ajouter_voiture" class="btn btn-success">Ajouter</button>

    <a href="index_.php?page=modifier_modele.php" class="btn btn-warning mt-3">Modifier les modèles existants</a>

</form>
