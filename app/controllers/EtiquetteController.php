<?php
// Backoffice : gérer les étiquettes (?route=admin/etiquettes). Même principe que la FAQ admin.
class EtiquetteController extends Controller
{
    // La liste et le formulaire d'ajout sont sur la même page
    public function adminListe(): void
    {
        $this->exigerRole('admin');
        $request = new EtiquetteRequest();

        if ($request->valide()) {
            (new EtiquetteModel())->ajouter($request->get('libelle'));
            $this->rediriger('admin/etiquettes', 'Étiquette ajoutée.');
        }

        $etiquettes = (new EtiquetteModel())->lister();
        $this->afficher('etiquette/admin_liste', ['etiquettes' => $etiquettes, 'request' => $request],
            titre: 'Étiquettes - Backoffice', theme: 'verre');
    }

    public function adminSupprimer(): void
    {
        $this->exigerRole('admin');
        $this->exigerPost();

        (new EtiquetteModel())->supprimer((int) ($_POST['id'] ?? 0));
        $this->rediriger('admin/etiquettes', 'Étiquette supprimée.');
    }
}
