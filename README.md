# Discountry

Projet APP Informatique ISEP (Ing3) — guide communautaire de villes françaises. La
communauté propose des lieux (célèbres ou pépites), validés par des modérateurs.

Technos imposées : HTML, CSS, JavaScript natifs, PHP natif (pas de framework, pas de
Composer), MySQL via PDO. Architecture MVC.

## Installation (XAMPP, Windows)

1. **Installer XAMPP** si ce n'est pas déjà fait (Apache + MySQL/MariaDB + PHP 8.2).
2. **Cloner le projet dans `htdocs`** :
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/Muhameid/DisCountry discountry
   ```
3. **Démarrer Apache et MySQL** depuis le panneau de contrôle XAMPP.
4. **Importer la base de données** dans phpMyAdmin (http://localhost/phpmyadmin), onglet
   « Importer » : `sql/discountry.sql`. Il crée la base et toutes les tables. Attention,
   il **efface** les tables existantes et leurs données à chaque import.
5. **Vérifier `app/config.php`** : par défaut, utilisateur `root` sans mot de passe
   (réglage de XAMPP). Ne le commit jamais avec un vrai mot de passe dedans.
   Pour utiliser une base locale distincte sans toucher à `discountry`, définissez
   la variable d'environnement `DISCOUNTRY_BDD_NOM` avec son nom.
6. **Ouvrir le site** : http://localhost/discountry/ (redirige vers `public/`).

## Pour coder

Tout est expliqué dans **[GUIDE.md](GUIDE.md)** : où est quoi, comment ajouter une page,
les 3 réflexes de sécurité, la recette Git.

## Tester le backoffice

Tant que la page de connexion n'existe pas, ouvrez
http://localhost/discountry/public/?route=dev/connexion-admin pour vous connecter avec le
premier compte admin de la base (il faut donc qu'il en existe un dans la table
`utilisateur`), puis http://localhost/discountry/public/?route=admin/faq.

Cette route n'existe **qu'en local** et **que si `MODE_DEV` vaut `true`** dans
`app/config.php`. **Passer `MODE_DEV` à `false` avant la démo.**
