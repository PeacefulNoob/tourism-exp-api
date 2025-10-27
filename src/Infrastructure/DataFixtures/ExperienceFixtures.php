<?php

namespace App\Infrastructure\DataFixtures;

use App\Domain\Experience\Entity\Experience;
use App\Domain\User\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ExperienceFixtures extends Fixture implements DependentFixtureInterface
{
    public const EXPERIENCE_REFERENCE_PREFIX = 'experience-';
    public const HOST_REFERENCE_PREFIX = 'host-';

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();
        $types = ['mountain tour', 'boat tour', 'walking tour'];
        $expCounter = 1;

        for ($i = 1; $i <= 5; $i++) {
            $host = $this->getReference(self::HOST_REFERENCE_PREFIX . $i, User::class);
            
            for ($j = 0; $j < 8; $j++) {
                $exp = new Experience();
                $exp->setTitle($faker->sentence(3));
                $exp->setDescription($faker->paragraph(2));
                $exp->setType($types[array_rand($types)]);
                $exp->setDuration($faker->numberBetween(60, 240));
                $exp->setPrice($faker->randomFloat(2, 20, 150));
                $exp->setHost($host);
                $manager->persist($exp);

                $this->addReference(self::EXPERIENCE_REFERENCE_PREFIX . $expCounter, $exp);
                $expCounter++;
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
