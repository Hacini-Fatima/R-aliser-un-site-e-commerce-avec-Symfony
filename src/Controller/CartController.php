<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cart', name: 'app_cart')]
class CartController extends AbstractController
{
    // Affiche le panier (/cart)
    #[Route('', name: '')]
    public function index(ProductRepository $repo, CartService $cart): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $cart->getItems($repo),
            'total' => $cart->getTotal($repo),
        ]);
    }

    // Ajoute au panier (POST depuis fiche produit)
    #[Route('/add/{id}', name: '_add', methods: ['POST'])]
    public function add(Product $product, Request $request, CartService $cart): Response
    {
        $cart->add($product->getId(), $request->request->get('size', 'M'));
        return $this->redirectToRoute('app_cart');
    }

    // Retire un article
    #[Route('/remove/{id}/{size}', name: '_remove')]
    public function remove(int $id, string $size, CartService $cart): Response
    {
        $cart->remove($id, $size);
        return $this->redirectToRoute('app_cart');
    }
}