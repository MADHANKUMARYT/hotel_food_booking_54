<?php

namespace App\Controller;

use App\Entity\Order;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class OrderController extends AbstractController
{
    // ===========================
    // Orders UI Page
    // ===========================
    #[Route('/orders', name: 'orders_page', methods: ['GET'])]
    public function ordersPage(): Response
    {
        return $this->render('order/index.html.twig');
    }

    // ===========================
    // Place Order
    // ===========================
    #[Route('/api/orders', name: 'place_order', methods: ['POST'])]
    public function placeOrder(
        Request $request,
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

        $order = new Order();
        $order->setUser($user);
        $order->setTotalAmount($data['total_amount'] ?? 0);
        $order->setStatus('Pending');
        $order->setOrderDate(new \DateTimeImmutable());

        $entityManager->persist($order);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Order Placed Successfully'
        ], 201);
    }

    // ===========================
    // Order History
    // ===========================
    #[Route('/api/orders', name: 'order_history', methods: ['GET'])]
    public function orderHistory(
        OrderRepository $orderRepository
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Please login first'
            ], 401);
        }

        $orders = $orderRepository->findBy([
            'user' => $user
        ]);

        $data = [];

        foreach ($orders as $order) {

            $data[] = [
                'id' => $order->getId(),
                'total_amount' => $order->getTotalAmount(),
                'status' => $order->getStatus(),
                'order_date' => $order->getOrderDate()->format('Y-m-d H:i:s')
            ];
        }

        return $this->json([
            'status' => 'success',
            'orders' => $data
        ]);
    }

    // ===========================
    // Update Order
    // ===========================
    #[Route('/api/orders/{id}', name: 'update_order', methods: ['PUT'])]
    public function updateOrder(
        int $id,
        Request $request,
        OrderRepository $orderRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Please login first'
            ], 401);
        }

        $order = $orderRepository->find($id);

        if (!$order || $order->getUser() !== $user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Order not found'
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (!empty($data['status'])) {
            $order->setStatus($data['status']);
        }

        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Order Updated Successfully'
        ]);
    }

    // ===========================
    // Delete Order
    // ===========================
    #[Route('/api/orders/{id}', name: 'delete_order', methods: ['DELETE'])]
    public function deleteOrder(
        int $id,
        OrderRepository $orderRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Please login first'
            ], 401);
        }

        $order = $orderRepository->find($id);

        if (!$order || $order->getUser() !== $user) {
            return $this->json([
                'status' => 'error',
                'message' => 'Order not found'
            ], 404);
        }

        $entityManager->remove($order);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Order Deleted Successfully'
        ]);
    }
}