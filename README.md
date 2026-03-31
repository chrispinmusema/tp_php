# Projet ISESOD - Inscription et Vérification des Dossiers

Ce projet PHP permet l'inscription des étudiants à l'ISESOD, la vérification des dossiers et la génération de rapports.

## Installation

1. Assurez-vous que XAMPP est installé et que Apache et MySQL sont démarrés.

2. Copiez ce dossier dans `C:\xampp\htdocs\TPHTTP\`.

3. Importez la base de données :
   - Ouvrez phpMyAdmin (http://localhost/phpmyadmin)
   - Créez une nouvelle base de données nommée `isesod`
   - Importez le fichier `db.sql`

4. Accédez au site : http://localhost/TPHTTP/

## Fonctionnalités

- **Inscription** : Formulaire d'inscription avec upload de document PDF
- **Vérification** : Page admin pour vérifier et changer le statut des dossiers
- **Reçu d'Inscription** : Génération de reçu pour chaque étudiant
- **Liste des Étudiants** : Affichage filtré par faculté

## Structure des Fichiers

- `index.php` : Page d'accueil avec menu
- `register.php` : Formulaire d'inscription
- `process_register.php` : Traitement de l'inscription
- `verify.php` : Vérification des dossiers
- `receipt.php` : Reçu d'inscription
- `list_students.php` : Liste des étudiants par faculté
- `config.php` : Configuration de la base de données
- `db.sql` : Script de création de la base de données
- `uploads/` : Dossier pour les documents uploadés

## Technologies Utilisées

- PHP 7+
- MySQL
- Bootstrap 5
- HTML/CSS
