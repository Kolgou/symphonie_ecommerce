<?php

namespace App\Controller;

use App\Entity\Sweatshirt;
use App\Form\SweatshirtFormType;
use App\Repository\SweatshirtRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin', methods: ['GET', 'POST'])]
    public function index(Request $request, SweatshirtRepository $sweatshirtRepository, EntityManagerInterface $entityManager): Response
    {
        $newSweatshirt = new Sweatshirt();
        $form = $this->createForm(SweatshirtFormType::class, $newSweatshirt, [
            'stock_json' => json_encode($newSweatshirt->getStockBySize()),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $stockJson = (string) $form->get('stockBySize')->getData();
            $newSweatshirt->setStockBySize(json_decode($stockJson, true) ?? []);
            $entityManager->persist($newSweatshirt);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin');
        }

        return $this->render('admin/index.html.twig', [
            'products' => $sweatshirtRepository->findBy([], ['id' => 'ASC']),
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/edit/{id}', name: 'app_admin_edit', methods: ['GET', 'POST'])]
    public function edit(Sweatshirt $sweatshirt, Request $request, EntityManagerInterface $entityManager, SweatshirtRepository $sweatshirtRepository): Response
    {
        $form = $this->createForm(SweatshirtFormType::class, $sweatshirt, [
            'stock_json' => json_encode($sweatshirt->getStockBySize()),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $stockJson = (string) $form->get('stockBySize')->getData();
            $sweatshirt->setStockBySize(json_decode($stockJson, true) ?? []);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin');
        }

        return $this->render('admin/edit.html.twig', [
            'products' => $sweatshirtRepository->findBy([], ['id' => 'ASC']),
            'form' => $form->createView(),
            'editingProduct' => $sweatshirt,
        ]);
    }

    #[Route('/admin/delete/{id}', name: 'app_admin_delete', methods: ['POST'])]
    public function delete(Sweatshirt $sweatshirt, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($sweatshirt);
        $entityManager->flush();

        return $this->redirectToRoute('app_admin');
    }
}