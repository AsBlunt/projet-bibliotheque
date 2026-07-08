<?php
require_once '../config/database.php';
$db = new Database();
$connexion = $db->getConnexion();
$livre = false;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $requete = "SELECT * FROM livres WHERE id = :id";
    $stmt = $connexion->prepare($requete);
    $stmt->execute(['id' => $id]);
    $livre = $stmt->fetch(PDO::FETCH_ASSOC);
}
require_once '../templates/header.php';
?>

<h1>Détails du livre</h1>
<?php if ($livre): ?>
    <div class="details-box">
        <h2><?= htmlspecialchars($livre['titre']) ?></h2>
        <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
        <p><strong>Catégorie :</strong> <?= htmlspecialchars($livre['categorie']) ?></p>
        <p><strong>Année :</strong> <?= htmlspecialchars($livre['annee'] ?? 'Non renseignée') ?></p>
        <p><strong>Statut :</strong>
            <?php if ($livre['disponible']): ?>
                <span class="disponible">Disponible en rayon</span>
            <?php else: ?>
                <span class="indisponible">Actuellement emprunté</span>
            <?php endif; ?>
        </p>
    </div>
<?php else: ?>
    <p style="color: red;">Désolé, ce livre n'existe pas.</p>
<?php endif; ?>
<br>
<a href="catalogue.php">← Retour au catalogue</a>
<?php require_once '../templates/footer.php'; ?>