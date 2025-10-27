<?php
namespace App\Infrastructure\ApiPlatform\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Booking\Validator\BookingValidator;
use App\Domain\Booking\Entity\Booking;

class BookingProcessor implements ProcessorInterface
{
    public function __construct(
        private ProcessorInterface $persistProcessor,
        private BookingValidator $validator
    ) {}

    public function process($data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        if ($data instanceof Booking) {
            $this->validator->validateCapacity(
                $data->getExperience(),
                $data->getDate(),
                $data->getNumberOfPeople()
            );
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}