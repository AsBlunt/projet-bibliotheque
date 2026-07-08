<?php
require_once '../config/database.php';
$db = new Database();
$connexion = $db->getConnexion();
$erreurs = [];
$succes = "";
$titre = $auteur = $categorie = $isbn = $annee = $resume = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $categorie = trim($_POST['categorie']);
    $isbn = trim($_POST['isbn']);
    $annee = trim($_POST['annee']);
    $resume = trim($_POST['resume']);
    if (empty($titre)) {
        $erreurs[] = "Le titre du livre est obligatoire.";
    }
    if (empty($auteur)) {
        $erreurs[] = "L'auteur du livre est obligatoire.";
    }
    if (empty($isbn)) {
        $erreurs[] = "Le code ISBN est obligatoire.";
    }
    if (!empty($annee) && (!is_numeric($annee) || $annee < 0 || $annee > date('Y'))) {
        $erreurs[] = "L'année de publication n'est pas valide.";
    }
    if (!empty($isbn)) {
        $reqCheck = "SELECT COUNT(*) FROM livres WHERE isbn = :isbn";
        $stmtCheck = $connexion->prepare($reqCheck);
        $stmtCheck->execute(['isbn' => $isbn]);
        if ($stmtCheck->fetchColumn() > 0) {
            $erreurs[] = "Un livre avec cet ISBN existe déjà dans le catalogue.";
        }
    }
    if (empty($erreurs)) {
        $reqInsert = "INSERT INTO livres (titre, auteur, categorie, isbn, annee, resume, disponible) 
                      VALUES (:titre, :auteur, :categorie, :isbn, :annee, :resume, 1)";
        $stmtInsert = $connexion->prepare($reqInsert);
        $execution = $stmtInsert->execute([
            'titre' => $titre,
            'auteur' => $auteur,
            'categorie' => $categorie,
            'isbn' => $isbn,
            'annee' => empty($annee) ? null : $annee,
            'resume' => empty($resume) ? null : $resume
        ]);

        if ($execution) {
            $succes = "Le livre « " . htmlspecialchars($titre) . " » a bien été ajouté au catalogue !";
            $titre = $auteur = $categorie = $isbn = $annee = $resume = "";
        } else {
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement.";
        }
    }
}

require_once '../templates/header.php';
?>
<div style="max-width: 600px; margin: 0 auto;">
    <h1>Ajouter un nouveau livre</h1>
    <?php if (!empty($erreurs)): ?>
        <div style="background-color: #f2dede; color: #a94442; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= htmlspecialchars($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if (!empty($succes)): ?>
        <div style="background-color: #dff0d8; color: #3c763d; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold;">
            <?= $succes ?>
        </div>
    <?php endif; ?>
    <form action="ajouter.php" method="POST" style="background: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Titre *</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($titre) ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Auteur *</label>
            <input type="text" name="auteur" value="<?= htmlspecialchars($auteur) ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">ISBN *</label>
            <input type="text" name="isbn" value="<?= htmlspecialchars($isbn) ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Catégorie</label>
            <input type="text" name="categorie" value="<?= htmlspecialchars($categorie) ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Année de publication</label>
            <input type="number" name="annee" value="<?= htmlspecialchars($annee) ?>" style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold; margin-bottom:5px;">Résumé</label>
            <textarea name="resume" rows="5" style="width: 100%; padding: 8px; box-sizing: border-box;"><?= htmlspecialchars($resume) ?></textarea>
        </div>

        <p style="font-size: 0.9em; color: #666;">* Champs obligatoires</p>

        <button type="submit" style="padding: 10px 20px; background-color: #5cb85c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1em;">
            Ajouter le livre
        </button>
    </form>

    <br>
    <a href="catalogue.php" style="text-decoration: none; color: #0066cc;">← Retour au catalogue</a>
</div>

<?php require_once '../templates/footer.php'; ?>