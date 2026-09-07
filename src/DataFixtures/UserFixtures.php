<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture
{
    public function getDependencies(): array
    {
        return [
        ];
    }

    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        UserFactory::createMany(50, []);
        UserFactory::createOne([  // USER
            'prenom' => 'User',
            'nom' => 'User',
            'login' => 'user@example.com',
            'password' => 'test',
            'roles' => [User::ROLE_LOCAL],
        ]);
        UserFactory::createOne([  // userforeigner@example.com
            'prenom' => 'UserForeigner',
            'nom' => 'UserForeigner',
            'login' => 'userforeigner@example.com',
            'password' => 'test',
            'roles' => [User::ROLE_ETRANGER],
        ]);

        $root = UserFactory::createOne([  // ADMIN
            'prenom' => 'root',
            'nom' => 'root',
            'login' => 'root@example.com',
            'password' => 'test',
            'roles' => [User::ROLE_ADMIN],
        ]);

        $this->addReference('root', $root->_real()); // Permet de récupérer cet utilisateur dans d'autres fixtures, aled
    }
}
