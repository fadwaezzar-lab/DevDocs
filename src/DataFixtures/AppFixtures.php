<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Category;
use App\Entity\Tag;
use App\Entity\Tutorial;
use App\Entity\Comment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // 1. USERS
        $users = [];

        $userData = [
            ['admin@devdocs.com', 'Admin', 'ROLE_ADMIN'],
            ['sarah@devdocs.com', 'Sarah', 'ROLE_USER'],
            ['ahmed@devdocs.com', 'Ahmed', 'ROLE_USER'],
        ];

        foreach ($userData as [$email, $name, $role]) {
            $user = new User();
            $user->setEmail($email);
            $user->setPseudonyme($name);
            $user->setRoles([$role]);
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'password123')
            );

            $manager->persist($user);
            $users[] = $user;
        }

        // 2. CATEGORIES
        $categoryNames = [
            'Symfony',
            'PHP',
            'JavaScript',
            'Database',
            'Web Development',
        ];

        $categories = [];

        foreach ($categoryNames as $name) {
            $category = new Category();
            $category->setName($name);
            $category->setDescription('Tutorials and resources about ' . $name);

            $manager->persist($category);
            $categories[] = $category;
        }

        // 3. TAGS
        $tagNames = [
            'Beginner',
            'Advanced',
            'Backend',
            'Frontend',
            'PHP',
            'Symfony',
            'JavaScript',
            'MySQL',
            'API',
            'Security',
        ];

        $tags = [];

        foreach ($tagNames as $name) {
            $tag = new Tag();
            $tag->setName($name);

            $manager->persist($tag);
            $tags[] = $tag;
        }

        // 4. TUTORIALS
        $tutorialTitles = [
            'Introduction to Symfony',
            'Getting Started with PHP',
            'JavaScript Fundamentals',
            'Understanding MySQL',
            'Building Your First API',
            'Symfony Controllers Explained',
            'Working with Doctrine ORM',
            'HTML and CSS Basics',
            'Introduction to REST APIs',
            'PHP Object Oriented Programming',
            'Database Relationships',
            'Symfony Forms Tutorial',
            'JavaScript DOM Manipulation',
            'Web Application Security',
            'Creating Dynamic Websites',
        ];

        $tutorials = [];

        foreach ($tutorialTitles as $index => $title) {
            $tutorial = new Tutorial();

            $tutorial->setTitle($title);
            $tutorial->setSlug(strtolower(str_replace(' ', '-', $title)));
            $tutorial->setContent(
                "This tutorial explains {$title}. You will learn the main concepts, "
                . "understand practical examples, and discover how to apply these "
                . "techniques when building modern web applications."
            );
            $tutorial->setCreatedAt(new \DateTimeImmutable('-' . $index . ' days'));
            $tutorial->setAuthor($users[$index % count($users)]);
            $tutorial->setCategory($categories[$index % count($categories)]);

            // Add two tags to each tutorial
            $tutorial->addTag($tags[$index % count($tags)]);
            $tutorial->addTag($tags[($index + 1) % count($tags)]);

            $manager->persist($tutorial);
            $tutorials[] = $tutorial;
        }

        // 5. COMMENTS (30 comments)
        $commentMessages = [
            'Great tutorial! Very useful for beginners.',
            'Thank you for explaining this topic so clearly.',
            'This helped me understand the concept better.',
            'Could you provide more practical examples?',
            'Excellent explanation. Looking forward to more tutorials.',
        ];

        foreach ($tutorials as $index => $tutorial) {
            for ($i = 0; $i < 2; $i++) {
                $comment = new Comment();

                $comment->setContent(
                    $commentMessages[($index + $i) % count($commentMessages)]
                );
                $comment->setCreatedAt(new \DateTimeImmutable());
                $comment->setAuthor($users[($index + $i) % count($users)]);
                $comment->setTutorial($tutorial);

                $manager->persist($comment);
            }
        }

        $manager->flush();
    }
}