<?php
/** Pages "CGU" et "Mentions légales" (Patricia). */
class PagesController extends Controller
{
    public function cgu(): void
    {
        $this->vue('pages/cgu');
    }

    public function mentionsLegales(): void
    {
        $this->vue('pages/mentions-legales');
    }
}
