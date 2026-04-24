<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Sweatshirt;
use App\Repository\SweatshirtRepository;
use App\Service\CartService;
use App\Service\StripePaymentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart', methods: ['GET'])]
    public function index(CartService $cartService): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $cartService->getItems(),
            'total' => $cartService->getTotal(),
        ]);
    }

    #[Route('/cart/remove/{id}/{size}', name: 'app_cart_remove', methods: ['POST'])]
    public function remove(int $id, string $size, SweatshirtRepository $sweatshirtRepository, CartService $cartService): RedirectResponse
    {
        $product = $sweatshirtRepository->find($id);
        if ($product instanceof Sweatshirt) {
            $cartService->remove($product, $size);
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/checkout', name: 'app_cart_checkout', methods: ['POST'])]
    public function checkout(CartService $cartService, EntityManagerInterface $entityManager, StripePaymentService $stripePaymentService): RedirectResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $order = new Order();
        $order->setUser($user);
        $order->setTotal((string) $cartService->getTotal());

        foreach ($cartService->getItems() as $item) {
            $orderItem = (new OrderItem())
                ->setSweatshirt($item['sweatshirt'])
                ->setSize($item['size'])
                ->setQuantity($item['quantity'])
                ->setUnitPrice($item['sweatshirt']->getPrice());
            $order->addItem($orderItem);
        }

        $entityManager->persist($order);
        $entityManager->flush();

        $checkout = $stripePaymentService->createCheckoutSession($order);
        $order->setStripeSessionId($checkout['id']);

        if ('fake' === $checkout['mode']) {
            $order->setStatus(Order::STATUS_PAID);
            $cartService->clear();
        }

        $entityManager->flush();

        return $this->redirect($checkout['url']);
    }

    #[Route('/cart/paid/{id}', name: 'app_cart_paid', methods: ['GET'])]
    public function paid(Order $order, CartService $cartService, EntityManagerInterface $entityManager): Response
    {
        $order->setStatus(Order::STATUS_PAID);
        $entityManager->flush();
        $cartService->clear();

        return $this->render('cart/paid.html.twig', ['order' => $order]);
    }
}