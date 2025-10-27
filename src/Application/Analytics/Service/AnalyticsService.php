<?php
namespace App\Application\Analytics\Service;

use App\Domain\Booking\Repository\BookingRepository;
use App\Domain\Experience\Repository\ExperienceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class AnalyticsService
{
    public function __construct(
        private readonly BookingRepository $bookingRepository,
        private readonly ExperienceRepository $experienceRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly CacheInterface $cache
    ) {}

    public function getMonthlyTrends(): array
    {
        return $this->bookingRepository->findMonthlyTrends();
    }

    public function getMostBookedExperiences(int $limit = 5): array
    {
        return $this->experienceRepository->findMostBooked($limit);
    }

    public function getTopHosts(int $limit = 5): array
    {
        return $this->experienceRepository->findTopHosts($limit);
    }

    public function getRevenueSummary(): array
    {
        return $this->cache->get('revenue_summary', function(ItemInterface $item) {
            $item->expiresAfter(3600);

            return $this->entityManager->createQuery(
                'SELECT 
                    SUM(e.price * b.numPeople) as total_revenue,
                    COUNT(b.id) as total_bookings,
                    AVG(e.price) as average_price
                FROM App\Domain\Booking\Entity\Booking b
                JOIN b.experience e
                WHERE b.date >= :thirtyDaysAgo'
            )
            ->setParameter('thirtyDaysAgo', new \DateTime('-30 days'))
            ->getSingleResult();
        });
    }

    public function getUserActivity(int $days): array
    {
        return $this->cache->get('user_activity_'.$days, function(ItemInterface $item) use ($days) {
            $item->expiresAfter(1800);

            return $this->entityManager->createQuery(
                'SELECT 
                    COUNT(DISTINCT b.user) as active_users,
                    COUNT(b.id) as total_bookings,
                    AVG(b.numPeople) as avg_group_size
                FROM App\Domain\Booking\Entity\Booking b
                WHERE b.date >= :daysAgo'
            )
            ->setParameter('daysAgo', new \DateTime("-$days days"))
            ->getSingleResult();
        });
    }

    public function getPopularExperienceTypes(): array
    {
        return $this->cache->get('popular_types', function(ItemInterface $item) {
            $item->expiresAfter(3600);

            return $this->entityManager->createQuery(
                'SELECT 
                    e.type,
                    COUNT(b.id) as booking_count,
                    AVG(e.price) as average_price
                FROM App\Domain\Experience\Entity\Experience e
                LEFT JOIN e.bookings b
                GROUP BY e.type
                ORDER BY booking_count DESC'
            )
            ->getResult();
        });
    }
}
