<?php

namespace App\Repository;

use App\Entity\Famille;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Famille>
 */
class FamilleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Famille::class);
    }

    public function findAllWithMembres(): array
    {
        $qb = $this->createQueryBuilder('f')
            ->leftJoin('f.membres', 'm')
            ->addselect('m');

        return $qb->getQuery()->getResult();
    }
    public function searchByName(string $recherche): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.nom LIKE :val')
            ->setParameter('val', '%'.$recherche.'%')
            ->orderBy('u.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }


    //    /**
    //     * @return FamilleFixtures[] Returns an array of FamilleFixtures objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('f.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?FamilleFixtures
    //    {
    //        return $this->createQueryBuilder('f')
    //            ->andWhere('f.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
