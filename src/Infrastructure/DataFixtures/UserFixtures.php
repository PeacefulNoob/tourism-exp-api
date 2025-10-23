<?php

namespace App\Infrastructure\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Domain\User\Entity\User;

class UserFixtures extends Fixture
{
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

        $manager->flush();
    }
}