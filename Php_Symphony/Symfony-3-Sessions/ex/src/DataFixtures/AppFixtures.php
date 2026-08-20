<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Posts;
use App\Entity\Vote;
use App\Enum\Type;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        // Create users
        $user1 = new User();
        $user1->setUsername('Toto');
        $user1->setPassword(password_hash('test', PASSWORD_BCRYPT));
        $user1->setIsAdmin(false);
        $manager->persist($user1);

        $user2 = new User();
        $user2->setUsername('Titi');
        $user2->setPassword(password_hash('test', PASSWORD_BCRYPT));
        $user2->setIsAdmin(false);
        $manager->persist($user2);

        $user3 = new User();
        $user3->setUsername('Tata');
        $user3->setPassword(password_hash('test', PASSWORD_BCRYPT));
        $user3->setIsAdmin(false);
        $manager->persist($user3);

        $user4 = new User();
        $user4->setUsername('Tutu');
        $user4->setPassword(password_hash('test', PASSWORD_BCRYPT));
        $user4->setIsAdmin(false);
        $manager->persist($user4);

        $user5 = new User();
        $user5->setUsername('Admin');
        $user5->setPassword(password_hash('test', PASSWORD_BCRYPT));
        $user5->setIsAdmin(true);
        $manager->persist($user5);


        // Create posts
        $post1 = new Posts();
        $post1->setTitle('Post 1');
        $post1->setContent('Content of post 1');
        $post1->setCreated(new \DateTime());
        $post1->setAuthor($user1);
        $manager->persist($post1);

        $post2 = new Posts();
        $post2->setTitle('Post 2');
        $post2->setContent('Content of post 2');
        $post2->setCreated(new \DateTime());
        $post2->setAuthor($user2);
        $manager->persist($post2);

        $post3 = new Posts();
        $post3->setTitle('Post 3');
        $post3->setContent('Content of post 3');
        $post3->setCreated(new \DateTime());
        $post3->setAuthor($user3);
        $manager->persist($post3);

        $post4 = new Posts();
        $post4->setTitle('Post 4');
        $post4->setContent('Content of post 4');
        $post4->setCreated(new \DateTime());
        $post4->setAuthor($user4);
        $manager->persist($post4);

        // Create votes
        for ($i = 0; $i < 3; $i++) {
            $vote = new Vote();
            $vote->setUser($user1);
            $vote->setPost($post1);
            $vote->setType(Type::LIKE);
            $manager->persist($vote);
        }

        for ($i = 0; $i < 6; $i++) {
            $vote = new Vote();
            $vote->setUser($user2);
            $vote->setPost($post2);
            $vote->setType(Type::LIKE);
            $manager->persist($vote);
        }

        for ($i = 0; $i < 9; $i++) {
            $vote = new Vote();
            $vote->setUser($user3);
            $vote->setPost($post3);
            $vote->setType(Type::LIKE);
            $manager->persist($vote);
        }
        

        $manager->flush();
    }
}
