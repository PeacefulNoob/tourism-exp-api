<?php

namespace App\Domain\Booking\Repository;

use App\Domain\Booking\Entity\Booking;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Booking>
 */
class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    public function findMonthlyTrends(int $months = 6): array
    {
        $qb = $this->createQueryBuilder('b')
            ->select('YEAR(b.date) AS year, MONTH(b.date) AS month, COUNT(b.id) AS bookings')
            ->groupBy('year, month')
            ->orderBy('year', 'DESC')
            ->addOrderBy('month', 'DESC')
            ->setMaxResults($months);

        return $qb->getQuery()->getArrayResult();
    }
}
