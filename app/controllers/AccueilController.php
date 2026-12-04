<?php
/** Page d'accueil (Maëlle). Contenu à écrire dans app/views/accueil/index.php. */
class AccueilController extends Controller
{
    public function index(): void
    {
        $this->afficher('accueil/index', css: 'accueil');
    }
}
