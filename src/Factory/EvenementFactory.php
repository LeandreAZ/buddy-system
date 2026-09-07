<?php

namespace App\Factory;

use App\Entity\EnumEvenement;
use App\Entity\Evenement;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Evenement>
 */
final class EvenementFactory extends PersistentProxyObjectFactory
{
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Evenement::class;
    }

    protected function defaults(): array|callable
    {
        $titresParType = [
            EnumEvenement::REVISION->value => [
                'Session de révision collective',
                'Révisions avant partiels',
                'Groupe de travail',
                'Révisions en bibliothèque',
            ],

            EnumEvenement::SOIREE_APERO_FETE->value => [
                'Soirée apéro entre étudiants',
                'Soirée internationale',
                'Apéro découverte',
                'Soirée chill',
            ],

            EnumEvenement::SORTIE_CULTUREL->value => [
                'Sortie culturelle en ville',
                'Découverte du patrimoine local',
                'Visite culturelle',
            ],

            EnumEvenement::SOIREE_INTEGRATION->value => [
                'Soirée d’intégration',
                'Accueil des étudiants internationaux',
                'Soirée de bienvenue',
            ],

            EnumEvenement::SORTIE_SPORTIVE->value => [
                'Sortie sportive',
                'Match amical',
                'Activité sportive collective',
            ],

            EnumEvenement::ATELIER->value => [
                'Atelier pratique',
                'Atelier découverte',
                'Workshop étudiant',
            ],

            EnumEvenement::PIQUE_NIQUE->value => [
                'Pique-nique étudiant',
                'Pique-nique au parc',
                'Repas convivial en plein air',
            ],

            EnumEvenement::VISITE->value => [
                'Visite guidée',
                'Visite de la ville',
                'Découverte du campus',
            ],

            EnumEvenement::RENCONTRE->value => [
                'Rencontre interculturelle',
                'Rencontre étudiants locaux / étrangers',
                'Moment d’échange',
            ],

            EnumEvenement::DEBAT->value => [
                'Débat étudiant',
                'Discussion ouverte',
                'Café-débat',
            ],

            EnumEvenement::AUTRE->value => [
                'Événement étudiant',
                'Moment convivial',
            ],
        ];

        $type = self::faker()->randomElement(EnumEvenement::cases());

        $nom = self::faker()->randomElement(
            $titresParType[$type->value]
        );


        $dateDeb = self::faker()->dateTimeBetween('now', '+6 months');
        $dateFin = self::faker()->boolean(70)
            ? self::faker()->dateTimeBetween($dateDeb, '+1 year')
            : null;

        $createur = UserFactory::random();

        return [
            'dateDeb' => $dateDeb,
            'dateFin' => $dateFin,
            'lieu' => self::faker()->city(),
            'nom' => $nom,
            'type' => $type,
            'description' => self::faker()->paragraph(),
            'user' => $createur,
            'participants' => [$createur, ...UserFactory::randomRange(2, 5)],
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this;
    }
}
