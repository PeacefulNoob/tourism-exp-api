<?php

namespace App\Presentation\Api\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/api/v1/admin', name: 'check_admin', methods: ['GET'])]
    public function checkAdmin(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['admin' => false, 'message' => 'Unauthorized'], 401);
        }

        $isAdmin = in_array('ROLE_ADMIN', $user->getRoles(), true);

        return $this->json(['admin' => $isAdmin]);
    }
}