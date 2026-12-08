# Répartition du travail

Chaque membre a **un peu de tout** : une page publique, un formulaire, du backoffice et un petit
morceau de JavaScript. C'est ce qu'attend le livret (« tous les membres montent en compétence »)
et ce qui prépare chacun aux oraux individuels de janvier.

Toutes les tâches sont des [issues GitHub](https://github.com/Muhameid/DisCountry/issues), avec une étiquette par personne et un jalon :

| Jalon | Date | Ce qu'on doit avoir |
|---|---|---|
| Démo client (18/12/2026) | ven. 18/12 | chacun sa page publique qui lit la base + inscription/connexion et « Proposer une pépite » (demandés par Mme Kazi) + contact |
| Site complet (15/01/2027) | ven. 15/01 | toutes les fonctionnalités |
| Soutenance (semaine du 18/01/2027) | à définir | livrables déposés, démo répétée |

## Qui fait quoi

| | Page publique | Formulaire | Backoffice | JavaScript |
|---|---|---|---|---|
| **Maëlle** | #5 Accueil : lieux rangés par type, les mieux notés d'abord<br>#6 Recherche simple par mot-clé | #7 Signaler un lieu, un avis ou une photo | #8 Modérateur : traiter les signalements<br>#9 Modérateur : liste « à vérifier » (alertes avis négatifs) | #10 Menu mobile (bouton burger) |
| **Timothy** | #11 Liste des villes<br>#12 Page d'une ville | #13 Commerçant : revendiquer un lieu | #14 Admin : gérer les villes et leurs quartiers<br>#15 Admin : tableau de bord | #16 Carte de la ville (explorer la carte) |
| **Olivier** | #36 Fiche d'un lieu | #37 Noter et commenter un lieu | #38 Modérateur : valider ou refuser les pépites<br>#39 Modérateur : traiter les revendications<br>#40 Admin : journal de modération | #41 Étoiles cliquables pour la note |
| **Patricia** | #23 CGU et mentions légales lues en base | #24 Formulaire de contact | #25 Admin : modifier les CGU et les mentions légales<br>#26 Admin : lire les messages de contact<br>#27 Espace commerçant : ma fiche et les avis | #28 Vérification du formulaire de contact avant envoi |
| **Cédric** | #17 Liste des lieux avec filtres combinables | #18 Proposer une pépite<br>#21 Favoris : ajouter / retirer un lieu | #19 Admin : gérer les lieux célèbres<br>#20 Admin : gérer les étiquettes | #22 Aperçu de la fiche pendant la proposition |
| **Mouhammed** | #31 Mon profil : propositions, favoris, badge | #29 Inscription<br>#30 Connexion et déconnexion<br>#32 Modifier mon profil<br>#34 Mot de passe oublié (priorité moyenne) | #33 Admin : utilisateurs et rôles | #35 Inscription : mots de passe identiques et afficher / masquer |

En plus, pour tout le monde : #4 Questions à trancher avant de coder, #42 Données de démo : 2 villes chacun, #43 Livrables de la soutenance.

## Ordre de travail

1. **Cette semaine (démo du 18/12)** : les issues du jalon « Démo client ». La connexion (Mouhammed)
   passe en premier, tout le monde en a besoin pour tester. En attendant, la route
   `dev/connexion-admin` du README permet déjà de tester le backoffice.
2. **Après la démo** : formulaires, backoffice, puis JavaScript.
3. Les boutons qui vont sur la fiche d'un lieu (avis, favori, signaler, revendiquer) attendent la
   fiche d'Olivier : on code d'abord sa propre page, on ajoute le bouton ensuite.

## Comment on travaille (pour que chacun commit au fur et à mesure)

- **Une issue = une branche = une pull request.** Branche nommée `prenom/sujet`, par exemple `maelle/accueil`.
- **Petits commits** dès qu'un morceau marche (« Accueil : rangée Manger depuis la base »), pas un énorme commit la veille.
- Dans la description de la PR : `Closes #numéro` (l'issue se ferme toute seule au merge) et le lien de la carte Trello.
- Dans `app/routes.php`, chacun ajoute ses routes **dans son bloc** : moins de conflits Git.
- Prompts IA notés dans `prompts/prenom.txt` (règle du livret, section 4.4).
- Sur le Trello, une carte par issue, avec le lien de l'issue : les règles du board s'appliquent (une seule carte « En cours » par personne, lien de la PR dans la carte).
- Le planning est dans [GANTT.md](GANTT.md) : si une tâche glisse, on décale sa barre.

## Questions à trancher

Les points que le diapo et le livret ne disent pas sont dans l'issue #4. On n'invente rien : on décide en équipe
ou avec la cliente, puis on met à jour l'issue concernée.
