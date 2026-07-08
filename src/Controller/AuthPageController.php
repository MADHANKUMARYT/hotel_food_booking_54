<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthPageController extends AbstractController
{
    #[Route('/register', name: 'register_page')]
    public function register(): Response
    {
        return $this->render('auth/register.html.twig');
    }
}