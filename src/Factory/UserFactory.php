<?php

namespace App\Factory;

use App\Entity\EnumNationalite;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<User>
 */
final class UserFactory extends PersistentProxyObjectFactory
{
    public function __construct(private ?UserPasswordHasherInterface $passwordHasher = null)
    {
        parent::__construct();
        $this->transliterator = \Transliterator::create('Any-Lower; Latin-ASCII');
    }

    public static function class(): string
    {
        return User::class;
    }

    protected function normalizeName(string $text): string
    {
        $text = $this->transliterator->transliterate($text);
        $text = preg_replace('/[^a-z]/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);

        return trim($text, '-');
    }

    protected function defaults(): array|callable
    {
        self::faker()->locale('fr_FR');

        $prenom = self::faker()->firstName();
        $nom = self::faker()->lastName();

        $normalizedNom = $this->normalizeName($nom);
        $normalizedPrenom = $this->normalizeName($prenom);

        $random = random_int(1, 3);
        $role = [];
        if (1 == $random) {
            $role[0] = User::ROLE_LOCAL;
        } elseif (2 == $random) {
            $role[0] = User::ROLE_ETRANGER;
        } else {
            $role[0] = User::ROLE_ADMIN;
        }

        $nationalite = EnumNationalite::fr;

        if (1 === random_int(1, 15)) {
            $nationalite = self::faker()->randomElement(EnumNationalite::cases());
        }

        $villesParPays = [
            EnumNationalite::fr->value => ['Paris', 'Lyon', 'Marseille', 'Toulouse', 'Bordeaux'],
            EnumNationalite::de->value => ['Berlin'],
            EnumNationalite::es->value => ['Madrid'],
            EnumNationalite::it->value => ['Rome'],
            EnumNationalite::pt->value => ['Lisbonne'],
            EnumNationalite::be->value => ['Bruxelles'],
            EnumNationalite::nl->value => ['Amsterdam'],
            EnumNationalite::lu->value => ['Luxembourg'],
            EnumNationalite::ch->value => ['Zurich'],
            EnumNationalite::at->value => ['Vienne'],
            EnumNationalite::uk->value => ['Londres'],
            EnumNationalite::ie->value => ['Dublin'],
            EnumNationalite::dk->value => ['Copenhague'],
            EnumNationalite::se->value => ['Stockholm'],
            EnumNationalite::no->value => ['Oslo'],
            EnumNationalite::fi->value => ['Helsinki'],
            EnumNationalite::is->value => ['Reykjavik'],
            EnumNationalite::pl->value => ['Varsovie'],
            EnumNationalite::cz->value => ['Prague'],
            EnumNationalite::sk->value => ['Bratislava'],
            EnumNationalite::hu->value => ['Budapest'],
            EnumNationalite::ro->value => ['Bucarest'],
            EnumNationalite::bg->value => ['Sofia'],
            EnumNationalite::gr->value => ['Athènes'],
            EnumNationalite::tr->value => ['Istanbul'],
            EnumNationalite::hr->value => ['Zagreb'],
            EnumNationalite::rs->value => ['Belgrade'],
            EnumNationalite::si->value => ['Ljubljana'],
            EnumNationalite::ba->value => ['Sarajevo'],
            EnumNationalite::mk->value => ['Skopje'],
            EnumNationalite::al->value => ['Tirana'],
            EnumNationalite::ee->value => ['Tallinn'],
            EnumNationalite::lv->value => ['Riga'],
            EnumNationalite::lt->value => ['Vilnius'],
            EnumNationalite::ua->value => ['Kiev'],
            EnumNationalite::by->value => ['Minsk'],
            EnumNationalite::md->value => ['Chisinau'],

            EnumNationalite::us->value => ['New York'],
            EnumNationalite::ca->value => ['Toronto'],
            EnumNationalite::mx->value => ['Mexico'],
            EnumNationalite::ar->value => ['Buenos Aires'],
            EnumNationalite::br->value => ['Rio de Janeiro'],
            EnumNationalite::cl->value => ['Santiago'],
            EnumNationalite::uy->value => ['Montevideo'],
            EnumNationalite::py->value => ['Asunción'],
            EnumNationalite::bo->value => ['La Paz'],
            EnumNationalite::pe->value => ['Lima'],
            EnumNationalite::ec->value => ['Quito'],
            EnumNationalite::co->value => ['Bogotá'],
            EnumNationalite::ve->value => ['Caracas'],
            EnumNationalite::gy->value => ['Georgetown'],
            EnumNationalite::sr->value => ['Paramaribo'],
            EnumNationalite::cu->value => ['La Havane'],
            EnumNationalite::ht->value => ['Port-au-Prince'],
            EnumNationalite::do->value => ['Saint-Domingue'],
            EnumNationalite::jm->value => ['Kingston'],
        ];

        $ville = self::faker()->randomElement(
            $villesParPays[$nationalite->value] ?? ['Reims']
        );

        $avatarNumber = random_int(1, 15);
        $avatarFileName = $avatarNumber.'.png';

        $imagePath = __DIR__.'/../../public/images/'.$avatarFileName;
        $avatarBlob = file_exists($imagePath) ? file_get_contents($imagePath) : null;

        $labelNationalite = $nationalite->value;
        $villeData = $villesParPays[$labelNationalite] ?? $villesParPays['Français'];

        return [
            'nom' => $normalizedNom,
            'prenom' => $normalizedPrenom,
            'dateNais' => self::faker()->dateTimeBetween('-35 years', '-18 years'),
            'adresse' => self::faker()->streetAddress(),
            'nationalite' => $nationalite,
            'ville' => $ville,
            'genre' => self::faker()->randomElement(['Homme', 'Femme', 'Autre']),
            'bio' => self::faker()->paragraph(),
            'langue' => $nationalite,
            'centre_interet' => self::faker()->randomElement(['Sport', 'Cinéma', 'Boxe', 'Internet', 'Piano', 'Automobile']),
            'numINE' => self::faker()->regexify('[0-9]{11}'),
            'login' => self::faker()->email(),
            'password' => self::faker()->password(8, 20),
            'roles' => $role,
            'etranger' => User::ROLE_ETRANGER === $role[0],
            'cp' => self::faker()->postcode(),
            'avatar' => $avatarBlob,
        ];
    }

    protected function initialize(): static
    {
        return $this
            ->afterInstantiate(function (User $user) {
                if (null !== $this->passwordHasher) {
                    $user->setPassword($this->passwordHasher->hashPassword($user, $user->getPassword()));
                }
            })
        ;
    }
}
