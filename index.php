<?php
/**
 * Ce fichier ne fait que rediriger vers public/, le seul dossier destiné au navigateur.
 * Tout le reste du projet (app/, config/, sql/) ne doit jamais être accessible directement.
 */
header('Location: public/');
exit;
