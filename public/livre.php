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
        <p><strong>ISBN :</strong> <?= htmlspecialchars($livre['isbn'] ?? 'Non renseigné') ?></p>
        <p><strong>Année :</strong> <?= htmlspecialchars($livre['annee'] ?? 'Non renseignée') ?></p>
        <p><strong>Résumé :</strong></p>
        <p><?= nl2br(htmlspecialchars($livre['resume'] ?? 'Aucun résumé disponible.')) ?></p>
        <p><strong>Statut :</strong>
            <?php if ($livre['disponible']): ?>
                <span class="disponible">Disponible en rayon</span>
            <?php else: ?>
                <span class="indisponible">Actuellement emprunté</span>
            <?php endif; ?>
        </p>
    </div>
<?php else: ?>
    <p style="color: red; font-weight: bold;">Désolé, ce livre n'existe pas ou a été supprimé.</p>
<?php endif; ?>
<a href="catalogue.php" class="btn-retour">← Retour au catalogue</a>
<?php require_once '../templates/footer.php'; ?>