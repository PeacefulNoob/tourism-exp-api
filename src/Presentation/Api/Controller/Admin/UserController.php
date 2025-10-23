<?php

namespace App\Presentation\Api\Controller\Admin;

use App\Domain\User\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

#[Route('/api/v1/admin', name: 'api_admin_')]
class UserController extends AbstractController
{
    public function __construct(private CacheInterface $cache) {}

    #[Route('/users', name: 'users_list', methods: ['GET'])]
    public function listUsers(EntityManagerInterface $entityManager): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = $this->cache->get('admin_users_list', function (ItemInterface $item) use ($entityManager) {
            $item->expiresAfter(300);

            $users = $entityManager->getRepository(User::class)->findAll();

            return array_map(fn(User $user) => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'roles' => $user->getRoles(),
                'lastLogin' => $user->getLastLogin()?->format('Y-m-d H:i:s'),
            ], $users);
        });

        return $this->json([
            'count' => count($data),
            'users' => $data,
        ]);
    }
}
