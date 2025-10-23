<?php
namespace App\Presentation\Api\Controller\Auth;

use App\Domain\User\Entity\User;
use App\Domain\Auth\Entity\ResetPasswordRequest;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class ResetPasswordController extends AbstractController
{
    #[Route('/api/v1/reset-password-request', name: 'reset_password_request', methods: ['POST'])]
    public function requestReset(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $content = json_decode($request->getContent());
        $user = $entityManager->getRepository(User::class)->findOneBy(['email' => $content->email]);

        if (!$user) {
            return $this->json(['message' => 'Email sent if user exists'], 200);
        }

        $selector = bin2hex(random_bytes(20));
        $resetRequest = new ResetPasswordRequest();
        $resetRequest->setUser($user);
        $resetRequest->setSelector($selector);
        $resetRequest->setHashedToken(hash('sha256', random_bytes(20)));
        $resetRequest->setRequestedAt(new \DateTimeImmutable());
        $resetRequest->setExpiresAt(new \DateTimeImmutable('+1 hour'));

        $entityManager->persist($resetRequest);
        $entityManager->flush();
        $resetLink = 'http://localhost:8000/api/v1/reset-password/' . $selector;

        return $this->json([
            'message' => 'Reset password request processed successfully',
            'debug' => [
                'reset_link' => $resetLink,
                'expires_at' => $resetRequest->getExpiresAt()->format('Y-m-d H:i:s')
            ]
        ]);
    }

    #[Route('/api/v1/reset-password/{token}', name: 'reset_password', methods: ['POST'])]
    public function resetPassword(
        string $token,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): JsonResponse {
        try {
            $content = json_decode($request->getContent());
            
            if (!isset($content->newPassword)) {
                return $this->json(['error' => 'New password is required'], Response::HTTP_BAD_REQUEST);
            }

            $resetRequest = $entityManager->getRepository(ResetPasswordRequest::class)
                ->findOneBy(['selector' => $token]);

            if (!$resetRequest) {
                return $this->json(['error' => 'Invalid reset token'], Response::HTTP_BAD_REQUEST);
            }

            if ($resetRequest->getExpiresAt() < new \DateTimeImmutable()) {
                $entityManager->remove($resetRequest);
                $entityManager->flush();
                return $this->json(['error' => 'Reset token has expired'], Response::HTTP_BAD_REQUEST);
            }

            $user = $resetRequest->getUser();
            $hashedPassword = $passwordHasher->hashPassword($user, $content->newPassword);
            $user->setPassword($hashedPassword);

            $entityManager->remove($resetRequest);
            $entityManager->flush();

            return $this->json([
                'message' => 'Password successfully reset',
                'email' => $user->getEmail()
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
                return $this->json([
                    'error' => 'An error occurred while resetting password',
                    'details' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}