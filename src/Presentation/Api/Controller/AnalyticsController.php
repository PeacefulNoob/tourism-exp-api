<?php

namespace App\Presentation\Api\Controller;

use App\Application\Analytics\Service\AnalyticsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

#[Route('/api/v1/analytics', name: 'app_analytics_')]
class AnalyticsController extends AbstractController
{
    public function __construct(private readonly AnalyticsService $analyticsService) {}

    #[Route('/monthly-trends', name: 'monthly_trends', methods: ['GET'])]
    public function monthlyTrends(): JsonResponse
    {
        return $this->json($this->analyticsService->getMonthlyTrends());
    }

    #[Route('/most-booked', name: 'most_booked', methods: ['GET'])]
    public function mostBooked(): JsonResponse
    {
        return $this->json($this->analyticsService->getMostBookedExperiences());
    }

    #[Route('/top-hosts', name: 'top_hosts', methods: ['GET'])]
    public function topHosts(): JsonResponse
    {
        return $this->json($this->analyticsService->getTopHosts());
    }
    
    #[Route('/revenue-summary', name: 'revenue_summary', methods: ['GET'])]
    public function revenueSummary(): JsonResponse
    {
        return $this->json($this->analyticsService->getRevenueSummary());
    }

    #[Route('/user-activity', name: 'user_activity', methods: ['GET'])]
    public function userActivity(Request $request): JsonResponse
    {
        $days = $request->query->get('days', 30);
        return $this->json($this->analyticsService->getUserActivity((int) $days));
    }

    #[Route('/popular-types', name: 'popular_types', methods: ['GET'])]
    public function popularTypes(): JsonResponse
    {
        return $this->json($this->analyticsService->getPopularExperienceTypes());
    }

}