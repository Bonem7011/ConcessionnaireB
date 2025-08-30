<?php
require_once("admin/src/php/utils/all_includes.php");
$db = getConnection();

$id_voiture = $_GET['id'] ?? null;
$id_modele = (int) $_GET["id"];

if (!$id_voiture) {
    die("🚫 ID voiture non fourni.");
}

$stmt = $db->prepare("
    SELECT v.*, m.nom_modele, m.motorisation, m.image, m.prix, m.description, ma.nom AS marque
    FROM voiture v
    JOIN modele m ON v.id_modele = m.id_modele
    JOIN marque ma ON m.id_marque = ma.id
    WHERE v.id_voiture = ?
");
$stmt->execute([$id_voiture]);
$voiture = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$voiture) {
    die("🚫 Voiture introuvable.");
}
?>

<div class="container py-5">
    <h1>Description de la voiture</h1>

    <div class="row">
        <div class="col-md-6">
            <img src="admin/assets/images/modeles/<?= htmlspecialchars($voiture['image']) ?>" class="img-fluid rounded shadow" alt="Image voiture">
        </div>
        <div class="col-md-6">
            <h3><?= htmlspecialchars($voiture['marque']) ?> <?= htmlspecialchars($voiture['nom_modele']) ?></h3>
            <p><strong>Motorisation :</strong> <?= htmlspecialchars($voiture['motorisation']) ?></p>
            <p><strong>Couleur :</strong> <?= htmlspecialchars($voiture['couleur']) ?></p>
            <p><strong>Immatriculation :</strong> <?= htmlspecialchars($voiture['immatriculation']) ?></p>
            <p><strong>Disponibilité :</strong> <?= $voiture['disponible'] ? "✅ Disponible" : "❌ Non disponible" ?></p>
            <p><strong>Prix :</strong> <?= number_format($voiture['prix'], 2, ',', ' ') ?> €</p>

            <hr>
            <p class="lead"><?= nl2br(htmlspecialchars($voiture['description'] ?? 'Aucune description disponible.')) ?></p>

            <a href="index_.php?page=voitures.php" class="btn btn-secondary mt-3">← Retour aux voitures</a>

            <a href="index_.php?page=achat.php&id_modele=<?= $voiture['id_modele'] ?>" class="btn btn-primary mt-3">Acheter ce véhicule</a>


        </div>
    </div>
</div>

