# Discountry

Projet APP Informatique ISEP (Ing3) — guide communautaire de villes françaises. La
communauté propose des lieux (célèbres ou pépites), validés par des modérateurs.

Techno imposées : HTML, CSS, JavaScript natifs, PHP natif (pas de framework, pas de
Composer), MySQL via PDO. Architecture MVC.

## Installation (XAMPP, Windows)

1. **Installer XAMPP** si ce n'est pas déjà fait (Apache + MySQL/MariaDB + PHP 8.2).
2. **Cloner le projet dans `htdocs`** :
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/Muhameid/DisCountry discountry
   ```
3. **Démarrer Apache et MySQL** depuis le panneau de contrôle XAMPP.
4. **Importer la base de données** :
   - Ouvrir phpMyAdmin : http://localhost/phpmyadmin
   - Créer une base nommée `discountry` (ou laisser le script la créer).
   - Importer le fichier `sql/discountry.sql` (onglet "Importer").
   - Ce script peut être relancé sans risque : il supprime et recrée ses tables à chaque
     exécution.
5. **Vérifier les paramètres de connexion** dans `config/database.php` : par défaut,
   utilisateur `root` sans mot de passe (réglage par défaut de XAMPP). Ne change ce
   fichier que si ta base locale a des identifiants différents — et ne le commit jamais
   avec un mot de passe réel dedans.
6. **Ouvrir le site** dans le navigateur :
   ```
   http://localhost/discountry/
   ```
   Cette adresse redirige automatiquement vers `http://localhost/discountry/public/`.

## Pour comprendre comment le projet est organisé

Lis **[ARCHITECTURE.md](ARCHITECTURE.md)** avant d'écrire la moindre ligne de code : c'est
le document de règles de l'équipe (trajet d'une requête, ce qui va où, conventions,
règles Git).

## L'exemple à suivre : la FAQ

Toute nouvelle fonctionnalité se construit sur le modèle de la FAQ, qui montre les 4
couches du projet :

- `app/models/FaqModel.php` — le modèle (SQL)
- `app/validators/FaqValidator.php` — le validateur (règles du formulaire)
- `app/controllers/FaqController.php` — le contrôleur (orchestration)
- `app/views/faq/` — les vues (affichage)

Pages à tester :
- Page publique : `?route=faq/index`
- Backoffice (réservé admin) : `?route=faq/admin-liste`

### Tester le backoffice sans connexion

Une route de développement connecte un admin fictif en session, sans toucher à la base :

```
http://localhost/discountry/public/?route=dev/connexion-admin
```

**Cette route (`app/controllers/DevController.php`) doit être supprimée avant toute
démonstration ou mise en production** : elle laisse n'importe quel visiteur se connecter
comme administrateur. Elle est marquée en gros dans son propre fichier pour qu'on ne
l'oublie pas.

## Prompts IA

Si un prompt t'a aidé à écrire du code, note-le dans `prompts/ton-prenom.txt` (voir
`prompts/README.md`). Tu dois toujours pouvoir expliquer chaque ligne de ton code à
l'oral, IA ou pas.
