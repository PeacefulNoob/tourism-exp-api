<?php
namespace App\Domain\Booking\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class BookingNumberOfPeople extends Constraint
{
    public string $message = 'You cannot book more than {{ max }} people for this experience.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
