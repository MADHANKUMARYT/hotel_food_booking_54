<?php

namespace App\Controller;

use App\Entity\Hotel;
use App\Repository\HotelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class HotelController extends AbstractController
{
    #[Route('/api/hotels', name: 'list_hotels', methods: ['GET'])]
    public function list(HotelRepository $hotelRepository): JsonResponse
    {
        $hotels = $hotelRepository->findAll();

        $data = [];

        foreach ($hotels as $hotel) {
            $data[] = [
                'id' => $hotel->getId(),
                'name' => $hotel->getName(),
                'address' => $hotel->getAddress(),
                'image' => $hotel->getImage(),
                'rating' => $hotel->getRating(),
            ];
        }

        return $this->json($data);
    }

    #[Route('/api/hotels', name: 'add_hotel', methods: ['POST'])]
    public function addHotel(
        Request $request,
        EntityManagerInterface $entityManager
    ): JsonResponse { 

        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if (!$this->getUser()) {
            return $this->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        $data = json_decode($request->getContent(), true);

        if (
            empty($data['name']) ||
            empty($data['address']) ||
            empty($data['image']) ||
            !isset($data['rating'])
        ) {
            return $this->json([
                'status' => 'error',
                'message' => 'All fields are required'
            ], 400);
        }

        $hotel = new Hotel();
        $hotel->setName($data['name']);
        $hotel->setAddress($data['address']);
        $hotel->setImage($data['image']);
        $hotel->setRating((float) $data['rating']);
        $hotel->setUser($this->getUser());

        $entityManager->persist($hotel);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Hotel Added Successfully'
        ], 201);
    }

    #[Route('/api/hotels/{id}', name: 'hotel_details', methods: ['GET'])]
    public function show(
        int $id,
        HotelRepository $hotelRepository
    ): JsonResponse {

        $hotel = $hotelRepository->find($id);

        if (!$hotel) {
            return $this->json([
                'status' => 'error',
                'message' => 'Hotel not found'
            ], 404);
        }

        return $this->json([
            'id' => $hotel->getId(),
            'name' => $hotel->getName(),
            'address' => $hotel->getAddress(),
            'image' => $hotel->getImage(),
            'rating' => $hotel->getRating(),
        ]);
    }

    #[Route('/api/hotels/{id}', name: 'update_hotel', methods: ['PUT'])]
    public function update(
        int $id,
        Request $request,
        HotelRepository $hotelRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse { 

        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $hotel = $hotelRepository->find($id);

        if (!$hotel) {
            return $this->json([
                'status' => 'error',
                'message' => 'Hotel not found'
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        $hotel->setName($data['name']);
        $hotel->setAddress($data['address']);
        $hotel->setImage($data['image']);
        $hotel->setRating((float) $data['rating']);

        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Hotel Updated Successfully'
        ]);
    }
    
    #[Route('/api/hotels/{id}', name: 'delete_hotel', methods: ['DELETE'])]
    public function delete(
        int $id,
        HotelRepository $hotelRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $hotel = $hotelRepository->find($id);

        if (!$hotel) {
            return $this->json([
                'status' => 'error',
                'message' => 'Hotel not found'
            ], 404);
        }

        $entityManager->remove($hotel);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Hotel Deleted Successfully'
        ]);
    }
}