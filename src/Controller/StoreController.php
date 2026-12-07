<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Warehouse;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StoreController extends AbstractController
{
    #[Route('/', name: 'app_store')]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        WarehouseRepository $warehouseRepo,
        ProductRepository $productRepo
    ): Response {

        if ($warehouseRepo->count([]) === 0) {
            $w1 = (new Warehouse())->setName('Основной склад')->setAddress('ул. Зеленую');
            $w2 = (new Warehouse())->setName('Запасной склад')->setAddress('ул. Баумана');
            $em->persist($w1);
            $em->persist($w2);
            $em->flush();
        }

        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($product);
            $em->flush();

            return $this->redirectToRoute('app_store');
        }

        return $this->render('store/index.html.twig', [
            'warehouses' => $warehouseRepo->findAll(),
            'products' => $productRepo->findAll(),
            'form' => $form->createView(),
        ]);
    }
}
