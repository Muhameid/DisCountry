-- =====================================================================
-- MISE À JOUR D'UNE BASE DÉJÀ INSTALLÉE (Cédric, 18 décembre 2026)
-- =====================================================================
-- À importer UNE fois dans phpMyAdmin si votre base a encore les types
-- Manger, Voir, Faire et Sortir. Une base installée à partir de maintenant
-- avec sql/discountry.sql a déjà les nouveaux noms : rien à faire.
-- On ne recrée pas les tables, donc les comptes et les lieux ajoutés restent.
-- =====================================================================

USE discountry;

-- Les nouveaux noms des types de lieux (les mêmes partout sur le site).
UPDATE type_lieu SET libelle = 'Restos et cafés'      WHERE libelle = 'Manger';
UPDATE type_lieu SET libelle = 'Musées et monuments'  WHERE libelle = 'Voir';
UPDATE type_lieu SET libelle = 'Balades et activités' WHERE libelle = 'Faire';
UPDATE type_lieu SET libelle = 'Bars et soirées'      WHERE libelle = 'Sortir';

-- Les deux jardins de la démo n'apparaissent plus qu'en "Balades et activités"
-- (avant, ils étaient aussi rangés dans "Voir").
DELETE lt FROM lieu_type lt
JOIN lieu l       ON l.id_lieu = lt.id_lieu
JOIN type_lieu t  ON t.id_type = lt.id_type
WHERE l.nom IN ('Jardin du Luxembourg', 'Jardin des Curiosités')
  AND t.libelle = 'Musées et monuments';
