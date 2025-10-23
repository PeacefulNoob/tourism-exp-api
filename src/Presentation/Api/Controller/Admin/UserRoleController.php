<?php

namespace App\Presentation\Api\Controller\Admin;

use App\Domain\User\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/v1/admin', name: 'api_admin_')]
class UserRoleController extends AbstractController
{
    #[Route('/change-role/{id}', name: 'change_user_role', methods: ['POST'])]
    public function changeUserRole(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = json_decode($request->getContent(), true);
        if (!$data || !isset($data['role'])) {
            return $this->json(['error' => 'Missing role parameter'], 400);
        }

        $role = strtoupper(trim($data['role']));

        $allowedRoles = ['ROLE_USER', 'ROLE_ADMIN'];
        if (!in_array($role, $allowedRoles, true)) {
            return $this->json(['error' => 'Invalid role'], 400);
        }

        $user = $entityManager->getRepository(User::class)->find($id);
        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $user->setRoles([$role]);
        $entityManager->persist($user);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'user_id' => $user->getId(),
            'email' => $user->getEmail(),
            'new_role' => $user->getRoles(),
        ]);
    }
}
