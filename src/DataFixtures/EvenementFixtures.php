<?php

namespace App\DataFixtures;

use App\Entity\EnumEvenement;
use App\Entity\User;
use App\Factory\EvenementFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class EvenementFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $rootUser = $this->getReference('root', User::class);

        EvenementFactory::createMany(10);
        EvenementFactory::createOne([
            'nom' => 'Réunion Annuelle',
            'lieu' => 'Paris',
            'description' => 'Une réunion importante pour tous les membres.',
            'type' => EnumEvenement::AUTRE,
            'user' => $rootUser,
            'participants' => [$rootUser],
        ]);
    }
    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }

}
