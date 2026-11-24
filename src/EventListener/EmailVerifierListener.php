<?php

namespace App\EventListener;

use App\Entity\User;
use App\Event\UserConfirmationEmailNotReceivedEvent;
use App\Event\UserRegisteredEvent;
use App\Security\EmailVerifier;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final class EmailVerifierListener
{
    public function __construct(
        private EmailVerifier $emailVerifier,
    ) {
    }

    #[AsEventListener(event: 'UserRegisteredEvent')]
    public function onUserRegisteredEvent(UserRegisteredEvent $event): void
    {
        $this->sendVerificationEmail($event->getUser());
    }

    #[AsEventListener(event: 'UserConfirmationEmailNotReceivedEvent')]
    public function onUserConfirmationEmailNotReceivedEvent(UserConfirmationEmailNotReceivedEvent $event): void
    {
        $this->sendVerificationEmail($event->getUser());
    }

    private function sendVerificationEmail(User $user): void
    {
        $this->emailVerifier->sendEmailConfirmation(
            'app_verify_email',
            $user,
            new TemplatedEmail()
                ->to((string) $user->getEmail())
                ->subject('Veuillez confirmer votre email')
                ->htmlTemplate('registration/confirmation_email.html.twig')
        );
    }
}
