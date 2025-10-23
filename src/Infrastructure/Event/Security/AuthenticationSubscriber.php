<?php

namespace App\Infrastructure\Event\Security;

use App\Domain\User\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;
use Psr\Log\LoggerInterface;

class AuthenticationSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            LoginSuccessEvent::class => ['onLoginSuccess', 0],
        ];
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
      
        if ($user instanceof User) {

            $user->setLoginAttempts(0);
            $user->setLastLogin(new \DateTime());
            
            try {
                $this->entityManager->persist($user);
                $this->entityManager->flush();

            } catch (\Exception $e) {
                $this->logger->error('Failed to update user login data', [
                    'user_id' => $user->getId(),
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }
        }
    }
}