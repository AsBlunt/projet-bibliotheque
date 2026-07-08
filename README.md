# Projet bibliothèque

Application web en PHP et MySQL pour gérer le catalogue d'une bibliothèque.

## Fonctionnalités
- Catalogue avec affichage des livres sous forme de cartes
- Barre de recherche par titre ou auteur
- Page de détails pour chaque livre (ISBN, année, résumé, disponibilité)
- Formulaire d'ajout pour intégrer de nouveaux livres

## Installation

1. Copiez le dossier du projet dans le répertoire de votre serveur local (WampServer, XAMPP, etc...)
2. Créez une base de données MySQL et importez-y le fichier `database.sql`
3. Ouvrez votre navigateur et accédez à l'adresse : `http://localhost/.../public/catalogue.php`

## Structure du projet
- `assets/` : Fichiers CSS et JavaScript
- `config/` : Connexion à la base de données
- `public/` : Pages principales du site (catalogue, ajout, détails)
- `templates/` : Header et footer communs