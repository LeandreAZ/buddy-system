<?php

namespace App\Repository;

use App\Entity\Evenement;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    // src/Repository/EvenementRepository.php

    public function findUnfinishedEvents(?User $user = null, ?string $recherche = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.user', 'u')
            ->addSelect('u')

            ->leftJoin('e.participants', 'p')
            ->addSelect('p')
            ->where('e.dateDeb >= :now')
            ->setParameter('now', new \DateTime());
        if ($user) {
            $qb->andWhere('e.user = :user OR p = :user')
                ->setParameter('user', $user);
        }

        if ($recherche) {
            $qb->andWhere('e.nom LIKE :recherche OR e.description LIKE :recherche')
                ->setParameter('recherche', '%'.$recherche.'%');
        }

        return $qb->orderBy('e.dateDeb', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
