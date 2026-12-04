<?php
/** Pages "CGU" et "Mentions légales" (Patricia). */
class PageController extends Controller
{
    public function cgu(): void
    {
        $this->afficher('pages/cgu', titre: "Conditions générales d'utilisation", css: 'cgu');
    }

    public function mentionsLegales(): void
    {
        $this->afficher('pages/mentions_legales', titre: 'Mentions légales', css: 'mentions_legales');
    }
}
