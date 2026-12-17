<?php
/**
 * Envoi d'e-mails (PHPMailer, 3 fichiers sources dans app/lib/PHPMailer/ — pas de
 * Composer dans ce projet, donc pas d'installation via composer require : on les
 * require nous-mêmes, une seule fois).
 */

use PHPMailer\PHPMailer\Exception as ExceptionPHPMailer;
use PHPMailer\PHPMailer\PHPMailer;

if (!class_exists(PHPMailer::class)) {
    require __DIR__ . '/lib/PHPMailer/Exception.php';
    require __DIR__ . '/lib/PHPMailer/SMTP.php';
    require __DIR__ . '/lib/PHPMailer/PHPMailer.php';
}

class Mailer
{
    /**
     * Envoie le lien de réinitialisation de mot de passe par e-mail.
     *
     * Ne lève JAMAIS d'exception : une erreur SMTP (identifiants faux, serveur injoignable…)
     * est tracée dans le journal du serveur et renvoie false. CompteController::
     * motDePasseOublie() affiche quand même son message générique dans ce cas : voir
     * pourquoi dans ce contrôleur (énumération de comptes).
     */
    public static function envoyerReinitialisation(string $email, string $pseudo, string $lien): bool
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = SMTP_HOTE;
            $mail->Port = SMTP_PORT;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_UTILISATEUR;
            $mail->Password = SMTP_MOT_DE_PASSE;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(SMTP_EXPEDITEUR, SMTP_EXPEDITEUR_NOM);
            $mail->addAddress($email, $pseudo);

            $mail->isHTML(false);
            $mail->Subject = 'Réinitialisation de votre mot de passe Discountry';
            $mail->Body =
                "Bonjour $pseudo,\n\n"
                . "Cliquez sur ce lien pour réinitialiser votre mot de passe : $lien\n\n"
                . "Ce lien est valable 2 heures et ne peut être utilisé qu'une seule fois.\n"
                . "Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail.";

            $mail->send();

            return true;
        } catch (ExceptionPHPMailer $erreur) {
            error_log('Echec envoi mail de reinitialisation : ' . $erreur->getMessage());

            return false;
        }
    }
}
