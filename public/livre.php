<?php
require_once '../config/database.php';
$db = new Database();
$connexion = $db->getConnexion();

$livre = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $requete = "SELECT * FROM livres WHERE id = :id";
    $stmt = $connexion->prepare($requete);
    $stmt->execute(['id' => $id]);
    $livre = $stmt->fetch(PDO::FETCH_ASSOC);
}

require_once '../templates/header.php';
?>

<div class="main-content">
    <h1 style="margin-bottom: 30px;">Détails du livre</h1>

    <?php if ($livre): ?>
        <div class="book-card" style="max-width: 800px; padding: 40px; margin-bottom: 30px; display: flex; flex-direction: row; gap: 40px; align-items: flex-start;">
            
            <div style="flex: 0 0 220px;">
                <?php 
                $chemin_image = "../assets/images/" . $livre['id'] . ".jpg"; 
                if (file_exists($chemin_image)): 
                ?>
                    <img src="<?= $chemin_image ?>" alt="Couverture" style="width: 100%; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <div style="width: 100%; height: 320px; background: #efeae4; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-weight: 500; text-align: center; padding: 10px; font-size: 0.9rem;">
                        Pas d'image<br>(<?= $livre['id'] ?>.jpg)
                    </div>
                <?php endif; ?>
            </div>

            <div style="flex: 1;">
                <div class="book-category"><?= htmlspecialchars($livre['categorie'] ?: 'Général') ?></div>
                <h2 class="book-title" style="font-size: 2rem; margin-bottom: 15px;"><?= htmlspecialchars($livre['titre']) ?></h2>
                <div class="book-author" style="font-size: 1.1rem; margin-bottom: 25px;">par <strong><?= htmlspecialchars($livre['auteur']) ?></strong></div>
                
                <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 25px; color: var(--text-muted);">
                    <div><strong>ISBN :</strong> <?= htmlspecialchars($livre['isbn'] ?? 'Non renseigné') ?></div>
                    <div><strong>Année de publication :</strong> <?= htmlspecialchars($livre['annee'] ?? 'Non renseignée') ?></div>
                    <div>
                        <strong>Résumé :</strong>
                        <p style="margin-top: 8px; line-height: 1.6; color: var(--text-forest);"><?= nl2br(htmlspecialchars($livre['resume'] ?? 'Aucun résumé.')) ?></p>
                    </div>
                </div>

                <div style="padding-top: 20px; border-top: 1px solid #efeae4;">
                    <strong>Statut :</strong> 
                    <?php if ($livre['disponible']): ?>
                        <span class="badge badge-success">Disponible</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Emprunté</span>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    <?php else: ?>
        <div class="alert alert-danger" style="max-width: 600px;">Désolé, ce livre n'existe pas.</div>
    <?php endif; ?>

    <br>
    <a href="catalogue.php" class="link-details" style="font-size: 1.1rem;">← Retour au catalogue</a>
</div>

<?php require_once '../templates/footer.php'; ?>