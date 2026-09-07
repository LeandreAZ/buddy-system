<?php

namespace App\Factory;

use App\Entity\Famille;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Famille>
 */
final class FamilleFactory extends PersistentProxyObjectFactory
{
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Famille::class;
    }

    protected function defaults(): array|callable
    {
        $nomsFamilles = [
            'Club Gaming',
            'Gamers Campus',
            'LAN Party',
            'Pixel Society',
            'Club Football',
            'Campus Fitness',
            'Groupe Running',
            'Piscine & Bien-être',
            'Club Musique',
            'Piano & Friends',
            'Club Cinéma',
            'Photo Campus',
            'Famille Internationale',
            'Étudiants du Monde',
            'Buddy System',
            'Welcome Students',
            'Groupe de Révisions',
            'Study Buddies',
            'Entraide Étudiante',
            'Café Étudiant',
            'After Campus',
            'Entre Amis',
        ];


        return [
            // Un texte aléatoire pour le lien discord
            'lien' => 'https://discord.gg/'.self::faker()->regexify('[a-zA-Z0-9]{7}'),
            // randomRange(2, 5) va chercher entre 2 et 5 Users EXISTANTS en base de données.
            'bio' => self::faker()->paragraph(),
            'membres' => UserFactory::randomRange(2, 5),
            'nom' => self::faker()->randomElement($nomsFamilles),
            'fondateur' => UserFactory::random(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}
