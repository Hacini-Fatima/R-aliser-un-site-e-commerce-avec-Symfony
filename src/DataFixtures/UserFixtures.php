<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // Compte administrateur
        $admin = new User();
        $admin->setEmail('admin@stubborn.com');
        $admin->setName('Admin');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $admin->setIsVerified(true);
        $manager->persist($admin);

        // Compte client de test
        $client = new User();
        $client->setEmail('client@stubborn.com');
        $client->setName('Client Test');
        $client->setDeliveryAddress('8 rue du bac 54100 Nancy');
        $client->setRoles(['ROLE_USER']);
        $client->setPassword($this->hasher->hashPassword($client, 'client123'));
        $client->setIsVerified(true);
        $manager->persist($client);

        $manager->flush();
    }
}