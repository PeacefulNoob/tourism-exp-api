<?php

namespace App\Infrastructure\DataPersister\State;

use ApiPlatform\State\ProcessorInterface;
use App\Domain\Booking\Entity\Booking;
use ApiPlatform\Metadata\Operation;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class BookingCreatorProcessor implements ProcessorInterface
{
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
    private TokenStorageInterface $tokenStorage,
        private LoggerInterface $logger
    ) {}

    public function process($data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
            if ($data instanceof Booking) {
                $user = $this->tokenStorage->getToken()?->getUser();
                $data->setUser($user);
            }
            return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
          
    }
}
