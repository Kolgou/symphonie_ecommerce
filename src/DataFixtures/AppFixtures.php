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
            ['Blackbelt', '29.90', true, 'images/blackbelt.svg'],
            ['BlueBelt', '29.90', false, 'images/bluebelt.svg'],
            ['Street', '34.50', false, 'images/street.svg'],
            ['Pokeball', '45.00', true, 'images/pokeball.svg'],
            ['PinkLady', '29.90', false, 'images/pinklady.svg'],
            ['Snow', '32.00', false, 'images/snow.svg'],
            ['Greyback', '28.50', false, 'images/greyback.svg'],
            ['BlueCloud', '45.00', false, 'images/bluecloud.svg'],
            ['BornInUsa', '59.90', true, 'images/borninusa.svg'],
            ['GreenSchool', '42.20', false, 'images/greenschool.svg'],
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
