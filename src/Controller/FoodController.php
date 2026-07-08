<?php

namespace App\Controller;

use App\Entity\Food;
use App\Repository\FoodRepository;
use App\Repository\HotelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class FoodController extends AbstractController
{
    #[Route('/api/hotels/{id}/foods', name: 'hotel_foods', methods: ['GET'])]
    public function index(
        int $id,
        HotelRepository $hotelRepository,
        FoodRepository $foodRepository
    ): JsonResponse {

        $hotel = $hotelRepository->find($id);

        if (!$hotel) {
            return $this->json([
                'status' => 'error',
                'message' => 'Hotel not found'
            ], 404);
        }

        $foods = $foodRepository->findBy([
            'hotel' => $hotel
        ]);

        $data = [];

        foreach ($foods as $food) {
            $data[] = [
                'id' => $food->getId(),
                'name' => $food->getName(),
                'price' => $food->getPrice(),
                'image' => $food->getImage(),
                'description' => $food->getDescription(),
                'category' => $food->getCategory(),
            ];
        }

        return $this->json([
            'status' => 'success',
            'hotel' => $hotel->getName(),
            'foods' => $data
        ]);
    }

    #[Route('/api/foods', name: 'add_food', methods: ['POST'])]
    public function addFood(
        Request $request,
        EntityManagerInterface $entityManager,
        HotelRepository $hotelRepository
    ): JsonResponse { 

        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $data = json_decode($request->getContent(), true);

        if (
            empty($data['name']) ||
            empty($data['price']) ||
            empty($data['image']) ||
            empty($data['description']) ||
            empty($data['category']) ||
            empty($data['hotel_id'])
        ) {
            return $this->json([
                'status' => 'error',
                'message' => 'All fields are required'
            ], 400);
        }

        $hotel = $hotelRepository->find($data['hotel_id']);

        if (!$hotel) {
            return $this->json([
                'status' => 'error',
                'message' => 'Hotel not found'
            ], 404);
        }

        $food = new Food();
        $food->setName($data['name']);
        $food->setPrice($data['price']);
        $food->setImage($data['image']);
        $food->setDescription($data['description']);
        $food->setCategory($data['category']);
        $food->setHotel($hotel);

        $entityManager->persist($food);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Food Added Successfully'
        ], 201);
    }

    #[Route('/api/foods/{id}', name: 'update_food', methods: ['PUT'])]
    public function updateFood(
        int $id,
        Request $request,
        FoodRepository $foodRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse { 

        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $food = $foodRepository->find($id);

        if (!$food) {
            return $this->json([
                'status' => 'error',
                'message' => 'Food not found'
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        $food->setName($data['name']);
        $food->setPrice($data['price']);
        $food->setImage($data['image']);
        $food->setDescription($data['description']);
        $food->setCategory($data['category']);

        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Food Updated Successfully'
        ]);
    }

    #[Route('/api/foods/{id}', name: 'delete_food', methods: ['DELETE'])]
    public function deleteFood(
        int $id,
        FoodRepository $foodRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {  
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $food = $foodRepository->find($id);

        if (!$food) {
            return $this->json([
                'status' => 'error',
                'message' => 'Food not found'
            ], 404);
        }

        $entityManager->remove($food);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Food Deleted Successfully'
        ]);
    }
}