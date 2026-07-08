<?php
require_once '../config/database.php';
$db = new Database();
$connexion = $db->getConnexion();
$requete = "SELECT id, titre, auteur, categorie, disponible FROM livres";
$stmt = $connexion->prepare($requete);
$stmt->execute();
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
require_once '../templates/header.php';
?>

<h1>Catalogue des livres</h1>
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
<?php
require_once '../templates/footer.php';
?>