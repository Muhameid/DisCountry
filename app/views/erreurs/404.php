<?php /* Page 404. Reçoit $precision : un message plus précis, ou null. */ ?>
<h1>404 — Page introuvable</h1>
<p><?= e($precision ?? "Cette page n'existe pas, ou pas encore.") ?></p>
<p><a href="?route=accueil">Retour à l'accueil</a></p>
