<?php

namespace App\DataFixtures;

use App\Factory\FamilleFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class FamilleFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        FamilleFactory::createMany(20);
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
