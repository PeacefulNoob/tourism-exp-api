<?php

namespace App\Domain\Experience\Repository;

use App\Domain\Experience\Entity\Experience;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Experience>
 */
class ExperienceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Experience::class);
    }

    public function findMostBooked(int $limit = 1): array
    {
        return $this->createQueryBuilder('e')
            ->select('e.id, COUNT(b.id) as bookings')
            ->join('e.bookings', 'b')
            ->groupBy('e.id')
            ->orderBy('bookings', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getArrayResult();
    }

    public function findTopHosts(int $limit = 5): array
    {
        return $this->createQueryBuilder('e')
            ->select('h.id AS hostId, h.email, COUNT(b.id) AS bookings')
            ->join('e.host', 'h')
            ->join('e.bookings', 'b')
            ->groupBy('h.id')
            ->orderBy('bookings', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getArrayResult();
    }
}