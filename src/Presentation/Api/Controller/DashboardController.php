<?php
  
namespace App\Presentation\Api\Controller;
  
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Psr\Log\LoggerInterface;
use Monolog\Level;

#[Route('/api/v1', name: 'api_')]
class DashboardController extends AbstractController
{
    public function __construct(
        private LoggerInterface $logger
    ) {}

    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): JsonResponse
    {
        $this->logger->info('User accessed dashboard');

        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/DashboardController.php',
        ]);
    }
}