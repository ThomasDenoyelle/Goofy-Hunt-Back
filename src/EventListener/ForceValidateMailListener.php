<?php

namespace App\EventListener;

use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Routing\RouterInterface;

final class ForceValidateMailListener
{
    public function __construct(
        private Security $security,
        private RouterInterface $router,
    ) {
    }

    #[AsEventListener]
    public function onRequestEvent(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $currentRoute = $event->getRequest()->attributes->get('_route');
        $allowedRoutes = [
            'app_verify_email_resend',
            'app_verify_email',
            'app_logout',
        ];

        if (in_array($currentRoute, $allowedRoutes, true)) {
            return;
        }

        $user = $this->security->getUser();

        if ($user instanceof User && !$user->isVerified()) {
            $url = $this->router->generate('app_verify_email_resend');
            $response = new RedirectResponse($url);

            $event->setResponse($response);
        }
    }
}
