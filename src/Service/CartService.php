<?php

namespace App\Service;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    public function __construct(private RequestStack $stack) {}

    // Ajoute un produit (id + taille) au panier en session
    public function add(int $productId, string $size): void
    {
        $session = $this->stack->getSession();
        $cart = $session->get('cart', []);
        $key = $productId . '_' . $size;
        $cart[$key] = ($cart[$key] ?? 0) + 1;
        $session->set('cart', $cart);
    }

    // Retire un produit du panier
    public function remove(int $productId, string $size): void
    {
        $session = $this->stack->getSession();
        $cart = $session->get('cart', []);
        unset($cart[$productId . '_' . $size]);
        $session->set('cart', $cart);
    }

    // Retourne les lignes du panier avec produit, taille, quantité, sous-total
    public function getItems(ProductRepository $repo): array
    {
        $items = [];
        foreach ($this->stack->getSession()->get('cart', []) as $key => $qty) {
            [$id, $size] = explode('_', $key);
            if ($p = $repo->find((int)$id)) {
                $items[] = [
                    'product' => $p,
                    'size' => $size,
                    'quantity' => $qty,
                    'subtotal' => $p->getPrice() * $qty,
                ];
            }
        }
        return $items;
    }

    // Total du panier en centimes
    public function getTotal(ProductRepository $repo): int
    {
        return array_sum(array_column($this->getItems($repo), 'subtotal'));
    }

    // Vide le panier
    public function clear(): void
    {
        $this->stack->getSession()->remove('cart');
    }
}