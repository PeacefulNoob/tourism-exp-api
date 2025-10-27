<?php

namespace App\Infrastructure\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Domain\User\Entity\User;

class UserFixtures extends Fixture
{
    public const HOST_REFERENCE_PREFIX = 'host-';
    public const USER_REFERENCE_PREFIX = 'user-';

    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('admin@email.com');
        $user->setUsername('admin');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword(password_hash('1234', PASSWORD_BCRYPT));
        $user->setFirstName('Admin');
        $user->setLastName('User');
        $manager->persist($user);
        
        $user2 = new User();
        $user2->setEmail('test@email.com');
        $user2->setUsername('user');
        $user2->setRoles(['ROLE_USER']);
        $user2->setPassword(password_hash('1234', PASSWORD_BCRYPT));
        $user2->setFirstName('User');
        $user2->setLastName('User');
        $manager->persist($user2);

        for ($i = 1; $i <= 5; $i++) {
            $host = new User();
            $host->setEmail("free_user{$i}@email.com");
            $host->setUsername("free_user{$i}");
            $host->setRoles(['ROLE_USER']);
            $host->setPassword(password_hash('1234', PASSWORD_BCRYPT));
            $manager->persist($host);
            $this->addReference(self::USER_REFERENCE_PREFIX . $i, $host);
        }
        
        for ($i = 1; $i <= 5; $i++) {
            $host = new User();
            $host->setEmail("host{$i}@email.com");
            $host->setUsername("host{$i}");
            $host->setRoles(['ROLE_USER']);
            $host->setPassword(password_hash('1234', PASSWORD_BCRYPT));
            $manager->persist($host);
            $this->addReference(self::HOST_REFERENCE_PREFIX . $i, $host);
        }

        $manager->flush();
    }
}