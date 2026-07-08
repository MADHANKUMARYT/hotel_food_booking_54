<?php

namespace App\Controller;

use App\Entity\Cart;
use App\Repository\CartRepository;
use App\Repository\FoodRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    // ===========================
    // Cart UI Page
    // ===========================
    #[Route('/cart', name: 'cart_page', methods: ['GET'])]
    public function cartPage(): Response
    {
        return $this->render('cart/index.html.twig');
    }

    // ===========================
    // Add To Cart
    // ===========================
    #[Route('/api/cart', name: 'add_to_cart', methods: ['POST'])]
    public function addToCart(
        Request $request,
        FoodRepository $foodRepository,
        CartRepository $cartRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Please login first'
            ], 401);
        }

        $data = json_decode($request->getContent(), true);

        $food = $foodRepository->find($data['food_id'] ?? null);

        if (!$food) {
            return $this->json([
                'status' => 'error',
                'message' => 'Food not found'
            ], 404);
        }

        $cart = $cartRepository->findOneBy([
            'user' => $user,
            'food' => $food
        ]);

        if ($cart) {

            $qty = $cart->getQuantity() + 1;

            $cart->setQuantity($qty);
            $cart->setTotalPrice($food->getPrice() * $qty);

        } else {

            $cart = new Cart();

            $cart->setUser($user);
            $cart->setFood($food);
            $cart->setQuantity(1);
            $cart->setTotalPrice($food->getPrice());

            $entityManager->persist($cart);
        }

        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Food Added Successfully'
        ]);
    }

    // ===========================
    // View Cart
    // ===========================
    #[Route('/api/cart', name: 'view_cart', methods: ['GET'])]
    public function viewCart(
        CartRepository $cartRepository
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Please login first'
            ], 401);
        }

        $cartItems = $cartRepository->findBy([
            'user' => $user
        ]);

        $data = [];

        foreach ($cartItems as $cart) {

            $data[] = [
                'cart_id' => $cart->getId(),
                'food_name' => $cart->getFood()->getName(),
                'price' => $cart->getFood()->getPrice(),
                'quantity' => $cart->getQuantity(),
                'total_price' => $cart->getTotalPrice(),
                'image' => $cart->getFood()->getImage()
            ];
        }

        return $this->json([
            'status' => 'success',
            'count' => count($cartItems),
            'data' => $data
        ]);
    }

    // ===========================
    // Delete Cart Item
    // ===========================
    #[Route('/api/cart/{id}', name: 'delete_cart_item', methods: ['DELETE'])]
    public function deleteCartItem(
        int $id,
        CartRepository $cartRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Please login first'
            ], 401);
        }

        $cart = $cartRepository->find($id);

        if (!$cart || $cart->getUser() !== $user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Cart item not found'
            ], 404);
        }

        $entityManager->remove($cart);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Item Removed Successfully'
        ]);
    }
}