<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function findAll(): array
    {
        return $this->createQueryBuilder('u')
            ->orderBy('u.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function search(?string $recherche, ?string $langue): array
    {
        $qb = $this->createQueryBuilder('u')
            ->where('u.roles NOT LIKE :type')
            ->setParameter('type', '%ADMIN%');

        if ($recherche) {
            $qb->andWhere(
                'u.nom LIKE :recherche
            OR u.prenom LIKE :recherche
            OR u.bio LIKE :recherche
            OR u.centre_interet LIKE :recherche'
            )->setParameter('recherche', '%'.$recherche.'%');
        }

        if ($langue) {
            $qb->andWhere('u.langue LIKE :langue')
                ->setParameter('langue', '%'.$langue.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function searchByName(string $recherche): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.nom LIKE :val OR u.prenom LIKE :val')
            ->setParameter('val', '%'.$recherche.'%')
            ->orderBy('u.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return User[] Returns an array of User objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('u.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?User
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
