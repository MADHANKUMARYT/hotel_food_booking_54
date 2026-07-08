<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class AuthController extends AbstractController
{
    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): JsonResponse
    {
        try {

            $data = json_decode($request->getContent(), true);

            $user = new User();

            $user->setName($data['name']);
            $user->setEmail($data['email']);
            $user->setPhone($data['phone']);
            $user->setAddress($data['address']);

            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $data['password']
            );

            $user->setPassword($hashedPassword);
            $user->setRoles(['ROLE_USER']);
            
            $entityManager->persist($user);
            $entityManager->flush();

            return new JsonResponse([
                'status' => 'success',
                'message' => 'User Registered Successfully'
            ], 201);

        } catch (\Exception $e) {

            return new JsonResponse([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);

        }
    }
}