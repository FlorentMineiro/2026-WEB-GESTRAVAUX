<?php
namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class NotificationService
{
    public function __construct(
        private MailerInterface $mailer,
        private UrlGeneratorInterface $urlGenerator
    ) {}

    /**
     * Confirmation à l'entrepreneur que son devis a été soumis
     */
    public function notifierSoumissionDevis(string $entrepreneurEmail, int $chantierId): void
    {
        $email = (new Email())
            ->from('no-reply@immosync.fr')
            ->to($entrepreneurEmail)
            ->subject('Confirmation de soumission de devis')
            ->html("<p>Votre devis pour le chantier n°$chantierId a bien été enregistré. Le gestionnaire vous tiendra informé.</p>");
        $this->mailer->send($email);
    }

    /**
     * Notification à l'inspecteur : un nouveau devis a été soumis sur un de ses chantiers
     */
    public function notifierInspecteurNouveauDevis(string $inspecteurEmail, int $chantierId, string $entrepreneurNom): void
    {
        $lien = $this->urlGenerator->generate('app_gestionnaire_chantier', ['id' => $chantierId], UrlGeneratorInterface::ABSOLUTE_URL);
        $email = (new Email())
            ->from('no-reply@immosync.fr')
            ->to($inspecteurEmail)
            ->subject('Nouveau devis soumis pour le chantier #' . $chantierId)
            ->html("
                <p>L'entrepreneur $entrepreneurNom a soumis un devis pour le chantier n°$chantierId.</p>
                <p>Connectez-vous pour le consulter : <a href='$lien'>Voir le chantier</a></p>
            ");
        $this->mailer->send($email);
    }

    /**
     * Notification à l'entrepreneur : son devis a été validé ou refusé
     */
    public function notifierStatutDevis(string $entrepreneurEmail, int $chantierId, bool $valide): void
    {
        $statut = $valide ? 'accepté' : 'refusé';
        $email = (new Email())
            ->from('no-reply@immosync.fr')
            ->to($entrepreneurEmail)
            ->subject('Votre devis a été ' . $statut)
            ->html("<p>Votre devis pour le chantier n°$chantierId a été $statut par le gestionnaire.</p>");
        $this->mailer->send($email);
    }

    /**
     * Messagerie simple : envoyer un message d'un acteur à un autre
     * (ex: entrepreneur -> inspecteur, ou inspecteur -> entrepreneur)
     */
    public function envoyerMessage(string $destinataireEmail, string $sujet, string $messageHtml, ?string $replyTo = null): void
    {
        $email = (new Email())
            ->from('no-reply@immosync.fr')
            ->to($destinataireEmail)
            ->subject($sujet)
            ->html($messageHtml);
        if ($replyTo) {
            $email->replyTo($replyTo);
        }
        $this->mailer->send($email);
    }

    /**
     * Notification de nouveau message dans la messagerie interne
     */
    public function notifierNouveauMessage(string $destinataireEmail, string $expediteurEmail, int $chantierId): void
    {
        $email = (new Email())
            ->from('no-reply@immosync.fr')
            ->to($destinataireEmail)
            ->subject('Nouveau message - Chantier n°' . $chantierId)
            ->html(
                "<p>Vous avez reçu un nouveau message de <strong>$expediteurEmail</strong> "
                . "concernant le chantier n°$chantierId.</p>"
                . "<p>Connectez-vous à votre espace pour le consulter.</p>"
            );
        $this->mailer->send($email);
    }
    // Ajouter cette nouvelle méthode :
    /**
     * Notification à l'inspecteur : un entrepreneur refuse un chantier
     */
    public function notifierRefusChantier(string $inspecteurEmail, int $chantierId, string $entrepreneurNom): void
    {
        $lien = $this->urlGenerator->generate('app_gestionnaire_chantier', ['id' => $chantierId], UrlGeneratorInterface::ABSOLUTE_URL);
        $email = (new Email())
            ->from('no-reply@immosync.fr')
            ->to($inspecteurEmail)
            ->subject('Refus de chantier - Chantier #' . $chantierId)
            ->html("
            <p>L'entrepreneur <strong>$entrepreneurNom</strong> a refusé le chantier n°$chantierId.</p>
            <p>Connectez-vous pour affecter ce chantier à un autre entrepreneur : <a href='$lien'>Voir le chantier</a></p>
        ");
        $this->mailer->send($email);
    }
}
