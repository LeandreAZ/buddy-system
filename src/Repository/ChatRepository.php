<?php

namespace App\Repository;

use App\Entity\Chat;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Chat>
 */
class ChatRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Chat::class);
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

    public function findChatsForUser(User $user, ?string $recherche = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.participants', 'p')
            ->addSelect('p')
            ->leftJoin('c.messages', 'm')

            ->where(':user MEMBER OF c.participants')
            ->setParameter('user', $user)
            ->groupBy('c.id', 'p.id')
            ->orderBy('MAX(m.dateEnvoie)', 'DESC');

        if ($recherche) {
            $qb->andWhere('p.nom LIKE :search OR p.prenom LIKE :search')
                ->andWhere('p != :user')
                ->setParameter('search', '%'.$recherche.'%');
        }

        return $qb->getQuery()->getResult();
    }

    public function findOneWithParticipants(int $id): ?Chat
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.participants', 'p')
            ->addSelect('p')
            ->where('c.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function VerifyChatWithUser(User $user, User $currentUser): bool
    {
        $qb = $this->createQueryBuilder('c')
            ->innerJoin('c.participants', 'p')
            ->andWhere(':user MEMBER OF c.participants')
            ->andWhere(':current MEMBER OF c.participants')
            ->setParameter('user', $user)
            ->setParameter('current', $currentUser)
            ->groupBy('c.id')
            ->having('COUNT(p.id) = 2');

        $chat = $qb->getQuery()->getOneOrNullResult();

        return (bool) $chat;
    }

    public function getChatWithUser(User $user, User $currentUser): ?Chat
    {
        $qb = $this->createQueryBuilder('c')
            ->innerJoin('c.participants', 'p')
            ->andWhere(':user MEMBER OF c.participants')
            ->andWhere(':current MEMBER OF c.participants')
            ->setParameter('user', $user)
            ->setParameter('current', $currentUser)
            ->groupBy('c.id')
            ->having('COUNT(p.id) = 2');

        return $qb->getQuery()->getOneOrNullResult();
    }
}
