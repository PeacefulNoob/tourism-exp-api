<?php

namespace App\Infrastructure\DataPersister\State;

use ApiPlatform\State\ProcessorInterface;
use App\Domain\Experience\Entity\Experience;
use ApiPlatform\Metadata\Operation;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class ExperienceHostProcessor implements ProcessorInterface
{
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
    private TokenStorageInterface $tokenStorage,
        private LoggerInterface $logger
    ) {}

    public function process($data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
            if ($data instanceof Experience) {
                $user = $this->tokenStorage->getToken()?->getUser();
                $data->setHost($user);
            }
            return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
          
    }
}
