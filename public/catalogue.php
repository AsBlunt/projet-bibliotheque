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
<a href="ajouter.php" style="display: inline-block; margin-bottom: 20px; padding: 10px 15px; background-color: #5cb85c; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
    + Ajouter un nouveau livre
</a>
<h1>Catalogue des livres</h1>
<form action="catalogue.php" method="GET" style="margin-bottom: 20px;">
    <input type="text"
        name="search"
        value="<?= htmlspecialchars($recherche) ?>"
        placeholder="Rechercher par titre ou auteur..."
        style="padding: 8px; width: 300px; border: 1px solid #ddd; border-radius: 4px;">

    <button type="submit" style="padding: 8px 15px; background-color: #0066cc; color: white; border: none; border-radius: 4px; cursor: pointer;">
        Rechercher
    </button>
    <?php if (!empty($recherche)): ?>
        <a href="catalogue.php" style="margin-left: 10px; color: #666; text-decoration: none;">Effacer</a>
    <?php endif; ?>
</form>
<?php if (empty($livres)): ?>
    <p style="color: #d9534f; font-weight: bold; background-color: #f2dede; padding: 15px; border-radius: 4px;">
        Aucun résultat trouvé pour "<?= htmlspecialchars($recherche) ?>".
    </p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Catégorie</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livres as $livre): ?>
                <tr>
                    <td><?= htmlspecialchars($livre['titre']) ?></td>
                    <td><?= htmlspecialchars($livre['auteur']) ?></td>
                    <td><?= htmlspecialchars($livre['categorie']) ?></td>
                    <td>
                        <?php if ($livre['disponible']): ?>
                            <span class="disponible">Disponible</span>
                        <?php else: ?>
                            <span class="indisponible">Emprunté</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="livre.php?id=<?= $livre['id'] ?>">Voir les détails</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require_once '../templates/footer.php'; ?>