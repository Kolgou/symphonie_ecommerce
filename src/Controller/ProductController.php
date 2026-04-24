<?php

namespace App\Controller;

use App\Entity\Sweatshirt;
use App\Form\AddToCartType;
use App\Repository\SweatshirtRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/products', name: 'app_products', methods: ['GET'])]
    public function index(Request $request, SweatshirtRepository $sweatshirtRepository): Response
    {
        $range = (string) $request->query->get('range', 'all');
        $products = match ($range) {
            '10-29' => $sweatshirtRepository->searchByPriceRange(10, 29),
            '29-35' => $sweatshirtRepository->searchByPriceRange(29, 35),
            '35-50' => $sweatshirtRepository->searchByPriceRange(35, 50),
            default => $sweatshirtRepository->findAll(),
        };

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'selectedRange' => $range,
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_show', methods: ['GET', 'POST'])]
    public function show(Sweatshirt $sweatshirt, Request $request, CartService $cartService): Response
    {
        $form = $this->createForm(AddToCartType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $cartService->add($sweatshirt, (string) $data['size'], (int) $data['quantity']);

            return $this->redirectToRoute('app_cart');
        }

        return $this->render('product/show.html.twig', [
            'product' => $sweatshirt,
            'form' => $form->createView(),
        ]);
    }
}