
<?php
/**
 * CONTROLEUR du journal de moderation.
 */
class JournalController extends Controller
{
    /**
     * Affiche le journal de moderation pour les administrateurs.
     */
    public function adminListe(): void
    {
        $this->exigerRole('admin');

        $dateSaisie = trim((string) ($_GET['date'] ?? ''));
        $dateValide = null;
        $erreurDate = null;

        if ($dateSaisie !== '') {
            $dateObjet = DateTimeImmutable::createFromFormat('!Y-m-d', $dateSaisie);
            $erreurs = DateTimeImmutable::getLastErrors();

            $dateInvalide = (
                $dateObjet === false
                || ($erreurs !== false && (
                    $erreurs['warning_count'] > 0
                    || $erreurs['error_count'] > 0
                ))
                || ($dateObjet !== false && $dateObjet->format('Y-m-d') !== $dateSaisie)
            );

            if ($dateInvalide) {
                $erreurDate = 'La date saisie est invalide.';
            } else {
                $dateValide = $dateSaisie;
            }
        }

        $journal = (new JournalModel())->lister($dateValide);

        $this->afficher(
            'admin/journal',
            [
                'journal' => $journal,
                'date' => $dateSaisie,
                'erreurDate' => $erreurDate,
            ],
            titre: 'Journal de modération',
            css: 'journal',
            theme: 'verre'
        );
    }
}
