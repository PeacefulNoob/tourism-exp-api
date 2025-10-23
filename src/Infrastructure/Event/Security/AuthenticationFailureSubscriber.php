<?php
namespace App\Infrastructure\Event\Security;

    use App\Domain\User\Entity\User;
    use Doctrine\ORM\EntityManagerInterface;
    use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationFailureEvent;
    use Lexik\Bundle\JWTAuthenticationBundle\Events;
    use Symfony\Component\EventDispatcher\EventSubscriberInterface;
    use Symfony\Component\HttpFoundation\JsonResponse;
    use Symfony\Component\HttpFoundation\Response;
    use Psr\Log\LoggerInterface;

    class AuthenticationFailureSubscriber implements EventSubscriberInterface
    {
        public function __construct(
            private LoggerInterface $logger,
            private EntityManagerInterface $entityManager
        ) {}

        public static function getSubscribedEvents(): array
        {
            return [
                Events::AUTHENTICATION_FAILURE => 'onAuthenticationFailureResponse',
            ];
        }

        public function onAuthenticationFailureResponse(AuthenticationFailureEvent $event): void
        {
            $request = $event->getRequest();
            $content = json_decode($request->getContent(), true);
            $email = $content['email'];
            if ($email) {
                $this->logger->warning('Failed login attempt', [
                    'email' => $email,
                    'timestamp' => new \DateTime()
                ]);

                $user = $this->entityManager->getRepository(User::class)
                    ->findOneBy(['email' => $email]);

                if ($user instanceof User) {
                    $attempts = $user->getLoginAttempts() + 1;
                    $user->setLoginAttempts($attempts);
                    $user->setLastLoginAttempt(new \DateTime());

                    try {
                        $this->entityManager->persist($user);
                        $this->entityManager->flush();
                        
                        $this->logger->info('Updated failed login attempts', [
                            'user_id' => $user->getId(),
                            'email' => $user->getEmail(),
                            'attempts' => $attempts,
                            'last_attempt' => new \DateTime()
                        ]);

                        if ($attempts >= 5) {
                            $this->logger->warning('Multiple failed login attempts detected', [
                                'user_id' => $user->getId(),
                                'email' => $user->getEmail(),
                                'attempts' => $attempts
                            ]);
                        }
                    } catch (\Exception $e) {
                        $this->logger->error('Failed to update login attempts', [
                            'user_id' => $user->getId(),
                            'error' => $e->getMessage()
                        ]);
                        throw $e;
                    }
                }
            }
        }
    }