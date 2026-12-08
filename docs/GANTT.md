# Diagramme de Gantt

Planning prévu du 08/12/2026 à la soutenance (semaine du 18/01/2027). Chaque barre est une issue GitHub.
Dates repères tirées du planning du livret : démo client le 18/12, vacances ou entreprise du 21/12 au 03/01,
oraux d'évaluation les 05, 08, 12 et 15/01, soutenance la semaine du 18/01 (date exacte à venir).

Si une tâche prend du retard, on décale sa barre ici dans la même PR que le code.

```mermaid
gantt
    title Discountry - planning APP Informatique
    dateFormat YYYY-MM-DD
    axisFormat %d/%m
    section Repères
    Démo client :milestone, 2026-12-18, 0d
    Vacances ou entreprise :crit, 2026-12-19, 2027-01-04
    Oral 1 :milestone, 2027-01-05, 0d
    Oral 2 :milestone, 2027-01-08, 0d
    Oral 3 :milestone, 2027-01-12, 0d
    Oral 4 :milestone, 2027-01-15, 0d
    Soutenance (semaine) :milestone, 2027-01-18, 0d
    section Maëlle
    n°5 Accueil  - lieux rangés par type, les mieux notés d'abord :2026-12-08, 2026-12-12
    n°6 Recherche simple par mot-clé :2026-12-11, 2026-12-16
    n°7 Signaler un lieu, un avis ou une photo :2027-01-04, 2027-01-07
    n°8 Modérateur  - traiter les signalements :2027-01-06, 2027-01-10
    n°9 Modérateur  - liste « à vérifier » (alertes avis négatifs) :2027-01-09, 2027-01-14
    n°10 Menu mobile (bouton burger) :2027-01-13, 2027-01-16
    section Timothy
    n°11 Liste des villes :2026-12-08, 2026-12-11
    n°12 Page d'une ville :2026-12-10, 2026-12-16
    n°13 Commerçant  - revendiquer un lieu :2027-01-04, 2027-01-07
    n°14 Admin  - gérer les villes et leurs quartiers :2027-01-06, 2027-01-10
    n°15 Admin  - tableau de bord :2027-01-09, 2027-01-13
    n°16 Carte de la ville (explorer la carte) :2027-01-12, 2027-01-16
    section Olivier
    n°36 Fiche d'un lieu :2026-12-08, 2026-12-16
    n°37 Noter et commenter un lieu :2027-01-04, 2027-01-07
    n°38 Modérateur  - valider ou refuser les pépites :2027-01-06, 2027-01-10
    n°39 Modérateur  - traiter les revendications :2027-01-09, 2027-01-12
    n°40 Admin  - journal de modération :2027-01-11, 2027-01-14
    n°41 Étoiles cliquables pour la note :2027-01-13, 2027-01-16
    section Patricia
    n°23 CGU et mentions légales lues en base :2026-12-08, 2026-12-11
    n°24 Formulaire de contact :2026-12-10, 2026-12-16
    n°25 Admin  - modifier les CGU et les mentions légales :2027-01-04, 2027-01-07
    n°26 Admin  - lire les messages de contact :2027-01-06, 2027-01-09
    n°28 Vérification du formulaire de contact avant envoi :2027-01-08, 2027-01-12
    n°27 Espace commerçant  - ma fiche et les avis :2027-01-11, 2027-01-16
    section Cédric
    n°18 Proposer une pépite :2026-12-08, 2026-12-12
    n°17 Liste des lieux avec filtres combinables :2026-12-11, 2026-12-16
    n°21 Favoris  - ajouter / retirer un lieu :2027-01-04, 2027-01-07
    n°19 Admin  - gérer les lieux célèbres :2027-01-06, 2027-01-10
    n°20 Admin  - gérer les étiquettes :2027-01-09, 2027-01-12
    n°22 Aperçu de la fiche pendant la proposition :2027-01-11, 2027-01-16
    section Mouhammed
    n°29 Inscription :2026-12-08, 2026-12-11
    n°30 Connexion et déconnexion :2026-12-10, 2026-12-12
    n°32 Modifier mon profil :2027-01-04, 2027-01-06
    n°33 Admin  - utilisateurs et rôles :2027-01-05, 2027-01-09
    n°31 Mon profil  - propositions, favoris, badge :2027-01-08, 2027-01-12
    n°34 Mot de passe oublié (priorité moyenne) :2027-01-11, 2027-01-15
    n°35 Inscription  - mots de passe identiques et afficher / masquer :2027-01-14, 2027-01-16
    section Tous
    n°42 Données de démo  - 2 villes chacun :2026-12-08, 2026-12-17
    Préparer la démo client (diapo + scénario) :2026-12-16, 2026-12-18
    n°43 Livrables de la soutenance :2027-01-15, 2027-01-21
```
