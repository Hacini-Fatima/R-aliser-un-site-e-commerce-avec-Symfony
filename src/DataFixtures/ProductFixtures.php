<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Les 10 sweats du brief (nom, prix €, image, featured)
        $products = [
            ['Blackbelt',   29.90, 'blackbelt.jpg',   true],
            ['BlueBelt',    29.90, 'bluebelt.jpg',    false],
            ['Street',      34.50, 'street.jpg',      false],
            ['Pokeball',    45.00, 'pokeball.jpg',    true],
            ['PinkLady',    29.90, 'pinklady.jpg',    false],
            ['Snow',        32.00, 'snow.jpg',        false],
            ['Greyback',    28.50, 'greyback.jpg',    false],
            ['BlueCloud',   45.00, 'bluecloud.jpg',   false],
            ['BornInUsa',   59.90, 'borninusa.jpg',   true],
            ['GreenSchool', 42.20, 'greenschool.jpg', false],
        ];

        foreach ($products as [$name, $price, $image, $featured]) {
            $p = new Product();
            $p->setName($name);
            $p->setPrice((int) round($price * 100)); // centimes
            $p->setImage($image);
            $p->setFeatured($featured);
            $manager->persist($p);
        }

        $manager->flush();
    }
}