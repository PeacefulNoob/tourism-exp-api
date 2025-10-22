<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;

class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('admin@email.com');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword(password_hash('1234', PASSWORD_BCRYPT));
        $user->setFirstName('Admin');
        $user->setLastName('User');
        $manager->persist($product);
        
        $user = new User();
        $user->setEmail('test@email.com');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword(password_hash('1234', PASSWORD_BCRYPT));
        $user->setFirstName('User');
        $user->setLastName('User');
        $manager->persist($product);

        $manager->flush();
    }
}