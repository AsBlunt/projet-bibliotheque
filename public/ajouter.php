<?php
require_once '../config/database.php';
$db = new Database();
$connexion = $db->getConnexion();

$titre = $auteur = $isbn = $categorie = $annee = $resume = '';
$erreurs = [];
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $auteur = isset($_POST['auteur']) ? trim($_POST['auteur']) : '';
    $isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : '';
    $categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';
    $annee = isset($_POST['annee']) ? trim($_POST['annee']) : '';
    $resume = isset($_POST['resume']) ? trim($_POST['resume']) : '';

    if (empty($titre)) $erreurs[] = "Le titre est obligatoire.";
    if (empty($auteur)) $erreurs[] = "L'auteur est obligatoire.";
    if (empty($isbn)) $erreurs[] = "L'ISBN est obligatoire.";

    if (empty($erreurs)) {
        $requete = "INSERT INTO livres (titre, auteur, isbn, categorie, annee, resume, disponible) 
                    VALUES (:titre, :auteur, :isbn, :categorie, :annee, :resume, 1)";
        $stmt = $connexion->prepare($requete);

        try {
            $stmt->execute([
                'titre' => $titre,
                'auteur' => $auteur,
                'isbn' => $isbn,
                'categorie' => $categorie,
                'annee' => !empty($annee) ? $annee : null,
                'resume' => !empty($resume) ? $resume : null
            ]);
            $succes = "Le livre a été ajouté avec succès !";
            $titre = $auteur = $isbn = $categorie = $annee = $resume = '';
        } catch (PDOException $e) {
            $erreurs[] = "Erreur lors de l'ajout : " . $e->getMessage();
        }
    }
}

require_once '../templates/header.php';
?>

<div class="main-content">
    <div style="max-width: 600px; margin: 0 auto;">
        <h1 style="margin-bottom: 30px;">Ajouter un nouveau livre</h1>

        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($succes)): ?>
            <div class="alert" style="background-color: #e2f3ee; color: #1b3d33; border: 1px solid #bce1d5;">
                <?= $succes ?>
            </div>
        <?php endif; ?>

        <form action="ajouter.php" method="POST" class="book-card" style="gap: 15px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 0.95rem;">Titre *</label>
                <input type="text" name="titre" value="<?= htmlspecialchars($titre) ?>" style="padding: 12px; border: 1px solid #efeae4; border-radius: 8px; background: var(--bg-cream); outline: none; font-size: 1rem; color: var(--text-forest);" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 0.95rem;">Auteur *</label>
                <input type="text" name="auteur" value="<?= htmlspecialchars($auteur) ?>" style="padding: 12px; border: 1px solid #efeae4; border-radius: 8px; background: var(--bg-cream); outline: none; font-size: 1rem; color: var(--text-forest);" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 0.95rem;">ISBN *</label>
                <input type="text" name="isbn" value="<?= htmlspecialchars($isbn) ?>" style="padding: 12px; border: 1px solid #efeae4; border-radius: 8px; background: var(--bg-cream); outline: none; font-size: 1rem; color: var(--text-forest);" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 0.95rem;">Catégorie</label>
                <input type="text" name="categorie" value="<?= htmlspecialchars($categorie) ?>" style="padding: 12px; border: 1px solid #efeae4; border-radius: 8px; background: var(--bg-cream); outline: none; font-size: 1rem; color: var(--text-forest);">
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: 600; font-size: 0.95rem;">Année de publication</label>
                <input type="number" name="annee" value="<?= htmlspecialchars($annee) ?>" style="padding: 12px; border: 1px solid #efeae4; border-radius: 8px; background: var(--bg-cream); outline: none; font-size: 1rem; color: var(--text-forest);">
            </div>

            <div style="display: flex; flex-direction: column; gap: 5px; margin-bottom: 15px;">
                <label style="font-weight: 600; font-size: 0.95rem;">Résumé</label>
                <textarea name="resume" rows="4" style="padding: 12px; border: 1px solid #efeae4; border-radius: 8px; background: var(--bg-cream); outline: none; font-size: 1rem; color: var(--text-forest); resize: vertical;"><?= htmlspecialchars($resume) ?></textarea>
            </div>

            <button type="submit" class="btn btn-amber" style="width: 100%;">Enregistrer le livre</button>
        </form>

        <br>
        <a href="catalogue.php" class="link-details" style="font-size: 1.1rem;">← Retour au catalogue</a>
    </div>
</div>

<?php require_once '../templates/footer.php'; ?>