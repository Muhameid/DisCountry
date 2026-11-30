<?php
/**
 * Messages flash : un message court affiché une seule fois après une redirection
 * (ex. "Question ajoutée."), puis automatiquement effacé.
 */
class Flash
{
    public static function ajouter(string $type, string $message): void
    {
        $_SESSION['messages_flash'][] = [
            'type'    => $type, // 'succes' ou 'erreur'
            'message' => $message,
        ];
    }

    /**
     * Renvoie tous les messages en attente puis vide la liste,
     * pour qu'ils ne s'affichent qu'une seule fois.
     */
    public static function lireEtEffacer(): array
    {
        $messages = $_SESSION['messages_flash'] ?? [];
        unset($_SESSION['messages_flash']);

        return $messages;
    }
}
