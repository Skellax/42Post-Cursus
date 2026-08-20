<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setUsername('admin');
        $user->setPassword('admin');
        $manager->persist($user);

        $user2 = new User();
        $user2->setUsername('user');
        $user2->setPassword('user');
        $manager->persist($user2);

        $manager->flush();
    }
}