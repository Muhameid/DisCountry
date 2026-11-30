<?php
/**
 * Pages d'erreur. Appelé automatiquement par le Router, mais aussi accessible
 * directement (ex. ?route=erreur/404) pour tester l'affichage.
 */
class ErreurController extends Controller
{
    public function erreur404(): void
    {
        $this->afficherErreur(404);
    }

    public function erreur403(): void
    {
        $this->afficherErreur(403);
    }
}
