<?php
/** Page "Villes" (Timothy). Contenu à écrire dans app/views/ville/index.php. */
class VilleController extends Controller
{
    public function index(): void
    {
        $this->afficher('ville/index', titre: 'Les villes', css: 'ville');
    }
}
