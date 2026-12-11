<?php

namespace App\DataFixtures;

use App\Factory\CategoryFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = json_decode(file_get_contents(__DIR__.'/data/Category.json'), true);

        foreach ($categories as $category) {
            CategoryFactory::createOne([
                'name' => $category['name'],
            ]);
        }
    }
}
