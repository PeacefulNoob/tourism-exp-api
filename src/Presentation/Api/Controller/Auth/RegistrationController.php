<?php
  
namespace App\Presentation\Api\Controller\Auth;
  
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Domain\User\Entity\User;
use Symfony\Component\Validator\Validator\ValidatorInterface;

  
#[Route('/api/v1', name: 'api_')]
class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'register', methods: 'post')]
    public function index(ManagerRegistry $doctrine, Request $request, UserPasswordHasherInterface $passwordHasher, ValidatorInterface $validator): JsonResponse
    {
        try {
            $em = $doctrine->getManager();
            $decoded = json_decode($request->getContent());
            if (!$decoded) {
                return $this->json(['error' => 'Invalid JSON'], 400);
            }

            $user = new User();
            $user->setEmail($decoded->email ?? '');
            $user->setFirstName($decoded->firstName);
            $user->setLastName($decoded->lastName); 
            $user->setUsername($decoded->username ?? $decoded->email ?? '');

            if (!isset($decoded->password)) {
                return $this->json(['error' => 'Password is required'], 400);
            }
            $user->setPassword($decoded->password);
         
            $errors = $validator->validate($user);
            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[$error->getPropertyPath()] = $error->getMessage();
                }
                return $this->json(['errors' => $errorMessages], 400);
            }

            $hashedPassword = $passwordHasher->hashPassword($user, $decoded->password);
            $user->setPassword($hashedPassword);

            $existingUser = $em->getRepository(User::class)->findOneBy(['email' => $user->getEmail()]);
            if ($existingUser) {
                return $this->json(['error' => 'Email already exists'], 400);
            }

            $em->persist($user);
            $em->flush();

            return $this->json([
                'message' => 'Registered Successfully',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'username' => $user->getUsername()
                ]
            ], 201);

        } catch (\Exception $e) {
            return $this->json(['error' => 'Registration failed: ' . $e->getMessage()], 500);
        }
    }
}