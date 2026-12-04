<?php
/** Page "Lieux" (Olivier). Contenu à écrire dans app/views/lieu/index.php. */
class LieuController extends Controller
{
    public function index(): void
    {
        $this->afficher('lieu/index', titre: 'Les lieux', css: 'lieu');
    }
}
