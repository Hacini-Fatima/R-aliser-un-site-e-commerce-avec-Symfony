<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    // Page Boutique (/products) avec filtre de prix
    #[Route('/products', name: 'app_products')]
    public function index(Request $request, ProductRepository $repo): Response
    {
        $min = $request->query->get('min');
        $max = $request->query->get('max');

        $qb = $repo->createQueryBuilder('p');
        if ($min) $qb->andWhere('p.price >= :min')->setParameter('min', (int)$min * 100);
        if ($max) $qb->andWhere('p.price <= :max')->setParameter('max', (int)$max * 100);

        return $this->render('product/index.html.twig', [
            'products' => $qb->getQuery()->getResult(),
        ]);
    }

    // Fiche produit (/product/{id})
    #[Route('/product/{id}', name: 'app_product_show')]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', ['product' => $product]);
    }
}