<?php
/**
 * Constantes du site. Un seul endroit à modifier si un seuil change.
 */

// Modération : à partir de combien d'avis un lieu est-il assez noté pour être surveillé ?
const SEUIL_ALERTE_NB_AVIS = 10;

// Modération : à partir de quel pourcentage d'avis négatifs faut-il alerter un modérateur ?
const SEUIL_ALERTE_POURCENTAGE_NEGATIF = 50;

// Modération : au-delà de combien de signalements en 24h un lieu est-il mis en alerte ?
const SEUIL_ALERTE_SIGNALEMENTS_24H = 5;
