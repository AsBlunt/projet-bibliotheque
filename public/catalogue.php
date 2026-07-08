<?php
require_once '../config/database.php';
$db = new Database();
$connexion = $db->getConnexion();

$recherche = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($recherche)) {
    $requete = "SELECT id, titre, auteur, categorie, disponible FROM livres 
                WHERE titre LIKE :recherche OR auteur LIKE :recherche";
    $stmt = $connexion->prepare($requete);
    $stmt->execute(['recherche' => '%' . $recherche . '%']);
} else {
    $requete = "SELECT id, titre, auteur, categorie, disponible FROM livres";
    $stmt = $connexion->prepare($requete);
    $stmt->execute();
}

$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../templates/header.php';
?>

<div class="hero-section">
    <div class="hero-left">
        <h1>Bibliothèque</h1>
        <p>Découvrez notre collection de livres, consultez leur disponibilité en temps réel et gérez facilement le catalogue de la bibliothèque.</p>
        <div>
            <a href="ajouter.php" class="btn btn-amber">+ Ajouter un livre</a>
        </div>
    </div>
    <div class="hero-right">
        <div style="width:70%; height:15px; background:rgba(255,255,255,0.1); border-radius:10px; position:absolute; top:35%;"></div>
        <div style="width:50%; height:15px; background:rgba(255,255,255,0.1); border-radius:10px; position:absolute; top:55%;"></div>
    </div>
</div>

<div class="main-content">

    <form action="catalogue.php" method="GET" class="search-container">
        <input type="text" name="search" value="<?= htmlspecialchars($recherche) ?>" class="search-input" placeholder="Rechercher par titre ou auteur...">
        <button type="submit" class="btn btn-amber" style="padding: 10px 22px;">Rechercher</button>
        <?php if (!empty($recherche)): ?>
            <a href="catalogue.php" class="btn" style="background:#efeae4; color:var(--text-forest); padding: 10px 15px;">X</a>
        <?php endif; ?>
    </form>

    <?php if (empty($livres)): ?>
        <div class="alert alert-danger">Aucun livre ne correspond à votre recherche "<?= htmlspecialchars($recherche) ?>".</div>
    <?php else: ?>
        <div class="books-grid">
            <?php foreach ($livres as $livre): ?>
                <div class="book-card">
                    
                    <?php 
                    $chemin_image = "../assets/images/" . $livre['id'] . ".jpg"; 
                    if (file_exists($chemin_image)): 
                    ?>
                        <img src="<?= $chemin_image ?>" alt="Couverture" style="width: 100%; height: 260px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                    <?php else: ?>
                        <div style="width: 100%; height: 260px; background: #efeae4; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-weight: 500; font-size: 0.9rem;">
                            Aucune couverture (<?= $livre['id'] ?>.jpg)
                        </div>
                    <?php endif; ?>

                    <div class="book-category"><?= htmlspecialchars($livre['categorie'] ?: 'Général') ?></div>
                    <div class="book-title"><?= htmlspecialchars($livre['titre']) ?></div>
                    <div class="book-author">par <?= htmlspecialchars($livre['auteur']) ?></div>
                    
                    <div class="book-footer">
                        <?php if ($livre['disponible']): ?>
                            <span class="badge badge-success">Disponible</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Emprunté</span>
                        <?php endif; ?>
                        
                        <a href="livre.php?id=<?= $livre['id'] ?>" class="link-details">Détails →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php require_once '../templates/footer.php'; ?>