<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class EmailService
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    public function sendCofirmationEmail(
        string $userEmail, string $confirmationUrl
    ) : void
    {
        $email = (new Email())
            ->from('noreply@gamehub.com')
            ->to($userEmail)
            ->subject('Account confirmation')
            ->html('
                <h1>Welcome to GameHub!</h1>
                <p>To confirm and activate you account, please click the link below :</p>
                <a href="' . htmlspecialchars($confirmationUrl, ENT_QUOTES, 'UTF-8') . '">Confirm my account</a>
            ');
        $this->mailer->send($email);
    }
}
