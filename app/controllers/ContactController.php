<?php
/** Page "Contact" (Patricia). Contenu à écrire dans app/views/contact/index.php. */
class ContactController extends Controller
{
    public function index(): void
    {
        $this->afficher('contact/index', titre: 'Contact', css: 'contact');
    }
}
