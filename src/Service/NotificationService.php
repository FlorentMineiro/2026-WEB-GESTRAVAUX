<?php
namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class NotificationService
{
    public function __construct(private MailerInterface $mailer) {}

    public function notifierSoumissionDevis(string $entrepreneurEmail, int $chantierId): void
    {
        $email = (new Email())
            ->from('no-reply@immosync.fr')
            ->to($entrepreneurEmail)
            ->subject('Confirmation de soumission de devis')
            ->html("<p>Votre devis pour le chantier n°$chantierId a bien été enregistré. Le gestionnaire vous tiendra informé.</p>");
        $this->mailer->send($email);
    }
}
