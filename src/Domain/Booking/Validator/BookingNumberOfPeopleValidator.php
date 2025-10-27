<?php
namespace App\Domain\Booking\Validator;

use App\Domain\Booking\Entity\Booking;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class BookingNumberOfPeopleValidator extends ConstraintValidator
{
    public function validate($booking, Constraint $constraint)
    {
        if (!$booking instanceof Booking) {
            return;
        }

        $experience = $booking->getExperience();
        if (!$experience) {
            return;
        }

        $max = $experience->getMaxParticipants();
        if ($max !== null && $booking->getNumPeople() > $max) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ max }}', (string)$max)
                ->addViolation();
        }
    }
}
