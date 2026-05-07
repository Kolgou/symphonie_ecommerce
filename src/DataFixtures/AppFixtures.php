<?php

namespace App\DataFixtures;

use App\Entity\Sweatshirt;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = (new User())
            ->setName('Admin Stubborn')
            ->setEmail('admin@stubborn.com')
            ->setRoles(['ROLE_ADMIN'])
            ->setIsVerified(true);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $client = (new User())
            ->setName('Client Stubborn')
            ->setEmail('client@stubborn.com')
            ->setRoles(['ROLE_CLIENT'])
            ->setDeliveryAddress('Piccadilly Circus, London W1J 0DA, Royaume-Uni')
            ->setIsVerified(true);
        $client->setPassword($this->passwordHasher->hashPassword($client, 'client123'));
        $manager->persist($client);

        $catalog = [
            ['Blackbelt', '29.90', true, 'images/1.jpeg'],
            ['BlueBelt', '29.90', false, 'images/2.jpeg'],
            ['Street', '34.50', false, 'images/3.jpeg'],
            ['Pokeball', '45.00', true, 'images/4.jpeg'],
            ['PinkLady', '29.90', false, 'images/5.jpeg'],
            ['Snow', '32.00', false, 'images/6.jpeg'],
            ['Greyback', '28.50', false, 'images/7.jpeg'],
            ['BlueCloud', '45.00', false, 'images/8.jpeg'],
            ['BornInUsa', '59.90', true, 'images/9.jpeg'],
            ['GreenSchool', '42.20', false, 'images/10.jpeg'],
        ];

        foreach ($catalog as [$name, $price, $featured, $image]) {
            $sweatshirt = (new Sweatshirt())
                ->setName($name)
                ->setPrice($price)
                ->setFeatured($featured)
                ->setImagePath($image)
                ->setStockBySize(['XS' => 2, 'S' => 2, 'M' => 2, 'L' => 2, 'XL' => 2]);
            $manager->persist($sweatshirt);
        }

        $manager->flush();
    }
}
