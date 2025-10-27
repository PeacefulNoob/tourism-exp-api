<?php
namespace App\Infrastructure\DataFixtures;

use App\Domain\Booking\Entity\Booking;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use App\Domain\Experience\Entity\Experience;
use App\Domain\User\Entity\User;

class BookingFixtures extends Fixture implements DependentFixtureInterface
{
    public const USER_REFERENCE_PREFIX = 'user-';
    public const EXPERIENCE_REFERENCE_PREFIX = 'experience-';

    public function load(ObjectManager $manager): void
    {
        $now = new \DateTime();
        $faker = Factory::create();

        for ($i = 1; $i <= 20; $i++) {
            for ($j = 1; $j <= 5; $j++) {
                $booking = new Booking();
                $booking->setUser($this->getReference(self::USER_REFERENCE_PREFIX . $j, User::class));
                $booking->setExperience($this->getReference(self::EXPERIENCE_REFERENCE_PREFIX . ($i + 1), EXPERIENCE::class));
                $booking->setDate($faker->dateTimeBetween('now', '+2 month'));
                $booking->setNumPeople($faker->numberBetween(1, 10));
                $booking->setCreatedAt($now);
                $manager->persist($booking);
            }
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            ExperienceFixtures::class,
        ];
    }
}