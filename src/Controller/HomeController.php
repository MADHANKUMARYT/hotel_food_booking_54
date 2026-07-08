<?php

namespace App\Controller;

use App\Repository\HotelRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(HotelRepository $hotelRepository): Response
    {
        
        // Login check
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        // Show all hotels to every logged-in user
        $hotels = $hotelRepository->findAll();

        return $this->render('home/index.html.twig', [
            'hotels' => $hotels,
            'user' => $this->getUser(),
        ]);
    }
}