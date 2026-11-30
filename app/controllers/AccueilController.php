<?php
/**
 * Page d'accueil. Pour l'instant, une page provisoire : le membre qui prendra
 * cette fonctionnalité n'aura qu'à remplir app/views/accueil/index.php.
 */
class AccueilController extends Controller
{
    public function index(): void
    {
        $this->vue('accueil/index');
    }
}
