<?php /* Page 403. Reçoit $precision : un message plus précis, ou null. */ ?>
<h1>403 — Accès refusé</h1>
<p><?= e($precision ?? "Vous n'avez pas le droit d'accéder à cette page.") ?></p>
<p><a href="?route=accueil">Retour à l'accueil</a></p>
